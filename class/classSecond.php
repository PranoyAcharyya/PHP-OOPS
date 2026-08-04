<?php 

declare(strict_types=1);

header('Content-Type: text/plain');

class BankAccount {
    public string $accNo ;
    public string $accName ;
    public float $accBal;

    public $something;
}

$account = new BankAccount();

$account -> something = [];

$account -> accountHolder = (string) 13213;

var_dump($account);