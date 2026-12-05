
<?php
session_start();

if (!isset($_SESSION['Username']) ||
    strtolower($_SESSION['UserType']) != 'admin') {
    die("Admin access only.");
}

$conn = mysqli_connect(
    "localhost", "root", "", "schoolproject", 3307
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Already paid admission ID
$admission_id = 10;

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM admission
     WHERE id = ? AND payment_status = 'Paid'"
);

mysqli_stmt_bind_param($stmt, "i", $admission_id);
mysqli_stmt_execute($stmt);

$admission = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$admission) {
    die("Paid admission not found.");
}

// Check existing account
$stmt = mysqli_prepare(
    $conn,
    "SELECT ID FROM user WHERE Email = ?"
);

mysqli_stmt_bind_param($stmt, "s", $admission['email']);
mysqli_stmt_execute($stmt);

$existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($existing) {
    die("Student account already exists. User ID: " . $existing['ID']);
}

// Generate temporary password
$temp_password = bin2hex(random_bytes(4));
$hashed_password = password_hash($temp_password, PASSWORD_DEFAULT);

// Create student account
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO user
    (Username, Phone, Email, UserType, Password, course_id)
    VALUES (?, ?, ?, 'student', ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssssi",
    $admission['name'],
    $admission['phone'],
    $admission['email'],
    $hashed_password,
    $admission['course_id']
);

if (mysqli_stmt_execute($stmt)) {

    echo "<h2>Student account created successfully!</h2>";
    echo "Username: " . htmlspecialchars($admission['name']) . "<br>";
    echo "Email: " . htmlspecialchars($admission['email']) . "<br>";
    echo "Temporary Password: " . htmlspecialchars($temp_password) . "<br>";
    echo "User ID: " . mysqli_insert_id($conn);

} else {
    echo "Error: " . mysqli_stmt_error($stmt);
}

?>
