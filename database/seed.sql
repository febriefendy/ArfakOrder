-- =====================================================================
-- ARFAKORDER DEMO SEED DATA
-- Data realistis operasional UMKM Arfak Craft (Tas Anyaman Tali Jali)
-- Desa Klampar, Dusun Temor Leke, Kab. Pamekasan, Madura
-- Default password for all demo accounts: 'password123'
-- Hash: $2y$10$wTqgU9tC49jR7Jb8qYp3yOMa3K0s7XQ5P17yYx1/s8a2mIq42CKe. (or will be generated dynamically)
-- =====================================================================

USE `arfakorder_db`;

-- 1. Insert Categories
INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Tas Jali Klasik', 'Tas anyaman tali jali model tote/kotak klasik untuk kegiatan harian dan pengajian.'),
(2, 'Tas Jali Motif & Kancing', 'Tas anyaman kombinasi warna motif anyaman zigzag, belah ketupat, dan kancing mutiara/kayu.'),
(3, 'Tas Keranjang Belanja', 'Tas anyaman jali ukuran besar berkapasitas muatan tinggi dan tahan air untuk belanja pasar/supermarket.'),
(4, 'Tas Souvenir & Hampers', 'Tas anyaman jali ukuran kecil dan sedang untuk kemasan bingkisan pernikahan, tasyakuran, dan oleh-oleh khas Madura.');

-- 2. Insert Workers (Pengrajin Temor Leke - Klampar)
INSERT INTO `workers` (`id`, `code`, `name`, `phone`, `address`, `skill_specialty`, `status`) VALUES
(1, 'WRK-001', 'Ibu Halimah', '081234567801', 'Dusun Temor Leke RT 02/RW 01, Desa Klampar', 'Anyaman Motif Belah Ketupat & Handle Selang', 'aktif'),
(2, 'WRK-002', 'Ibu Marwiyah', '081234567802', 'Dusun Temor Leke RT 03/RW 01, Desa Klampar', 'Anyaman Motif Bunga Mawar & Finishing Rapi', 'aktif'),
(3, 'WRK-003', 'Mbak Nurul Aini', '081234567803', 'Dusun Temor Leke RT 01/RW 02, Desa Klampar', 'Anyaman Mini Souvenir & Pemasangan Kancing', 'aktif'),
(4, 'WRK-004', 'Ibu Siti Romlah', '081234567804', 'Dusun Klampar Barat RT 01/RW 01, Desa Klampar', 'Anyaman Keranjang Belanja Jumbo & Anyaman Rapat', 'aktif');

-- 3. Insert Users
-- Admin (arfakadmin / Arfak@2026!), Pemilik & Pengrajin (password123)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `worker_id`, `phone`, `is_active`) VALUES
(1, 'Administrator Arfak', 'arfakadmin', 'admin@arfakcraft.com', '$2y$10$JsfFQOQ5ubxbPXW7uzdr7eJhuFEDR34ZacrqSgVOrSDBVVppq/7pm', 'admin', NULL, '085231900111', 1),
(2, 'Hj. Syarifah (Owner)', 'pemilik', 'pemilik@arfakcraft.com', '$2y$10$y.3aOGjTJqko/cV1ljTaLuYyRgfnKZn/UBXje2kVS5FPOcEnZuh1K', 'pemilik', NULL, '085231900222', 1),
(3, 'Ibu Halimah (Pengrajin)', 'pengrajin', 'halimah@arfakcraft.com', '$2y$10$y.3aOGjTJqko/cV1ljTaLuYyRgfnKZn/UBXje2kVS5FPOcEnZuh1K', 'pengrajin', 1, '081234567801', 1);

