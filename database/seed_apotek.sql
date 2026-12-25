USE db_klinik_apotek;

-- 1. Data Uji: pemasok (20 record)
INSERT INTO `pemasok` (`id_pemasok`, `nama_pemasok`, `no_hp`, `alamat`) VALUES
(1, 'PT Kimia Farma Trading', '0651100001', 'Banda Aceh'),
(2, 'PT Kalbe Farma Aceh', '0651100002', 'Banda Aceh'),
(3, 'PT Sanbe Farma', '0651100003', 'Medan'),
(4, 'PT Dexa Medica', '0651100004', 'Banda Aceh'),
(5, 'PT Bio Farma Distribusi', '0651100005', 'Medan'),
(6, 'PT Tempo Scan Pacific', '0651100006', 'Aceh Besar'),
(7, 'PT Pharos Indonesia', '0651100007', 'Lhokseumawe'),
(8, 'PT Interbat Farma', '0651100008', 'Banda Aceh'),
(9, 'PT Hexpharm Jaya', '0651100009', 'Bireuen'),
(10, 'PT Bernofarm Aceh', '0651100010', 'Sigli'),
(11, 'CV Medika Utama', '0651100011', 'Banda Aceh'),
(12, 'CV Sejahtera Farma', '0651100012', 'Meureudu'),
(13, 'PT Indofarma Global', '0651100013', 'Medan'),
(14, 'PT Novell Pharmaceutical', '0651100014', 'Banda Aceh'),
(15, 'PT Soho Global Health', '0651100015', 'Aceh Besar'),
(16, 'PT Combiphar Distribusi', '0651100016', 'Medan'),
(17, 'PT Darya-Varia', '0651100017', 'Banda Aceh'),
(18, 'PT Erlimpex Aceh', '0651100018', 'Lhokseumawe'),
(19, 'PT Meprofarm Medika', '0651100019', 'Banda Aceh'),
(20, 'CV Serambi Alkes & Obat', '0651100020', 'Banda Aceh');

-- 2. Data Uji: obat (20 record)
INSERT INTO `obat` (`id_obat`, `id_pemasok`, `kode_obat`, `nama_obat`, `satuan`, `harga_jual`, `stok`) VALUES
(1, 1, 'OBT-001', 'Paracetamol 500mg', 'Strip', 5000.00, 120),
(2, 2, 'OBT-002', 'Amoxicillin 500mg', 'Strip', 12000.00, 80),
(3, 3, 'OBT-003', 'Ibuprofen 400mg', 'Strip', 8000.00, 100),
(4, 4, 'OBT-004', 'Antasida Doen', 'Strip', 6000.00, 90),
(5, 5, 'OBT-005', 'Omeprazole 20mg', 'Strip', 15000.00, 75),
(6, 6, 'OBT-006', 'Cetirizine 10mg', 'Strip', 9000.00, 110),
(7, 7, 'OBT-007', 'Salbutamol 2mg', 'Strip', 7000.00, 60),
(8, 8, 'OBT-008', 'Metformin 500mg', 'Strip', 10000.00, 85),
(9, 9, 'OBT-009', 'Amlodipine 5mg', 'Strip', 11000.00, 95),
(10, 10, 'OBT-010', 'Oralit 200ml', 'Sachet', 2500.00, 200),
(11, 11, 'OBT-011', 'OBH Combi Batuk', 'Botol', 18000.00, 50),
(12, 12, 'OBT-012', 'Vitamin C 500mg', 'Strip', 6500.00, 150),
(13, 13, 'OBT-013', 'Asam Mefenamat 500mg', 'Strip', 9500.00, 90),
(14, 14, 'OBT-014', 'Ketoconazole Krim', 'Tube', 14000.00, 45),
(15, 15, 'OBT-015', 'Hydrocortisone Salep', 'Tube', 13000.00, 40),
(16, 16, 'OBT-016', 'Tetes Mata Insto', 'Botol', 16000.00, 55),
(17, 17, 'OBT-017', 'Neurobion Forte', 'Strip', 22000.00, 70),
(18, 18, 'OBT-018', 'Loperamide 2mg', 'Strip', 8500.00, 65),
(19, 19, 'OBT-019', 'Simvastatin 10mg', 'Strip', 12500.00, 80),
(20, 20, 'OBT-020', 'Cefixime 100mg', 'Strip', 25000.00, 50);

