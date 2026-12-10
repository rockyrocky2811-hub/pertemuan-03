
<?php

class Siswa
{
    private $nilai = 0;

    public function setNilai(int $nilai): bool
    {
        if ($nilai < 0 || $nilai > 100) {
            return false;
        }

        $this->nilai = $nilai;
        return true;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

?>
