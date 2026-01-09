-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jan 2026 pada 00.55
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `koteka`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `keterangan`
--

CREATE TABLE `keterangan` (
  `keterangan_id` int(11) NOT NULL,
  `keterangan_kategori_id` int(11) NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keterangan`
--

INSERT INTO `keterangan` (`keterangan_id`, `keterangan_kategori_id`, `keterangan`) VALUES
(1, 1, 'Pasar'),
(2, 1, 'Kios'),
(3, 1, 'Swalayan'),
(4, 2, 'Pagi Hari'),
(5, 2, 'Siang Hari'),
(6, 2, 'Menjelang Hari Raya'),
(7, 2, 'Hari Libur');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keterangan_kategori`
--

CREATE TABLE `keterangan_kategori` (
  `keterangan_kategori_id` int(11) NOT NULL,
  `keterangan_kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keterangan_kategori`
--

INSERT INTO `keterangan_kategori` (`keterangan_kategori_id`, `keterangan_kategori`) VALUES
(1, 'Keterangan Tempat'),
(2, 'Keteranga Waktu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `narasi_soal`
--

CREATE TABLE `narasi_soal` (
  `narasi_soal_kode` varchar(15) NOT NULL,
  `objek_kategori_id` int(11) NOT NULL,
  `subjek_kategori_id` int(11) NOT NULL,
  `keterangan_kategori_id` int(11) NOT NULL,
  `narasi_soal` text NOT NULL,
  `waktu_input` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `narasi_soal`
--

INSERT INTO `narasi_soal` (`narasi_soal_kode`, `objek_kategori_id`, `subjek_kategori_id`, `keterangan_kategori_id`, `narasi_soal`, `waktu_input`) VALUES
('S251226001', 3, 1, 1, 'Di KET SUBJEK_1 membeli A OBJEK_1 dan B OBJEK_2 seharga X , kemudian ia membeli lagi C  OBJEK_1 dan D OBJEK_2 seharga Y , berapa harga yang harus dibayar untuk pembelian E  OBJEK_1 dan F OBJEK_2 ?', '2025-12-27 12:26:42'),
('S251226002', 4, 1, 1, 'SUBJEK_1 membeli A OBJEK_1 dan B OBJEK_2 seharga X . SUBJEK_2 membeli C OBJEK_1 dan D OBJEK_2 seharga Y . Berapakah selisih harga antara kedua tiket tersebut ?', '2025-12-27 12:32:58'),
('S251226003', 5, 1, 1, 'Selisih suhu OBJEK_2 dan OBJEK_1 adalah X derajat Celcius. Jika jumlah kedua suhu nya adalah Y derajat Celcius. Berapa derajatkah suhu OBJEK_1 ?', '2025-12-27 13:41:10'),
('S251226004', 3, 1, 2, 'Selisih umur antara SUBJEK_1 dan SUBJEK_2 adalah X tahun. Jumlah umur mereka saat ini adalah Y tahun. Tentukan umur  SUBJEK_1 C tahun lagi.', '2025-12-27 11:34:47'),
('S251226005', 5, 1, 1, 'SUBJEK_1 menabung di celengan sebesar X , dan rutin menabung tiap bulannya sebesar Y , pada suatu kali SUBJEK_1 membuka celengan tabungannya dan mendapati jumlah tabungannya sebesar Z , sudah berapa bulan SUBJEK_1 menabung ?', '2025-12-27 13:04:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `objek`
--

CREATE TABLE `objek` (
  `objek_id` int(11) NOT NULL,
  `objek_kategori_id` int(11) NOT NULL,
  `min` int(4) NOT NULL,
  `max` int(4) NOT NULL,
  `objek` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `objek`
--

INSERT INTO `objek` (`objek_id`, `objek_kategori_id`, `min`, `max`, `objek`) VALUES
(1, 1, 5, 20, 'Buah Pena'),
(2, 1, 5, 20, 'Buah Pensil'),
(3, 1, 5, 20, 'Buah Buku'),
(4, 1, 3, 5, 'Buah Penghapus'),
(5, 1, 3, 5, 'Buah Penggaris'),
(6, 1, 5, 20, 'Buah Spidol'),
(7, 1, 10, 40, 'Buah Buku Gambar'),
(8, 1, 10, 40, 'Buah Hekter'),
(9, 1, 2, 5, 'Buah Cutter'),
(10, 1, 15, 50, 'Buah Buku Tulis'),
(11, 2, 10, 20, 'Kg Gula Halus'),
(12, 2, 15, 50, 'Selai'),
(13, 2, 10, 25, 'Kg Tepung'),
(14, 2, 15, 25, 'Kg Gula'),
(15, 2, 10, 20, 'Kg Menterga'),
(16, 2, 20, 50, 'Kg Coklat'),
(17, 3, 90, 150, 'Kg Daging Sapi'),
(18, 3, 20, 40, 'Kg Daging Ayam'),
(19, 3, 2, 3, 'Butir Telur'),
(20, 3, 15, 30, 'Liter Minyak Goreng'),
(21, 3, 7, 20, 'Botol Saos'),
(22, 3, 7, 20, 'Botol Kecap'),
(23, 3, 10, 20, 'Kg Beras'),
(24, 3, 30, 60, 'Kg Bawang Merah'),
(25, 3, 30, 60, 'Kg Bawang Putih'),
(26, 3, 30, 70, 'Kg Lombok'),
(27, 3, 10, 30, 'Kg Tomat'),
(28, 3, 4, 8, 'Bungkus Garam'),
(29, 3, 15, 35, 'Kg Wortel'),
(30, 3, 15, 30, 'Kg Kentang'),
(31, 3, 10, 25, 'Kg Sawi'),
(32, 4, 20, 40, 'Tiket Anak'),
(33, 4, 50, 100, 'Tiket Dewasa'),
(34, 5, 20, 150, 'Besi'),
(35, 5, 20, 150, 'Seng'),
(36, 5, 20, 150, 'Alumunium'),
(37, 5, 50, 200, 'Baja'),
(38, 5, 30, 70, 'Perak'),
(39, 5, 10, 100, 'Emas'),
(40, 5, 10, 100, 'Tembaga'),
(41, 5, 0, 200, 'Titanium'),
(42, 5, 10, 150, 'Platina'),
(43, 5, 10, 200, 'Merkuri'),
(44, 5, 0, 200, 'Nikel'),
(45, 5, 0, 100, 'Timbal'),
(46, 4, 50, 120, 'Tiket Ekonomi'),
(47, 4, 100, 200, 'Tiket Premium');

-- --------------------------------------------------------

--
-- Struktur dari tabel `objek_kategori`
--

CREATE TABLE `objek_kategori` (
  `objek_kategori_id` int(11) NOT NULL,
  `objek_kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `objek_kategori`
--

INSERT INTO `objek_kategori` (`objek_kategori_id`, `objek_kategori`) VALUES
(1, 'Barang ATK'),
(2, 'Bahan Kue'),
(3, 'Bahan Belanja'),
(4, 'Tiket'),
(5, 'Logam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `subjek`
--

CREATE TABLE `subjek` (
  `subjek_id` int(11) NOT NULL,
  `subjek_kategori_id` int(11) NOT NULL,
  `subjek` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `subjek`
--

INSERT INTO `subjek` (`subjek_id`, `subjek_kategori_id`, `subjek`) VALUES
(1, 1, 'Ari'),
(2, 1, 'Ayu'),
(3, 1, 'Andin'),
(4, 1, 'Arjuna'),
(5, 1, 'Arshi'),
(6, 1, 'Beni'),
(7, 1, 'Bryan'),
(8, 1, 'Cecil'),
(9, 1, 'Cia'),
(10, 1, 'Cintia'),
(11, 1, 'Doni'),
(12, 1, 'David'),
(13, 1, 'Daniel'),
(14, 1, 'Dion'),
(15, 1, 'Diana'),
(16, 1, 'Farrah'),
(17, 1, 'Fauziah'),
(18, 1, 'Galih'),
(19, 1, 'Gita'),
(20, 1, 'Hari'),
(21, 1, 'Hendrik'),
(22, 1, 'Ikhsan'),
(23, 1, 'Irma'),
(24, 1, 'Juwita'),
(25, 1, 'Jelita'),
(26, 1, 'John'),
(27, 2, 'Sapi'),
(28, 2, 'Ayam'),
(29, 2, 'Kucing'),
(30, 2, 'Ikan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `subjek_kategori`
--

CREATE TABLE `subjek_kategori` (
  `subjek_kategori_id` int(11) NOT NULL,
  `subjek_kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `subjek_kategori`
--

INSERT INTO `subjek_kategori` (`subjek_kategori_id`, `subjek_kategori`) VALUES
(1, 'Nama Orang'),
(2, 'Nama Hewan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `user_id` varchar(20) NOT NULL,
  `user_nama` varchar(50) NOT NULL,
  `user_email` varchar(50) NOT NULL,
  `user_hp` varchar(20) NOT NULL,
  `user_kategori` int(1) NOT NULL,
  `user_tempat_lahir` varchar(30) NOT NULL,
  `user_tanggal_lahir` date NOT NULL,
  `user_password` varchar(16) NOT NULL,
  `user_blok` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`user_id`, `user_nama`, `user_email`, `user_hp`, `user_kategori`, `user_tempat_lahir`, `user_tanggal_lahir`, `user_password`, `user_blok`) VALUES
('U2512268506REG', 'Evie', 'evie.sima2@gmail.com', '081248540700', 1, 'Balikpapan', '1985-06-03', '1234', 0),
('U2512268701YRL', 'David Pieter', 'davidpiter.luhukay@gmail.com', '081281836628', 1, 'Surabaya', '1987-01-03', '12345678', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_soal_simpan`
--

CREATE TABLE `user_soal_simpan` (
  `id_simpan_soal` int(11) NOT NULL,
  `narasi_soal_kode` varchar(15) NOT NULL,
  `soal` text NOT NULL,
  `ulasan` text NOT NULL,
  `jawaban` int(8) NOT NULL,
  `user_id` varchar(15) NOT NULL,
  `waktu_simpan` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user_soal_simpan`
--

INSERT INTO `user_soal_simpan` (`id_simpan_soal`, `narasi_soal_kode`, `soal`, `ulasan`, `jawaban`, `user_id`, `waktu_simpan`) VALUES
(2, 'S251226002', 'Bryan membeli 5 Tiket Premium dan 5 Tiket Ekonomi seharga Rp 1.260.000 . Dion membeli 6 Tiket Premium dan 4 Tiket Ekonomi seharga Rp 1.340.000 . Berapakah selisih harga antara kedua tiket tersebut ?', 'Persamaan 1 : <br>5x + 5y = Rp 1.260.000<br>Persamaan 2 : <br>6x + 4y = Rp 1.340.000<br><br>Dari kedua persamaan tersebut, dapat kamu eliminasi nilai x atau y sehingga didapat <br>x = 166.000 , y = 86.000<br>Maka selisih harga antara kedua tiket adalah : <br>|x - y| = 80.000<br><br>', 80000, 'U2512268701YRL', '2025-12-28 11:37:58'),
(3, 'S251226001', 'Di Swalayan Gita membeli 5 Kg Beras dan 3 Kg Wortel seharga Rp 144.000 , kemudian ia membeli lagi 4  Kg Beras dan 6 Kg Wortel seharga Rp 180.000 , berapa harga yang harus dibayar untuk pembelian 4  Kg Beras dan 7 Kg Wortel ?', 'Persamaan 1 : <br>5x + 3y = Rp 144.000<br>Persamaan 2 : <br>4x + 6y = Rp 180.000<br><br>Dari kedua persamaan tersebut, dapat kamu eliminasi nilai x atau y sehingga didapat <br>x = 18.000 , y = 18.000<br>Maka harga untuk 4 Kg Beras dan 7 Kg Wortel adalah : <br>4x + 7y = 198.000<br><br>', 198000, 'U2512268701YRL', '2025-12-28 11:38:25'),
(6, 'S251226002', 'Gita membeli 4 Tiket Ekonomi dan 3 Tiket Premium seharga Rp 942.000 . Farrah membeli 7 Tiket Ekonomi dan 3 Tiket Premium seharga Rp 1.212.000 . Berapakah selisih harga antara kedua tiket tersebut ?', 'Persamaan 1 : <br>4x + 3y = Rp 942.000<br>Persamaan 2 : <br>7x + 3y = Rp 1.212.000<br><br>Dari kedua persamaan tersebut, dapat kamu eliminasi nilai x atau y sehingga didapat <br>x = 90.000 , y = 194.000<br>Maka selisih harga antara kedua tiket adalah : <br>|x - y| = 104.000<br><br>', 104000, 'U2512268701YRL', '2026-01-02 11:22:08'),
(7, 'S251226002', 'Diana membeli 3 Tiket Ekonomi dan 2 Tiket Anak seharga Rp 278.000 . Ayu membeli 3 Tiket Ekonomi dan 7 Tiket Anak seharga Rp 463.000 . Berapakah selisih harga antara kedua tiket tersebut ?', 'Persamaan 1 : <br>3x + 2y = Rp 278.000<br>Persamaan 2 : <br>3x + 7y = Rp 463.000<br><br>Dari kedua persamaan tersebut, dapat kamu eliminasi nilai x atau y sehingga didapat <br>x = 68.000 , y = 37.000<br>Maka selisih harga antara kedua tiket adalah : <br>|x - y| = 31.000<br><br>', 31000, 'U2512268701YRL', '2026-01-02 12:06:21'),
(8, 'S251226002', 'Ikhsan membeli 5 Tiket Ekonomi dan 1 Tiket Premium seharga Rp 467.000 . Hendrik membeli 6 Tiket Ekonomi dan 5 Tiket Premium seharga Rp 1.119.000 . Berapakah selisih harga antara kedua tiket tersebut ?', 'Persamaan 1 : <br>5x + 1y = Rp 467.000<br>Persamaan 2 : <br>6x + 5y = Rp 1.119.000<br><br>Dari kedua persamaan tersebut, dapat kamu eliminasi nilai x atau y sehingga didapat <br>x = 64.000 , y = 147.000<br>Maka selisih harga antara kedua tiket adalah : <br>|x - y| = 83.000<br><br>', 83000, 'U2512268701YRL', '2026-01-08 02:40:33'),
(9, 'S251226005', 'Gita menabung di celengan sebesar  400.000 , dan rutin menabung tiap bulannya sebesar  24.000 , pada suatu kali Gita membuka celengan tabungannya dan mendapati jumlah tabungannya sebesar  976.000 , sudah berapa bulan Gita menabung ?', 'Kita dapat menggunakan formula barisan aritmatika untuk contoh kasuh ini dengan suku pertama u1 adalah   400.000 <br>Sedangkan selisih (b) adalah penambahan tabungan dari Gita yaitu sebesar  24.000<br><br>suku ke n = un = u1 + (n - 1) x b = 976000<br>976000 = 400000 + (n - 1) x 24000<br>Dengan memasukkan nilai dari un , u1 dan beda kita bisa mendapatkan nilai n <br>n = 25<br>Karena suku pertama tidak dihitung (bukan bagia dari jumlah bulan) maka lama menabung adalah : <br>n - 1 = 24<br><br>', 24, 'U2512268701YRL', '2026-01-08 02:41:17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `keterangan`
--
ALTER TABLE `keterangan`
  ADD PRIMARY KEY (`keterangan_id`),
  ADD KEY `keterangan_kategori_id` (`keterangan_kategori_id`);

--
-- Indeks untuk tabel `keterangan_kategori`
--
ALTER TABLE `keterangan_kategori`
  ADD PRIMARY KEY (`keterangan_kategori_id`);

--
-- Indeks untuk tabel `narasi_soal`
--
ALTER TABLE `narasi_soal`
  ADD PRIMARY KEY (`narasi_soal_kode`),
  ADD KEY `objek_kategori_id` (`objek_kategori_id`),
  ADD KEY `subjek_kategori_id` (`subjek_kategori_id`),
  ADD KEY `keterangan_kategori_id` (`keterangan_kategori_id`);

--
-- Indeks untuk tabel `objek`
--
ALTER TABLE `objek`
  ADD PRIMARY KEY (`objek_id`),
  ADD KEY `objek_kategori_id` (`objek_kategori_id`);

--
-- Indeks untuk tabel `objek_kategori`
--
ALTER TABLE `objek_kategori`
  ADD PRIMARY KEY (`objek_kategori_id`);

--
-- Indeks untuk tabel `subjek`
--
ALTER TABLE `subjek`
  ADD PRIMARY KEY (`subjek_id`),
  ADD KEY `subjek_kategori_id` (`subjek_kategori_id`);

--
-- Indeks untuk tabel `subjek_kategori`
--
ALTER TABLE `subjek_kategori`
  ADD PRIMARY KEY (`subjek_kategori_id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indeks untuk tabel `user_soal_simpan`
--
ALTER TABLE `user_soal_simpan`
  ADD PRIMARY KEY (`id_simpan_soal`),
  ADD KEY `narasi_soal_kode` (`narasi_soal_kode`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `keterangan`
--
ALTER TABLE `keterangan`
  MODIFY `keterangan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `keterangan_kategori`
--
ALTER TABLE `keterangan_kategori`
  MODIFY `keterangan_kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `objek`
--
ALTER TABLE `objek`
  MODIFY `objek_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `objek_kategori`
--
ALTER TABLE `objek_kategori`
  MODIFY `objek_kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `subjek`
--
ALTER TABLE `subjek`
  MODIFY `subjek_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `subjek_kategori`
--
ALTER TABLE `subjek_kategori`
  MODIFY `subjek_kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `user_soal_simpan`
--
ALTER TABLE `user_soal_simpan`
  MODIFY `id_simpan_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `keterangan`
--
ALTER TABLE `keterangan`
  ADD CONSTRAINT `relasi_keterangan` FOREIGN KEY (`keterangan_kategori_id`) REFERENCES `keterangan_kategori` (`keterangan_kategori_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `narasi_soal`
--
ALTER TABLE `narasi_soal`
  ADD CONSTRAINT `relasi_narasi_soal_keterangan` FOREIGN KEY (`keterangan_kategori_id`) REFERENCES `keterangan_kategori` (`keterangan_kategori_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `relasi_narasi_soal_objek` FOREIGN KEY (`objek_kategori_id`) REFERENCES `objek_kategori` (`objek_kategori_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `relasi_narasi_soal_subjek` FOREIGN KEY (`subjek_kategori_id`) REFERENCES `subjek_kategori` (`subjek_kategori_id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `objek`
--
ALTER TABLE `objek`
  ADD CONSTRAINT `relasi_objek` FOREIGN KEY (`objek_kategori_id`) REFERENCES `objek_kategori` (`objek_kategori_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `subjek`
--
ALTER TABLE `subjek`
  ADD CONSTRAINT `relasi_subjek` FOREIGN KEY (`subjek_kategori_id`) REFERENCES `subjek_kategori` (`subjek_kategori_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_soal_simpan`
--
ALTER TABLE `user_soal_simpan`
  ADD CONSTRAINT `relasi_simpan_narasi_soal` FOREIGN KEY (`narasi_soal_kode`) REFERENCES `narasi_soal` (`narasi_soal_kode`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `relasi_simpan_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
