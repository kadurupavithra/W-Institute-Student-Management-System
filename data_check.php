
<?php

session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "schoolproject",
    3307
);

if (!$conn) {
    die("Database connection failed");
}

if (!isset($_POST['apply'])) {
    header("Location: index.php#admission");
    exit();
}

// Get student details

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$message = trim($_POST['message']);
$course_id = (int)$_POST['course_id'];

// Validate details

if (
    $name == "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $phone) ||
    $course_id <= 0
) {
    die("Please enter valid admission details.");
}

// Get course fee from database

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, course_name, fees
     FROM courses
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $course_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$course = mysqli_fetch_assoc($result);

if (!$course) {
    die("Invalid course selected.");
}

$amount = (float)$course['fees'];

if ($amount <= 0) {
    die("Invalid course fee.");
}

// Save admission with Pending payment

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO admission
    (name, email, phone, message, course_id,
     amount, payment_status)
    VALUES (?, ?, ?, ?, ?, ?, 'Pending')"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssssid",
    $name,
    $email,
    $phone,
    $message,
    $course_id,
    $amount
);

if (mysqli_stmt_execute($stmt)) {

    $admission_id = mysqli_insert_id($conn);

    $_SESSION['demo_admission_id'] = $admission_id;

    header(
        "Location: demo_payment.php?id=" . $admission_id
    );

    exit();

} else {

    die("Admission failed: " . mysqli_error($conn));

}

?>
