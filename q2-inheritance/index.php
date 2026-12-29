<?php
declare(strict_types=1);

// Name: Ignatius Ntow Cobbina Jnr | Student ID: 22457156 | Question: 2

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-01-10');
$milk = new FoodItem('Milk Powder 900g', 85.00, 'FD-002', '2027-06-30');
$charger = new ElectronicItem('HP Laptop Charger', 250.00, 'EL-001', 12);
$phone = new SmartPhone('Samsung Galaxy A17', 2800.00, 'EL-002', 24, 128);

$today = '2026-12-29';

printf("%s\n", $rice->getSummary());
printf("%s\n", $milk->getSummary());
printf("%s\n", $charger->getSummary());
printf("%s\n", $phone->getSummary());
printf("Is Jasmine Rice expired? %s\n", $rice->isExpired($today) ? 'Yes' : 'No');
printf("Is Milk Powder expired? %s\n", $milk->isExpired($today) ? 'Yes' : 'No');

$phone->applyDiscount(10);
printf("After 10%% discount on phone:\n");
printf("%s\n", $phone->getSummary());
printf("SmartPhone instanceof Product: %s\n", $phone instanceof Product ? 'true' : 'false');
printf("Parent class of SmartPhone: %s\n", get_parent_class($phone));
