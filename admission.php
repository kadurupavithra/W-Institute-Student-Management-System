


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

if(!$data)
{
    die("Connection failed: ".mysqli_connect_error());
}

$sql="SELECT * FROM admission";

$result=mysqli_query($data,$sql);

?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Admin Dashboard</title>

    <?php

    include 'admin_css.php';

    ?>

    <style>

    table {
        border-collapse: collapse;
        width: 90%;
        margin-top: 20px;
    }

    th {
        padding: 20px;
        font-size: 15px;
        background-color: #34495e;
        color: white;
        border: 1px solid #263746;
    }

    td {
        padding: 20px;
        background-color: skyblue;
        color: #333;
        border: 1px solid #263746;
    }

    tr:hover td {
        background-color: #b3e5fc;
    }

</style>

	
</head>
<body>

	<?php

    include 'admin_sidebar.php';

    ?>


	<div class="content">
		<h1>Applied For Admission</h1>
        <br><br>

        <table border="1px">
            <tr>
                <th style="padding: 20px;font-size:15px;">Name</th>
                <th style="padding: 20px;font-size:15px;">Email</th>
                <th style="padding: 20px;font-size:15px;">Phone</th>
                <th style="padding: 20px;font-size:15px;">Message</th>
            </tr>

            <?php

            while($info=$result->fetch_assoc())
            {
                ?>

            <tr>
            <td style="padding: 20px;">
                <?php echo "{$info['name']}";  ?>
            </td>
            <td style="padding: 20px; ">
                <?php echo "{$info['email']}";  ?>
            </td>
            <td style="padding: 20px; ">
                <?php echo "{$info['phone']}";  ?>
            </td>
            <td style="padding: 20px; ">
                <?php echo "{$info['message']}";  ?>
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

