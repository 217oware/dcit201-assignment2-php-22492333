<?php
declare(strict_types=1);

//Nana Kwame Oware Gyekye - 22492333 question 3

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        '%s: amount GHS %.2f, fee GHS %.2f, total GHS %.2f',
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}
