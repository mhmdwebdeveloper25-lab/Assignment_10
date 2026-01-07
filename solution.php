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

?>