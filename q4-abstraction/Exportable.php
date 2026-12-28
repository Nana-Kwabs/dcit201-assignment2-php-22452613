<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 4: Abstraction in PHP

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
