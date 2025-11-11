<?php
session_start();

if (isset($_POST['submit'])) {
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['budget'] = $_POST['budget'];
}

if (isset($_POST['delete'])) {
    session_destroy();
    echo "Session deleted!<br>";
}
?>

<form method="post">
    Name: <input type="text" name="name" required><br>
    Budget: <input type="number" name="budget" required><br>
    <input type="submit" name="submit" value="Save Session">
    <input type="submit" name="delete" value="Delete Session">
</form>

<?php
if (isset($_SESSION['name'])) {
    echo "Welcome, {$_SESSION['name']}! Your budget is {$_SESSION['budget']}.<br>";
}

function recursiveSum($arr) {
    if (empty($arr)) return 0;
    return array_shift($arr) + recursiveSum($arr);
}

$numbers = [100, 200, 300];
echo "Recursive Sum: " . recursiveSum($numbers) . "<br>";

function applyDiscount($amount, $callback) {
    return $callback($amount);
}

$discounted = applyDiscount(1000, function($x) { return $x * 0.9; });
echo "Discounted Amount: $discounted<br>";

function divide($a, $b) {
    try {
        if ($b == 0) {
            throw new Exception("Division by zero!");
        }
        $result = $a / $b;
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "<br>";
        $result = null;
    } finally {
        echo "Division attempt finished.<br>";
    }
    return $result;
}

echo "Division Result: " . divide(10, 2) . "<br>";
echo "Division Result: " . divide(10, 0) . "<br>";
?>
