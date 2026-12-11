<?php 
namespace pbo\Marketplace;

require_once ('./Payment.php');

use pbo\Marketplace\payment;

class Qris extends payment {
    public function pay(){
        return "Bayar Via Qris";
    }
}