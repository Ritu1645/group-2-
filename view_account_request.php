<?php
include("../database.php");
session_start();

$account_no = $_GET['account_no'];
$error_message = "";

// Accept account: only update status
if (isset($_POST["accept"])) {
    $query2 = "UPDATE account 
               SET status = 'active'
               WHERE account_no = '$account_no'";
    mysqli_query($con, $query2);
    $_SESSION['msg'] = "Account accepted successfully";
    header("Location: account_request.php");
    exit();
}

// Reject account: delete the account
if (isset($_POST['reject'])) {
    $query2 = "DELETE FROM account 
               WHERE account_no = '$account_no'";
    mysqli_query($con, $query2);
    $_SESSION['msg'] = "Account rejected successfully";
    header("Location: account_request.php");
    exit();
}

// Fetch account + customer info (without acc_type)
$query = "SELECT * 
          FROM account
          INNER JOIN customer USING(customer_id)
          WHERE account_no = '$account_no'";

$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Account Request</title>
<style>
.btndiv { display: flex; margin-left: 80px; margin-top: 20px; }
.container { margin-top: 20px; }
.container div { width: 630px; display: flex; height: 35px; }
.f_label { border-left: 2px solid; border-right: 2px solid; border-top: 2px solid; width: 130px; padding-left: 10px; display: flex; align-items: center; font-weight: bold; }
.s_label { border-right: 2px solid; border-top: 2px solid; width: 500px; padding-left: 10px; display: flex; align-items: center; }
.btndiv span { margin-left: 20px; margin-top: 5px; font-size: 15px; color: red; }
.btn { padding: 8px 15px; font-weight: bold; border: none; border-radius: 5px; cursor: pointer; }
.btn-success { background-color: #2ecc71; color: white; }
.btn-danger { background-color: #e74c3c; color: white; margin-left: 10px; }
</style>
</head>
<body>

<div>
<?php include "officer_header.php"; ?>
</div>

<div class="d-flex">
    <div>
        <?php include "officer_sidebar.php"; ?>
    </div>

    <div class="main">
        <div class="container">
            <div>
                <label class="f_label">Name</label>
                <label class="s_label"><?php echo $row['first_name'] . " " . $row['last_name']; ?></label>
            </div>
            <div>
                <label class="f_label">Customer Id</label>
                <label class="s_label"><?php echo $row['customer_id']; ?></label>
            </div>
            <div>
                <label class="f_label">NID</label>
                <label class="s_label"><?php echo $row['nid']; ?></label>
            </div>
            <div>
                <label class="f_label">Phone</label>
                <label class="s_label"><?php echo $row['phone']; ?></label>
            </div>
            <div>
                <label class="f_label">Email</label>
                <label class="s_label"><?php echo $row['email']; ?></label>
            </div>
            <div>
                <label class="f_label">Gender</label>
                <label class="s_label"><?php echo $row['gender']; ?></label>
            </div>
            <div>
                <label class="f_label">Division</label>
                <label class="s_label"><?php echo $row['division']; ?></label>
            </div>
            <div>
                <label class="f_label">District</label>
                <label class="s_label"><?php echo $row['district']; ?></label>
            </div>
            <div style="border-bottom: 2px solid;">
                <label class="f_label">Address</label>
                <label class="s_label"><?php echo $row['address']; ?></label>
            </div>
        </div>

        <form method="post">
            <div class="container btndiv">
                <input class="btn btn-success" type="submit" value="Accept" name="accept">
                <input class="btn btn-danger" type="submit" value="Reject" name="reject">
                <span><?php echo $error_message; ?></span>
            </div>
        </form>
    </div>
</div>

</body>
</html>
