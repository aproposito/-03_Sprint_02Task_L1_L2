<?php
declare(strict_types=1);

class TurkeyAdapter implements BirdInterface {
    
    private Turkey $turkey; 

    public function __construct(Turkey $turkey) {
        $this->turkey = $turkey;
    }
    public function quack(): string {
        return $this->turkey->gobble();
    }
    public function fly(): string { 
         $result = "";

        for ($i=0; $i<5; $i++) {
           $result = $result . $this->turkey->fly();
        }
        return $result;
    }


}