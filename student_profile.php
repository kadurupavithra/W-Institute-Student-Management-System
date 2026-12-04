
<?php

session_start();

if (!isset($_SESSION['Username'])) {
    header("location:login.php");
    exit();
}
elseif (strtolower($_SESSION['UserType']) != 'student') {
    header("location:login.php");
    exit();
}

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

$data = mysqli_connect($host, $user, $password, $db, 3307);

if (!$data) {
    die("Connection Failed: " . mysqli_connect_error());
}

$username = $_SESSION['Username'];

$sql = "SELECT * FROM user WHERE Username='$username'";
$result = mysqli_query($data, $sql);

$info = mysqli_fetch_assoc($result);

if (!$info) {
    die("Student details not found");
}

// Update student details
if (isset($_POST['update_student'])) {

    $name = mysqli_real_escape_string($data, $_POST['name']);
    $email = mysqli_real_escape_string($data, $_POST['email']);
    $phone = mysqli_real_escape_string($data, $_POST['phone']);

    $query = "UPDATE user SET
              Username='$name',
              Email='$email',
              Phone='$phone'
              WHERE Username='$username'";

    // Update password only if entered
    if (!empty($_POST['password'])) {

        $pass = mysqli_real_escape_string($data, $_POST['password']);

        $query = "UPDATE user SET
                  Username='$name',
                  Email='$email',
                  Phone='$phone',
                  Password='$pass'
                  WHERE Username='$username'";
    }

    $result2 = mysqli_query($data, $query);

    if ($result2) {

        $_SESSION['Username'] = $name;

        echo "<script>
              alert('Profile Updated Successfully');
              window.location='student_profile.php';
              </script>";
        exit();

    }
    else {
        echo "Update Failed: " . mysqli_error($data);
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Student Profile</title>

    <?php include 'student_css.php'; ?>

    <style>

        .div_deg {
            background-color: skyblue;
            width: 450px;
            padding: 40px;
            margin-top: 50px;
            border-radius: 10px;
        }

        label {
            display: inline-block;
            text-align: right;
            width: 100px;
            padding: 10px;
        }

    </style>

</head>

<body>

    <?php include 'student_sidebar.php'; ?>

    <div class="content">

        <center>

            <h1>My Profile</h1>

            <div class="div_deg">

                <form action="" method="POST">

                    <div>
                        <label>Username</label>

                        <input type="text" name="name"
                        value="<?php echo htmlspecialchars($info['Username']); ?>"
                        required>
                    </div>

                    <div>
                        <label>Email</label>

                        <input type="email" name="email"
                        value="<?php echo htmlspecialchars($info['Email']); ?>"
                        required>
                    </div>

                    <div>
                        <label>Phone</label>

                        <input type="number" name="phone"
                        value="<?php echo htmlspecialchars($info['Phone']); ?>"
                        required>
                    </div>

                    <div>
                        <label>Password</label>

                        <input type="password" name="password"
                        placeholder="Enter new password">
                    </div>

                    <br>

                    <div>
                        <input type="submit"
                        class="btn btn-primary"
                        name="update_student"
                        value="Submit">
                    </div>

                </form>

            </div>

        </center>

    </div>

</body>
</html>
