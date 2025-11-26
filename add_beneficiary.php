<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fund Transfer</title>
    <style>
        body { box-sizing: border-box; }
        .main { background-color: #EEEEEE; display: flex; justify-content: center; align-items: center; }
        .card { padding: 50px; }
        .lbl { font-size: 18px; margin-bottom: 5px; }
        .inp { width: 250px; height: 30px; border: 2px solid gray; border-radius: 3px; }
        .check, .add, .back { border: none; border-radius: 3px; color: white; padding: 5px 10px; font-size: 17px; cursor: pointer; text-decoration: none; }
        .check { background-color: #40407a; }
        .add { background-color: #34ace0; }
        .back { background-color: #706fd3; display: inline-block; }
        .btn_div { margin-left: 10%; }
        .error_message { color: red; display: flex; justify-content: center; }
    </style>
</head>

<?php
include("../database.php");
session_start();

$error_message = "";
$checked = false;
$account_no = "";
$name = "";

if (isset($_POST['check'])) {
    $account_no = $_POST['account_no'];
    $name = $_POST['name'];

    // Check if account exists (Student Account is default)
    $find = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM account a
        INNER JOIN customer c USING(customer_id)
        WHERE a.account_no = '$account_no'"));

    if ($find) {
        $checked = true;
        $name = $find['first_name'] . " " . $find['last_name'];
    } else {
        $error_message = "Account Not Found";
    }
}

if (isset($_POST['add'])) {
    $account_no = $_POST['account_no'];
    $name = $_POST['name'];
    $my_account = $_SESSION['account'];

    // Check if already in beneficiary list
    $find2 = mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM beneficiary WHERE ben_acc_no = '$account_no'"));
    if ($find2) {
        $error_message = "This account is on your Beneficiary List";
    } else {
        mysqli_query($con,"INSERT INTO beneficiary(source_acc_no, ben_acc_no, ben_name)
                          VALUES ('$my_account','$account_no','$name')");
        $_SESSION['msg'] = "Beneficiary added successfully";
        header("Location: fund_transfer.php");
        exit();
    }
}
?>

<body>
    <div class="d-flex" style="width: 100%; box-sizing: border-box; overflow:hidden;">
        <div>
            <?php include "account_sidebar.php"; ?>
        </div>

        <div style="width: 100%;" class="aaa">
            <div>
                <?php include "account_header.php"; ?>
            </div>
            <div class="main">
                <div class="card">
                    <h3>Add Beneficiary Account</h3>
                    <div class="error_message">
                        <span><?php echo $error_message ?></span>
                    </div>

                    <form method="post">
                        <div class="mt-3 mb-2">
                            <label class="lbl">Account Type</label><br>
                            <select class="inp" name="acc_type" disabled>
                                <option value="3" selected>Student Account</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="lbl">Beneficiary Account Number</label><br>
                            <input class="inp" type="number" name="account_no" value="<?php echo $account_no ?>" required>
                            <input type="submit" value="Check" name="check" class="check">
                        </div>

                        <div class="mb-4">
                            <label class="lbl">Beneficiary Name</label><br>
                            <input class="inp" type="text" name="name" value="<?php echo $name ?>">
                        </div>

                        <div class="btn_div">
                            <input class="add" type="submit" value="Add to Beneficiary List" name="add"
                                style="display:<?php echo $checked ? 'inline' : 'none'; ?>;"><br>
                            <a class="back" href="fund_transfer.php">Back To Transfer Page</a><br><br>
                            <a class="back" style="background-color: black;" href="beneficiary.php">Beneficiary List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
