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
     final public function export(array $rows){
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
