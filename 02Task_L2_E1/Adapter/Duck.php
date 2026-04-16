<?php

class Duck implements BirdInterface {

       public function quack(): string {
              return "Quack \n";
       }

       public function fly(): string {
              return "I'm flying <br>";
       }
}