-- 4. Insert Products (Tas Anyaman Tali Jali)
INSERT INTO `products` (`id`, `category_id`, `code`, `name`, `size`, `description`, `price`, `wage_rate`, `stock_capacity`, `image`) VALUES
(1, 1, 'PRD-JAL-001', 'Tas Jali Polos Klasik M', 'M (28 x 14 x 24 cm)', 'Tas jali anyam rapat warna pastel monokrom, handle selang bening lentur dan nyaman digenggam.', 45000.00, 12000.00, 50, 'tas_jali_klasik_m.jpg'),
(2, 1, 'PRD-JAL-002', 'Tas Jali Polos Klasik L', 'L (34 x 16 x 30 cm)', 'Tas jali ukuran besar berdaya tampung luas untuk sembako/dokumen, bahan tali jali grade A tebal.', 60000.00, 16000.00, 35, 'tas_jali_klasik_l.jpg'),
(3, 2, 'PRD-JAL-003', 'Tas Jali Motif Belah Ketupat', 'M (30 x 15 x 26 cm)', 'Kombinasi 2 warna tali jali dengan motif etnik Madura belah ketupat, dilengkapi kancing kayu.', 65000.00, 18000.00, 40, 'tas_jali_motif_ketupat.jpg'),
(4, 2, 'PRD-JAL-004', 'Tas Jali Anyam Mawar Cantik', 'S (24 x 12 x 20 cm)', 'Tas jali anyaman premium dengan hiasan pola anyam mawar timbul dan kancing magnet.', 75000.00, 22000.00, 25, 'tas_jali_anyam_mawar.jpg'),
(5, 3, 'PRD-JAL-005', 'Tas Keranjang Belanja Jumbo', 'XL (38 x 20 x 35 cm)', 'Keranjang belanja jali kapasitas muat hingga 15 kg, dasar anyaman ganda kuat dan tahan air.', 70000.00, 19000.00, 30, 'tas_keranjang_jumbo.jpg'),
(6, 4, 'PRD-JAL-006', 'Tas Jali Mini Souvenir & Hampers', 'Mini (18 x 10 x 16 cm)', 'Tas jali mini cantik cocok untuk souvenir pernikahan, packaging kue, dan bingkisan kantor.', 25000.00, 7000.00, 100, 'tas_jali_souvenir.jpg');

-- 5. Insert Customers (Pelanggan Grosir & Eceran)
INSERT INTO `customers` (`id`, `code`, `name`, `phone`, `email`, `address`, `rt_rw`, `subdistrict`, `city`, `notes`) VALUES
(1, 'CST-001', 'Toko Berkah Souvenir', '081333444555', 'berkahsouvenir@gmail.com', 'Jl. Jokotole No. 45', 'RT 003 / RW 002', 'Kel. Barurambat Kota, Kec. Kota Pamekasan', 'Kab. Pamekasan', 'Langganan grosir souvenir hajatan.'),
(2, 'CST-002', 'Ibu Ratna Dewi', '081299887766', 'ratnadewi99@yahoo.com', 'Perum Lawangan Daya Blok C-12', 'RT 004 / RW 001', 'Desa Lawangan Daya, Kec. Pademawu', 'Kab. Pamekasan', 'Pemesanan tas belanja untuk arisan ibu-ibu PKK.'),
(3, 'CST-003', 'Boutique Nusantara Craft', '082155667788', 'nusantaracraft@gmail.com', 'Jl. Trunojoyo No. 102', 'RT 001 / RW 003', 'Kel. Pajagalan, Kec. Kota Sumenep', 'Kab. Sumenep', 'Mitra outlet kerajinan lokal Madura.'),
(4, 'CST-004', 'Koperasi Wanita Mandiri', '087711223344', 'kopwanmandiri@gmail.com', 'Jl. Raya Camplong No. 18', 'RT 002 / RW 004', 'Desa Camplong, Kec. Camplong', 'Kab. Sampang', 'Pesanan seragam tas jali motif bunga.');

-- 6. Insert Orders
-- Order 1: Selesai & Lunas
INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `order_date`, `deadline_date`, `total_amount`, `paid_amount`, `payment_status`, `order_status`, `notes`, `created_by`, `created_at`) VALUES
(1, 'ORD-20261110-0001', 1, '2026-11-10', '2026-11-18', 1250000.00, 1250000.00, 'Lunas', 'Diserahkan', 'Pesanan souvenir mini pita warna hijau botol untuk tasyakuran.', 1, '2026-11-10 08:30:00'),
-- Order 2: Dalam Produksi & DP
(2, 'ORD-20261115-0002', 2, '2026-11-15', '2026-11-25', 1300000.00, 700000.00, 'DP', 'Dalam Produksi', 'Warna kombinasi hijau mint dan putih tulang.', 1, '2026-11-15 10:15:00'),
-- Order 3: Dikonfirmasi & DP
(3, 'ORD-20261118-0003', 3, '2026-11-18', '2026-11-28', 1950000.00, 1000000.00, 'DP', 'Dikonfirmasi', 'Motif belah ketupat warna coklat khaki dan cream.', 1, '2026-11-18 13:45:00'),
-- Order 4: Menunggu (Baru Masuk)
(4, 'ORD-20261122-0004', 4, '2026-11-22', '2026-12-02', 1500000.00, 0.00, 'Belum Bayar', 'Menunggu', 'Pesanan seragam anyam mawar untuk rombongan.', 1, '2026-11-22 09:00:00');

