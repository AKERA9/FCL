<?php
include 'db.php';
include 'menu.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($user_id, $hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
        $_SESSION['user_id'] = $user_id;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
                background: #f5f5f5;
        }
        .login-container {
            min-height: 100vh;
        }
		.header{
			background:white;
		}
		.login-form{
			text-align-last: left;
			padding: 65px;
			border-radius:0px;
		}
        .gif-column img {
            width: 100%;
            height: auto;
        }
        .form-control {
            border-radius: 0px;
			
        }
        .btn-login {
            background-color: #533dea;
            color: white;
            width: 100%;
            border-radius: 0;
        }
        .btn-login:hover {
            background-color: #3522b9;
        }
        @media (max-width: 768px) {
            .gif-column {
                margin-bottom: 30px;
            }
            .login-form {
                margin-top: 0;
				padding: 05px;
				border-left-style: none;
            }
        }
				.dot{
			border-radius: 0px;background:#533dea;
			color:white;
		}
		
		.dot:hover{
			background:#3522b9;
			color:white;
		}
		.use {
			    margin-top: 8px;
		}
    </style>
</head>
<body style=" background: #f5f5f5;">

<div class="container login-container d-flex align-items-center">
    <div class="row w-100 justify-content-center">
        <!-- GIF Column -->
        <div class="col-md-6 gif-column d-flex align-items-center">
            <img src="add.gif" alt="Login Animation" class="img-fluid">
        </div>

        <!-- Login Form Column -->
        <div class="col-md-6 d-flex align-items-center">
            <div class="login-form w-100">
                <h3 class="text-center mb-4">
    <span style="color:#533dea; font-weight:bold;">Login</span> to explore powerful 
    <span style="color:#ffc107; font-weight:bold;">tools</span> and exclusive 
    <span style="color:#e67e22; font-weight:bold;">features</span>
</h3>


                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" required placeholder="Enter email" style="border-radius:0px;">
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" name="password" required placeholder="Enter password" style="border-radius:0px;">
                    </div>
					<div class="form-group login dot">
						<button type="submit" class="btn btn-login dot" style="color:white;">Login</button>
					</div>
                </form>

                <div class="text-center mt-3">
                    <a href="forgot_password.php">Forgot Password?</a> |
                    <a href="register.php">Register</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>
