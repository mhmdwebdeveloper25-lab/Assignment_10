<?php

// Question 1
function processNumbers($numbers, $collBackFun) {
    echo "[";
    foreach($numbers as $number) {
        echo $number != COUNT($numbers) ? ($number*2)."," : ($number*2);
    }
    echo "]";
}
processNumbers([1,2,3,4], fn($collBackFun) => $number * 2);
echo "<hr>";


// Question 2
function arrayOperationsPractice($numbers) {

    echo "Array<br>(<br>";
    $count = COUNT($numbers);
    echo "[count] => ".$count."<br>";


    $reverse = array_reverse($numbers, false);
    echo "[reversed] => Array ( ";
    foreach($reverse as $key => $value) {
        echo "[$key] => $value ";
    }
    echo ")<br>";


    $push = array_push($reverse, 10);
    echo "[after_push] => Array ( ";
    foreach($reverse as $key => $value) {
        echo "[$key] => $value ";
    }
    echo ")<br>";


    $pop = array_pop($reverse);
    echo "[popped_value] => ".$pop."<br>";


    $unshift = array_unshift($reverse, 0);
    echo "[after_unshift] => Array ( ";
    foreach($reverse as $key => $value) {
        echo "[$key] => $value ";
    }
    echo ")<br>";
    

    $shift = array_shift($reverse);
    echo "[shifted_value] => ".$shift."<br>";


    $map = array_map(fn($n) => $n*2, $reverse);
    echo "[after_map] => Array ( ";
    foreach($map as $key => $value) {
        echo "[$key] => $value ";
    }
    echo ")<br>";
    

    $filter = array_filter($map, fn($n)=>$n%2==0);
    echo "[after_filter] => Array ( ";
    foreach($map as $key => $value) {
        echo "[$key] => $value ";
    }
    echo ")<br>";
    

    $reduce = array_reduce($filter, fn($carry, $item)=>$carry + $item, 0);
    echo "[sum] => ".$reduce."<br>";
    echo ")";
}
arrayOperationsPractice([1,2,3,4,5]);

?>