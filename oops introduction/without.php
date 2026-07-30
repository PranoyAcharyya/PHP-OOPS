<?php 

header('Content-Type: text/plain');

$account1 = [
    'accountNumber' => '52352586098',
    'holder' => 'Olivia',
    'balance' => 2000
];
$account2 = [
    'accountNumber' => '3465256752',
    'holder' => 'Arijit Gandu',
    'balance' => 2600
];

function print_balance(array $account){
    echo "The balance of the account #{$account['accountNumber']} is {$account['balance']}.\n";
}


print_balance($account1);
print_balance($account2);


// We will use & beside the array paramter we are passing , so we just not change the copy

function transfer(array &$from , array &$to , float|int $amount){

    if($from['balance']>=$amount){

    $from['balance'] = $from['balance'] - $amount;
    $to['balance'] = $to['balance'] +$amount;
    return true;
    }else{
        print 'Sorry , not enough balance';
        echo "<br>";
        return false;
    }

    // // This will show balance is changed
    // var_dump($from);
    // var_dump($to);
};

transfer($account1,$account2,10000);



echo 'After transaction';

//  We will see no change in balance
// Cause inside the function we changing the array withing the function scope
print_balance($account1);
print_balance($account2);