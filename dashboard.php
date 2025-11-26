<?php
include("../database.php");
session_start();

// Check if account is set in session
if (!isset($_SESSION['account'])) {
    // Redirect to login if session not set
    header("Location: login.php");
    exit();
}

$account_no = mysqli_real_escape_string($con, $_SESSION['account']);


$result = mysqli_query($con, "
    SELECT *
    FROM account a
    INNER JOIN customer c USING(customer_id)
    WHERE a.account_no='$account_no'
");

$my_account = mysqli_fetch_assoc($result);

// If account not found
if (!$my_account) {
    die("No account found with this account number.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/dashboard.css">
    <title>Personal Account</title>

    <style>
        /* Center Row */
        .center-row {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }

        /* LIGHTER BLUE BALANCE BOX */
        .big-balance-box {
            width: 600px;
            height: 350px;
            padding: 40px;
            margin: 0 auto;
            text-align: center;
            background: linear-gradient(135deg, #4a90e2, #7ab8f5);
            color: white;
            border-radius: 25px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeIn 0.6s ease-in-out;
        }

        .big-balance-box h4 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .big-balance-box .tb {
            font-size: 22px;
            margin-top: 15px;
            font-weight: 600;
        }

        .big-balance-box h2 {
            font-size: 55px;
            font-weight: bold;
            margin: 20px 10px;
        }

        .taka {
            width: 45px;
            height: 45px;
            margin-left: 10px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <?php include "account_header.php"; ?>

    <div class="d-flex">
        <?php include "account_sidebar.php"; ?>

        <div class="main">
            <h2 class="mb-3">
                Hello, <?php echo htmlspecialchars($my_account['first_name'] . " " . $my_account['last_name']); ?>
            </h2>

            <!-- CENTER BALANCE BOX -->
            <div class="center-row">
                <div class="big-balance-box">
                    <h4>Student Account</h4>
                    <p class="tb">Total Balance</p>
                    <div class="d-flex justify-content-center">
                        <h2><?php echo number_format($my_account['balance'], 2); ?></h2>
                        <img class="taka" src="../logo/taka.svg" alt="Taka Icon">
                    </div>
                </div>
            </div>
            <!-- END CENTER BOX -->
        </div>
    </div>

</body>
</html>
