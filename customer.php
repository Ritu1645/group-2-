<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Customer</title>

    <style>
        .main {
            background-color: #e1e9e1;
            display: flex;
            justify-content: center;
        }

        .cnt {
            width: 80%;
        }

        .material-icons {
            font-size: 45px;
            margin-left: 5px;
        }

        .tt {
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<?php
include "../database.php";
session_start();

$result = mysqli_query($con, "SELECT * FROM customer ORDER BY customer_id DESC");
?>

<body>

    <div>
        <?php include "officer_header.php" ?>
    </div>

    <div class="d-flex">

        <div>
            <?php include "officer_sidebar.php" ?>
        </div>

        <!-- Start -->
        <div class="main">
            <div class="cnt">
                <div class="container">

                    <h2 class="mt-3 mb-3 d-flex justify-content-center">All Customer</h2>

                    <?php
                    if (isset($_SESSION['delete_message']) && $_SESSION['delete_message'] != "") {
                        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">'
                            . $_SESSION['delete_message'] .
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
                        $_SESSION['delete_message'] = "";
                    }
                    ?>

                    <table class="table table-hover text-center">
                        <tr class="table-dark">
                            <th>Customer Id</th>
                            <th>Name</th>
                            <th>NID</th>
                            <th>Action</th>
                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $row['customer_id']; ?></td>
                                <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                                <td><?php echo $row['nid']; ?></td>

                                <td class="tt">
                                    <a class="link-dark"
                                        href="delete_customer.php?customer_id=<?php echo $row['customer_id']; ?>">
                                        <i class="material-icons">delete</i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                    </table>

                </div>
            </div>
        </div>
        <!-- End -->

    </div>

</body>

</html>
