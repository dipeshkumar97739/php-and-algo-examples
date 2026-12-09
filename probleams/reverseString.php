<h3>reverse string without using the predefine function<h3>

    Answer:

    <?php
    class Solution
    {
      function reverseString($x)
      {
        $i = 0;
        while (isset($x[$i])) {
          $i++;
        }

        for ($y = ($i - 1); $y >= 0; $y--) {
          echo $x[$y];
        }
      }
    }

    $solution = new Solution();
    $solution->reverseString("hello world!");
    ?>