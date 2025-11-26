<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <title>Report: Transaction History</title>
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <style>
        .main { background-color: #e1e9e1; display: flex; justify-content: center; }
        .cnt { width: 100%; }
        .pp { color: white; border-radius: 4px; padding: 2px 6px; }
    </style>
</head>

<?php
include "../database.php";
session_start();
$sl = 1;

$transfer = mysqli_query($con, "
    SELECT 
           t.transaction_id as trx_code,
           a.account_no, 
           t.trx_type, 
           t.amount, 
           CONCAT(c.first_name,' ',c.last_name) as name, 
           'Personal Account' as acc_type, 
           t.date
    FROM transaction t
    INNER JOIN account a ON t.account_no = a.account_no
    INNER JOIN customer c ON a.customer_id=c.customer_id
    ORDER BY t.date DESC
");
?>

<body>
    <?php include "manager_header.php"; ?>
    <div class="d-flex">
        <?php include "manager_sidebar.php"; ?>

        <div class="main">
            <div class="cnt">
                <div class="container">
                    <h3 class="mt-2 mb-3">Report: Transaction History</h3>
                    <table id="export" class="table table-hover table-bordered table-striped text-center">
                        <thead>
                            <tr class="table-dark">
                                <th>SL</th>
                                <th>Trx code</th>
                                <th>Account No</th>
                                <th>Trx Type</th>
                                <th>Amount</th>
                                <th>Account Owner</th>
                                <th>Account Type</th>
                                <th>Date and Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($transfer)) { ?>
                                <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $row['trx_code']; ?></td>
                                    <td><?php echo $row['account_no']; ?></td>
                                    <td>
                                        <p class="pp" style="background-color: <?php 
                                            echo $row['trx_type']=='transfer' ? '#f0932b' : 
                                                 ($row['trx_type']=='deposit' ? 'green' : '#eb4d4b'); ?>;">
                                            <?php echo $row['trx_type']; ?>
                                        </p>
                                    </td>
                                    <td><?php echo $row['amount'] . " Taka"; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['acc_type']; ?></td>
                                    <td><?php
                                        $datetime = new DateTime($row['date']);
                                        echo $datetime->format('d-M-Y H:i:s');
                                    ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../plugins/jquery/jquery.min.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../plugins/datatables/jquery.dataTables.js"></script>
    <script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
    <script src="../dist/js/adminlte.min.js"></script>

    <script>
        $('#export').DataTable({
            paging: true,
            ordering: true,
            info: true,
            pageLength: 8,
            lengthChange: false,
            searching: false,
            dom: 't<"bottom"ip>'
        });
    </script>

</body>
</html>
