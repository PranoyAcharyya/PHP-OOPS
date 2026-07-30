<?php 

header('Content-Type: text/plain');

// Create Class

class BankAccount{
    public string $accountNumber;
    public string $accountHolder;
    public float $balance;
}


$accountOne = new BankAccount();
$accountOne->accountNumber='2413242535125';
$accountOne->accountHolder = 'Pranoy Acharyya';
$accountOne->balance = 4236436.446;

function printInfo (BankAccount $bankacc){
    echo "The balance of #{$bankacc->accountNumber} is RS {$bankacc->balance} ";
}

var_dump($accountOne);

printInfo($accountOne);
printInfo(['accountNumber'=>'343245']);