<?php

// Ededin tek ya cut olmasi
function oddEvenChecker(int $number)
{
    if ($number % 2 != 0) {
        return "$number Tekdir";
    } else return "$number Cutdur";
}

echo oddEvenChecker(3);

// Eyni anda 3 ve 5-e bolunme

function isDivided(int $number)
{
    if ($number % 3 == 0 && $number % 5 == 0) {
        return "$number 3 ve 5-e bolunur";
    } else return "$number 3 ve 5-e bolunmur";
}

echo "<br>" . isDivided(16);

// Array elementleri cemi

$numbers = [5, 4, 3, 7, 10, 12];

function calculateSum(array $arr)
{
    $sum = 0;
    for ($i = 0; $i < count($arr); $i++) {
        $sum += $arr[$i];
    }

    return $sum;
}

echo "<br>Cem: " . calculateSum($numbers);

// Array elementleri hasili

function calculateProduct(array $arr)
{
    $product = 1;
    for ($i = 0; $i < count($arr); $i++) {
        $product *= $arr[$i];
    }

    return $product;
}

echo "<br>Hasil: " . calculateProduct($numbers);

// Array elementlerin ededi ortasi

function calculateAverage(array $arr)
{
    $sum = 0;
    for ($i = 0; $i < count($arr); $i++) {
        $sum += $arr[$i];
    }

    return $sum / count($arr);
}

echo "<br>Ededi orta: " . calculateAverage($numbers);

// Array elementlerinin hendesi ortasi

function calculateGeometricalProduct(array $arr)
{
    $product = 1;
    for ($i = 0; $i < count($arr); $i++) {
        $product *= $arr[$i];
    }

    return pow($product, 1 / count($arr));
}

echo "<br>Hendesi orta: " . calculateGeometricalProduct($numbers);

// Ededin sade olmasi

function checkPrime(int $number)
{
    $isPrime = true;
    for ($i = 2; $i < $number; $i++) {
        if($number % $i == 0){
            $isPrime = false;
            break;
        }
    }

    if($isPrime){
        return "<br>$number Sadedir";
    } else return "<br>$number Sade deyil";
}

echo checkPrime(12);

// Ededin faktoriali

function calculateFactorial($number)
{
    $factorial = 1;
    for ($i = 1; $i <= $number; $i++) {
        $factorial *= $i;
    }

    return "<br>$number faktoriali: $factorial";
}

echo calculateFactorial(5);

function calculateHeron(int $a, int $b, int $c){
    $P = ($a + $b + $c)/2;
    $S = sqrt($P*($P-$a)*($P-$b)*($P-$c));

    return "<br> $a , $b ve $c terefli ucbucagin Heronla sahesi: $S";
}

echo calculateHeron(6, 8, 10);