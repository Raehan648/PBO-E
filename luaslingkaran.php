<?php

namespace App\math;

class luaslingkaran {
    public const phi = 3.14;
    private int  $jari;


    public function __construct($isijari = 1) {
        $this->jari = $isijari;
    }

    public Function tampil($nama = 'ban') {
        $rumus = luaslingkaran::phi * $this->jari * $this->jari;
        echo "lingkaran {$nama} hasilnya adalah: {$rumus}" ;
    }
    public static function testing() {
        echo "ini dari static";
    }
    public function __destruct() {
        echo "udah ah cape";
    }
}


// $lingkaran = new luaslingkaran(16);
// // &lingkaran ->jari = 10;
// $lingkaran ->tampil ('roda');

// luaslingkaran::testing();