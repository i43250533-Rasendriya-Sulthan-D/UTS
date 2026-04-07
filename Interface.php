<?php

// INTERFACE: CetakLaporan
interface CetakLaporan {
    public function cetak();
}

// ABSTRACT CLASS: User (Encapsulation: Properti protected)
abstract class User {
    protected $nama;
    protected $id;

    public function __construct($nama, $id) {
        $this->nama = $nama;
        $this->id = $id;
    }

    // Getter untuk akses data protected
    public function getNama() {
        return $this->nama;
    }
}