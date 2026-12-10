
<?php

class Rekening
{
    private $nomor;
    private $pemilik;
    private $saldo = 0;
    private $riwayat = [];

    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: Rp$jumlah";

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: Rp$jumlah";

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo || $tujuan === $this) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer keluar: Rp$jumlah";
        $tujuan->riwayat[] = "Transfer masuk: Rp$jumlah";

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}

/*
CONTOH AKSES ILEGAL:

1. $a->saldo = 100000;
2. $a->pemilik = "Budi";

Keduanya ditolak karena properti bersifat private.
*/

?>
