<?php
declare(strict_types=1);

// Nana Kwame Oware Gyekye - 22492333 question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . DIRECTORY_SEPARATOR . 'output';

    if (!is_dir($outputDir) && !mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
        throw new RuntimeException('Could not create output directory.');
    }

    $filePath = $outputDir . DIRECTORY_SEPARATOR
        . $basename . '.' . $e->getFileExtension();

    if (file_put_contents($filePath, $e->export($rows)) === false) {
        throw new RuntimeException('Could not write report file.');
    }

    return $filePath;
}