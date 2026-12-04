<?php
include 'sidebardas.php';
?>

<!-- Main Content -->
<div class="main-content" id="main-content">
        <h2>Your Info</h2>
        <p><strong>Username:</strong> <?= htmlspecialchars($username); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($email); ?></p>
        <p><strong>Password:</strong> ********</p>
        <a href="reset_password_request.php" class="btn btn-warning">Reset Password</a>
</div>


</body>
</html>
