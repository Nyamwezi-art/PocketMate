<?php
session_start();
include __DIR__ . "/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* TOTALS */
$income = $conn->query("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE user_id=$user_id AND type='income'
")->fetch_assoc()['total'] ?? 0;

$expense = $conn->query("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE user_id=$user_id AND type='expense'
")->fetch_assoc()['total'] ?? 0;

$balance = $income - $expense;

/* MONTH */
$month = date('Y-m');

$income_month = $conn->query("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE user_id=$user_id 
    AND type='income'
    AND DATE_FORMAT(created_at, '%Y-%m') = '$month'
")->fetch_assoc()['total'] ?? 0;

$expense_month = $conn->query("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE user_id=$user_id 
    AND type='expense'
    AND DATE_FORMAT(created_at, '%Y-%m') = '$month'
")->fetch_assoc()['total'] ?? 0;

$balance_month = $income_month - $expense_month;

/* RECENT */
$recent = $conn->query("
    SELECT * FROM transactions 
    WHERE user_id=$user_id 
    ORDER BY created_at DESC 
    LIMIT 5
");

/* CATEGORY */
$cat_labels = [];
$cat_values = [];

$cat_result = $conn->query("
    SELECT category, SUM(amount) AS total
    FROM transactions
    WHERE user_id=$user_id AND type='expense'
    GROUP BY category
");

while ($row = $cat_result->fetch_assoc()) {
    $cat_labels[] = $row['category'];
    $cat_values[] = $row['total'];
}

/* SMART INSIGHTS */
$insight = [];
<div class="section">
    <h3>🔔 Budget Status</h3>

    <?php if ($budget > 0) { ?>
        <p>Monthly Budget: <?php echo $budget; ?></p>
        <p><?php echo $budget_alert; ?></p>
    <?php } else { ?>
        <p>⚠️ No budget set for this month.</p>
    <?php } ?>
</div>

if ($income == 0 && $expense == 0) {
    $insight[] = "💡 Start tracking your money.";
}

if ($expense > $income && $income > 0) {
    $insight[] = "⚠️ You are spending more than you earn.";
}

if ($income > 0 && $expense > ($income * 0.7)) {
    $insight[] = "⚠️ You have used over 70% of your income.";
}

if ($balance < 500 && $income > 0) {
    $insight[] = "⚠️ Low balance warning!";
}

if ($income > 0 && $expense < ($income * 0.5)) {
    $insight[] = "✅ Great saving habits this month!";
}

if (empty($insight)) {
    $insight[] = "📊 Your finances look stable.";
}
$budget = $conn->query("
    SELECT amount FROM budgets 
    WHERE user_id=$user_id 
    AND month='$month'
")->fetch_assoc()['amount'] ?? 0;

$budget_alert = "";

if ($budget > 0 && $expense_month > $budget) {
    $budget_alert = "🚨 You have exceeded your monthly budget!";
} elseif ($budget > 0 && $expense_month > ($budget * 0.8)) {
    $budget_alert = "⚠️ You are close to your budget limit.";
} elseif ($budget > 0) {
    $budget_alert = "✅ You are within your budget.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>PocketMate</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.topbar{
    background:#111;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.topbar a{
    color:white;
    margin-left:10px;
    text-decoration:none;
}

.main{
    padding:15px;
}

.cards{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.card{
    flex:1;
    min-width:120px;
    background:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.income{background:#2196F3;color:white;}
.expense{background:#f44336;color:white;}
.balance{background:#4CAF50;color:white;}

.section{
    margin-top:20px;
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,0.05);
}

a.action{
    margin-left:10px;
    text-decoration:none;
    font-size:13px;
}

.edit{color:#2196F3;}
.delete{color:#f44336;}

@media(max-width:768px){
    .cards{
        flex-direction:column;
    }
}
</style>

</head>

<body>

<div class="topbar">
    <div><b>PocketMate</b></div>
    <div>
        <a href="dashboard.php">Home</a>
        <a href="add_transaction.php">Add</a>
        <a href="budget.php">Budget</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="main">

<h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>

<!-- SMART INSIGHTS -->
<div class="section">
    <h3>🧠 Smart Insights</h3>
    <?php foreach ($insight as $msg) { ?>
        <p><?php echo $msg; ?></p>
    <?php } ?>
</div>

<!-- MAIN CARDS -->
<div class="cards">

    <div class="card income">
        Income<br><?php echo $income; ?>
    </div>

    <div class="card expense">
        Expense<br><?php echo $expense; ?>
    </div>

    <div class="card balance">
        Balance<br><?php echo $balance; ?>
    </div>

</div>

<!-- MONTHLY -->
<div class="section">
    <h3>📅 This Month</h3>

    <div class="cards">

        <div class="card income">Income<br><?php echo $income_month; ?></div>
        <div class="card expense">Expense<br><?php echo $expense_month; ?></div>
        <div class="card balance">Balance<br><?php echo $balance_month; ?></div>

    </div>
</div>

<!-- BAR CHART -->
<div class="section">
    <h3>📊 Income vs Expense</h3>
    <canvas id="barChart"></canvas>
</div>

<!-- PIE CHART -->
<div class="section">
    <h3>🍕 Spending by Category</h3>
    <canvas id="pieChart"></canvas>
</div>

<!-- RECENT -->
<div class="section">
    <h3>🧾 Recent Transactions</h3>

    <?php while ($row = $recent->fetch_assoc()) { ?>
        <p>
            <?php echo $row['type']; ?> - 
            <?php echo $row['amount']; ?> 
            (<?php echo $row['category']; ?>)

            <a class="action edit" href="edit_transaction.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>

            <a class="action delete" href="delete_transaction.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">❌ Delete</a>
        </p>
    <?php } ?>
</div>

</div>

<!-- CHARTS -->
<script>
const income = <?php echo $income; ?>;
const expense = <?php echo $expense; ?>;

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Income', 'Expense'],
        datasets: [{
            data: [income, expense],
            backgroundColor: ['#2196F3', '#f44336']
        }]
    }
});

new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($cat_labels); ?>,
        datasets: [{
            data: <?php echo json_encode($cat_values); ?>,
            backgroundColor: ['#ff6384','#36a2eb','#ffce56','#4bc0c0','#9966ff','#ff9f40']
        }]
    }
});
</script>

</body>
</html> 