<?php
define("APP_NAME", "Expense Calculator");
define("AUTHOR", "Md Asraful Kabir Sohan");

echo "App Name: " . APP_NAME . "<br>";
print "Author: " . AUTHOR . "<br>";
printf("Welcome to %s by %s<br>", APP_NAME, AUTHOR);

$food = 400;
$transport = 300;
$other = 350;

$total = $food + $transport + $other;
$average = $total / 3;

echo "Total Expense: $total<br>";
echo "Average Expense: $average<br>";

if ($total > 1000) {
    echo "Budget Exceeded<br>";
} else {
    echo "Within Budget<br>";
}

$rangeMsg = ($total > 1000) ? "High Expense" : "Normal Expense";
echo "Ternary: $rangeMsg<br>";

switch (true) {
    case ($total > 1500):
        echo "Expense Range: Very High<br>";
        break;
    case ($total > 1000):
        echo "Expense Range: High<br>";
        break;
    case ($total > 500):
        echo "Expense Range: Medium<br>";
        break;
    default:
        echo "Expense Range: Low<br>";
        break;
}

function calculateTotal($food, $transport, $other) {
    return $food + $transport + $other;
}

function checkBudget($total, $budget = 1000) {
    if ($total > $budget) {
        return "Budget Exceeded";
    } else {
        return "Within Budget";
    }
}

echo "Function Total: " . calculateTotal($food, $transport, $other) . "<br>";
echo "Budget Check: " . checkBudget($total) . "<br>";
?>
