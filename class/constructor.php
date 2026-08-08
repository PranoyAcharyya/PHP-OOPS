<?php 

class BankAccount{
    public string $accountNumber;
    public string $holder;
    public float $balance;

    function __construct(string $accountNumber , string $holder , float $balance){
        $this -> accountNumber = $accountNumber;
        $this -> holder = $holder;
        $this -> balance = $balance;
    
    }

    function printBalance(){
        echo "Hello {$this->holder}, your account no is #{$this->accountNumber} and balance is Rs{$this->balance}";
    }
}

$accountOne = new BankAccount("6790246649384","Pranoy",50000);
$accountOne->printBalance();