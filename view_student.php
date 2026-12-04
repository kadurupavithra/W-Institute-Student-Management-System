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

$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db,3307);

$sql="SELECT user.*, courses.course_name
      FROM user
      LEFT JOIN courses
      ON user.course_id = courses.id
      WHERE user.UserType = 'student'";

$result = mysqli_query($data,$sql);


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

.table_th  {
    padding:20px;
    font-size:20px;
}
.table_td {
    padding:20px;
    background-color: skyblue;
}
</style>

	
</head>
<body>

	<?php
	include 'admin_sidebar.php';
	?>

	<div class="content">
        <center>
		
		<h1>Student Data</h1>


         <table border="1px";>

        <tr>
            <th class="table_th">Username</th>
            
            <th class="table_th">Phone</th>
            <th class="table_th">Email</th>
            <th class="table_th">Course</th>
            <th class="table_th">Delete</th>
            <th class="table_th">Upadate</th>
        </tr>


        <?php  
        while($info=$result->fetch_assoc())
            {
            
        ?>
        <tr>
                

                <td class="table_td"> <?php echo"{$info['Username']}"?></td>

                <td class="table_td"><?php echo"{$info['Phone']}"?></td>

                <td class="table_td"> <?php echo"{$info['Email']}"?></td>


                <td class="table_td">
    <?php echo $info['course_name']; ?>
</td>
                <td class="table_td">
                <?php

                echo "
                <a onClick=\"javascript:return confirm('Are You Sure To delete This');\" class='btn btn-danger' href='view_student.php?student_id={$info['id']}'> Delete

                </a>";

                ?>
                </td>


                <td class="table_td">

                <?php

                echo"
                <a href='update_student.php? student_id={$info['id']}' class='btn btn-primary'>Upadte</a>";

                ?>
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