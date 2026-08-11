<?php

class BankAccount
{


    function __construct(public string $accountNumber, public string $holder, public float $balance) {}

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
$accountOne->printBalance();
echo "<br>";
$accountTwo = new BankAccount("8797323484","Pranoy Two",10000);
$accountTwo->printBalance();
echo "<br>";
echo "<h3>After transaction</h3>";
echo "<br>";
$accountOne->transfer($accountTwo,10000);
$accountOne->printBalance();
echo "<br>";
$accountTwo->printBalance();