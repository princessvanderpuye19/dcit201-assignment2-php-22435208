<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 4 (abstraction)
 */

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
    
}
