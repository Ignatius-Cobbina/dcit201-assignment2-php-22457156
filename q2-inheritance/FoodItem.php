<?php
declare(strict_types=1);

// Name: Ignatius Ntow Cobbina Jnr | Student ID: 22457156 | Question: 2

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        if (!self::isValidDate($expiryDate)) {
            throw new InvalidArgumentException('Expiry date must be a valid date in Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        if (!self::isValidDate($today)) {
            throw new InvalidArgumentException('Today must be a valid date in Y-m-d format.');
        }

        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }

    private static function isValidDate(string $date): bool
    {
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsedDate !== false && $parsedDate->format('Y-m-d') === $date;
    }
}
