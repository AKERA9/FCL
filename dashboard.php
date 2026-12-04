<?php
include 'sidebardas.php';
?>

<!-- Main Content -->
<div class="main-content" id="main-content">
    <h1>Welcome, <?= htmlspecialchars($username); ?>!</h1>
    <p>Here you can manage your designs, view your profile, and access powerful tools.</p>
	<br><br>
	<a href="index.php"><button class="btn btn-primary px-4 py-2" style="font-size: 18px;">
    <i class="bi bi-box-arrow-up-right"></i> Explore Content
</button></a>
</div>


</body>
</html>
