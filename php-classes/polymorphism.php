<?php
class Animal {

    public function sound() {
        echo "Animal sound";
    }
}

class Dog extends Animal {

    public function sound() {
        echo "Bark";
    }
}

class Cat extends Animal {

    public function sound() {
        echo "Meow";
    }
}

$dog = new Dog();
$cat = new Cat();

$dog->sound(); // Bark
$cat->sound(); // Meow