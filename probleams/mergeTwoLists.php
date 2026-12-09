<?pph

we have 2 sorted array
$arr1 = [1, 4, 3, 67, 8, 8];
$arr2 = [3, 5, 8, 1, 3, 5];

merge both array and remove the duplicate values and arrange in ascending order




$arr1 = [1, 4, 3, 67, 8, 8];
$arr2 = [3, 5, 8, 1, 3, 5];

$mnewARr = [];

// Step 1: Merge both arrays
for ($x = 0; $x < count($arr1); $x++) {
    $mnewARr[] = $arr1[$x];
}

for ($x = 0; $x < count($arr2); $x++) {
    $mnewARr[] = $arr2[$x];
}

// Step 2: Remove duplicates
// $newarr = [];

// for ($k = 0; $k < count($mnewARr); $k++) {
//     if (!in_array($mnewARr[$k], $newarr)) {
//         $newarr[] = $mnewARr[$k];
//     }
// }

$newarr = [];

for ($i = 0; $i < count($mnewARr); $i++) {
    $found = false;

    for ($j = 0; $j < count($newarr); $j++) {
        if ($mnewARr[$i] == $newarr[$j]) {
            $found = true;
            break;
        }
    }

    if (!$found) {
        $newarr[] = $mnewARr[$i];
    }
}

// Step 3: Sort in ascending order
for ($y = 0; $y < count($newarr); $y++) {
    for ($z = $y + 1; $z < count($newarr); $z++) {
        if ($newarr[$y] > $newarr[$z]) {
            $temp = $newarr[$y];
            $newarr[$y] = $newarr[$z];
            $newarr[$z] = $temp;
        }
    }
}

echo json_encode($newarr);

?>