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
        return "Generated on <$date>";
    }
}
