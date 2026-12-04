
<?php

session_start();
error_reporting(0);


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

// Get Course Details
if(isset($_GET['course_id']))
{
    $t_id = $_GET['course_id'];

    $sql = "SELECT * FROM courses WHERE id='$t_id'";
    $result = mysqli_query($data, $sql);

    $info = $result->fetch_assoc();
}

// Update Course
if(isset($_POST['Update_course']))
{
    $id = $_POST['id'];

    $c_name = $_POST['course_name'];
    $c_des = $_POST['description'];
    $c_fees = $_POST['fees'];
    $c_duration = $_POST['duration'];

    $file = $_FILES['image']['name'];

    if($file)
    {
        $dst = "./image/".$file;
        $dst_db = "image/".$file;

        move_uploaded_file($_FILES['image']['tmp_name'], $dst);

        $sql2 = "UPDATE courses SET
        course_name='$c_name',
        description='$c_des',
        fees='$c_fees',
        duration='$c_duration',
        image='$dst_db'
        WHERE id='$id'";
    }
    else
    {
        $sql2 = "UPDATE courses SET
        course_name='$c_name',
        description='$c_des',
        fees='$c_fees',
        duration='$c_duration'
        WHERE id='$id'";
    }

    $result2 = mysqli_query($data, $sql2);

    if($result2)
    {
        header("location:admin_view_course.php");
        exit();
    }
    else
    {
        echo "Update Failed: " . mysqli_error($data);
    }
}

?>

<style type="text/css">

label
{
    display:inline-block;
    width:150px;
    text-align:right;
    padding-bottom:10px;
}

.form_deg
{
    background-color:skyblue;
    width:600px;
    padding-top:70px;
    padding-bottom:70px;
}

</style>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update Course</title>

    <?php include 'admin_css.php'; ?>

</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
<center>

<h1>Update Course Data</h1>
<br>

<form class="form_deg" action="admin_update_course.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?php echo "{$info['id']}" ?>">

    <div>
        <label>Course Name</label>
        <input type="text" name="course_name"
        value="<?php echo "{$info['name']}" ?>">
    </div>

    <div>
        <label>Course Description</label>
        <textarea name="description" rows="3"><?php echo "{$info['description']}" ?></textarea>
    </div>

    <div>
        <label>Course Fees</label>
        <input type="text" name="fees"
        value="<?php echo "{$info['fees']}" ?>">
    </div>

    <div>
        <label>Course Duration</label>
        <input type="text" name="duration"
        value="<?php echo "{$info['duration']}" ?>">
    </div>

    <div>
        <label>Old Course Image</label>
        <img width="100px" height="100px"   
        src="<?php echo"{$info['image']}" ?>">
    </div>

    <div>
        <label>Choose New Course Image</label>
        <input type="file" name="image">
    </div>

    <div>
        <input type="submit" name="Update_course"
        class="btn btn-success" value="Update Course">
    </div>

</form>

</center>
</div>

</body>
</html>
