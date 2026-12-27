<?php
declare(strict_types=1);
// Name: GBLI CHRISTIAN TETTEH
// Student ID: 22447916
// Question 4 The Markdown exporter creates a heading and a Markdown table.

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "| " .
                   implode(" | ", array_fill(0, count($columns), "---")) .
                   " |\n";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}