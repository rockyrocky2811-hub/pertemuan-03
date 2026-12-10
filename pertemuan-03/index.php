
<?php

require_once "Rekening.php";
require_once "Siswa.php";

// Membuat rekening
$a = new Rekening("001", "Andi");
$b = new Rekening("002", "Budi");

echo "<h2>LAB 3 - ENKAPSULASI</h2>";

// Pengujian rekening
echo "<h3>Pengujian Rekening</h3>";

echo "Setor 100000: ";
var_dump($a->setor(100000));

echo "<br>Setor -5: ";
var_dump($a->setor(-5));

echo "<br>Tarik 200000: ";
var_dump($a->tarik(200000));

echo "<br>Transfer 30000: ";
var_dump($a->transfer($b, 30000));

echo "<br><br>Saldo Andi: Rp";
echo $a->getSaldo();

echo "<br>Saldo Budi: Rp";
echo $b->getSaldo();

// Riwayat transaksi
echo "<h3>Riwayat Transaksi Andi</h3>";

foreach ($a->getRiwayat() as $transaksi) {
    echo $transaksi . "<br>";
}

// Pengujian siswa
echo "<h3>Pengujian Siswa</h3>";

$s = new Siswa();

echo "Nilai 150: ";
var_dump($s->setNilai(150));

echo "<br>Nilai 90: ";
var_dump($s->setNilai(90));

echo "<br>Nilai Siswa: ";
echo $s->getNilai();

?>
