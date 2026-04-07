// Simulasi Penggunaan Sistem
$mhs1 = new Mahasiswa("Budi Santoso", "MHS001");
$mhs1->tambahNilai("Pemrograman Berorientasi Objek", 85);
$mhs1->tambahNilai("Basis Data", 90);
$mhs1->tambahNilai("Bisnis Digital", 80);

$dosen1 = new Dosen("Eka Yuniar, S.Kom., MMSI", "D001", "19870101");

// Menjalankan Cetak Laporan (Polymorphism in action)
$mhs1->cetak();
$dosen1->cetak();