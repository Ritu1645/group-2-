<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fund Transfer</title>

    <style>
        body {
            box-sizing: border-box;
        }

        .main {
            background-color: #EEEEEE;
            display: flex;
            justify-content: center;
        }

        .cnt {
            margin-top: 100px;
            width: 400px;
        }

        .btn-success {
            margin-top: 15px;
        }

        .form-label {
            font-size: 20px;
        }

        .container span {
            color: red;
            font-size: 15px;
            margin-left: 10px;
        }

        .add_ben {
            border: none;
            font-size: 20px;
            background-color: #3498db;
            color: white;
            padding: 5px 10px;
            border: 2px double #7f8c8d;
            cursor: default;
        }

        .transfer {
            border: none;
            background-color: #0fb9b1;
            padding: 5px 20px;
            border-radius: 3px;
            font-size: 20px;
            color: #f1f2f6;
            margin-left: 25%;
            margin-top: 20px;
        }
    </style>
</head>

<?php
include("../database.php");
session_start();

$account_no = $_SESSION['account'];

// Fetch current account info
$account = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM account WHERE account_no='$account_no'"));

if (isset($_POST['transfer'])) {

    $receiver_account = mysqli_real_escape_string($con, $_POST['account']);
    $amount = floatval($_POST['amount']); // ensure numeric

    // Check for sufficient balance
    if ($amount > $account['balance']) {
        echo "<script>alert('Insufficient Balance');</script>";
    } else {
        // Start transaction
        mysqli_begin_transaction($con);
        try {
            // Insert transfer record
            $sql_insert = "INSERT INTO `transfer_money` (sender_id, receiver_id, amount, transfer_date_time)
                           VALUES ('$account_no', '$receiver_account', '$amount', NOW())";
            mysqli_query($con, $sql_insert);

            // Update receiver balance
            $sql_receiver = "UPDATE account SET balance = balance + $amount WHERE account_no='$receiver_account'";
            mysqli_query($con, $sql_receiver);

            // Update sender balance
            $sql_sender = "UPDATE account SET balance = balance - $amount WHERE account_no='$account_no'";
            mysqli_query($con, $sql_sender);

            // Commit transaction
            mysqli_commit($con);

            // Redirect to invoice page
            header("Location: transfer_invoice.php");
            exit();

        } catch (Exception $e) {
            mysqli_rollback($con);
            echo "<script>alert('Transfer failed: " . $e->getMessage() . "');</script>";
        }
    }
}
?>

<body>
    <div class="d-flex" style="width: 100%; overflow:hidden;">
        <div>
            <?php include "account_sidebar.php"; ?>
        </div>
        <div style="width: 100%; overflow: hidden;">
            <div>
                <?php include "account_header.php"; ?>
            </div>

            <div class="main">
                <div class="cnt">
                    <div class="container">
                        <form action="fund_transfer.php" method="post">
                            <h3 class="mb-4 d-flex justify-content-center">Fund Transfer</h3>

                            <div class="d-flex justify-content-center">
                                <a href="add_beneficiary.php" style="text-decoration: none;">
                                    <p class="add_ben">+ Add Beneficiary Account</p>
                                </a>
                            </div>

                            <div class="d-flex">
                                <h4 class="d-flex justify-content-center">Balance:  </h4>&nbsp;&nbsp;
                                <p style="font-size: 20px;"><?php echo $account['balance'] . " Taka"; ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Receiver Account No</label>
                                <select class="form-select" name="account" required>
                                    <?php
                                    $beneficiary = mysqli_query($con, "SELECT * FROM beneficiary WHERE source_acc_no='$account_no'");
                                    while ($row = mysqli_fetch_assoc($beneficiary)) {
                                        echo '<option value="' . $row['ben_acc_no'] . '">' . $row['ben_acc_no'] . " - " . $row['ben_name'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Amount</label>
                                <input class="form-control" type="number" name="amount" min="1" required>
                            </div>

                            <input class="transfer" type="submit" value="Transfer Money" name="transfer">
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>
