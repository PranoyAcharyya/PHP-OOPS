<?php

class BankAccount
{


    function __construct(public string $accountNumber, public string $holder, public float $balance) {}

    function printBalance()
    {
        echo "Hello {$this->holder}, your account no is #{$this->accountNumber} and balance is Rs{$this->balance}";
    }
}

$accountOne = new BankAccount("6790246649384", "Pranoy", 50000);
$accountOne->printBalance();
