
<?php

session_start();

$conn = mysqli_connect(
    "localhost", "root", "", "schoolproject", 3307
);

if (!$conn) {
    die("Database connection failed");
}

if (!isset($_SESSION['demo_admission_id'])) {
    die("Invalid access.");
}

$id = (int)($_GET['id'] ?? 0);

if ($id !== (int)$_SESSION['demo_admission_id']) {
    die("Invalid admission ID.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT a.*, c.course_name
     FROM admission a
     LEFT JOIN courses c ON a.course_id = c.id
     WHERE a.id = ? AND a.payment_status = 'Paid'"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Payment is not completed.");
}

// Get student login details

$new_password =
    $_SESSION['new_student_temp_password'] ?? '';

$student_email =
    $_SESSION['new_student_email'] ?? '';

$existing_account =
    $_SESSION['existing_student_account'] ?? false;

// Remove temporary password after retrieving it

unset($_SESSION['new_student_temp_password']);

?>

<!DOCTYPE html>
<html>
<head>

<title>Admission Successful</title>

<style>

body {
    font-family: Arial;
    background: #e8f5e9;
}

.success-box {
    width: 450px;
    margin: 80px auto;
    padding: 30px;
    background: white;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 0 12px #ccc;
}

h1 {
    color: green;
}

.details {
    text-align: left;
    background: #f1f8f3;
    padding: 15px;
    line-height: 2;
}

.credentials {
    background: #e8f5e9;
    padding: 15px;
    margin-top: 20px;
    border-radius: 8px;
    text-align: left;
}

button {
    background: #1769aa;
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

</style>

</head>

<body>

<div class="success-box">

<h1>✓ Payment Successful!</h1>

<h3>Your Admission is Confirmed</h3>

<div class="details">

<b>Name:</b>
<?php echo htmlspecialchars($student['name']); ?>

<br>

<b>Email:</b>
<?php echo htmlspecialchars($student['email']); ?>

<br>

<b>Course:</b>
<?php echo htmlspecialchars($student['course_name']); ?>

<br>

<b>Course Fee:</b>
₹<?php echo number_format((float)$student['amount'], 2); ?>

<br>

<b>Admission ID:</b>
<?php echo $student['id']; ?>

<br>

<b>Payment ID:</b>
<?php echo htmlspecialchars($student['payment_id']); ?>

<br>

<b>Payment Status:</b>
<span style="color:green;">PAID</span>

</div>

<?php if (!$existing_account && $new_password != "") { ?>

<div class="credentials">

<h3 style="color:green;">
Student Account Created!
</h3>

<b>Login Username:</b>
<?php echo htmlspecialchars($student_email); ?>

<br><br>

<b>Temporary Password:</b>
<?php echo htmlspecialchars($new_password); ?>

<p style="color:red;">
Please save your password.
</p>

</div>

<?php } elseif ($existing_account) { ?>

<p style="color:green;">
Your existing student account has been updated.
Use your existing password to login.
</p>

<?php } ?>

<br>

<button onclick="window.location.href='index.php'">
Back to Home
</button>

</div>

</body>
</html>
