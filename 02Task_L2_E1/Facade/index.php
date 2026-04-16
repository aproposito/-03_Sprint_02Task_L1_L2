<?php

declare(strict_types=1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/ManualDishWasher.php';
require_once __DIR__ . '/AutomaticDishWasherFacade.php';

$manual_dish_washer = new ManualDishWasher("dish", "soap", "water");
$washDisher1 = new AutomaticDishWasherFacade($manual_dish_washer);

echo $washDisher1->addSoap() . "<br>";
echo $washDisher1->switchOnDishWasher();
