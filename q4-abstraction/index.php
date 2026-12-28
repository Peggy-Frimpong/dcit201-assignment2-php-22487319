<?php

declare(strict_types=1);

/**
 * Name: Peggy Frimpong
 * Student ID: 22487319
 * Question: Q4 - Abstraction
 */

interface Exportable
{
    /** @param array<int, array<string, string|int|float>> $rows */
    public function export(array $rows): string;
}

trait Timestampable
{
    private string $generatedAt;

    public function touchTimestamp(): void
    {
        $this->generatedAt = gmdate('Y-m-d H:i:s') . ' UTC';
    }

    public function getGeneratedAt(): string
    {
        return $this->generatedAt;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        private readonly string $title,
    ) {
        $this->touchTimestamp();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    /** @param array<int, array<string, string|int|float>> $rows */
    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader()];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }

    abstract protected function formatHeader(): string;

    /** @param array<string, string|int|float> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $rowCount): string
    {
        return sprintf('--- Total rows: %d | Generated: %s ---', $rowCount, $this->getGeneratedAt());
    }
}

final class CsvReportExporter extends ReportExporter
{
    protected function formatHeader(): string
    {
        return "=== CSV: {$this->getTitle()} ===\ncourse,score,grade";
    }

    protected function formatRow(array $row): string
    {
        return sprintf(
            '%s,%s,%s',
            $row['course'] ?? '',
            $row['score'] ?? '',
            $row['grade'] ?? ''
        );
    }
}

final class JsonReportExporter extends ReportExporter
{
    protected function formatHeader(): string
    {
        return "=== JSON: {$this->getTitle()} ===";
    }

    protected function formatRow(array $row): string
    {
        return json_encode($row, JSON_THROW_ON_ERROR);
    }
}

$rows = [
    ['course' => 'DCIT 201', 'score' => 84.5, 'grade' => 'A'],
    ['course' => 'MATH 223', 'score' => 72.0, 'grade' => 'B'],
    ['course' => 'STAT 221', 'score' => 48.0, 'grade' => 'E'],
];

$exporters = [
    new CsvReportExporter('DCIT 201 Grades'),
    new JsonReportExporter('DCIT 201 Grades'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n\n";
}