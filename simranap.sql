-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2017 at 12:25 PM
-- Server version: 10.1.19-MariaDB
-- PHP Version: 5.6.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simranap`
--

-- --------------------------------------------------------

--
-- Table structure for table `dtl_lab`
--

CREATE TABLE `dtl_lab` (
  `dtllab_id` int(15) NOT NULL,
  `lab_id` int(15) NOT NULL,
  `darah` varchar(25) DEFAULT NULL,
  `urine` varchar(25) DEFAULT NULL,
  `faeces` varchar(25) DEFAULT NULL,
  `sputum` varchar(25) DEFAULT NULL,
  `secret` varchar(25) DEFAULT NULL,
  `kd` varchar(25) DEFAULT NULL,
  `rontgen` varchar(25) DEFAULT NULL,
  `usg` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `dtl_obat_pasien`
--

CREATE TABLE `dtl_obat_pasien` (
  `dtlobat_id` int(15) NOT NULL,
  `obatpasien_id` int(15) NOT NULL,
  `obat_id` int(15) NOT NULL,
  `dosis` varchar(100) NOT NULL,
  `jumlah` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dtl_obat_pasien`
--

INSERT INTO `dtl_obat_pasien` (`dtlobat_id`, `obatpasien_id`, `obat_id`, `dosis`, `jumlah`) VALUES
(1, 1, 1, '2x1', 10),
(2, 1, 7, '2x1', 10);

-- --------------------------------------------------------

--
-- Table structure for table `dtl_pemeriksaan_pasien`
--

