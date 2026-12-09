<?php

abstract class Payment {

    abstract public function pay($amount);

    public function message() {
        echo "Processing payment";
    }
}

class Razorpay extends Payment {

    public function pay($amount) {
        echo "Paid: " . $amount;
    }

    public function message() {
        echo "Payment processed successfully";
    }
}

$obj = new Razorpay();

$obj->pay(500);
$obj->message();