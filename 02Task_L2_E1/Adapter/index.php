<?php

declare (strict_types=1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__. '/BirdInterface.php';
require_once __DIR__. '/Duck.php';
require_once __DIR__. '/Turkey.php';
require_once __DIR__.'/TurkeyAdapter.php';


$duck = new Duck ();
$turkey = new TurkeyAdapter(new Turkey());


echo  $duck->quack(). ". I'm a duck and ".  $duck->fly() . "<br>";
echo  $turkey->quack(). ". I'm a turkey and ".  $turkey->fly();