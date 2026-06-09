
<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Financial Report</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>📊 Financial Report</h2>

<?php
$result = $conn->query("SELECT * FROM transactions");

$income = 0;
$expense = 0;
?>

<!-- Summary Cards -->
<<div class="container">

<h2>📊 Financial Report Dashboard</h2>

<div class="card">
    <div class="box income">
        Income<br>
        <?php echo $income; ?>
    </div>

    <div class="box expense">
        Expense<br>
        <?php echo $expense; ?>
    </div>

    <div class="box profit">
        Profit<br>
        <?php echo ($income - $expense); ?>
    </div>
</div>

<!-- Table -->
<table border="1" width="100%" cellpadding="8" style="border-collapse:collapse;">
<tr style="background:#f2f2f2;">
    <th>Description</th>
    <th>Type</th>
    <th>Amount</th>
    <th>Date</th>
</tr>

<?php
while ($row = $result->fetch_assoc()) {

    echo "<tr>
    <td>{$row['description']}</td>
    <td>{$row['type']}</td>
    <td>{$row['amount']}</td>
    <td>{$row['transaction_date']}</td>
</tr>";

    if ($row['type'] == "income") {
        $income += $row['amount'];
    } else {
        $expense += $row['amount'];
    }
}
?>

</table>

<?php $profit = $income - $expense; ?>

<script>
// simple dynamic update (optional UI boost)
document.addEventListener("DOMContentLoaded", function () {
    console.log("Report loaded successfully");
});
</script>

<!-- Final Summary -->
<hr>

<h3 style="color:green;">Total Income: <?php echo $income; ?></h3>
<h3 style="color:red;">Total Expense: <?php echo $expense; ?></h3>

<h2 style="color:blue;">
    Profit / Loss: <?php echo $profit; ?>
</h2>

<br>

<a href="index.php">⬅ Back to Entry Page</a>

</div>

</body>
</html>