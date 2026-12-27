<?php
// Name: GBLI CHRISTIAN TETTEH
// Student ID: 22447916
// Checkout Payment Methods
declare(strict_types=1);


// Interface
interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}







