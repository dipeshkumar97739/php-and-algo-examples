Given a string s containing just the characters '(', ')', '{', '}', '[' and ']', determine if the input string is valid.

An input string is valid if:

Open brackets must be closed by the same type of brackets.
Open brackets must be closed in the correct order.
Every close bracket has a corresponding open bracket of the same type.


Example 1:

Input: s = "()"

Output: true

Example 2:

Input: s = "()[]{}"

Output: true

Example 3:

Input: s = "(]"

Output: false

Example 4:

Input: s = "([])"

Output: true

Example 5:

Input: s = "([)]"

Output: false



Constraints:

1 <= s.length <=104
    s consists of parentheses only '()[]{}' .

    <pre>
    <?php

    class Solution
    {

        function isValid($s)
        {
            // manual string length
            $len = 0;
            while (isset($s[$len])) {
                $len++;
            }

            // manual stack
            $stack = [];
            $top = -1; // pointer to top of stack

            for ($i = 0; $i < $len; $i++) {
                $ch = $s[$i];

                // if opening bracket, push manually
                if ($ch == '(' || $ch == '[' || $ch == '{') {
                    $top++;
                    $stack[$top] = $ch;   // push
                } else {
                    // if stack empty → invalid
                    if ($top < 0) return false;

                    // manually get top without array_pop
                    $last = $stack[$top];
                    $top--; // pop manually

                    // check matching pair
                    if (
                        ($ch == ')' && $last != '(') ||
                        ($ch == ']' && $last != '[') ||
                        ($ch == '}' && $last != '{')
                    ) {
                        return false;
                    }
                }
            }

            // stack must be empty
            return $top == -1;
        }

        function isValid2($s)
        {
            $map = ["{" => "}", "[" => "]", "(" => ")"];
            $slen = strlen($s);
            $stack = [];
            $top = -1;

            for ($i = 0; $i < $slen; $i++) {
                $ch = $s[$i];

                if (isset($map[$ch])) {
                    $stack[++$top] = $ch;
                } else {
                    if ($top < 0) return false;

                    $ch2 = $stack[$top--];

                    if ($map[$ch2] != $ch) {
                        return false;
                    }
                }
            }

            return $top < 0;
        }
    }


    $solution = new Solution();

    $case1 = "()[]{}";
    $case2 = "(]";
    $case3 = "([)]";
    $case4 = "{[]}";
    $case5 = "{}()[]";

    echo $solution->isValid($case1) ? "true" : "false";
    echo "\n";
    echo $solution->isValid($case2) ? "true" : "false";
    echo "\n";
    echo $solution->isValid($case3) ? "true" : "false";
    echo "\n";
    echo $solution->isValid($case4) ? "true" : "false";
    echo "\n";
    echo $solution->isValid($case5) ? "true" : "false";

    ?>

    </pre>