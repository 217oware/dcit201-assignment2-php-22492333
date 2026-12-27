<?php
declare(strict_types=1);

// Nana Kwame Oware Gyekye - 22492333 question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}