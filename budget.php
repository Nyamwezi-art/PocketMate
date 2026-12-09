<?php
session_start();
include __DIR__ . "/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$month = date("F Y");

/* SAVE BUDGET */
if (isset($_POST['set_budget'])) {

    $amount = $_POST['amount'];

    $check = $conn->query("
        SELECT * FROM budgets 
        WHERE user_id=$user_id AND month='$month'
    ");

    if ($check->num_rows > 0) {
        $conn->query("
            UPDATE budgets 
            SET amount='$amount'
            WHERE user_id=$user_id AND month='$month'
        ");
    } else {
        $conn->query("
            INSERT INTO budgets (user_id, month, amount)
            VALUES ('$user_id', '$month', '$amount')
        ");
    }
}

/* GET BUDGET */
$budget = $conn->query("
    SELECT amount FROM budgets 
    WHERE user_id=$user_id AND month='$month'
")->fetch_assoc()['amount'] ?? 0;

/* GET EXPENSES */
$expense = $conn->query("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE user_id=$user_id 
    AND type='expense'
")->fetch_assoc()['total'] ?? 0;

$remaining = $budget - $expense;
?>
<h2>💰 Budget for <?php echo $month; ?></h2>

<form method="POST">
    <input type="number" name="amount" placeholder="Set monthly budget" required>
    <button name="set_budget">Save Budget</button>
</form>

<hr>

<h3>📊 Budget: <?php echo $budget; ?></h3>
<h3>📉 Spent: <?php echo $expense; ?></h3>
<h3>💵 Remaining: <?php echo $remaining; ?></h3>

<?php if ($remaining < 0) { ?>
    <h2 style="color:red;">⚠️ You are overspending!</h2>
<?php } elseif ($remaining < ($budget * 0.2)) { ?>
    <h2 style="color:orange;">⚠️ Low budget remaining!</h2>
<?php } else { ?>
    <h2 style="color:green;">✅ You are on track</h2>
<?php } ?>

<br>

<a href="dashboard.php">Back to Dashboard</a>