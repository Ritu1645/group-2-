<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Employee</title>

    <style>
        .main { background-color: #e1e9e1; display: flex; justify-content: center; }
        .cnt { width: 80%; }
        .fa-pen-to-square { color: black; font-size: 20px; margin-top: 3px; }
        .material-icons { font-size: 45px; margin-left: 5px; cursor: pointer; }
        .new button { padding: 6px 10px; background-color: #22a6b3; border: none; border-radius: 5px; color: white; }
        td p { margin-top: 20px; }
    </style>
</head>

<?php
include "../database.php";
session_start();

// Redirect if not logged in
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch all employees
$result = mysqli_query($con, "SELECT * FROM employee ORDER BY employee_id DESC");
?>

<body>
    <?php include "manager_header.php"; ?>

    <div class="d-flex">
        <?php include "manager_sidebar.php"; ?>

        <div class="main">
            <div class="cnt">

                <h2 class="mt-3 mb-3 d-flex justify-content-center">All Employee</h2>

                <?php
                if (isset($_SESSION['msg'])) {
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">'
                        . $_SESSION['msg'] .
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                         </div>';
                    unset($_SESSION['msg']);
                }
                ?>

                <div class="new">
                    <a href="add_employee.php"><button>New Employee</button></a>
                </div>

                <table class="table table-hover text-center">
                    <tr class="table-dark">
                        <th>Employee Id</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Action</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><p><?php echo $row['employee_id']; ?></p></td>
                            <td><p><?php echo $row['first_name'] . " " . $row['last_name']; ?></p></td>
                            <td><p><?php echo $row['designation']; ?></p></td>
                            <td class="d-flex justify-content-center">
                                <a href="edit_employee.php?employee_id=<?php echo $row['employee_id']; ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <i onclick="deletecheck(<?php echo $row['employee_id']; ?>)" class="material-icons">delete</i>
                            </td>
                        </tr>
                    <?php } ?>
                </table>

            </div>
        </div>
    </div>

</body>

<script>
function deletecheck(id) {
    swal({
        title: "Are you sure?",
        text: "Once deleted, it cannot be recovered!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((yes) => {
        if (yes) window.location.href = 'delete_employee.php?employee_id=' + id;
    });
}
</script>

</html>
