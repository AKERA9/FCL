<?php
include 'db.php';
include 'menu.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        $success = "Registered successfully. <a href='login.php'>Login Now</a>";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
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
        .login-form {
            text-align-last: left;
            padding: 65px;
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
                padding: 5px;
            }
        }
        .dot {
            border-radius: 0px;
            background: #533dea;
            color: white;
        }

        .dot:hover {
            background: #3522b9;
            color: white;
        }
		.use {
			    margin-top: 8px;
		}
    </style>
</head>
<body style="background: #f5f5f5;">

<div class="container login-container d-flex align-items-center">
    <div class="row w-100 justify-content-center">
        <!-- GIF Column -->
        <div class="col-md-6 gif-column d-flex align-items-center">
            <img src="add.gif" alt="Register Animation" class="img-fluid">
        </div>

        <!-- Registration Form Column -->
        <div class="col-md-6 d-flex align-items-center">
            <div class="login-form w-100">
                <h3 class="text-center mb-4">
                    <span style="color:#533dea; font-weight:bold;">Register</span> to join our 
                    <span style="color:#ffc107; font-weight:bold;">creative community</span>
                </h3>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center"><?= $error ?></div>
                <?php elseif (!empty($success)): ?>
                    <div class="alert alert-success text-center"><?= $success ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="username" required placeholder="Enter username" style="border-radius:0px;">
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" required placeholder="Enter email" style="border-radius:0px;">
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" name="password" required placeholder="Enter password" style="border-radius:0px;">
                    </div>
                    <div class="form-group login dot">
                        <button type="submit" class="btn btn-login dot" style="color:white;">Register</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    Already have an account? <a href="login.php">Login here</a>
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