-- 3. Data Uji: resep (15 record)
INSERT INTO `resep` (`id_resep`, `id_pemeriksaan`, `tanggal_resep`, `status_resep`) VALUES
(1, 1, '2026-12-01 09:20:00', 'selesai'),
(2, 2, '2026-12-02 10:20:00', 'selesai'),
(3, 3, '2026-12-03 08:50:00', 'selesai'),
(4, 4, '2026-12-04 11:20:00', 'selesai'),
(5, 5, '2026-12-05 13:20:00', 'selesai'),
(6, 6, '2026-12-06 09:50:00', 'selesai'),
(7, 7, '2026-12-07 14:20:00', 'selesai'),
(8, 8, '2026-12-08 11:05:00', 'selesai'),
(9, 9, '2026-12-09 15:20:00', 'selesai'),
(10, 10, '2026-12-10 09:35:00', 'selesai'),
(11, 11, '2026-12-11 14:40:00', 'selesai'),
(12, 12, '2026-12-12 13:50:00', 'selesai'),
(13, 13, '2026-12-13 09:00:00', 'selesai'),
(14, 14, '2026-12-14 10:30:00', 'disiapkan'),
(15, 15, '2026-12-15 16:20:00', 'menunggu');

-- 4. Data Uji: detail_resep (20 record - otomatis mengurangi stok lewat TRIGGER)
INSERT INTO `detail_resep` (`id_resep`, `id_obat`, `qty`, `aturan_pakai`, `subtotal`) VALUES
(1, 1, 2, '3x1 sesudah makan', 10000.00),
(1, 11, 1, '3x1 sendok takar', 18000.00),
(2, 9, 2, '1x1 pagi hari', 22000.00),
(3, 4, 2, '3x1 sebelum makan', 12000.00),
(3, 5, 1, '1x1 sebelum makan pagi', 15000.00),
(4, 1, 1, '3x1 bila demam', 5000.00),
(5, 10, 4, 'Larutkan tiap BAB', 10000.00),
(5, 18, 1, '2x1 bila diare', 8500.00),
(6, 8, 2, '2x1 sesudah makan', 20000.00),
(7, 7, 1, '3x1 bila sesak', 7000.00),
(8, 6, 1, '1x1 malam hari', 9000.00),
(8, 15, 1, 'Oles 2x sehari', 13000.00),
(9, 13, 2, '3x1 sesudah makan', 19000.00),
(10, 3, 2, '3x1 sesudah makan', 16000.00),
(11, 2, 1, '3x1 habiskan', 12000.00),
(12, 2, 1, '3x1 habiskan', 12000.00),
(13, 1, 2, '3x1 bila nyeri', 10000.00),
(13, 17, 1, '1x1 sesudah makan', 22000.00),
(14, 12, 2, '1x1 pagi hari', 13000.00),
(15, 19, 1, '1x1 malam hari', 12500.00);

-- 5. Data Uji: pembayaran (15 record)
INSERT INTO `pembayaran` (`id_pembayaran`, `id_pemeriksaan`, `id_user`, `tanggal_bayar`, `total_tagihan`, `metode_bayar`, `status_bayar`) VALUES
(1, 1, 20, '2026-12-01 09:35:00', 78000.00, 'tunai', 'lunas'),
(2, 2, 20, '2026-12-02 10:35:00', 72000.00, 'qris', 'lunas'),
(3, 3, 20, '2026-12-03 09:05:00', 77000.00, 'tunai', 'lunas'),
(4, 4, 20, '2026-12-04 11:35:00', 55000.00, 'tunai', 'lunas'),
(5, 5, 20, '2026-12-05 13:35:00', 68500.00, 'qris', 'lunas'),
(6, 6, 20, '2026-12-06 10:05:00', 70000.00, 'transfer', 'lunas'),
(7, 7, 20, '2026-12-07 14:35:00', 57000.00, 'tunai', 'lunas'),
(8, 8, 20, '2026-12-08 11:20:00', 72000.00, 'qris', 'lunas'),
(9, 9, 20, '2026-12-09 15:35:00', 69000.00, 'tunai', 'lunas'),
(10, 10, 20, '2026-12-10 09:50:00', 66000.00, 'transfer', 'lunas'),
(11, 11, 20, '2026-12-11 14:55:00', 62000.00, 'tunai', 'lunas'),
(12, 12, 20, '2026-12-12 14:05:00', 62000.00, 'qris', 'lunas'),
(13, 13, 20, '2026-12-13 09:15:00', 82000.00, 'tunai', 'lunas'),
(14, 14, 20, '2026-12-14 10:45:00', 63000.00, 'qris', 'belum_lunas'),
(15, 15, 20, '2026-12-15 16:35:00', 62500.00, 'transfer', 'belum_lunas');
