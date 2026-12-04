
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

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

$data = mysqli_connect($host, $user, $password, $db, 3307);

if (!$data) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Display courses
$sql = "SELECT * FROM courses";
$result = mysqli_query($data, $sql);

?>

<!DOCTYPE html>
<html>
<head>

    <title>My Course</title>

    <?php include 'student_css.php'; ?>

    <style>

        .course_container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 30px;
        }

        .course_box {
            background-color: skyblue;
            width: 280px;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .course_box img {
            width: 200px;
            height: 150px;
            object-fit: cover;
        }

        .course_box h2 {
            color: black;
        }

    </style>

</head>

<body>

<?php include 'student_sidebar.php'; ?>

<div class="content">

    <center>
        <h1>My Course</h1>
    </center>

    <div class="course_container">

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($info = mysqli_fetch_assoc($result)) {

        ?>

            <div class="course_box">

                <img src="<?php echo htmlspecialchars($info['image']); ?>">

                <h2>
                    <?php echo htmlspecialchars($info['course_name']); ?>
                </h2>

                <p>
                    <?php echo htmlspecialchars($info['description']); ?>
                </p>

                <p>
                    <b>Fees:</b>
                    <?php echo htmlspecialchars($info['fees']); ?>
                </p>

                <p>
                    <b>Duration:</b>
                    <?php echo htmlspecialchars($info['duration']); ?>
                </p>

            </div>

        <?php

            }

        } else {

            echo "No Courses Available";

        }

        ?>

    </div>

</div>

</body>
</html>
