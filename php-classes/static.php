<?php

class A {
    public static function test() {
        return self::getName();
    }

    public static function getName() {
        return "A";
    }
}

class B extends A {
    public static function getName() {
        return "B";
    }
}

echo B::test();

?>