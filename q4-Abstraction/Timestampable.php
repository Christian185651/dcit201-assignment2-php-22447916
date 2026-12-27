<?php
// Name: GBLI CHRSITIAN TETTEH
// Student ID:22447916
// TRAITS

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}