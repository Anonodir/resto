-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Feb 2026 pada 12.33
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
-- Database: `db_resto`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_tranksaksi`
--

CREATE TABLE `detail_tranksaksi` (
  `id_detailtranksaksi` int(11) NOT NULL,
  `id_tranksaksi` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `metode_byr` varchar(255) NOT NULL,
  `catatan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `jml_total` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_tranksaksi`
--

INSERT INTO `detail_tranksaksi` (`id_detailtranksaksi`, `id_tranksaksi`, `id_menu`, `qty`, `metode_byr`, `catatan`, `status`, `jml_total`) VALUES
(1, 1, 1, '2', 'Cash', '', 'Pending', 'Rp. 70.000'),
(2, 1, 2, '2', 'Cash', '', 'Pending', 'Rp. 20.000'),
(3, 1, 3, '2', 'Cash', '', 'Pending', 'Rp. 50.000'),
(4, 2, 1, '1', 'Cash', '', 'Pending', 'Rp. 35.000'),
(5, 2, 2, '1', 'Cash', '', 'Pending', 'Rp. 10.000'),
(6, 3, 6, '1', 'QRIS', 'Extra Crispy', 'Pending', 'Rp. 85.000'),
(7, 3, 12, '1', 'QRIS', 'Extra Creamy', 'Pending', 'Rp. 24.000'),
(8, 3, 15, '1', 'QRIS', 'yang dingin', 'Pending', 'Rp. 12.000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id_karyawan` int(11) NOT NULL,
  `nama_karyawan` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `dll` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id_karyawan`, `nama_karyawan`, `no_hp`, `alamat`, `dll`, `jabatan`) VALUES
(1, 'John Doe', '123456789', 'Jl.Random rt 00 no 00', 'Happy', 'Kasir');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Makanan'),
(2, 'Minuman'),
(3, 'Snack'),
(4, 'Other');

-- --------------------------------------------------------

--
-- Struktur dari tabel `meja`
--

CREATE TABLE `meja` (
  `id_meja` int(11) NOT NULL,
  `no.meja` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `kapasitas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `meja`
--

