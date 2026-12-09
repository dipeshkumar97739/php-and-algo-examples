<?php

interface PaymentGateway {

    public function pay($amount);
}

class Razorpay implements PaymentGateway {

    public function pay($amount) {
        echo "Razorpay payment: " . $amount;
    }
}

class Stripe implements PaymentGateway {

    public function pay($amount) {
        echo "Stripe payment: " . $amount;
    }
}


$razorpay = new Razorpay();
$razorpay->pay(500);