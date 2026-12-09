<?php
session_start();
include __DIR__ . "/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$data = $conn->query("
    SELECT * FROM transactions 
    WHERE id=$id AND user_id=$user_id
")->fetch_assoc();

if (isset($_POST['update'])) {

    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $note = $_POST['note'];

    $conn->query("
        UPDATE transactions 
        SET type='$type', amount='$amount', category='$category', note='$note'
        WHERE id=$id AND user_id=$user_id
    ");

    header("Location: dashboard.php");
    exit();
}
?>

<h2>Edit Transaction</h2>

<form method="POST">

<select name="type">
    <option value="income" <?php if($data['type']=='income') echo 'selected'; ?>>Income</option>
    <option value="expense" <?php if($data['type']=='expense') echo 'selected'; ?>>Expense</option>
</select><br><br>

<input name="amount" value="<?php echo $data['amount']; ?>"><br><br>

<input name="category" value="<?php echo $data['category']; ?>"><br><br>

<input name="note" value="<?php echo $data['note']; ?>"><br><br>

<button name="update">Update</button>

</form>
