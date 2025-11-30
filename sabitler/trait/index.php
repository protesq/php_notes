<?php

/*

__TRAIT__ : Birden fazla sınıfa aynı anda yeniden kullanılabilir metotlar için kullanılır.
*/

trait Kullanici
{
    public function selamVer()
    {
        echo "Bu traitin adı: " . __TRAIT__;
    }
}

class Test
{
    use Kullanici;
}

$nesne = new Test();
$nesne->selamVer();
?>