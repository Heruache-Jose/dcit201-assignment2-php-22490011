<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 4: Abstraction

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nNumber of records: " . $count
            . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = isset($rows[0]) ? array_keys($rows[0]) : [];

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= "\n" . $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}