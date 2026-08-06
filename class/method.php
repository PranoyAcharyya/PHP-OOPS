<?php 

header('Content-Type: text/plain');

class BankAccount {
    public string $nr;
    public string $holder;
    public float $balance;

    function printBalance(){
        echo "The balance of account #{$this->nr} is {$this->balance}";

    }
}

$account1 = new BankAccount();

$account1 -> nr = "3425245424263";
$account1 ->holder = "Pranoy Acharyya";
$account1 ->balance = 40000.00;
$account1 ->printBalance();