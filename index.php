
<!DOCTYPE html>
<html>
<head>
    <title>Future Value Calculator</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <h1>Future Value Calculator</h1>

    <form action="display_results.php" method="post">
        <label>Investment Amount:</label>
        <input type="text" name="investment" required>

        <label>Yearly Interest Rate (%):</label>
        <input type="text" name="interest_rate" required>

        <label>Number of Years:</label>
        <input type="text" name="years" required>

        <input type="submit" value="Calculate">
    </form>
</body>
</html>
