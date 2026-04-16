<?php
declare(strict_types=1);

class AutomaticDishWasherFacade {
    private ManualDishWasher $manual_dish_washer;

    public function __construct(ManualDishWasher $manual_dish_washer){
        $this->manual_dish_washer = $manual_dish_washer;
    }
    public function switchOnDishWasher(): string{
        $result = "";
        $result .= $this->manual_dish_washer->getDish();
        $result .= $this->manual_dish_washer->latheringDishes();
        $result .= $this->manual_dish_washer->rinsingDishes();
        $result .= $this->manual_dish_washer->dryingDishes();

        return $result;
    }
    public function addSoap(): string {
        return "Adding ". $this->manual_dish_washer->getSoap(); 
    }

}