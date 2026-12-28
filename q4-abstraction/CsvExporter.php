<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 4: Abstraction in PHP

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
