<?php

class BankAccount
{


    function __construct(private string $accountNumber, private string $holder, private float $balance) {}

    function printBalance()
    {
        echo "Hello {$this->holder}, your account no is #{$this->accountNumber} and balance is Rs{$this->balance}";
    }

    function transfer(BankAccount $to , $amount =0){
        if($this->balance >= $amount){
            $this->balance -= $amount;
            $to->balance += $amount;
            return true;
        }else{
            return false;
        }
    }
}

$accountOne = new BankAccount("6790246649384", "Pranoy", 50000);
var_dump($accountOne->balance);
$accountOne->printBalance();
