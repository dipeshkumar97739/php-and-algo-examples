<?php

abstract class Shape
{
  abstract public function area(): float;
  public function length(): float
  {
    return 2.5;
  }

  public function getDuplicateNumber($arr)
  {
    $i = 0;
    while (isset($arr[$i])) $i++;
    $dup = [];

    for ($a = 0; $a < $i; $a++) {
      if (isset($dup[$arr[$a]])) {
        $dup[$arr[$a]]++;
      } else {
        $dup[$arr[$a]] = 1;
      }
    }

    return $dup;
  }

  public function getSortedNumber($arr)
  {
    $i = 0;
    while (isset($arr[$i])) $i++;

    $newarr = [];

    for ($a = 0; $a < $i; $a++) {
      for ($b = 0; $b < $i; $b++) {
        if ($arr[$a] > $arr[$b]) {
          $tmp = $arr[$a];
          $arr[$a] = $arr[$b];
          $arr[$b] = $tmp;
        }
      }
    }

    return $arr;
  }

  public function getReverseStr($str)
  {
    $i = 0;
    while (isset($str[$i])) $i++;

    for ($a = $i - 1; $a > 0; $a--) {
      echo $str[$a];
    }
  }
}


class building extends Shape
{

  function area(): float
  {
    return 9.2;
  }

  function length(): float
  {
    return 1.4;
  }
}

$build = new building();
// print_r($build->getDuplicateNumber([2,4,6,1,3,1,4,2,9,6,2]));
// print_r($build->getSortedNumber([2,4,6,1,3,1,4,2,9,6,2]));
$build->getReverseStr("hello world!");


// enum Status: string {
//     case ACTIVE = 'active';
//     case INACTIVE = 'inactive';
// }

// print_r(Status::ACTIVE->value);

enum Status
{
  case ACTIVE;
  case INACTIVE;
}

echo Status::ACTIVE->name;
