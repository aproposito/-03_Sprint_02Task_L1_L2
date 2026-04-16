<?php
declare(strict_types=1);

class ManualDishWasher {
    private string $dish;
    private string $soap;
    private string $water;

    public function __construct (string $dish, string $soap, string $water){
        $this->dish = $dish;
        $this->soap = $soap;
        $this->water = $water;
    }
    public function getDish (): string{
        return "Getting a ". $this->dish ."<br>";
    }
    public function latheringDishes (): string {
        return "Lathering " . $this->dish. "with " . $this->soap ."<br>";
    }
    public function rinsingDishes (): string {
        return "Rinsing " . $this->dish. "with " . $this->water ."<br>";
    }
    public function dryingDishes (): string {
        return "Drying ". $this->dish ."<br>";
    }
    public function getSoap():string {
        return $this->soap; 
    }
}