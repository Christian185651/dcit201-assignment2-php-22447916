<?php
// Name: GBLI CHRISTIAN TETTEH
// Student ID: 22447916
// Checkout Payment Methods

// Backed enum
enum Network: string {
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

// Interface
interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}







