<?php

class Tigger {

    private static ?Tigger $instance = null;
    private int $roarCounter = 0;

       private function __construct() {
        echo "inventing Tigger once ...";
       }

       public static function getInstance(): Tigger {
        if(self::$instance === null){
            self::$instance = new Tigger();
        }
        return self::$instance;
       }

       public function roar():string {
        $this->roarCounter = $this->roarCounter +1;
        return "Grrr!" . PHP_EOL;
       }
       public function getCounter() : int {
            return  $this->roarCounter; 
       }
}
