
<?php
$investment = filter_input(INPUT_POST, 'investment', FILTER_VALIDATE_FLOAT);
$interest_rate = filter_input(INPUT_POST, 'interest_rate', FILTER_VALIDATE_FLOAT);
$years = filter_input(INPUT_POST, 'years', FILTER_VALIDATE_INT);

if ($investment === false || $investment === null) {
    echo "Investment must be a valid number.";
    exit;
}

if ($investment <= 0) {
    echo "Investment must be greater than zero.";
    exit;
}

if ($interest_rate === false || $interest_rate === null ||
    $interest_rate <= 0 || $interest_rate > 15) {
    echo "Rate must be greater than zero and less than or equal to 15.";
    exit;
}

if ($years === false || $years === null ||
    $years <= 0 || $years > 50) {
    echo "Years must be greater than zero and less than or equal to 50.";
    exit;
}

$future_value = $investment * pow(1 + $interest_rate / 100, $years);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Future Value Results</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <h1>Future Value Results</h1>

    <p>Investment Amount:
        $<?php echo number_format($investment, 2); ?>
    </p>

    <p>Yearly Interest Rate:
        <?php echo $interest_rate; ?>%
    </p>

    <p>Number of Years:
        <?php echo $years; ?>
    </p>

    <p>Future Value:
        $<?php echo number_format($future_value, 2); ?>
    </p>

    <p>
        This calculation was done on
        <?php echo date("d/m/Y"); ?>.
    </p>

    <a href="index.php">Go Back</a>
</body>
</html>
