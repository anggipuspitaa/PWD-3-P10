<?php
class Hewan
{
    private $nama;
    private $umur;

    public function __construct($nama, $umur)
    {
        $this->setNama($nama);
        $this->setUmur($umur);
    }

    public function setNama($nama) { $this->nama = $nama; }
    public function getNama()      { return $this->nama; }
    public function setUmur($umur) { $this->umur = $umur; }
    public function getUmur()      { return $this->umur; }
}

class Kucing extends Hewan
{
    public function getJenis() { return "Kucing"; }
    public function getSuara() { return "Meong"; }
}

class Anjing extends Hewan
{
    public function getJenis() { return "Anjing"; }
    public function getSuara() { return "Guk guk"; }
}

// Membuat objek sesuai jenis dari data database
function buatHewan($row)
{
    return $row['jenis'] === 'Kucing'
        ? new Kucing($row['nama'], $row['umur'])
        : new Anjing($row['nama'], $row['umur']);
}
