
<?php

session_start();

// Admin Login Check
if (!isset($_SESSION['Username'])) {
    header("location:login.php");
    exit();
}

if (strtolower($_SESSION['UserType']) != 'admin') {
    header("location:login.php");
    exit();
}

// Database Connection
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "schoolproject",
    3307
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


// ==================================
// DELETE STUDENT
// ==================================

if (isset($_GET['student_id'])) {

    $student_id = (int)$_GET['student_id'];

    if ($student_id <= 0) {
        die("Invalid Student ID.");
    }

    $delete_sql = "DELETE FROM user
                   WHERE ID = ?
                   AND LOWER(TRIM(UserType)) = 'student'";

    $delete_stmt = mysqli_prepare($conn, $delete_sql);

    if (!$delete_stmt) {
        die("Delete Prepare Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $delete_stmt,
        "i",
        $student_id
    );

    if (mysqli_stmt_execute($delete_stmt)) {

        if (mysqli_stmt_affected_rows($delete_stmt) > 0) {

            header("Location: view_student.php?deleted=1");
            exit();

        } else {

            header("Location: view_student.php?deleted=0");
            exit();
        }

    } else {

        die("Delete Error: " . mysqli_stmt_error($delete_stmt));
    }

    mysqli_stmt_close($delete_stmt);
}


// ==================================
// FETCH STUDENT DETAILS
// ==================================

$sql = "SELECT
            u.ID,
            u.Username,
            u.Phone,
            u.Email,
            u.UserType,
            u.course_id,
            c.course_name

        FROM user u

        LEFT JOIN courses c
        ON u.course_id = c.id

        WHERE LOWER(TRIM(u.UserType)) = 'student'

        ORDER BY u.ID DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>View Student</title>

    <?php include 'admin_css.php'; ?>

    <style>

        .table_th {
            padding: 15px;
            font-size: 18px;
            background-color: #1769aa;
            color: white;
        }

        .table_td {
            padding: 15px;
            background-color: skyblue;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 95%;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-primary {
            background-color: #1769aa;
        }

        .success-message {
            color: green;
            font-size: 18px;
            margin: 15px;
        }

        .error-message {
            color: red;
            font-size: 18px;
            margin: 15px;
        }

    </style>

</head>

<body>

    <?php include 'admin_sidebar.php'; ?>

    <div class="content">

        <center>

            <h1>Student Data</h1>

            <?php

            if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
                echo "<p class='success-message'>
                        Student deleted successfully!
                      </p>";
            }

            if (isset($_GET['deleted']) && $_GET['deleted'] == '0') {
                echo "<p class='error-message'>
                        Student not found!
                      </p>";
            }

            ?>

            <table border="1">

                <tr>

                    <th class="table_th">Username</th>

                    <th class="table_th">Phone</th>

                    <th class="table_th">Email</th>

                    <th class="table_th">Course</th>

                    <th class="table_th">Delete</th>

                    <th class="table_th">Update</th>

                </tr>


                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <?php while ($info = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td class="table_td">
                                <?php
                                echo htmlspecialchars($info['Username'] ?? '');
                                ?>
                            </td>


                            <td class="table_td">
                                <?php
                                echo htmlspecialchars($info['Phone'] ?? '');
                                ?>
                            </td>


                            <td class="table_td">
                                <?php
                                echo htmlspecialchars($info['Email'] ?? '');
                                ?>
                            </td>


                            <td class="table_td">
                                <?php
                                echo htmlspecialchars(
                                    $info['course_name'] ?? 'Not Assigned'
                                );
                                ?>
                            </td>


                            <!-- DELETE BUTTON -->

                            <td class="table_td">

                                <a
                                    onclick="return confirm('Are you sure you want to delete this student?');"

                                    class="btn btn-danger"

                                    href="view_student.php?student_id=<?php
                                    echo (int)$info['ID'];
                                    ?>">

                                    Delete

                                </a>

                            </td>


                            <!-- UPDATE BUTTON -->

                            <td class="table_td">

                                <a
                                    class="btn btn-primary"

                                    href="update_student.php?student_id=<?php
                                    echo (int)$info['ID'];
                                    ?>">

                                    Update

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="6" class="table_td">
                            No Students Found
                        </td>

                    </tr>

                <?php } ?>

            </table>

        </center>

    </div>

</body>
</html>
