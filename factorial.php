<!DOCTYPE html>
<html>
<head>
    <title>Factorial</title>
</head>
<body>

<h2>Factorial of a Number</h2>

<form method="POST" action="">
    Enter a number:

    <input type="number" name="num" min="0"
    value="<?php
    if (isset($_POST["num"])) {
        echo htmlspecialchars($_POST["num"]);
    }
    ?>" required>

    <input type="submit" value="Calculate">
</form>

<?php
if (isset($_POST["num"])) {
    $n = (int)$_POST["num"];
    $fact = 1;

    for ($i = 1; $i <= $n; $i++) {
        $fact = $fact * $i;
    }

    echo "<h3>Factorial of $n is $fact</h3>";
}
?>

</body>
</html>

