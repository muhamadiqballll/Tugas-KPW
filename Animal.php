<?php

class Animal {
    public $name;
    public $legs = 4;
    public $cold_blooded = "no";

    // Constructor untuk mengisi property $name saat objek dibuat
    public function __construct($name) {
        $this->name = $name;
    }
}

?>