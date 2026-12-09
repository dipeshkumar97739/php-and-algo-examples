<?php

// trait Logger {

//     public function log() {
//         echo "Logging activity";
//     }
// }

// class User {
//     use Logger;
// }

// class Order {
//     use Logger;

//     public function log() {
//         echo "Logging order activity";
//     }
// }

// // $user = new User();
// // $user->log();

// $order = new Order();
// $order->log();


trait Logger {
    public function log() {
        echo "Trait log method";
    }
}

class User {
    use Logger {
        Logger::log as traitLog;
    }

    public function log() {
        $this->traitLog();

        echo " Class log method";
    }
}

$user = new User();
$user->log();
?>