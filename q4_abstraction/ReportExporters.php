<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 4
declare(strict_types=1);
//Interface
interface Exportable 
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
//Trait
trait Timestampable 
{
    public function stamp(string $date): string{
        return "Generated on" .$date;
    }
}
abstract class ReportExporter implements Exportable {
     use Timestampable;
     public function __construct(private string $date, private string $title){}
     abstract protected function formatHeader(array $columns): string;
      abstract protected function formatRow(array $row): string;
      protected function formatFooter(int $count): string{
        return "Total records: {$count} | " . $this->stamp($this->date);
     }
     final public function export(array $rows): string{
  if (empty($rows)) {
            return $this->title . "\n" . $this->formatFooter(0);
        }
        $columns = array_keys($rows[0]);
        $lines = [];

        $lines[] = $this->title;
        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}
class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row);
    }
}
class MarkdownExporter extends ReportExporter{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatTitle(): string
    {
        return "# {$this->title}";
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $header . "\n" . $separator;
    }
     protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }
}
 function saveReport(Exportable $e, array $rows, string $basename): string{

    $dir = 'output';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filepath = "{$dir}/{$basename}.{$e->getFileExtension()}";
    file_put_contents($filepath, $e->export($rows));

    return $filepath;
}
