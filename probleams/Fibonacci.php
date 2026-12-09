Fibonacci Series
The Fibonacci series is a sequence where each number is the sum of the previous two numbers.

<pre>

<?php

class Solution {

    /**
     * @param Integer $n
     * @return Integer
     */
    function fib($n) {
        if ($n <= 1) {
            return $n;
        }
        
        $a = 0;
        $b = 1;
        
        for ($i = 2; $i <= $n; $i++) {
            $temp = $a + $b;
            $a = $b;
            $b = $temp;
        }
        
        return $b;
    }

    function fib2($n) {
        if ($n <= 1) {
            return $n;
        }

        $temp = 0;
        $a = 0;
        $b = 1;
        
        for ($i = 2; $i <= $n; $i++) {
          $temp = $a + $b;
          $a = $b;
          $b = $temp;
        }
        
        return $b;
    }
}

$solution = new Solution();
$n = 10;
echo "Fibonacci of " . $n . " is: " . $solution->fib2($n);

?>

</pre>