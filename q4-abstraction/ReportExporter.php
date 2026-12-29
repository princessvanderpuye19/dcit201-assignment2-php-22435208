<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 4 (abstraction)
 */

declare(strict_types=1);

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: {$count} | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = !empty($rows) ? array_keys($rows[0]) : [];
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
    
}