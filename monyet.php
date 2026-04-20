<?php
public class monyet extends hewan
{
    public $nama;
    public $jenis_makanan;

    function __construct($nama, $jenis_makanan)
    {
        $this->nama = $nama;
        $this->jenis_makanan = $jenis_makanan;
    }

    public function makan()
    {
        echo "saya makan " . $this->jenis_makanan;
    }
}
?>
