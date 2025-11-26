<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <style>
        .main {
            background-color: #e1e9e1;
        }

        .inp_grp_dbl {
            margin: 0 20px;
            width: 30%;
        }

        .inp_grp_sngl {
            margin: 0 20px;
            width: 80%;
        }

        .inp_grp_4 {
            margin: 0 20px;
            width: 22%;
        }

        .form-label {
            font-size: 17px;
        }

        .gender div label {
            margin: 6px 15px 0 2px;
            font-size: 18px;
        }

        .gender div input {
            height: 15px;
            width: 15px;
        }

        .btn {
            margin-left: 10px;
        }

        .btn_div {
            margin-left: 20px;
        }
    </style>
</head>

<?php
include "../database.php";
session_start();

$error_message = "";

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['submit'])) {
    // Escape all inputs
    $f_name = mysqli_real_escape_string($con, $_POST['f_name']);
    $l_name = mysqli_real_escape_string($con, $_POST['l_name']);
    $nid = mysqli_real_escape_string($con, $_POST['nid']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $dob = mysqli_real_escape_string($con, $_POST['dob']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $salary = mysqli_real_escape_string($con, $_POST['salary']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $designation = mysqli_real_escape_string($con, $_POST['designation']);

    // Insert query
    $query = "INSERT INTO `employee` 
        (`first_name`, `last_name`, `nid`, `phone`, `email`, `gender`, `address`, `salary`, `dob`, `password`, `designation`)
        VALUES ('$f_name','$l_name','$nid','$phone','$email','$gender','$address','$salary','$dob','$password','$designation')";

    if (mysqli_query($con, $query)) {
        $_SESSION['msg'] = "Employee Added Successfully";
        header("Location: employee.php");
        exit();
    } else {
        $error_message = "Error adding employee: " . mysqli_error($con);
    }
}
?>

<body>
    <div>
        <?php include "manager_header.php" ?>
    </div>

    <div class="d-flex">
        <div>
            <?php include "manager_sidebar.php" ?>
        </div>

        <div class="main">
            <div class="container d-flex justify-content-center">
                <div class="mt-3">
                    <h2 class="d-flex justify-content-center mb-4">Add New Employee</h2>
                    <span style="color:red;"><?php echo $error_message ?></span>

                    <form action="" method="post">
                        <div class="d-flex mb-3">
                            <div class="inp_grp_dbl">
                                <label class="form-label">First Name</label>
                                <input class="form-control" type="text" name="f_name" required>
                            </div>
                            <div class="inp_grp_dbl">
                                <label class="form-label">Last Name</label>
                                <input class="form-control" type="text" name="l_name" required>
                            </div>
                            <div class="inp_grp_dbl">
                                <label class="form-label">NID</label>
                                <input class="form-control" type="number" name="nid" required>
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="inp_grp_dbl">
                                <label class="form-label">Phone</label>
                                <input class="form-control" type="tel" placeholder="+880" name="phone" required>
                            </div>
                            <div class="inp_grp_dbl">
                                <label class="form-label">Email</label>
                                <input class="form-control" type="email" placeholder="name@example.com" name="email" required>
                            </div>
                            <div class="inp_grp_dbl gender">
                                <label class="form-label">Gender</label><br>
                                <div>
                                    <input type="radio" name="gender" value="Male" required> <label>Male</label>
                                    <input type="radio" name="gender" value="Female" required> <label>Female</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="inp_grp_dbl">
                                <label class="form-label">Birth Date</label>
                                <input class="form-control" type="date" name="dob" required>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="inp_grp_sngl">
                                <label class="form-label">Address</label>
                                <input class="form-control" style="height: 50px;" type="text" name="address" required>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="inp_grp_4">
                                <label class="form-label">Salary</label>
                                <input class="form-control" type="number" name="salary" required>
                            </div>

                            <div class="inp_grp_4">
                                <label class="form-label">Password</label>
                                <input class="form-control" type="text" name="password" required>
                            </div>

                            <div class="inp_grp_4">
                                <label class="form-label">Designation</label>
                                <select class="form-control" name="designation" required>
                                    <option value="">Select...</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Officer">Officer</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-5 btn_div">
                            <input class="btn btn-success" type="submit" value="Submit" name="submit">
                            <a href="employee.php"><p class="btn btn-danger">Cancel</p></a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</body>

</html>
