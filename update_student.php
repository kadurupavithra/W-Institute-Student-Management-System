
<?php

session_start();

if(!isset($_SESSION['Username']))
{
    header("location:login.php");
    exit();
}
elseif(strtolower($_SESSION['UserType']) != 'admin')
{
    header("location:login.php");
    exit();
}


$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

$data = mysqli_connect($host, $user, $password, $db, 3307);


// Fetch student ID
if(isset($_GET['student_id']))
{
    $id=$_GET['student_id'];
}
elseif(isset($_POST['student_id']))
{
    $id=$_POST['student_id'];
}
else
{
    die("Student ID Missing");
}


// Fetch student details
$sql="SELECT * FROM user WHERE id ='$id'";
$result=mysqli_query($data,$sql);

$info=$result->fetch_assoc();


// Fetch courses
$course_sql="SELECT * FROM courses";
$course_result=mysqli_query($data,$course_sql);


if(isset($_POST['update_student']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $password=$_POST['password'];
    $course_id=$_POST['course_id'];

    $query="UPDATE user SET
    Username='$name',
    Email='$email',
    Phone='$phone',
    Password='$password',
    course_id='$course_id'
    WHERE id='$id'";

    $result2=mysqli_query($data,$query);

    if($result2)
    {
        echo "<script type='text/javascript'>
        alert('Update successfully');
        window.location='view_student.php';
        </script>";
        exit();
    }

    else
    {
        echo "Update Failed: " . mysqli_error($data);
    }

}

?>


<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <title>Admin Dashboard</title>

    <?php
    include 'admin_css.php';
    ?>

    <style type="text/css">

        label{
            display: inline-block;
            text-align: right;
            width: 100px;
            padding-top:10px;
            padding-bottom:10px;
        }

        .div_deg {
            background-color: skyblue;
            width: 400px;
            padding-top:70px;
            padding-bottom:70px;
        }

    </style>

</head>

<body>

    <?php
    include 'admin_sidebar.php';
    ?>

    <div class="content">

        <center>

            <h1>Upadate Student</h1>

            <div class="div_deg">

                <form action="#" method="POST">

                    <input type="hidden" name="student_id"
                    value="<?php echo $id; ?>">

                    <div>
                        <label>Username</label>
                        <input type="text" name="name"
                        value="<?php echo htmlspecialchars($info['Username']); ?>" required>
                    </div>

                    <div>
                        <label>Email</label>
                        <input type="email" name="email"
                        value="<?php echo htmlspecialchars($info['Email']); ?>" required>
                    </div>

                    <div>
                        <label>phone</label>
                        <input type="number" name="phone"
                        value="<?php echo htmlspecialchars($info['Phone']); ?>" required>
                    </div>

                    <div>
                        <label>Password</label>
                        <input type="text" name="password"
                        value="<?php echo htmlspecialchars($info['Password']); ?>">
                    </div>

                    <div>

                        <label>Course</label>

                        <select name="course_id" required>

                            <option value="">Select Course</option>

                            <?php
                            while($row=mysqli_fetch_assoc($course_result))
                            {
                            ?>

                            <option value="<?php echo $row['id']; ?>"
                            <?php
                            if($info['course_id']==$row['id'])
                            {
                                echo "selected";
                            }
                            ?>>

                                <?php echo htmlspecialchars($row['course_name']); ?>

                            </option>

                            <?php
                            }
                            ?>

                        </select>

                    </div>

                    <div>

                        <input type="submit"
                        class="btn btn-success"
                        name="update_student"
                        value="update_student">

                    </div>

                </form>

            </div>

        </center>

    </div>

</body>
</html>
