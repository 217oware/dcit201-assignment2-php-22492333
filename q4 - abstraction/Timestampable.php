<?php
declare(strict_types=1);

// Nana Kwame Oware Gyekye - 22492333 quetion 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
