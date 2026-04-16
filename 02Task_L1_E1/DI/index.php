<?php
declare(strict_types=1);

require_once __DIR__. '/VehicleKey.php';
require_once __DIR__. '/Bike.php';
require_once __DIR__. '/Car.php';
require_once __DIR__. '/HouseKey.php';
require_once __DIR__. '/SmartPhone.php';
require_once __DIR__. '/Wallet.php';
require_once __DIR__. '/TransportCard.php';
require_once __DIR__. '/Person.php';

$bike1 = new Bike ();
$car1 = new Car ();
$houseKey1 = new HouseKey();
$smartPhone1 = new SmartPhone();
$wallet1 = new Wallet();
$transportCard1 = new TransportCard();


$jack = new Person("Jack", $houseKey1, $wallet1, $smartPhone1);

echo $jack->setTransportCard($transportCard1);
echo $jack->leaveHome($car1); 

//echo $jack->leaveHome($bike1);