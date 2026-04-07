// CLASS TURUNAN: Mahasiswa
class Mahasiswa extends User implements CetakLaporan {
    private $nilai = []; // Encapsulation: Properti private

    public function tambahNilai($mataKuliah, $skor) {
        $this->nilai[$mataKuliah] = $skor;
    }

    public function hitungIPK() {
        if (empty($this->nilai)) return 0;
        $total = array_sum($this->nilai);
        return $total / count($this->nilai);
    }

    // POLYMORPHISM: Implementasi cetak laporan khusus Mahasiswa (KHS)
    public function cetak() {
        echo "--- KARTU HASIL STUDI (KHS) ---<br>";
        echo "ID: " . $this->id . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        foreach ($this->nilai as $mk => $s) {
            echo "- $mk: $s <br>";
        }
        echo "<strong>IPK: " . number_format($this->hitungIPK(), 2) . "</strong><br><br>";
    }
}

// CLASS TURUNAN: Dosen
class Dosen extends User implements CetakLaporan {
    private $nip;

    public function __construct($nama, $id, $nip) {
        parent::__construct($nama, $id);
        $this->nip = $nip;
    }

    // POLYMORPHISM: Implementasi cetak laporan khusus Dosen
    public function cetak() {
        echo "--- DATA DOSEN PENGAMPU ---<br>";
        echo "NIP: " . $this->nip . "<br>";
        echo "Nama: " . $this->nama . "<br><br>";
    }
}