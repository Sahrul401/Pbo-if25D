<?php

namespace pbo\Marketplace;

require_once('./property-constant.php');
require_once('./Payment.php');

use pbo\Marketplace\Produk;
use pbo\Marketplace\payment;

class jasa {
    use produk;
    
    public function payment(payment $payment) {
        return $payment->pay();
        
    }
}