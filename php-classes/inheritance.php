<?php
class ParentClass {

    public function sayHello() {
        echo "Hello from Parent";
    }
}

class ChildClass extends ParentClass {

}

$obj = new ChildClass();

$obj->sayHello();