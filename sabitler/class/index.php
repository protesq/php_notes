<?php

/*

__CLASS__ : mevcut sınıfın adını verir.

*/

class Sinif
{
    public function selamVer()
    {
        echo "Sınıf adı: " . __CLASS__;
    }
}

$sinif = new Sinif();
$sinif->selamVer(); ?>