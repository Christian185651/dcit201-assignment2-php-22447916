<?php
declare(strict_types=1);
// Name: GBLI CHRISTIAN TETTEH
// Student ID: 22447916
// the interface 

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}