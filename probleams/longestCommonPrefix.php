
Write a function to find the longest common prefix string amongst an array of strings.

If there is no common prefix, return an empty string "".

 

Example 1:

Input: strs = ["flower","flow","flight"]
Output: "fl"
Example 2:

Input: strs = ["dog","racecar","car"]
Output: ""
Explanation: There is no common prefix among the input strings.
 

Constraints:

1 <= strs.length <= 200
0 <= strs[i].length <= 200
strs[i] consists of only lowercase English letters if it is non-empty.

Answer:

<pre>
<?php
class Solution {

    /**
     * @param String[] $strs
     * @return String
     */
    function longestCommonPrefix($strs) {
        $firstStr = $strs[0];
        $firstStrLen = $this->strLen($firstStr);

        for($i = 1; isset($strs[$i]); $i++){
            $wordLength = $this->strLen($strs[$i]);
            $word = $strs[$i];
            $lengthWord = 0;
            for($y=0; $y < $wordLength && $y < $firstStrLen; $y++){
                if($firstStr[$y] == $word[$y]){
                  $lengthWord++;
                }else{
                  break;
                }
            }

            $firstStrLen = $lengthWord;
        }

        $newChar = "";
       for($n=0;$n<$firstStrLen;$n++){
          $newChar .= $firstStr[$n];
       }

        return $newChar;
    }

    function strLen($str){
        $i=0;
        while(isset($str[$i])) $i++;
        return $i;
    }
}

$solution = new Solution();
$strs = ["flower","flow","flight"];
$result = $solution->longestCommonPrefix($strs);
echo $result; // Output: "fl"
?>

</pre>