<?php
declare(strict_types=1);
require_once __DIR__ . '/Tigger.php';

$tigger = Tigger::getInstance();
$tigger2 = Tigger::getInstance();

echo "<br>";
echo $tigger->roar() .PHP_EOL;
echo $tigger->roar();
echo $tigger->roar() .PHP_EOL;
echo $tigger->roar();

echo "<br>";
echo "Roar's numbers: ". $tigger->getCounter();
echo "<br>";
var_dump($tigger === $tigger2);