<?php
declare(strict_types=1);
// Mershack Ababio Eyiram | 22451353 | Q4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return $count . ' records | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];
        if ($rows !== []) {
            $columns = array_keys($rows[0]);
            $lines[] = $this->formatHeader($columns);
            foreach ($rows as $row) {
                $ordered = [];
                foreach ($columns as $column) {
                    $ordered[] = $row[$column] ?? '';
                }
                $lines[] = $this->formatRow($ordered);
            }
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    private function csvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException('Cannot open temporary stream.');
        }
        fputcsv($stream, $values, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);
        if ($line === false) {
            throw new RuntimeException('Cannot read temporary stream.');
        }
        return rtrim($line, "\r\n");
    }

    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }
    protected function formatRow(array $row): string
    {
        return $this->csvLine($row);
    }
    protected function formatFooter(int $count): string
    {
        return $this->csvLine([parent::formatFooter($count)]);
    }
    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    private function tableLine(array $values): string
    {
        $escaped = array_map(
            fn($value) => str_replace(["\\", "|", "\r", "\n"], ["\\\\", "\\|", '', '<br>'], (string) $value),
            $values
        );
        return '| ' . implode(' | ', $escaped) . ' |';
    }

    protected function formatHeader(array $columns): string
    {
        return '# ' . $this->title . PHP_EOL . PHP_EOL . $this->tableLine($columns)
            . PHP_EOL . $this->tableLine(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        return $this->tableLine($row);
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+$/D', $basename)) {
        throw new InvalidArgumentException('Use a simple report basename.');
    }
    $directory = __DIR__ . '/output';
    if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
        throw new RuntimeException('Cannot create output folder.');
    }
    $file = $directory . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($file, $e->export($rows)) === false) {
        throw new RuntimeException('Cannot save report.');
    }
    return $file;
}
