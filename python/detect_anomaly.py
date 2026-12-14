
#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Isolation Forest murni untuk deteksi anomali harga bahan pokok antar pasar.
Tidak menggunakan Scikit-learn, NumPy, atau Pandas.
"""

import sys
import json
import os
import math
import random

DEFAULT_N_ESTIMATORS = 100
DEFAULT_MAX_SAMPLES = 256
DEFAULT_RANDOM_STATE = 42
MIN_SAMPLES_FOR_DETECTION = 3


def average_path_length(n):
    """Konstanta normalisasi c(n) pada Isolation Forest."""
    if n <= 1:
        return 0.0
    if n == 2:
        return 1.0
    harmonic = sum(1.0 / i for i in range(1, n))
    return 2.0 * harmonic - (2.0 * (n - 1) / n)


def build_isolation_tree(values, depth, max_depth, rng):
    """Membangun satu Isolation Tree dengan pemisahan acak."""
    n = len(values)
    minimum, maximum = min(values), max(values)

    if n <= 1 or depth >= max_depth or minimum == maximum:
        return {"type": "leaf", "size": n}

    split = rng.uniform(minimum, maximum)
    left_values = [v for v in values if v < split]
    right_values = [v for v in values if v >= split]

    # Pengaman numerik agar kedua cabang tidak kosong.
    if not left_values or not right_values:
        unique_values = sorted(set(values))
        if len(unique_values) < 2:
            return {"type": "leaf", "size": n}
        split_index = rng.randrange(1, len(unique_values))
        split = (unique_values[split_index - 1] + unique_values[split_index]) / 2.0
        left_values = [v for v in values if v < split]
        right_values = [v for v in values if v >= split]

    if not left_values or not right_values:
        return {"type": "leaf", "size": n}

    return {
        "type": "node",
        "split": split,
        "left": build_isolation_tree(left_values, depth + 1, max_depth, rng),
        "right": build_isolation_tree(right_values, depth + 1, max_depth, rng)
    }


def path_length(value, tree, depth=0):
    """Panjang jalur data pada satu pohon, termasuk koreksi daun c(n)."""
    if tree["type"] == "leaf":
        return depth + average_path_length(tree["size"])
    if value < tree["split"]:
        return path_length(value, tree["left"], depth + 1)
    return path_length(value, tree["right"], depth + 1)


def build_forest(values, n_estimators, max_samples, random_state):
    """Membangun sejumlah Isolation Tree menggunakan subsampling acak."""
    rng = random.Random(random_state)
    sample_size = min(max_samples, len(values))
    max_depth = math.ceil(math.log2(sample_size))
    forest = []

    for _ in range(n_estimators):
        sample = rng.sample(values, sample_size)
        forest.append(build_isolation_tree(sample, 0, max_depth, rng))

    return forest


def score_group(values, forest):
    """Menghasilkan rata-rata panjang jalur dan skor anomali tiap data."""
    c_n = average_path_length(len(values))
    output = []

    for value in values:
        mean_path = sum(path_length(value, tree) for tree in forest) / len(forest)
        score = 0.5 if c_n <= 0 else 2 ** (-mean_path / c_n)
        output.append({
            "mean_path_length": mean_path,
            "anomaly_score": score
        })

    return output


def prepare_rows(data_rows):
    """Validasi dasar dan konversi data tanpa library eksternal."""
    required = ("id", "komoditas_id", "pasar_id", "tanggal", "harga")
    valid_rows = []
    skipped = 0

    for row in data_rows:
        if not isinstance(row, dict) or any(
            key not in row or row[key] is None for key in required
        ):
            skipped += 1
            continue

        try:
            data_id = int(row["id"])
            price = float(row["harga"])
        except (TypeError, ValueError):
            skipped += 1
            continue

        if not math.isfinite(price) or price <= 0:
            skipped += 1
            continue

        valid_rows.append({
            "id": data_id,
            "komoditas_id": row["komoditas_id"],
            "pasar_id": row["pasar_id"],
            "tanggal": str(row["tanggal"]),
            "harga": price
        })

    return valid_rows, skipped


def run_detection(payload):
    try:
        data_rows = payload.get("data", [])
        if not isinstance(data_rows, list) or not data_rows:
            return {
                "status": "error",
                "message": "Data harga kosong, tidak ada data yang dapat diproses."
            }

        rows, skipped = prepare_rows(data_rows)
        if not rows:
            return {
                "status": "error",
                "message": "Tidak ada data harga valid yang dapat diproses.",
                "total_data_dilewati": skipped
            }

        try:
            n_estimators = max(1, int(payload.get("n_estimators", DEFAULT_N_ESTIMATORS)))
        except (TypeError, ValueError):
            n_estimators = DEFAULT_N_ESTIMATORS

        try:
            max_samples = max(2, int(payload.get("max_samples", DEFAULT_MAX_SAMPLES)))
        except (TypeError, ValueError):
            max_samples = DEFAULT_MAX_SAMPLES

        try:
            random_state = int(payload.get("random_state", DEFAULT_RANDOM_STATE))
        except (TypeError, ValueError):
            random_state = DEFAULT_RANDOM_STATE

        # Satu kelompok = satu komoditas pada satu tanggal pengamatan.
        groups = {}
        for row in rows:
            key = (str(row["komoditas_id"]), row["tanggal"])
            groups.setdefault(key, []).append(row)

        results = []
        total_normal = 0
        total_anomali = 0
        total_belum_cukup = 0

        for (commodity_id, date), group in groups.items():
            # Tidak menggunakan fallback statistik jika data terlalu sedikit.
            if len(group) < MIN_SAMPLES_FOR_DETECTION:
                for row in group:
                    results.append({
                        "data_harga_id": row["id"],
                        "komoditas_id": row["komoditas_id"],
                        "pasar_id": row["pasar_id"],
                        "tanggal": row["tanggal"],
                        "harga": row["harga"],
                        "status_anomali": "belum_cukup_data",
                        "skor_anomali": None
                    })
                total_belum_cukup += len(group)
                continue

            prices = [row["harga"] for row in group]
            forest = build_forest(
                prices, n_estimators, max_samples, random_state
            )
            scores = score_group(prices, forest)

            for row, score_data in zip(group, scores):
                score = score_data["anomaly_score"]

                # Interpretasi skor standar: > 0.5 terindikasi anomali.
                is_anomaly = score > 0.5
                status = "anomali" if is_anomaly else "normal"

                if is_anomaly:
                    total_anomali += 1
                else:
                    total_normal += 1

                results.append({
                    "data_harga_id": row["id"],
                    "komoditas_id": row["komoditas_id"],
                    "pasar_id": row["pasar_id"],
                    "tanggal": row["tanggal"],
                    "harga": row["harga"],
                    "status_anomali": status,
                    "skor_anomali": round(score, 6)
                })

        return {
            "status": "success",
            "total_data": len(results),
            "total_normal": total_normal,
            "total_anomali": total_anomali,
            "total_belum_cukup_data": total_belum_cukup,
            "total_data_dilewati": skipped,
            "parameter": {
                "algoritma": "Isolation Forest",
                "n_estimators": n_estimators,
                "max_samples": max_samples,
                "random_state": random_state
            },
            "results": results
        }

    except Exception as error:
        return {
            "status": "error",
            "message": "Terjadi kesalahan pada proses Isolation Forest: " + str(error)
        }


def main():
    if len(sys.argv) > 1:
        input_path = sys.argv[1]
        if not os.path.exists(input_path):
            print(json.dumps({
                "status": "error",
                "message": f"Berkas masukan '{input_path}' tidak ditemukan."
            }, ensure_ascii=False))
            sys.exit(1)
        try:
            with open(input_path, "r", encoding="utf-8") as file:
                payload = json.load(file)
        except Exception as error:
            print(json.dumps({
                "status": "error",
                "message": f"Gagal membaca payload JSON: {str(error)}"
            }, ensure_ascii=False))
            sys.exit(1)
    else:
        try:
            raw = sys.stdin.read()
            if not raw.strip():
                print(json.dumps({
                    "status": "error",
                    "message": "Standard input kosong."
                }, ensure_ascii=False))
                sys.exit(1)
            payload = json.loads(raw)
        except Exception as error:
            print(json.dumps({
                "status": "error",
                "message": f"Gagal membaca JSON dari stdin: {str(error)}"
            }, ensure_ascii=False))
            sys.exit(1)

    print(json.dumps(run_detection(payload), ensure_ascii=False))


if __name__ == "__main__":
    main()
