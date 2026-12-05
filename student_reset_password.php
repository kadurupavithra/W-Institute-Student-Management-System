
<?php

$conn = mysqli_connect(
    "localhost", "root", "", "schoolproject", 3307
);

if (!$conn) {
    die("Database connection failed");
}

$message = "";

if (isset($_POST['reset'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $message = "Passwords do not match!";
    }
    elseif (strlen($newPassword) < 8) {
        $message = "Password must contain at least 8 characters!";
    }
    else {

        // Only student accounts can reset password
        $stmt = mysqli_prepare(
            $conn,
            "SELECT ID FROM user
             WHERE Username = ?
             AND email = ?
             AND LOWER(UserType) = 'student'"
        );

        mysqli_stmt_bind_param(
            $stmt, "ss", $username, $email
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $hashedPassword = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            $update = mysqli_prepare(
                $conn,
                "UPDATE user
                 SET Password = ?
                 WHERE Username = ?
                 AND email = ?
                 AND LOWER(UserType) = 'student'"
            );

            mysqli_stmt_bind_param(
                $update,
                "sss",
                $hashedPassword,
                $username,
                $email
            );

            if (mysqli_stmt_execute($update)) {

                $message = "Student Password Reset Successful!";

            } else {

                $message = "Password reset failed!";
            }

        } else {

            $message = "Invalid Student Username or Email!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Password Reset</title>

<style>

* {
    box-sizing: border-box;
    font-family: Arial;
}

body {
    background: black;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.reset-box {
    background: white;
    width: 400px;
    padding: 35px;
    border-radius: 15px;
    text-align: center;
}

h2 {
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 13px;
    margin: 12px 0;
    border: none;
    background: #eee;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 13px;
    margin-top: 15px;
    background: #ff512f;
    color: white;
    border: none;
    border-radius: 25px;
    font-size: 17px;
    cursor: pointer;
}

.message {
    color: #d00000;
    font-weight: bold;
}

a {
    color: #ed008c;
}

</style>

</head>

<body>

<div class="reset-box">

    <h2>Student Password Reset</h2>

    <?php if($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Student Username"
               required>

        <input type="email"
               name="email"
               placeholder="Registered Email"
               required>

        <input type="password"
               name="new_password"
               placeholder="New Password"
               minlength="8"
               required>

        <input type="password"
               name="confirm_password"
               placeholder="Confirm Password"
               minlength="8"
               required>

        <button type="submit" name="reset">
            RESET PASSWORD
        </button>

    </form>

    <p>
        <a href="login.php">Back to Login</a>
    </p>

</div>

</body>
</html>
