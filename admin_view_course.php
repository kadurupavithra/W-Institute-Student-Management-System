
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

$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db,3307);

$sql="SELECT * FROM courses";
$result=mysqli_query($data,$sql);

// Delete Course
if(isset($_GET['course_id']))
{
    $c_id=(int)$_GET['course_id'];

    $sql2="DELETE FROM courses WHERE id='$c_id'";
    $result2=mysqli_query($data,$sql2);

    if($result2)
    {
        header("location:admin_view_course.php");
        exit();
    }
}

$sql="SELECT * FROM courses";
$result=mysqli_query($data,$sql);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Courses</title>

    <?php include 'admin_css.php'; ?>

    <style type="text/css">
    .table_th {
        padding:20px;
        font-size:20px;
    }

    .table_td {
        padding:20px;
        background-color:skyblue;
    }
    </style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <center>

    <h1>View All Courses</h1>

    <table border="1px">
        <tr>
            <th class="table_th">Course Name</th>
            <th class="table_th">Description</th>
            <th class="table_th">Fees</th>
            <th class="table_th">Duration</th>
            <th class="table_th">Image</th>
            <th class="table_th">Delete</th>
            <th class="table_th">Update</th>
        </tr>

        <?php
        while($info=$result->fetch_assoc())
        {
        ?>

        <tr>
            <td class="table_td">
                <?php echo htmlspecialchars($info['course_name']); ?>
            </td>

            <td class="table_td">
                <?php echo htmlspecialchars($info['description']); ?>
            </td>

            <td class="table_td">
                <?php echo htmlspecialchars($info['fees']); ?>
            </td>

            <td class="table_td">
                <?php echo htmlspecialchars($info['duration']); ?>
            </td>

            <td class="table_td">
                <img height="100px" width="100px"
                src="<?php echo htmlspecialchars($info['image']); ?>">
            </td>

            <td class="table_td">
                <a onclick="return confirm('Are You Sure To Delete This Course?');"
                class="btn btn-danger"
                href="admin_view_course.php?course_id=<?php echo $info['id']; ?>">
                Delete
                </a>
            </td>

            <td class="table_td">
                <a class="btn btn-primary"
                href="admin_update_course.php?course_id=<?php echo $info['id']; ?>">
                Update
                </a>
            </td>
        </tr>

        <?php
        }
        ?>

    </table>

    </center>
</div>

</body>
</html>
