<?php
declare(strict_types=1);

// Nana Kwame Oware Gyekye - 22492333  question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}