<?php
$expenses = [
    "food" => 400,
    "transport" => 300,
    "other" => 350
];

array_push($expenses, 200);
array_pop($expenses);

$moreExpenses = ["entertainment" => 150, "utilities" => 250];
$merged = array_merge($expenses, $moreExpenses);

$totalSum = array_sum($merged);
echo "Total Sum of Expenses: $totalSum<br>";

$expenseStr = "100,200,300";
$expenseArr = explode(",", $expenseStr);
print_r($expenseArr);
echo "<br>";

$backToStr = implode("-", $expenseArr);
echo "Expenses String: $backToStr<br>";

$str = "expense report";
echo strtoupper($str) . "<br>";
echo "Length: " . strlen($str) . "<br>";
echo "Substring: " . substr($str, 0, 7) . "<br>";
echo str_replace("report", "summary", $str) . "<br>";

$file = "expenses.txt";
file_put_contents($file, "Food:400\nTransport:300\nOther:350\n");
file_put_contents($file, "Entertainment:200\n", FILE_APPEND);
echo nl2br(file_get_contents($file));
?>
