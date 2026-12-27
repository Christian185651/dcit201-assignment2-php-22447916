// Mobile Money
<?php
declare(strict_types=1);
class MobileMoney implements PaymentMethod {

    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Invalid mobile money number"
            );
        }
    }

    public function getName(): string {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float {
        return $amount * 0.01;
    }
}