USE db_klinik_apotek;

-- === A. QUERY DASAR & FILTER (1-5) ===
-- 1. Tampilkan seluruh pasien
SELECT * FROM pasien;

-- 2. Cari pasien berdasarkan alamat Banda Aceh
SELECT no_rm, nama_lengkap, no_hp, alamat FROM pasien WHERE alamat LIKE '%Banda Aceh%';

-- 3. Daftar obat dengan stok di bawah 60
SELECT kode_obat, nama_obat, stok, satuan FROM obat WHERE stok < 60 ORDER BY stok ASC;

-- 4. Pemeriksaan dengan status belum selesai
SELECT id_pemeriksaan, tanggal_periksa, keluhan, status FROM pemeriksaan WHERE status IN ('menunggu','diperiksa');

-- 5. Pembayaran yang sudah lunas menggunakan QRIS
SELECT id_pembayaran, tanggal_bayar, total_tagihan, metode_bayar FROM pembayaran WHERE status_bayar = 'lunas' AND metode_bayar = 'qris';

-- === B. QUERY JOIN (6-11) ===
-- 6. Daftar pemeriksaan beserta nama pasien dan nama dokter
SELECT p.id_pemeriksaan, p.tanggal_periksa, ps.nama_lengkap AS pasien, u.nama AS dokter, p.status
FROM pemeriksaan p
JOIN pasien ps ON p.id_pasien = ps.id_pasien
JOIN dokter d ON p.id_dokter = d.id_dokter
JOIN users u ON d.id_user = u.id_user;

-- 7. Daftar diagnosis setiap pemeriksaan
SELECT p.id_pemeriksaan, ps.nama_lengkap AS pasien, diag.kode_icd, diag.nama_diagnosis, pd.jenis_diagnosis
FROM pemeriksaan_diagnosis pd
JOIN pemeriksaan p ON pd.id_pemeriksaan = p.id_pemeriksaan
JOIN pasien ps ON p.id_pasien = ps.id_pasien
JOIN diagnosis diag ON pd.id_diagnosis = diag.id_diagnosis;

-- 8. Daftar obat beserta nama pemasoknya
SELECT o.kode_obat, o.nama_obat, o.harga_jual, o.stok, pm.nama_pemasok
FROM obat o
JOIN pemasok pm ON o.id_pemasok = pm.id_pemasok;

-- 9. Detail resep obat lengkap
SELECT r.id_resep, r.tanggal_resep, o.nama_obat, dr.qty, dr.aturan_pakai, dr.subtotal
FROM detail_resep dr
JOIN resep r ON dr.id_resep = r.id_resep
JOIN obat o ON dr.id_obat = o.id_obat;

-- 10. Riwayat pembayaran lengkap dengan pasien dan kasir
SELECT pb.id_pembayaran, ps.nama_lengkap AS pasien, u.nama AS kasir, pb.total_tagihan, pb.metode_bayar, pb.status_bayar
FROM pembayaran pb
JOIN pemeriksaan p ON pb.id_pemeriksaan = p.id_pemeriksaan
JOIN pasien ps ON p.id_pasien = ps.id_pasien
JOIN users u ON pb.id_user = u.id_user;

-- 11. Dokter yang sudah menangani pemeriksaan (LEFT JOIN)
SELECT u.nama AS dokter, d.spesialisasi, p.id_pemeriksaan, p.status
FROM dokter d
JOIN users u ON d.id_user = u.id_user
LEFT JOIN pemeriksaan p ON d.id_dokter = p.id_dokter;

-- === C. FUNGSI AGREGASI (12-16) ===
-- 12. COUNT: Total pasien terdaftar
SELECT COUNT(*) AS total_pasien FROM pasien;

-- 13. SUM: Total pendapatan lunas
SELECT SUM(total_tagihan) AS total_pendapatan_lunas FROM pembayaran WHERE status_bayar = 'lunas';

-- 14. AVG: Rata-rata harga jual obat
SELECT ROUND(AVG(harga_jual), 2) AS rata_harga_obat FROM obat;

-- 15. MIN: Harga obat termurah
SELECT MIN(harga_jual) AS harga_termurah FROM obat;

-- 16. MAX: Tagihan pembayaran tertinggi
SELECT MAX(total_tagihan) AS tagihan_tertinggi FROM pembayaran;

-- === D. GROUP BY & HAVING (17-19) ===
-- 17. Total pendapatan per metode pembayaran yang di atas 150.000
SELECT metode_bayar, COUNT(*) AS jumlah_transaksi, SUM(total_tagihan) AS total
FROM pembayaran
WHERE status_bayar = 'lunas'
GROUP BY metode_bayar
HAVING SUM(total_tagihan) > 150000;

-- 18. Dokter dengan jumlah pemeriksaan lebih dari 1
SELECT u.nama AS nama_dokter, COUNT(p.id_pemeriksaan) AS total_periksa
FROM pemeriksaan p
JOIN dokter d ON p.id_dokter = d.id_dokter
JOIN users u ON d.id_user = u.id_user
GROUP BY d.id_dokter, u.nama
HAVING COUNT(p.id_pemeriksaan) > 1;

-- 19. Obat yang diresepkan lebih dari 1 kali
SELECT o.nama_obat, SUM(dr.qty) AS total_qty, COUNT(dr.id_resep) AS frekuensi
FROM detail_resep dr
JOIN obat o ON dr.id_obat = o.id_obat
GROUP BY o.id_obat, o.nama_obat
HAVING COUNT(dr.id_resep) > 1;

-- === E. SUBQUERY (20-22) ===
-- 20. Obat dengan harga di atas rata-rata harga seluruh obat
SELECT kode_obat, nama_obat, harga_jual
FROM obat
WHERE harga_jual > (SELECT AVG(harga_jual) FROM obat);

-- 21. Pasien yang sudah memiliki pembayaran lunas
SELECT no_rm, nama_lengkap
FROM pasien
WHERE id_pasien IN (
  SELECT p.id_pasien
  FROM pemeriksaan p
  JOIN pembayaran pb ON p.id_pemeriksaan = pb.id_pemeriksaan
  WHERE pb.status_bayar = 'lunas'
);

-- 22. Pemasok yang obatnya belum pernah diresepkan
SELECT id_pemasok, nama_pemasok
FROM pemasok
WHERE id_pemasok NOT IN (
  SELECT DISTINCT o.id_pemasok
  FROM obat o
  JOIN detail_resep dr ON o.id_obat = dr.id_obat
);

-- === F. VIEW & STORED PROCEDURE (23-26) ===
-- 23. VIEW rekap pemeriksaan
SELECT * FROM v_rekap_pemeriksaan LIMIT 10;

-- 24. VIEW stok obat & pemasok
SELECT * FROM v_stok_obat_pemasok LIMIT 10;

-- 25. STORED PROCEDURE hitung total resep id 1
CALL sp_hitung_total_resep(1);

-- 26. STORED PROCEDURE cek stok obat menipis (<= 60)
CALL sp_cek_stok_menipis(60);

-- === G. OPTIMASI INDEKS DENGAN EXPLAIN (2 Kasus) ===
CREATE INDEX idx_pemeriksaan_tanggal ON pemeriksaan(tanggal_periksa);
CREATE INDEX idx_pembayaran_status ON pembayaran(status_bayar);

EXPLAIN SELECT * FROM pemeriksaan WHERE tanggal_periksa >= '2026-12-10';
EXPLAIN SELECT * FROM pembayaran WHERE status_bayar = 'lunas';
