
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(
    "localhost", "root", "", "schoolproject", 3307
);

$conn->set_charset("utf8mb4");

$message = "";

if (isset($_POST['reset'])) {

    $newPassword = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($newPassword !== $confirm) {
        $message = "Passwords do not match!";
    }
    elseif (strlen($newPassword) < 8) {
        $message = "Minimum 8 characters required!";
    }
    else {

        $hash = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare(
            "UPDATE user
             SET Password = ?
             WHERE Username = ?
             AND LOWER(UserType) = 'admin'"
        );

        $username = "admin";

        $stmt->bind_param("ss", $hash, $username);
        $stmt->execute();

        $check = $conn->prepare(
            "SELECT Password FROM user
             WHERE Username = ?
             AND LOWER(UserType) = 'admin'"
        );

        $check->bind_param("s", $username);
        $check->execute();

        $result = $check->get_result();
        $row = $result->fetch_assoc();

        if ($row && password_verify($newPassword, $row['Password'])) {
            $message = "Admin password updated successfully!";
        } else {
            $message = "Password verification failed!";
        }
    }
}
?>

<h2>Reset Admin Password</h2>

<h3><?php echo htmlspecialchars($message); ?></h3>

<form method="POST">
    <input type="password" name="new_password"
           placeholder="New Password" required>

    <br><br>

    <input type="password" name="confirm_password"
           placeholder="Confirm Password" required>

    <br><br>

    <button type="submit" name="reset">
        Reset Password
    </button>
</form>
