#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Modul Deteksi Anomali Harga Bahan Pokok Antar Pasar
Algoritma: Isolation Forest (scikit-learn)
BPS Kota Palembang
"""

import sys
import json
import os
import numpy as np
import pandas as pd
from sklearn.ensemble import IsolationForest

def run_detection(payload):
    try:
        data_rows = payload.get("data", [])
        if not data_rows:
            return {
                "status": "error",
                "message": "Data harga kosong, tidak ada data yang dapat diproses."
            }

        contamination_param = payload.get("contamination", 0.1)
        try:
            contamination = float(contamination_param)
            if contamination <= 0.0 or contamination >= 0.5:
                contamination = 0.1
        except (ValueError, TypeError):
            contamination = 0.1

        df = pd.DataFrame(data_rows)
        required_cols = ["id", "komoditas_id", "pasar_id", "tanggal", "harga"]
        for col in required_cols:
            if col not in df.columns:
                return {
                    "status": "error",
                    "message": f"Kolom wajib '{col}' tidak ditemukan dalam payload data."
                }

        df["harga"] = pd.to_numeric(df["harga"], errors="coerce")
        df = df.dropna(subset=["harga"])

        if len(df) == 0:
            return {
                "status": "error",
                "message": "Semua data harga tidak valid atau bernilai kosong."
            }

        results = []
        total_anomali = 0

        # Pengelompokan per komoditas:
        # Panduan PRD: Perbandingan dilakukan terhadap komoditas yang sama pada pasar yang berbeda
        grouped = df.groupby("komoditas_id")

        for komoditas_id, group in grouped:
            n_samples = len(group)
            
            # Jika jumlah sampel sangat sedikit (misal < 3), fallback rule-based z-score / relative deviation
            if n_samples < 4:
                median_price = group["harga"].median()
                std_price = group["harga"].std() if n_samples > 1 else 0
                
                for _, row in group.iterrows():
                    harga = float(row["harga"])
                    diff = abs(harga - median_price)
                    is_anomaly = False
                    score = 0.1

                    if median_price > 0:
                        ratio = diff / median_price
                        if ratio > 0.30:  # Deviasi di atas 30% dari median
                            is_anomaly = True
                            score = min(0.99, float(0.5 + ratio * 0.4))

                    status_anomali = "anomali" if is_anomaly else "normal"
                    if is_anomaly:
                        total_anomali += 1

                    results.append({
                        "data_harga_id": int(row["id"]),
                        "status_anomali": status_anomali,
                        "skor_anomali": round(score, 4),
                        "harga": harga,
                        "median_komoditas": round(float(median_price), 2),
                        "deviasi_persen": round((harga - median_price) / median_price * 100, 2) if median_price else 0.0
                    })
                continue

            # Hitung statistik per tanggal untuk komoditas ini
            date_stats = group.groupby("tanggal")["harga"].agg(["median", "mean", "std"]).reset_index()
            group_with_stats = group.merge(date_stats, on="tanggal", how="left")
            
            # Feature engineering:
            # 1. Harga asli
            # 2. Selisih dari median pada tanggal yang sama
            # 3. Rasio harga terhadap median pada tanggal yang sama
            # 4. Deviasi z-score
            group_with_stats["median"] = group_with_stats["median"].fillna(group["harga"].median())
            group_with_stats["mean"] = group_with_stats["mean"].fillna(group["harga"].mean())
            group_with_stats["std"] = group_with_stats["std"].fillna(0)

            features = []
            for _, r in group_with_stats.iterrows():
                med = r["median"] if r["median"] > 0 else 1.0
                diff = r["harga"] - med
                ratio = r["harga"] / med
                std_val = r["std"] if r["std"] > 0 else 1.0
                z_score = diff / std_val
                features.append([r["harga"], diff, ratio, z_score])

            X = np.array(features, dtype=float)
            
            # Tangani kemungkinan NaN/Inf
            X = np.nan_to_num(X, nan=0.0, posinf=1.0, neginf=-1.0)

            # Sesuaikan contamination jika jumlah data sedikit
            actual_contamination = min(contamination, (n_samples - 1) / (2 * n_samples))
            if actual_contamination <= 0:
                actual_contamination = "auto"

            iso_forest = IsolationForest(
                n_estimators=100,
                contamination=actual_contamination,
                random_state=42
            )
            iso_forest.fit(X)
            
            # Predict: 1 untuk inliers (normal), -1 untuk outliers (anomali)
            preds = iso_forest.predict(X)
            # decision_function: negatif berarti lebih anomali
            raw_scores = iso_forest.decision_function(X)
            
            # Normalisasi skor anomali ke rentang 0.0 - 1.0 (nilai lebih besar = lebih anomali)
            min_score = np.min(raw_scores)
            max_score = np.max(raw_scores)
            score_range = max_score - min_score if max_score > min_score else 1.0
            
            for idx, (_, row) in enumerate(group_with_stats.iterrows()):
                is_outlier = (preds[idx] == -1)
                
                # Normalisasi: skor inversi karena nilai decision_function makin kecil makin outlier
                norm_score = float((max_score - raw_scores[idx]) / score_range)
                norm_score = max(0.0, min(1.0, norm_score))

                harga = float(row["harga"])
                med = float(row["median"])
                deviasi_persen = ((harga - med) / med * 100) if med > 0 else 0.0

                # Jika model mendeteksi outlier namun deviasi sangat kecil (<5%), hindari false positive
                if is_outlier and abs(deviasi_persen) < 5.0:
                    is_outlier = False
                    norm_score = min(norm_score, 0.4)

                # Jika deviasi ekstrem (>40%), pastikan terindikasi anomali
                if abs(deviasi_persen) >= 40.0:
                    is_outlier = True
                    norm_score = max(norm_score, 0.75)

                status_anomali = "anomali" if is_outlier else "normal"
                if is_outlier:
                    total_anomali += 1

                results.append({
                    "data_harga_id": int(row["id"]),
                    "status_anomali": status_anomali,
                    "skor_anomali": round(norm_score, 4),
                    "harga": harga,
                    "median_komoditas": round(med, 2),
                    "deviasi_persen": round(deviasi_persen, 2)
                })

        return {
            "status": "success",
            "total_data": len(results),
            "total_anomali": total_anomali,
            "results": results
        }

    except Exception as e:
        return {
            "status": "error",
            "message": f"Terjadi kesalahan pada proses machine learning: {str(e)}"
        }

def main():
    if len(sys.argv) > 1:
        # Baca dari berkas argument
        input_path = sys.argv[1]
        if not os.path.exists(input_path):
            output = {
                "status": "error",
                "message": f"Berkas masukan '{input_path}' tidak ditemukan."
            }
            print(json.dumps(output))
            sys.exit(1)
        with open(input_path, "r", encoding="utf-8") as f:
            try:
                payload = json.load(f)
            except Exception as e:
                output = {
                    "status": "error",
                    "message": f"Gagal membaca payload JSON: {str(e)}"
                }
                print(json.dumps(output))
                sys.exit(1)
    else:
        # Baca dari standard input (stdin)
        try:
            raw_input = sys.stdin.read()
            if not raw_input.strip():
                output = {
                    "status": "error",
                    "message": "Standard input kosong."
                }
                print(json.dumps(output))
                sys.exit(1)
            payload = json.loads(raw_input)
        except Exception as e:
            output = {
                "status": "error",
                "message": f"Gagal membaca JSON dari stdin: {str(e)}"
            }
            print(json.dumps(output))
            sys.exit(1)

    result = run_detection(payload)
    print(json.dumps(result, ensure_ascii=False))

if __name__ == "__main__":
    main()

