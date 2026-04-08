<?php

declare(strict_types=1);

include_once 'Sort.php';

$arr = [5,1,8,3,7,1,3,2];

Sort::Quicksort($arr, 0, count($arr)-1);
var_dump($arr);



// [UNRELATED] Notes:
// walk through array from left, until you find something that's bigger than pivot
// same for right, but lower than
// swap these items
// 'Swap bigger with smaller'
// If they cross, then it has to stop. No further steps will be possible
// Swap first small one from the right. 
