
<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Accounting System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>💰 Smart Finance Manager</h2>

<form method="POST" onsubmit="return validateForm()">

    <select name="type" id="type">
        <option value="">Select Type</option>
        <option value="income">Income</option>
        <option value="expense">Expense</option>
    </select>

    <input type="text" name="description" id="desc" placeholder="Description">

    <input type="number" name="amount" id="amount" placeholder="Amount">

    <input type="date" name="transaction_date">

    <button type="submit" name="save">Save Transaction</button>
</form>

<a href="report.php">📊 View Financial Report</a>

</div>

<?php
if (isset($_POST['save'])) {

    $type = $_POST['type'];
    $desc = $_POST['description'];
    $amount = $_POST['amount'];

    // Prepared statement (safer)
    $stmt = $conn->prepare("INSERT INTO transactions (type, description, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $type, $desc, $amount);

    if ($stmt->execute()) {
        echo "<script>alert('Transaction Saved Successfully!');</script>";
    } else {
        echo "<script>alert('Error saving data!');</script>";
    }

    $stmt->close();
}
?>

<script src="script.js"></script>

</body>
</html>