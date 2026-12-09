Given an integer x, return true if x is a palindrome, and false otherwise.

 

Example 1:

Input: x = 121
Output: true
Explanation: 121 reads as 121 from left to right and from right to left.
Example 2:

Input: x = -121
Output: false
Explanation: From left to right, it reads -121. From right to left, it becomes 121-. Therefore it is not a palindrome.
Example 3:

Input: x = 10
Output: false
Explanation: Reads 01 from right to left. Therefore it is not a palindrome.
 

Constraints:

-231 <= x <= 231 - 1
 

Follow up: Could you solve it without converting the integer to a string?


Answer:

<pre>
<?php

class Solution {


    function isPalindromeNumber($num) {

    // Negative numbers are not palindrome
    if ($num < 0) return false;

    $original = $num;
    $reverse = 0;

    while ($num > 0) {
        $digit = $num % 10;       // get last digit
        echo "Digit: " . $digit . PHP_EOL;
        $reverse = $reverse * 10 + $digit; // build reverse number
        echo "Reverse: " . $reverse . PHP_EOL;
        $num = (int)($num / 10);  // remove last digit
        echo "Num: " . $num . PHP_EOL;
    }

    return $reverse === $original;
}

}

$solution = new Solution();

$nums = [121, 345, 424];
 foreach ($nums as $n) {
    echo $n . " is " . ($solution->isPalindromeNumber($n) ? "Palindrome" : "Not Palindrome") . PHP_EOL;
}

?>
</pre>