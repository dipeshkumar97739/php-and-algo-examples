<?php

class BankAccount {

    protected $balance = 1000;

    public function getBalance() {
        return $this->balance;
    }

    public function deposit($amount) {
        $this->balance += $amount;
    }
}

class UserAccount extends BankAccount {

    public function getNewBalance() {
        return $this->balance;
    }
}

$account = new UserAccount();

$account->deposit(500);

echo $account->getNewBalance(); // 1500