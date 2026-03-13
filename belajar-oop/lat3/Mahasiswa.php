<?php
class Mahasiswa
{
    private $nim, $nama, $matkul, $tgl_lhr;
    public $umur;
    // private $umur;

    public function setData($nim, $nama, $matkul, $tgl_lhr)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->matkul = $matkul;
        $this->tgl_lhr = $tgl_lhr;
        $this->setUmur();
    }

    public function setUmur()
    {
        $this->umur = date("Y") - substr($this->tgl_lhr, 0,4);
    }

    public function getData()
    {
        return[
            $this->nim,
            $this->nama,
            $this->matkul,
            $this->tgl_lhr,
            $this->umur,
        ];
    }
}
?>