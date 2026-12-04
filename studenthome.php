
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    

     <?php include 'student_css.php'; ?>

    

<body>
     
    <?php

    include 'student_sidebar.php';
    ?>
    
</body>
</html>
