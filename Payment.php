<?php

namespace pbo\Marketplace;

interface PaymentInterface {
    public function pay();
}

class payment implements PaymentInterface {
    public function pay(){
        return "Metode Pembayaran";
    }
}