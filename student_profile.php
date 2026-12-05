
<?php

session_start();

if (!isset($_SESSION['Username'])) {
    header("location:login.php");
    exit();
}

if (strtolower($_SESSION['UserType']) != 'student') {
    header("location:login.php");
    exit();
}

$conn = mysqli_connect(
    "localhost", "root", "", "schoolproject", 3307
);

if (!$conn) {
    die("Database connection failed");
}

$username = $_SESSION['Username'];
$message = "";

// PHOTO UPLOAD
if (isset($_POST['upload_photo'])) {

    if (isset($_FILES['photo']) &&
        $_FILES['photo']['error'] == 0) {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        $extension = strtolower(
            pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $allowed)) {
            $message = "Only JPG, PNG and WEBP images allowed!";
        }
        elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $message = "Photo must be below 2 MB!";
        }
        else {

            $imageInfo = getimagesize($_FILES['photo']['tmp_name']);

            if ($imageInfo === false) {
                $message = "Invalid image file!";
            }
            else {

                $folder = "uploads/students/";

                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                $fileName = bin2hex(random_bytes(16)) . "." . $extension;
                $photoPath = $folder . $fileName;

                if (move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    $photoPath
                )) {

                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE user SET photo = ?
                         WHERE Username = ?
                         AND LOWER(UserType) = 'student'"
                    );

                    mysqli_stmt_bind_param(
                        $stmt, "ss", $photoPath, $username
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        header("Location: student_profile.php?photo=success");
                        exit();
                    }
                }

                $message = "Photo upload failed!";
            }
        }
    }
    else {
        $message = "Please select a photo!";
    }
}

// GET STUDENT DETAILS AND COURSE
$sql = "SELECT
            u.ID,
            u.Username,
            u.Email,
            u.Phone,
            u.photo,
            c.course_name,
            c.image AS course_image
        FROM user u
        LEFT JOIN courses c
        ON u.course_id = c.id
        WHERE u.Username = ?
        AND LOWER(u.UserType) = 'student'
        LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student details not found!");
}

if (isset($_GET['photo'])) {
    $message = "Profile photo updated successfully!";
}

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <title>My Profile</title>

    <?php include 'student_css.php'; ?>

    <style>

    .content {
        padding: 20px;
    }

    .profile-card {
        width: 75%;
        max-width: 750px;
        margin: 30px auto;
        background: skyblue;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
    }

    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid white;
        margin-bottom: 15px;
    }

    .profile-table {
        width: 100%;
        margin-top: 20px;
    }

    .profile-table td {
        padding: 15px;
        font-size: 17px;
        font-weight: bold;
    }

    .profile-table td:first-child {
        text-align: right;
        width: 40%;
    }

    .profile-table td:last-child {
        text-align: left;
    }

    .profile-table input {
        padding: 9px;
        width: 100%;
        border: 1px solid #aaa;
        border-radius: 5px;
    }

    .course-name {
        background: white;
        padding: 10px;
        border-radius: 5px;
    }

    .upload-btn {
        background: #1769aa;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }

    .message {
        color: green;
        font-weight: bold;
    }

    @media(max-width: 700px) {
        .profile-card {
            width: 95%;
            padding: 15px;
        }
    }

    </style>

</head>

<body>

<?php include 'student_sidebar.php'; ?>

<div class="content">

    <center>
        <h1>My Profile</h1>
    </center>

        
       <!-- Profile Photo -->
    
<div class="profile-card">

    <?php
    $photo = $student['photo'];

    if (!empty($photo) && file_exists($photo)) {
        $displayPhoto = $photo;
    } else {
        $displayPhoto = "https://placehold.co/150x150?text=Student";
    }
    ?>

    <!-- Profile Photo -->
    <div class="photo-section">

        <img src="<?php echo htmlspecialchars($displayPhoto); ?>"
             class="profile-photo"
             id="preview"
             alt="Student Profile Photo">

        <h2>
            <?php echo htmlspecialchars($student['Username']); ?>
        </h2>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <!-- Upload Photo Form -->
        <form method="POST" enctype="multipart/form-data">

            <input type="file"
                   name="photo"
                   id="photo"
                   accept="image/jpeg,image/png,image/webp"
                   onchange="previewImage(event)"
                   required>

            <br><br>

            <button type="submit"
                    name="upload_photo"
                    class="upload-btn">
                Edit Profile Photo
            </button>

        </form>

    </div>

    <script>
    function previewImage(event) {
        const file = event.target.files[0];

        if (file) {
            document.getElementById('preview').src =
                URL.createObjectURL(file);
        }
    }
    </script>

    <table class="profile-table">

        </form>

        <table class="profile-table">

            <tr>
                <td>Student ID</td>
                <td>
                    <?php echo htmlspecialchars($student['ID']); ?>
                </td>
            </tr>

            <tr>
                <td>Username</td>
                <td>
                    <?php echo htmlspecialchars($student['Username']); ?>
                </td>
            </tr>

            <tr>
                <td>Email</td>
                <td>
                    <?php echo htmlspecialchars($student['Email']); ?>
                </td>
            </tr>

            <tr>
                <td>Phone</td>
                <td>
                    <?php echo htmlspecialchars($student['Phone']); ?>
                </td>
            </tr>

            <tr>
                <td>Registered Course</td>
                <td>
                    <div class="course-name">
                        <?php
                        echo htmlspecialchars(
                            $student['course_name'] ?? 'Course Not Assigned'
                        );
                        ?>
                    </div>
                </td>
            </tr>

            <tr>
    <td>Course Image</td>

    <td>
        <?php if(!empty($student['course_image'])) { ?>

            <img
                src="<?php echo htmlspecialchars($student['course_image']); ?>"
                width="180"
                height="120"
                style="object-fit:cover; border-radius:10px;"
            >

        <?php } else { ?>

            Course Image Not Available

        <?php } ?>
    </td>
</tr>

        </table>

    </div>

</div>

</body>
</html>
