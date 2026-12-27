<?php
declare(strict_types=1);

// Nana Kwame Oware Gyekye - 22492333 question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}