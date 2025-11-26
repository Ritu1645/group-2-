<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>

    <style>
        .main { background-color: #e1e9e1; }
        .inp_grp_dbl { margin: 0 20px; width: 30%; }
        .inp_grp_sngl { margin: 0 20px; width: 80%; }
        .inp_grp_4 { margin: 0 20px; width: 22%; }
        .form-label { font-size: 17px; }
        .gender div label { margin: 6px 15px 0 2px; font-size: 18px; }
        .gender div input { height: 15px; width: 15px; }
        .btn { margin-left: 10px; }
        .btn_div { margin-left: 20px; }
    </style>
</head>

<?php
include "../database.php";
session_start();

$error_message = "";
$employee_id = $_GET['employee_id'];

$row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM employee WHERE employee_id='$employee_id'"));

if (isset($_POST['submit'])) {

    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $nid = $_POST['nid'];
    $phone = $_POST['phone'];
    $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $salary = $_POST['salary'];
    $password = $_POST['password'];  // NEW FIELD

    if (empty($email)) {
        $error_message = "Invalid Email";
    } else {
        $query = "UPDATE employee SET 
                  first_name='$f_name',
                  last_name='$l_name',
                  nid='$nid',
                  phone='$phone',
                  email='$email',
                  gender='$gender',
                  address='$address',
                  salary='$salary',
                  dob='$dob',
                  password='$password'
                  WHERE employee_id='$employee_id'";

        mysqli_query($con, $query);
        $_SESSION['msg'] = "Employee Information Updated Successfully";
        header("Location: employee.php");
        exit();
    }
}
?>

<body>
    <div><?php include "manager_header.php"; ?></div>

    <div class="d-flex">
        <div><?php include "manager_sidebar.php"; ?></div>

        <div class="main">
            <div class="container d-flex justify-content-center">
                <div class="mt-3">

                    <h2 class="d-flex justify-content-center mb-4">Edit Employee Details</h2>
                    <span><?php echo $error_message ?></span>

                    <form action="" method="post">

                        <div class="d-flex mb-3">
                            <div class="inp_grp_dbl">
                                <label class="form-label">First Name</label>
                                <input class="form-control" type="text" name="f_name" required value="<?php echo $row['first_name']; ?>">
                            </div>

                            <div class="inp_grp_dbl">
                                <label class="form-label">Last Name</label>
                                <input class="form-control" type="text" name="l_name" required value="<?php echo $row['last_name']; ?>">
                            </div>

                            <div class="inp_grp_dbl">
                                <label class="form-label">NID</label>
                                <input class="form-control" type="number" name="nid" required value="<?php echo $row['nid']; ?>">
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="inp_grp_dbl">
                                <label class="form-label">Phone</label>
                                <input class="form-control" type="text" name="phone" required value="<?php echo $row['phone']; ?>">
                            </div>

                            <div class="inp_grp_dbl">
                                <label class="form-label">Email</label>
                                <input class="form-control" type="email" name="email" required value="<?php echo $row['email']; ?>">
                            </div>

                            <div class="inp_grp_dbl gender">
                                <label class="form-label">Gender</label><br>
                                <div>
                                    <input type="radio" name="gender" value="Male" <?php if ($row['gender'] == 'Male') echo 'checked'; ?> required>
                                    <label>Male</label>

                                    <input type="radio" name="gender" value="Female" <?php if ($row['gender'] == 'Female') echo 'checked'; ?> required>
                                    <label>Female</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="inp_grp_dbl">
                                <label class="form-label">Birth Date</label>
                                <input class="form-control" type="date" name="dob" required value="<?php echo $row['dob']; ?>">
                            </div>

                            <div class="inp_grp_dbl">
                                <label class="form-label">Password</label>
                                <input class="form-control" type="text" name="password" required value="<?php echo $row['password']; ?>">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="inp_grp_sngl">
                                <label class="form-label">Address</label>
                                <input class="form-control" type="text" name="address" required value="<?php echo $row['address']; ?>">
                            </div>
                        </div>

                        <div class="inp_grp_4">
                            <label class="form-label">Salary</label>
                            <input class="form-control" type="number" name="salary" required value="<?php echo $row['salary']; ?>">
                        </div>

                        <div class="mt-5 btn_div">
                            <input class="btn btn-success" type="submit" name="submit" value="Update">
                            <input class="btn btn-secondary" type="reset" value="Reset">
                            <a href="employee.php"><button class="btn btn-danger" type="button">Cancel</button></a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</body>

</html>
