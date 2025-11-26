<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction</title>
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">

    <style>
        body { box-sizing: border-box; }
        .main { background-color: #EEEEEE; display: flex; justify-content: center; }
    </style>
</head>

<?php
include("../database.php");
session_start();
$sl = 1;
$account_no = $_SESSION['account'];

// Only TRANSFER transactions
$q = mysqli_query($con, "
    SELECT transaction_id, amount, date
    FROM transaction
    WHERE trx_type = 'transfer' AND account_no = '$account_no'
    ORDER BY date DESC
");
?>

<body>
    <div class="d-flex" style="width: 100%; box-sizing: border-box; overflow:hidden;">
        <div>
            <?php include "account_sidebar.php" ?>
        </div>

        <div style="width: 100%;" class="aaa">
            <div>
                <?php include "account_header.php" ?>
            </div>

            <div class="main">
                <div class="cnt">
                    <div class="container">
                        <h3 class="mt-2 mb-3">Transfer Transaction History</h3>

                        <table id="export" class="table table-hover table-bordered table-striped text-center">
                            <thead>
                                <tr class="table-dark">
                                    <th>SL</th>
                                    <th>Trx Code</th>
                                    <th>Amount</th>
                                    <th>Trx Time</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php while($r = mysqli_fetch_assoc($q)) { ?>
                                <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $r['transaction_id']; ?></td>
                                    <td><?php echo $r['amount']; ?></td>
                                    <td>
                                        <?php 
                                            $dt = new DateTime($r['date']);
                                            echo $dt->format('d-M-Y H:i:s');
                                        ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="../plugins/jquery/jquery.min.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../plugins/datatables/jquery.dataTables.js"></script>
    <script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>

    <script>
       
        $('#export').DataTable({
          lengthChange: false,
            pageLength: 40
        });
    </script>

</body>
</html>
