<?php
session_start();
include __DIR__ . "/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['add'])) {

    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $note = $_POST['note'];

    $conn->query("
        INSERT INTO transactions (user_id,type,amount,category,note)
        VALUES ('$user_id','$type','$amount','$category','$note')
    ");

    header("Location: dashboard.php");
    exit();
}
?>

<form method="POST">
<select name="type">
<option value="income">Income</option>
<option value="expense">Expense</option>
</select>

<input name="amount" placeholder="Amount">
<input name="category" placeholder="Category">
<input name="note" placeholder="Note">

<button name="add">Save</button>
</form>