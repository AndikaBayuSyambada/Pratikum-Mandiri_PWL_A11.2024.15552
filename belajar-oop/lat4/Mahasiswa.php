<?php
class Mahasiswa
{
    private $nim, $nama, $matkul, $tgl_lhr; 
    protected $status;
    public $umur;
    
    public function __construct()
    {
        $this->status = "Aktif";
    }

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
          "nim" => $this->nim,
          "nama" => $this->nama,
          "matkul" => $this->matkul,
          "tgl_lahir" => $this->tgl_lhr,
          "umur" => $this->umur,
          "status" => $this->status,
        ];
    }
}
?>