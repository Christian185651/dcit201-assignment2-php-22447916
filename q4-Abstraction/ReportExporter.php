<?php
declare(strict_types=1);
// Name:GBLI CHRISTIAN TETTEH
// Student ID:22447916
// THE ABSTRACT CLASS

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . "\n" .
               $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $result = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $result .= $this->formatRow($row);
        }

        $result .= $this->formatFooter(count($rows));

        return $result;
    }
}