-- 7. Insert Order Items
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `custom_notes`) VALUES
(1, 1, 6, 50, 25000.00, 1250000.00, 'Warna hijau botol + kancing mutiara'),
(2, 2, 3, 20, 65000.00, 1300000.00, 'Kombinasi hijau mint & putih'),
(3, 3, 3, 30, 65000.00, 1950000.00, 'Motif belah ketupat khaki cream'),
(4, 4, 4, 20, 75000.00, 1500000.00, 'Anyam mawar warna merah marun & emas');

-- 8. Insert Production Jobs
INSERT INTO `production_jobs` (`id`, `order_id`, `order_item_id`, `worker_id`, `quantity_target`, `quantity_completed`, `start_date`, `target_date`, `completion_date`, `production_status`, `wage_per_unit`, `total_wage`, `wage_payment_status`, `notes`, `created_at`) VALUES
-- Job untuk Order 1: Selesai dikerjakan Mbak Nurul Aini, Upah sudah dibayar
(1, 1, 1, 3, 50, 50, '2026-11-11', '2026-11-17', '2026-11-17', 'Selesai', 7000.00, 350000.00, 'Sudah Dibayar', 'Pengerjaan 50 pcs mini souvenir selesai tepat waktu dan rapi.', '2026-11-10 09:00:00'),
-- Job untuk Order 2: Sedang dikerjakan Ibu Halimah (Dalam Produksi)
(2, 2, 2, 1, 20, 14, '2026-11-16', '2026-11-24', NULL, 'Dalam Produksi', 18000.00, 360000.00, 'Belum Dibayar', 'Sudah selesai anyaman 14 pcs, tinggal sisa 6 pcs dan handle.', '2026-11-15 11:00:00'),
-- Job untuk Order 3: Dikonfirmasi, ditugaskan ke Ibu Marwiyah
(3, 3, 3, 2, 30, 0, '2026-11-19', '2026-11-27', NULL, 'Dikonfirmasi', 18000.00, 540000.00, 'Belum Dibayar', 'Bahan tali jali warna khaki sudah disiapkan di workshop Klampar.', '2026-11-18 14:00:00'),
-- Job untuk Order 4: Menunggu jadwal pengrajin
(4, 4, 4, 2, 20, 0, NULL, '2026-12-01', NULL, 'Menunggu', 22000.00, 440000.00, 'Belum Dibayar', 'Menunggu konfirmasi pembayaran DP dari pelanggan.', '2026-11-22 09:30:00');

-- 9. Insert Production Logs
INSERT INTO `production_logs` (`id`, `production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`, `created_at`) VALUES
(1, 1, 1, NULL, 'Menunggu', 1, 'Pekerjaan dibuat dari pesanan ORD-20261110-0001', '2026-11-10 09:00:00'),
(2, 1, 1, 'Menunggu', 'Dalam Produksi', 1, 'Pekerjaan dialokasikan ke Mbak Nurul Aini', '2026-11-11 08:00:00'),
(3, 1, 1, 'Dalam Produksi', 'Selesai', 3, '50 pcs selesai dikerjakan dan lolos quality control', '2026-11-17 16:30:00'),
(4, 2, 2, NULL, 'Menunggu', 1, 'Pekerjaan dibuat dari pesanan ORD-20261115-0002', '2026-11-15 11:00:00'),
(5, 2, 2, 'Menunggu', 'Dalam Produksi', 1, 'Ditugaskan ke Ibu Halimah, target penyelesaian 24 Nov', '2026-11-16 08:30:00'),
(6, 2, 2, 'Dalam Produksi', 'Dalam Produksi', 3, 'Update progres: 14 pcs dari 20 pcs telah dianyam', '2026-11-20 15:00:00'),
(7, 3, 3, NULL, 'Menunggu', 1, 'Pekerjaan dibuat dari pesanan ORD-20261118-0003', '2026-11-18 14:00:00'),
(8, 3, 3, 'Menunggu', 'Dikonfirmasi', 1, 'Pesanan dikonfirmasi oleh Admin, siap diproduksi', '2026-11-19 09:00:00'),
(9, 4, 4, NULL, 'Menunggu', 1, 'Pekerjaan pesanan baru dibuat', '2026-11-22 09:30:00');