CREATE TABLE `dtl_pemeriksaan_pasien` (
  `dtlperiksa_id` int(15) NOT NULL,
  `periksapasien_id` int(15) NOT NULL,
  `nafas` int(15) NOT NULL,
  `nadi` int(15) NOT NULL,
  `suhu` float NOT NULL,
  `bb` int(15) NOT NULL,
  `tds` int(15) NOT NULL,
  `tdd` int(15) NOT NULL,
  `mpo` varchar(25) NOT NULL,
  `perenteral` enum('Y','T') NOT NULL,
  `urine` enum('Y','T') NOT NULL,
  `defekasi` enum('Y','T') NOT NULL,
  `muntah` enum('Y','T') NOT NULL,
  `waktu` enum('pagi','siang','sore','malam') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dtl_pemeriksaan_pasien`
--

INSERT INTO `dtl_pemeriksaan_pasien` (`dtlperiksa_id`, `periksapasien_id`, `nafas`, `nadi`, `suhu`, `bb`, `tds`, `tdd`, `mpo`, `perenteral`, `urine`, `defekasi`, `muntah`, `waktu`) VALUES
(1, 2, 10, 50, 33, 0, 0, 0, '', 'Y', 'Y', 'T', 'T', 'siang'),
(2, 3, 10, 50, 30, 50, 0, 0, '', 'Y', 'T', 'Y', 'T', 'pagi');

-- --------------------------------------------------------

--
-- Table structure for table `dtl_tagihan`
--

CREATE TABLE `dtl_tagihan` (
  `dtltagihan_id` int(15) NOT NULL,
  `tagihan_id` int(15) NOT NULL,
  `keterangan` text NOT NULL,
  `subtotal` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dtl_tagihan`
--

INSERT INTO `dtl_tagihan` (`dtltagihan_id`, `tagihan_id`, `keterangan`, `subtotal`) VALUES
(1, 1, 'Rawat inap', 36000),
(2, 1, 'inpus', 0);

-- --------------------------------------------------------

--
-- Table structure for table `lab_pasien`
--

CREATE TABLE `lab_pasien` (
  `lab_id` int(15) NOT NULL,
  `no_rawat` int(15) NOT NULL,
  `nip` int(15) NOT NULL,
  `tgl_lab` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `obat`
--

CREATE TABLE `obat` (
  `obat_id` int(15) NOT NULL,
  `kode_obat` varchar(15) NOT NULL,
  `nama_obat` varchar(100) NOT NULL,
  `satuan_obat` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `obat`
--

INSERT INTO `obat` (`obat_id`, `kode_obat`, `nama_obat`, `satuan_obat`) VALUES
(1, 'a001', 'parasetamol', 'TAB'),
(4, 'a004', 'ampilisin tablet 200 mg', 'KTK'),
(7, 'a002', 'amoksilin', 'KAP'),
(8, 'a003', 'inpus', 'BTL');

-- --------------------------------------------------------

--
-- Table structure for table `obat_pasien`
--

CREATE TABLE `obat_pasien` (
  `obatpasien_id` int(15) NOT NULL,
  `no_rawat` int(15) NOT NULL,
  `nip` int(15) NOT NULL,
  `tgl_obat` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `obat_pasien`
--

INSERT INTO `obat_pasien` (`obatpasien_id`, `no_rawat`, `nip`, `tgl_obat`) VALUES
(1, 28, 11523155, '2017-02-14 14:34:26');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `no_rm` int(15) NOT NULL,
  `no_ktp` varchar(20) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tgl_lahir` date NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `agama` varchar(10) NOT NULL,
  `domisili` enum('Dalam Wilayah','Luar Wilayah') NOT NULL,
  `alamat` text NOT NULL,
  `kpl_keluarga` varchar(225) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `status_kunjungan` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`no_rm`, `no_ktp`, `nama_pasien`, `jenis_kelamin`, `tgl_lahir`, `pekerjaan`, `agama`, `domisili`, `alamat`, `kpl_keluarga`, `no_hp`, `status_kunjungan`) VALUES
(9000001, '0', 'sunarto', 'L', '1965-01-04', 'PNS', 'islam', 'Dalam Wilayah', 'potrojayan', 'sunarto', '0', 0),
(20602011, '105024570890001', 'amal', 'L', '1994-02-13', 'mahasiswa', 'islam', 'Luar Wilayah', 'ngakglik', 'suryamadi', '082324254527', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pemakaian_obat`
--

CREATE TABLE `pemakaian_obat` (
  `pakaiobat_id` int(15) NOT NULL,
  `dtlobat_id` int(15) NOT NULL,
  `nip` int(15) NOT NULL,
  `tgl_pakai` datetime NOT NULL,
  `waktu` enum('','pagi','siang','sore','malam') NOT NULL,
  `no_rawat` int(15) NOT NULL,
  `jml_pakai` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pemakaian_obat`
--

INSERT INTO `pemakaian_obat` (`pakaiobat_id`, `dtlobat_id`, `nip`, `tgl_pakai`, `waktu`, `no_rawat`, `jml_pakai`) VALUES
(1, 2, 11523147, '2017-02-14 14:36:00', 'sore', 28, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pemeriksaan_pasien`
--

CREATE TABLE `pemeriksaan_pasien` (
  `periksapasien_id` int(15) NOT NULL,
  `no_rawat` int(15) NOT NULL,
  `nip` int(15) NOT NULL,
  `tgl_periksa` datetime NOT NULL,
  `data` text NOT NULL,
  `pemeriksaan` text NOT NULL,
  `tindakan` text NOT NULL,
  `diagnosis` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pemeriksaan_pasien`
--

INSERT INTO `pemeriksaan_pasien` (`periksapasien_id`, `no_rawat`, `nip`, `tgl_periksa`, `data`, `pemeriksaan`, `tindakan`, `diagnosis`) VALUES
(1, 28, 11523155, '2017-02-13 13:10:52', 'a', 'a', 'f', 'a'),
(2, 28, 11523147, '2017-02-13 13:12:02', 'a', 'a', 'a', ''),
(3, 28, 11523147, '2017-02-14 09:30:45', 'a', 'a', 'a', '');

-- --------------------------------------------------------

--
-- Table structure for table `petugas_medis`
--

CREATE TABLE `petugas_medis` (
  `nip` int(15) NOT NULL,
  `petugas_nama` varchar(30) NOT NULL,
  `petugas_jabatan` varchar(25) NOT NULL,
  `petugas_status` enum('aktif','tidak aktif') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `petugas_medis`
--

INSERT INTO `petugas_medis` (`nip`, `petugas_nama`, `petugas_jabatan`, `petugas_status`) VALUES
(11523144, 'rizki', 'ketua tata usaha 1', 'aktif'),
(11523147, 'rulli', 'perawat', 'aktif'),
(11523148, 'moko', 'perawat', 'aktif'),
(11523149, 'rizka', 'kepala Puskesmas', 'aktif'),
(11523150, 'tiara', 'bidan', 'aktif'),
(11523151, 'amel', 'bidan', 'aktif'),
(11523155, 'helmi', 'dokter', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `rawat`
--

CREATE TABLE `rawat` (
  `no_rawat` int(15) NOT NULL,
  `no_rm` int(15) NOT NULL,
  `nip` int(15) NOT NULL,
  `ruangan_id` int(15) NOT NULL,
  `no_ks` varchar(20) NOT NULL,
  `rawat_tgl_msk` datetime NOT NULL,
  `rawat_ket` text NOT NULL,
  `anamnesis` text NOT NULL,
  `systole` int(10) DEFAULT NULL,
  `diastole` int(10) DEFAULT NULL,
  `nadi` int(10) DEFAULT NULL,
  `suhu` float DEFAULT NULL,
  `nafas` int(10) DEFAULT NULL,
  `tb` int(10) DEFAULT NULL,
  `bb` int(10) DEFAULT NULL,
  `lab` varchar(100) NOT NULL,
  `rontgen` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rawat`
--

INSERT INTO `rawat` (`no_rawat`, `no_rm`, `nip`, `ruangan_id`, `no_ks`, `rawat_tgl_msk`, `rawat_ket`, `anamnesis`, `systole`, `diastole`, `nadi`, `suhu`, `nafas`, `tb`, `bb`, `lab`, `rontgen`) VALUES
(28, 9000001, 11523148, 7, '0002587144445', '2017-02-13 07:05:32', 'demam', 'demam selama 3 hari', 70, 50, 55, 50, 10, 1, 1, '', ''),
(29, 20602011, 11523148, 7, '', '2017-02-20 15:06:35', 'saas', 'aa', 70, 50, 50, 30, 10, 160, 51, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `resume_pasien`
--

CREATE TABLE `resume_pasien` (
  `respas_id` int(10) NOT NULL,
  `nip` int(15) NOT NULL,
  `no_rawat` int(15) NOT NULL,
  `tgl_resume` datetime NOT NULL,
  `ringkasan` text NOT NULL,
  `riwayat` text NOT NULL,
  `hasil_lab` text NOT NULL,
  `terapi` text NOT NULL,
  `catatan` text NOT NULL,
  `keadaan_plg` enum('sembuh','meninggal','rujuk','perbaikan','pulangpaksa') NOT NULL,
  `diagnosis_akhir` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `ruangan_id` int(10) NOT NULL,
  `ruangan_nama` varchar(30) NOT NULL,
  `ruangan_kode` varchar(10) NOT NULL,
  `ruangan_bangsal` enum('umum','bersalin') NOT NULL,
  `status` enum('Y','N') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`ruangan_id`, `ruangan_nama`, `ruangan_kode`, `ruangan_bangsal`, `status`) VALUES
(3, 'mawar', 'mawar 3   ', 'bersalin', 'Y'),
(4, 'mawar', 'mawar 2', 'bersalin', 'Y'),
(5, 'melati', 'melati 1', 'umum', 'Y'),
(6, 'melati', 'melati 2  ', 'umum', 'Y'),
(7, 'anggrek', 'anggrek1  ', 'umum', 'N'),
(8, 'anggrek', 'anggrek2  ', 'umum', 'Y'),
(9, 'anggrek', 'anggrek3 ', 'umum', 'Y');

-- --------------------------------------------------------

--
-- Table structure for table `tagihan`
--

CREATE TABLE `tagihan` (
  `tagihan_id` int(15) NOT NULL,
  `nip` int(15) NOT NULL,
  `no_rawat` int(15) NOT NULL,
  `tagihan_tgl` datetime NOT NULL,
  `total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tagihan`
--

INSERT INTO `tagihan` (`tagihan_id`, `nip`, `no_rawat`, `tagihan_tgl`, `total`) VALUES
(1, 11523148, 28, '2017-02-14 00:00:00', 36000);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(3) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_level` varchar(10) NOT NULL,
  `nip` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `user_level`, `nip`) VALUES
(21, 'bidan', 'cc274f4730ce350f1cf60e73f4172d67', 'bidan', 11523151),
(27, 'tiara', '4600bb8b66b6a2af771fbb0566732196', 'bidan', 11523150),
(28, 'helmi', 'd22af4180eee4bd95072eb90f94930e5', 'dokter', 11523155),
(29, 'perawat', '5d6a514ee02a5fc910dee69cc07017cc', 'perawat', 11523147),
(30, 'operator', '4b583376b2767b923c3e1da60d10de59', 'operator', 11523148),
(32, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', 11523144),
(34, 'dokter1', '5db479bc6453dea4e990cadafd5cede8', 'dokter', 11523144),
(35, 'admin1', 'e00cf25ad42683b3df678c61f42c6bda', 'admin', 11523149),
(37, 'moko', '511beb6bbbfb3e1558bc4d76f5f4a636', 'admin', 11523148);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dtl_lab`
--
ALTER TABLE `dtl_lab`
  ADD PRIMARY KEY (`dtllab_id`),
  ADD KEY `FK_dtl_lab_lab_pasien` (`lab_id`);

--
-- Indexes for table `dtl_obat_pasien`
--
ALTER TABLE `dtl_obat_pasien`
  ADD PRIMARY KEY (`dtlobat_id`),
  ADD KEY `FK_dtl_obat_pasien_obat_pasien` (`obatpasien_id`),
  ADD KEY `FK_dtl_obat_pasien_obat` (`obat_id`);

--
-- Indexes for table `dtl_pemeriksaan_pasien`
--
ALTER TABLE `dtl_pemeriksaan_pasien`
  ADD PRIMARY KEY (`dtlperiksa_id`),
  ADD KEY `FK_dtl_pemeriksaan_pasien_pemeriksaan_pasien` (`periksapasien_id`);

--
-- Indexes for table `dtl_tagihan`
--
ALTER TABLE `dtl_tagihan`
  ADD PRIMARY KEY (`dtltagihan_id`),
  ADD KEY `FK_dtl_tagihan_tagihan` (`tagihan_id`);

--
-- Indexes for table `lab_pasien`
--
ALTER TABLE `lab_pasien`
  ADD PRIMARY KEY (`lab_id`),
  ADD KEY `FK_lab_pasien_petugas_medis` (`nip`),
  ADD KEY `FK_lab_pasien_rawat` (`no_rawat`);

--
-- Indexes for table `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`obat_id`),
  ADD UNIQUE KEY `kode_obat` (`kode_obat`);

--
-- Indexes for table `obat_pasien`
--
ALTER TABLE `obat_pasien`
  ADD PRIMARY KEY (`obatpasien_id`),
  ADD KEY `FK_obat_pasien_petugas_medis` (`nip`),
  ADD KEY `FK_obat_pasien_rawat` (`no_rawat`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`no_rm`),
  ADD UNIQUE KEY `no_rm` (`no_rm`);

--
-- Indexes for table `pemakaian_obat`
--
ALTER TABLE `pemakaian_obat`
  ADD PRIMARY KEY (`pakaiobat_id`),
  ADD KEY `FK_pemakaian_obat_petugas_medis` (`nip`),
  ADD KEY `FK_pemakaian_obat_dtl_obat_pasien` (`dtlobat_id`),
  ADD KEY `FK_pemakaian_obat_rawat` (`no_rawat`);

--
-- Indexes for table `pemeriksaan_pasien`
--
ALTER TABLE `pemeriksaan_pasien`
  ADD PRIMARY KEY (`periksapasien_id`),
  ADD KEY `FK_pemeriksaan_pasien_petugas_medis` (`nip`),
  ADD KEY `FK_pemeriksaan_pasien_rawat` (`no_rawat`);

--
-- Indexes for table `petugas_medis`
--
ALTER TABLE `petugas_medis`
  ADD PRIMARY KEY (`nip`),
  ADD UNIQUE KEY `petugas_nip` (`nip`);

--
-- Indexes for table `rawat`
--
ALTER TABLE `rawat`
  ADD PRIMARY KEY (`no_rawat`),
  ADD KEY `FK_rawat_pasien` (`no_rm`),
  ADD KEY `FK_rawat_petugas_medis` (`nip`),
  ADD KEY `FK_rawat_ruangan` (`ruangan_id`);

--
-- Indexes for table `resume_pasien`
--
ALTER TABLE `resume_pasien`
  ADD PRIMARY KEY (`respas_id`),
  ADD KEY `FK_resume_pasien_petugas_medis` (`nip`),
  ADD KEY `FK_resume_pasien_rawat` (`no_rawat`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`ruangan_id`),
  ADD UNIQUE KEY `ruangan_kode` (`ruangan_kode`);

--
-- Indexes for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`tagihan_id`),
  ADD KEY `tagihan_id` (`tagihan_id`),
  ADD KEY `FK_tagihan_petugas_medis` (`nip`),
  ADD KEY `FK_tagihan_rawat` (`no_rawat`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `FK_user_petugas_medis` (`nip`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dtl_lab`
--
ALTER TABLE `dtl_lab`
  MODIFY `dtllab_id` int(15) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `dtl_obat_pasien`
--
ALTER TABLE `dtl_obat_pasien`
  MODIFY `dtlobat_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `dtl_pemeriksaan_pasien`
--
ALTER TABLE `dtl_pemeriksaan_pasien`
  MODIFY `dtlperiksa_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `dtl_tagihan`
--
ALTER TABLE `dtl_tagihan`
  MODIFY `dtltagihan_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `lab_pasien`
--
ALTER TABLE `lab_pasien`
  MODIFY `lab_id` int(15) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `obat`
--
ALTER TABLE `obat`
  MODIFY `obat_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `obat_pasien`
--
ALTER TABLE `obat_pasien`
  MODIFY `obatpasien_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `pemakaian_obat`
--
ALTER TABLE `pemakaian_obat`
  MODIFY `pakaiobat_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `pemeriksaan_pasien`
--
ALTER TABLE `pemeriksaan_pasien`
  MODIFY `periksapasien_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `rawat`
--
ALTER TABLE `rawat`
  MODIFY `no_rawat` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
--
-- AUTO_INCREMENT for table `resume_pasien`
--
ALTER TABLE `resume_pasien`
  MODIFY `respas_id` int(10) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `ruangan_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `tagihan_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `dtl_lab`
--
ALTER TABLE `dtl_lab`
  ADD CONSTRAINT `FK_dtl_lab_lab_pasien` FOREIGN KEY (`lab_id`) REFERENCES `lab_pasien` (`lab_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dtl_obat_pasien`
--
ALTER TABLE `dtl_obat_pasien`
  ADD CONSTRAINT `FK_dtl_obat_pasien_obat` FOREIGN KEY (`obat_id`) REFERENCES `obat` (`obat_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_dtl_obat_pasien_obat_pasien` FOREIGN KEY (`obatpasien_id`) REFERENCES `obat_pasien` (`obatpasien_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dtl_pemeriksaan_pasien`
--
ALTER TABLE `dtl_pemeriksaan_pasien`
  ADD CONSTRAINT `FK_dtl_pemeriksaan_pasien_pemeriksaan_pasien` FOREIGN KEY (`periksapasien_id`) REFERENCES `pemeriksaan_pasien` (`periksapasien_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dtl_tagihan`
--
ALTER TABLE `dtl_tagihan`
  ADD CONSTRAINT `FK_dtl_tagihan_tagihan` FOREIGN KEY (`tagihan_id`) REFERENCES `tagihan` (`tagihan_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lab_pasien`
--
ALTER TABLE `lab_pasien`
  ADD CONSTRAINT `FK_lab_pasien_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `petugas_medis` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_lab_pasien_rawat` FOREIGN KEY (`no_rawat`) REFERENCES `rawat` (`no_rawat`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `obat_pasien`
--
ALTER TABLE `obat_pasien`
  ADD CONSTRAINT `FK_obat_pasien_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `petugas_medis` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_obat_pasien_rawat` FOREIGN KEY (`no_rawat`) REFERENCES `rawat` (`no_rawat`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pemakaian_obat`
--
ALTER TABLE `pemakaian_obat`
  ADD CONSTRAINT `FK_pemakaian_obat_dtl_obat_pasien` FOREIGN KEY (`dtlobat_id`) REFERENCES `dtl_obat_pasien` (`dtlobat_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_pemakaian_obat_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `petugas_medis` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_pemakaian_obat_rawat` FOREIGN KEY (`no_rawat`) REFERENCES `rawat` (`no_rawat`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pemeriksaan_pasien`
--
ALTER TABLE `pemeriksaan_pasien`
  ADD CONSTRAINT `FK_pemeriksaan_pasien_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `user` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_pemeriksaan_pasien_rawat` FOREIGN KEY (`no_rawat`) REFERENCES `rawat` (`no_rawat`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rawat`
--
ALTER TABLE `rawat`
  ADD CONSTRAINT `FK_rawat_pasien` FOREIGN KEY (`no_rm`) REFERENCES `pasien` (`no_rm`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_rawat_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `petugas_medis` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_rawat_ruangan` FOREIGN KEY (`ruangan_id`) REFERENCES `ruangan` (`ruangan_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `resume_pasien`
--
ALTER TABLE `resume_pasien`
  ADD CONSTRAINT `FK_resume_pasien_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `petugas_medis` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_resume_pasien_rawat` FOREIGN KEY (`no_rawat`) REFERENCES `rawat` (`no_rawat`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `FK_tagihan_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `petugas_medis` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_tagihan_rawat` FOREIGN KEY (`no_rawat`) REFERENCES `rawat` (`no_rawat`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `FK_user_petugas_medis` FOREIGN KEY (`nip`) REFERENCES `petugas_medis` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
