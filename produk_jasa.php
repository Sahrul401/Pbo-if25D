<?php

//panggil file propert-constant
require_once('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use pbo\Marketplace\jasa;
use pbo\Marketplace\VirtualAccount;
use pbo\Marketplace\Qris;

//object
$produk = new jasa();

$produk->setKode('POO1')
        ->setNama("Laptop")
        ->setHarga(10000000)
        ->setStok(5);



//hasil
echo "Produk: " . $produk->getNama() . "<br>";
echo "Harga: Rp. " . $produk->getHarga() . "<br>";
echo "Stok: " . $produk->getStok() . "<br>";
echo "Pajak: " . $produk->pajak() ."%"; 
echo "<br>";

echo "Total harga setelah pajak: Rp. " . $produk->total();
echo "<br>";
echo "Metode Pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br>";
echo "Metode Pembayaran: ". $produk->payment(new Qris());
