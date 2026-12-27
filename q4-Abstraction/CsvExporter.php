<?php
declare(strict_types=1);
// Name:GBLI CHRISTIAN TETTEH
// Student ID: 22447916
// Question 4  The CSV exporter separates values using commas.

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}