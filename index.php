<?php

// LAB 10 - UML CLASS DIAGRAM DAN AGREGASI

// 1. Class Siswa
class Siswa
{
    private string $nis;
    private string $nama;

    public function __construct(string $nis, string $nama)
    {
        $this->nis = $nis;
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

// 2. Class Kelas
class Kelas
{
    private string $nama;
    private array $siswa = [];

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    // Menambahkan siswa ke dalam kelas
    public function tambahSiswa(Siswa $s): void
    {
        $this->siswa[] = $s;
    }

    // Menghitung jumlah siswa
    public function jumlahSiswa(): int
    {
        return count($this->siswa);
    }

    // Mengambil daftar nama siswa
    public function daftarNama(): array
    {
        $daftar = [];

        foreach ($this->siswa as $s) {
            $daftar[] = $s->getNama();
        }

        return $daftar;
    }
}

// 3. Membuat objek siswa
$siswa1 = new Siswa("23001", "Aliya");
$siswa2 = new Siswa("23002", "Andi");
$siswa3 = new Siswa("23003", "Budi");

// 4. Membuat objek kelas
$kelas = new Kelas("PTI B");

// 5. Menambahkan siswa ke kelas
$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);
$kelas->tambahSiswa($siswa3);

// 6. Menampilkan hasil
echo "Nama Kelas: PTI B<br>";
echo "Jumlah Siswa: " . $kelas->jumlahSiswa() . "<br>";

echo "<br>Daftar Nama Siswa:<br>";

foreach ($kelas->daftarNama() as $nama) {
    echo "- " . $nama . "<br>";
}
