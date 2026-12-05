
<?php

session_start();

// DATABASE CONNECTION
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


// CHECK ADMISSION SESSION
if (!isset($_SESSION['demo_admission_id'])) {
    die("Invalid access. Please apply for admission first.");
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0 || $id !== (int)$_SESSION['demo_admission_id']) {
    die("Invalid admission ID.");
}


// FETCH ADMISSION AND COURSE DETAILS
$stmt = mysqli_prepare(
    $conn,
    "SELECT a.*, c.course_name
     FROM admission a
     LEFT JOIN courses c ON a.course_id = c.id
     WHERE a.id = ?"
);

if (!$stmt) {
    die("Query error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Admission not found.");
}


// ALREADY PAID CHECK
if ($student['payment_status'] == 'Paid') {
    header("Location: payment_success.php?id=" . $id);
    exit();
}

$error = "";


// ======================================
// PAYMENT PROCESSING
// ======================================

if (isset($_POST['pay_now'])) {

    $action = $_POST['payment_action'] ?? '';

    // ==================================
    // PAYMENT SUCCESS
    // ==================================

    if ($action == 'success') {

        mysqli_begin_transaction($conn);

        try {

            // Generate Demo Payment ID
            $payment_id = "DEMO-" . strtoupper(bin2hex(random_bytes(5)));


            // CHECK EXISTING USER
            $check = mysqli_prepare(
                $conn,
                "SELECT ID, UserType
                 FROM user
                 WHERE Email = ?
                 FOR UPDATE"
            );

            if (!$check) {
                throw new Exception(mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $check,
                "s",
                $student['email']
            );

            mysqli_stmt_execute($check);

            $existing = mysqli_fetch_assoc(
                mysqli_stmt_get_result($check)
            );


            // ==================================
            // IF USER ALREADY EXISTS
            // ==================================

            if ($existing) {

                if (strtolower(trim($existing['UserType'])) != 'student') {
                    throw new Exception(
                        "This email already belongs to another account."
                    );
                }

                // Update existing student details
                $update_user = mysqli_prepare(
                    $conn,
                    "UPDATE user
                     SET Username = ?,
                         Phone = ?,
                         course_id = ?
                     WHERE ID = ?"
                );

                if (!$update_user) {
                    throw new Exception(mysqli_error($conn));
                }

                mysqli_stmt_bind_param(
                    $update_user,
                    "ssii",
                    $student['name'],
                    $student['phone'],
                    $student['course_id'],
                    $existing['ID']
                );

                if (!mysqli_stmt_execute($update_user)) {
                    throw new Exception(
                        mysqli_stmt_error($update_user)
                    );
                }

            }

            // ==================================
            // IF NEW STUDENT
            // ==================================

            else {

                // Generate temporary password
                $temp_password = bin2hex(random_bytes(4));

                // Encrypt password
                $hashed_password = password_hash(
                    $temp_password,
                    PASSWORD_DEFAULT
                );


                // Insert new student into user table
                $insert = mysqli_prepare(
                    $conn,
                    "INSERT INTO user
                    (Username, Email, Phone, UserType, password, course_id)
                    VALUES (?, ?, ?, 'student', ?, ?)"
                );

                if (!$insert) {
                    throw new Exception(mysqli_error($conn));
                }

                mysqli_stmt_bind_param(
                    $insert,
                    "ssssi",
                    $student['name'],
                    $student['email'],
                    $student['phone'],
                    $hashed_password,
                    $student['course_id']
                );

                if (!mysqli_stmt_execute($insert)) {
                    throw new Exception(
                        mysqli_stmt_error($insert)
                    );
                }

                // Store temporary password for success page
                $_SESSION['new_student_temp_password'] = $temp_password;
                $_SESSION['new_student_email'] = $student['email'];

            }


            // ==================================
            // UPDATE PAYMENT STATUS
            // ==================================

            $payment_update = mysqli_prepare(
                $conn,
                "UPDATE admission
                 SET payment_status = 'Paid',
                     payment_id = ?
                 WHERE id = ?
                 AND payment_status != 'Paid'"
            );

            if (!$payment_update) {
                throw new Exception(mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $payment_update,
                "si",
                $payment_id,
                $id
            );

            if (!mysqli_stmt_execute($payment_update)) {
                throw new Exception(
                    mysqli_stmt_error($payment_update)
                );
            }

            if (mysqli_stmt_affected_rows($payment_update) != 1) {
                throw new Exception("Payment could not be completed.");
            }


            // SAVE ALL CHANGES
            mysqli_commit($conn);

            header("Location: payment_success.php?id=" . $id);
            exit();

        } catch (Exception $e) {

            mysqli_rollback($conn);

            unset(
                $_SESSION['new_student_temp_password'],
                $_SESSION['new_student_email']
            );

            $error = $e->getMessage();
        }

    }


    // ==================================
    // PAYMENT FAILURE
    // ==================================

    elseif ($action == 'failed') {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE admission
             SET payment_status = 'Failed'
             WHERE id = ?
             AND payment_status != 'Paid'"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $error = "Demo payment failed. Please try again.";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Demo Payment</title>

<style>

body {
    font-family: Arial;
    background: #f0f4f8;
}

.payment-box {
    width: 430px;
    margin: 70px auto;
    padding: 30px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 0 12px #ccc;
}

h1 {
    text-align: center;
    color: #1769aa;
}

.details {
    background: #eef5fa;
    padding: 15px;
    line-height: 2;
}

.amount {
    text-align: center;
    font-size: 28px;
    color: green;
    font-weight: bold;
}

button {
    width: 100%;
    padding: 13px;
    margin-top: 15px;
    border: none;
    border-radius: 5px;
    background: #1769aa;
    color: white;
    cursor: pointer;
}

.failed {
    background: #dc3545;
}

.demo {
    background: #fff3cd;
    padding: 12px;
    text-align: center;
}

.error {
    color: red;
    text-align: center;
}

</style>

</head>

<body>

<div class="payment-box">

<h1>Payment Details</h1>

<div class="details">

    <b>Student:</b>
    <?php echo htmlspecialchars($student['name']); ?>

    <br>

    <b>Email:</b>
    <?php echo htmlspecialchars($student['email']); ?>

    <br>

    <b>Course:</b>
    <?php echo htmlspecialchars($student['course_name'] ?? 'Not Selected'); ?>

    <br>

    <b>Admission ID:</b>
    <?php echo $id; ?>

</div>


<p class="amount">
₹<?php echo number_format((float)$student['amount'], 2); ?>
</p>


<p class="demo">
    DEMO PAYMENT ONLY<br>
    No real money will be deducted.
</p>


<p>Select Payment Method</p>


<form method="POST">

    <label>
        <input type="radio" name="method" value="UPI" checked>
        UPI
    </label>

    <br><br>

    <label>
        <input type="radio" name="method" value="Card">
        Debit / Credit Card
    </label>

    <br><br>

    <label>
        <input type="radio" name="method" value="Net Banking">
        Net Banking
    </label>

    <input type="hidden"
           name="payment_action"
           value="success">

    <button type="submit" name="pay_now">
        Pay Now
    </button>

</form>


<form method="POST">

    <input type="hidden"
           name="payment_action"
           value="failed">

    <button type="submit"
            name="pay_now"
            class="failed">

        Simulate Payment Failure

    </button>

</form>


<?php if ($error != "") { ?>

    <p class="error">
        <?php echo htmlspecialchars($error); ?>
    </p>

<?php } ?>


</div>

</body>
</html>