INSERT INTO `meja` (`id_meja`, `no.meja`, `status`, `kapasitas`) VALUES
(1, 1, 'Kosong', 2),
(2, 2, 'Kosong', 4),
(3, 3, 'Kosong', 4),
(4, 4, 'Kosong', 2),
(5, 5, 'Kosong', 6),
(6, 6, 'Kosong', 4),
(7, 7, 'Kosong', 2),
(8, 8, 'Kosong', 8),
(9, 9, 'Kosong', 4),
(10, 10, 'Kosong', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `nama_menu` varchar(255) NOT NULL,
  `harga` varchar(255) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `stok` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id_menu`, `nama_menu`, `harga`, `id_kategori`, `status`, `stok`, `foto`, `deskripsi`) VALUES
(1, 'Cajun Fried Chicken', 'Rp. 35000', 1, 'Ada', 10, 'https://www.restlesschipotle.com/wp-content/uploads/2023/01/cajun-fried-chicken-feat.jpg', 'Ayam goreng Cajun terkenal dengan rasa pedas yang intens dan kaya rempah seperti paprika, lada hitam, bawang putih, serta oregano. '),
(2, 'Iced Sweet Tea', 'Rp. 10000', 2, 'Ada', 10, 'https://www.allrecipes.com/thmb/Bcb8mHLzzIiRt5WgOGRqfjpFFTU=/0x512/filters:no_upscale():max_bytes(150000):strip_icc()/109190-smooth-sweet-tea-DDMFS-4x3-9e849a386d414cb2b852099f02b6782d.jpg', 'Iced sweet tea (es teh manis) adalah minuman dingin menyegarkan yang terbuat dari seduhan daun teh (biasanya teh hitam) yang dicampur gula dan disajikan dengan es batu'),
(3, 'Mac & Cheese', 'Rp. 25000', 3, 'Ada', 9, 'https://imagesvc.meredithcorp.io/v3/mm/image?url=https%3A%2F%2Fstatic.onecms.io%2Fwp-content%2Fuploads%2Fsites%2F43%2F2022%2F03%2F19%2F238691-Simple-Macaroni-And-Cheese-mfs_006.jpg&w=160&q=60&c=sc&poi=auto&orient=true&h=90', 'Mac and cheese (makaroni dan keju) adalah hidangan populer asal Amerika Serikat dan Inggris berupa pasta makaroni yang dibalut saus keju kental, gurih, dan creamy. Hidangan ini tergolong comfort food yang praktis, sering disajikan dipanggang (baked) atau '),
(6, 'Chicken Fried Steak', 'Rp. 85000', 1, 'Ada', 6, 'https://www.momontimeout.com/wp-content/uploads/2019/06/chicken-fried-steak-recipe-with-gravy-on-plate-square.jpeg', 'hidangan klasik khas Selatan Amerika Serikat yang terdiri dari steak daging sapi empuk  yang dilapisi tepung berbumbu dan digoreng hingga renyah, mirip dengan ayam goreng tepung , lalu disiram dengan kuah krim putih '),
(7, 'Filet Mignon', 'Rp. 135000', 1, 'Ada', 11, 'https://cdn.apartmenttherapy.info/image/upload/f_jpg,q_auto:eco,c_fill,g_auto,w_1500,ar_4:3/k%2FPhoto%2FRecipes%2F2023-12-filet-mignon%2Ffilet-mignon-514', 'potongan daging sapi tenderloin (has dalam) bagian ujung yang paling empuk, berukuran kecil seperti medali, dan memiliki tekstur sangat lembut seperti mentega'),
(8, 'Sirloin Steak', 'Rp. 165000', 1, 'Ada', 8, 'https://cdn.shopify.com/s/files/1/0573/8476/3576/files/1._Sirloin_Steak_Saus_Lada_Hitam_Pan-Searing.webp?v=1760681079', 'Potongan daging sapi premium yang berasal dari area belakang atau pinggang, tepat di antara rusuk terakhir dan pinggul'),
(9, 'T Bone Steak', 'Rp. 200000', 1, 'Ada', 9, 'https://thegourmetbonvivant.com/wp-content/uploads/2022/04/t-bone-steak-grill-1200x1200-1-500x500.jpg', ' potongan daging sapi premium dari bagian punggung (short loin) yang khas dengan tulang berbentuk \"T\", memisahkan daging tenderloin (has dalam) yang lembut dan striploin (has luar) yang gurih'),
(10, 'Tomahawk Steak', 'Rp. 250000', 1, 'Ada', 9, 'https://www.smokeandsear.world/wp-content/uploads/2024/07/Reverse-Seared-Tomahawk-Steak-Photo-19.jpg', 'potongan premium ribeye sapi yang menyisakan tulang rusuk panjang (min. 5 inci), menciptakan tampilan seperti kapak/tomahawk'),
(11, 'Nasi', 'Rp. 15000', 4, 'Ada', 20, 'https://www.thespruceeats.com/thmb/kUoSjpktuKuTQpxkm-OFgOxl8s4=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/how-to-make-basic-white-rice-2355883-10-5b0da96eba6177003622896e.jpg', 'Nasi'),
(12, 'Mashed Potato', 'Rp. 24000', 4, 'Ada', 11, 'https://d1vbn70lmn1nqe.cloudfront.net/prod/wp-content/uploads/2023/07/17061539/X-Resep-Mashed-Potato-Rendah-Kalori-dan-Cocok-untuk-Diet-.jpg', 'terbuat dari kentang rebus atau kukus yang dihaluskan, lalu dicampur dengan bahan seperti mentega, susu, garam, dan merica untuk menciptakan tekstur lembut, gurih, dan creamy. '),
(13, 'Coke Zero', 'Rp. 23000', 2, 'Ada', 6, 'https://kentstreetcellars.com.au/cdn/shop/files/zero-sugar-cans_4f0d125e-5bf1-4b57-b376-f23814d758e3_1000x1000.png?v=1687839908', 'Coke Zero 250ml\n'),
(14, 'Lava Cake', 'Rp. 32000', 3, 'Habis', 0, 'https://images.getrecipekit.com/20250325120225-how-20to-20make-20chocolate-20molten-20lava-20cake-20in-20the-20microwave.png?width=650&quality=90&', 'hidangan penutup (dessert) populer yang terdiri dari kue cokelat kecil dengan bagian dalam yang cair dan meleleh. Saat dipotong, bagian tengah kue akan mengalir keluar seperti lava gunung berapi. '),
(15, 'Le Minerale 500ml', 'Rp. 12000', 2, 'Ada', 23, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRwEfk0Q15PRErqj_I9DmrZ3yaQVgRhio6PSg&s', 'Le Minerale');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tranksaksi`
--

CREATE TABLE `tranksaksi` (
  `id_tranksaksi` int(11) NOT NULL,
  `nama_kostumer` varchar(255) NOT NULL,
  `total_bayar` varchar(255) NOT NULL,
  `tanggal_tranksaksi` date NOT NULL,
  `status` varchar(50) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_meja` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tranksaksi`
--

INSERT INTO `tranksaksi` (`id_tranksaksi`, `nama_kostumer`, `total_bayar`, `tanggal_tranksaksi`, `status`, `id_user`, `id_meja`) VALUES
(1, 'Mr.House & Benny', 'Rp. 140.000', '2026-02-19', 'Selesai', 1, 1),
(2, 'Courier Six', 'Rp. 45.000', '2026-02-19', 'Selesai', 1, 4),
(3, 'Picky Eater', 'Rp. 121.000', '2026-02-19', 'Selesai', 1, 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `update_stokharian`
--

CREATE TABLE `update_stokharian` (
  `id_update` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `jml_porsi` varchar(255) NOT NULL,
  `tgl_update` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `update_stokharian`
--

INSERT INTO `update_stokharian` (`id_update`, `id_menu`, `jml_porsi`, `tgl_update`) VALUES
(0, 3, '3', '2026-02-02'),
(0, 2, '0', '2026-02-04'),
(0, 2, '5', '2026-02-04'),
(0, 1, '8', '2026-02-04'),
(0, 6, '7', '2026-02-15'),
(0, 2, '8', '2026-02-15'),
(0, 7, '11', '2026-02-15'),
(0, 8, '8', '2026-02-15'),
(0, 9, '9', '2026-02-15'),
(0, 10, '9', '2026-02-15'),
(0, 11, '20', '2026-02-15'),
(0, 12, '12', '2026-02-15'),
(0, 13, '6', '2026-02-15'),
(0, 14, '6', '2026-02-15'),
(0, 15, '24', '2026-02-15'),
(0, 14, '0', '2026-02-18'),
(0, 3, '9', '2026-02-19'),
(0, 2, '10', '2026-02-19'),
(0, 1, '10', '2026-02-19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `username` varchar(255) NOT NULL,
  `id_user` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `id_karyawan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`username`, `id_user`, `password`, `email`, `role`, `status`, `id_karyawan`) VALUES
('John Kasir', 1, 'wasd123', 'testdoe@gmail.com', 1, 'Online', 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_tranksaksi`
--
ALTER TABLE `detail_tranksaksi`
  ADD PRIMARY KEY (`id_detailtranksaksi`),
  ADD KEY `id_tranksaksi` (`id_tranksaksi`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD KEY `id_karyawan` (`id_karyawan`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `meja`
--
ALTER TABLE `meja`
  ADD PRIMARY KEY (`id_meja`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `tranksaksi`
--
ALTER TABLE `tranksaksi`
  ADD PRIMARY KEY (`id_tranksaksi`),
  ADD KEY `id_meja` (`id_meja`);

--
-- Indeks untuk tabel `update_stokharian`
--
ALTER TABLE `update_stokharian`
  ADD KEY `id_menu` (`id_menu`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_karyawan`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_tranksaksi`
--
ALTER TABLE `detail_tranksaksi`
  MODIFY `id_detailtranksaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `meja`
--
ALTER TABLE `meja`
  MODIFY `id_meja` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `tranksaksi`
--
ALTER TABLE `tranksaksi`
  MODIFY `id_tranksaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_karyawan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_tranksaksi`
--
ALTER TABLE `detail_tranksaksi`
  ADD CONSTRAINT `detail_tranksaksi_ibfk_1` FOREIGN KEY (`id_tranksaksi`) REFERENCES `tranksaksi` (`id_tranksaksi`);

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`id_karyawan`) REFERENCES `user` (`id_karyawan`);

--
-- Ketidakleluasaan untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `tranksaksi`
--
ALTER TABLE `tranksaksi`
  ADD CONSTRAINT `tranksaksi_ibfk_1` FOREIGN KEY (`id_meja`) REFERENCES `meja` (`id_meja`);

--
-- Ketidakleluasaan untuk tabel `update_stokharian`
--
ALTER TABLE `update_stokharian`
  ADD CONSTRAINT `update_stokharian_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
