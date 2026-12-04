<?php
include 'db.php';
session_start();

if (!isset($_SESSION['reset_user'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['reset_user'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password = ? WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $new_password, $username);
    if ($stmt->execute()) {
        $message = "Password successfully updated. You can now <a href='login.php'>login</a>.";
        unset($_SESSION['reset_user']);
    } else {
        $message = "Error updating password.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>Set New Password</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php else: ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label>New Password:</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Update Password</button>
        </form>
    <?php endif; ?>
</body>
</html>
