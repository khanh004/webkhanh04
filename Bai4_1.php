<?php
function timMax($arr){
    return max($arr);
}

function timMin($arr){
    return min($arr);
}

function tinhTong($arr){
    return array_sum($arr);
}

function sapXep(&$arr){
    sort($arr);
}

function soTrongMang($arr, $value){
    return in_array($value, $arr);
}

?>