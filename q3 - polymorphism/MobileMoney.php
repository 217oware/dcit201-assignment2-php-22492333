<?php
declare(strict_types=1);

//Nana Kwame Oware Gyekye - 22492333   question 3

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (preg_match('/\A0[0-9]{9}\z/', $phone) !== 1) {
            throw new InvalidArgumentException(
                'Phone number must be 10 digits starting with 0.'
            );
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
