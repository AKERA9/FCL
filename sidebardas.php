<?php
include 'menu.php';
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT username, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
		.header{
			background: white;
		}
        .toggle-btn {
            color: #333;
            cursor: pointer;
            position: relative;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #fff;
            padding: 5px 10px;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #333;
            color: white;
            position: fixed	;
            left: -250px;
            padding-top: 60px;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar.open {
            left: 0;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 12px 20px;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .sidebar ul li a:hover {
            color:yellow;
        }

        .main-content {
            margin-left: 0;
            padding: 60px 20px;
            transition: margin-left 0.3s ease;
        }

        .main-content.shifted {
            margin-left: 250px;
        }

        h1 {
            color: #533dea;
        }

        p {
            color: #555;
        }
		/* Desktop View - Sidebar always open, no toggle button */
@media (min-width: 601px) {
    .sidebar {
        left: 0 !important;
    }

    .main-content {
        margin-left: 250px !important;
    }

    .toggle-btn {
        display: none;
    }
}

/* Mobile View - Sidebar hidden initially, toggle enabled */
@media (max-width: 600px) {
    .toggle-btn {
        display: inline-block;
        position: fixed;
        top: 80px; /* adjust if menu height is different */
        left: 20px;
        font-size: large;
        z-index: 1001;
        background: #fff;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .sidebar {
        left: -250px;
    }

    .sidebar.open {
        left: 0;
    }

    .main-content {
        margin-left: 0;
    }

    .main-content.shifted {
        margin-left: 250px;
    }
}

    </style>
</head>
<body>

<!-- Toggle Buttons -->
<span id="toggleBtn" class="toggle-btn" onclick="toggleSidebar()">☰</span>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <a href="dashboard.php" style=" text-decoration: none;"><p style="font-size: large;color: #767676;margin-left: 5px;overflow-wrap: anywhere;"><?= htmlspecialchars($email); ?></p></a>
    <ul>
        <li><a href="upload_design.php">Upload file </a></li>
        <li><a href="view_uploaded_files.php">My Library</a></li>
        <li><a href="your_info.php">Profile</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="logout.php" style="color: #da0a0a;">Logout</a></li>
    </ul>
</div>

<!-- Main Content start-->

<!-- Main Content end -->

<!-- JavaScript to toggle sidebar -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const toggleBtn = document.getElementById('toggleBtn');

        sidebar.classList.toggle('open');
        mainContent.classList.toggle('shifted');

        if (sidebar.classList.contains('open')) {
            toggleBtn.textContent = '✖'; // Close icon
        } else {
            toggleBtn.textContent = '☰'; // Menu icon
        }
    }
</script>

</body>
</html>
