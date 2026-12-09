check prime number:

Description:
Greater than 1 and divisible only by 1 and itself.


example:
131


Answer:

<pre>
<?php

class Solution
{
    function checkPrimeNumber($num)
    {
        if ($num <= 1 || $num % 2 == 0) {
            return false;
        }

        for ($i = 3; $i * $i <= $num; $i += 2) {
            if ($num % $i == 0) {
                return false;
            }
        }

        return true;
    }
}

$solution = new Solution();

print_r($solution->checkPrimeNumber(143) ? "T" : "F");
?>
</pre>
