<?php
// require_once '../models/horses.php';

// $horseModel = new Horse();

// $horses = $horseModel->getRandom(10);

// echo "<pre>";
// print_r($horses);
// echo "</pre>";


$numbers = [10, 20, 30];

foreach ($numbers as $n) { $n = $n * 2; }
echo "& なし: ";
print_r($numbers);

echo "<br>";

foreach ($numbers as &$n) { $n = $n * 2; }
unset($n);
echo "& あり: ";
print_r($numbers);
?>