
<?php
include 'db.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $stmt->bind_result($email);
        if ($stmt->fetch()) {
            $stmt->close();

            $stmt2 = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt2->bind_param("ss", $new_password, $email);
            $stmt2->execute();

            echo "Password reset successfully. <a href='login.php'>Login Now</a>";
        } else {
            echo "Invalid token.";
        }
    } else {
?>
    <form method="post">
        Enter new password: <input type="password" name="password" required>
        <button type="submit">Reset Password</button>
    </form>
<?php
    }
} else {
    echo "No token provided.";
}
?>
