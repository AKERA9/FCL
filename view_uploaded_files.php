<?php
include 'sidebardas.php';

// Get the user ID from session
$user_id = $_SESSION['user_id'];

// Prepare SQL query to fetch the uploaded files of the logged-in user
$sql = "SELECT * FROM design_uploads WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch all files
$files = [];
while ($row = $result->fetch_assoc()) {
    $files[] = $row;
}

$stmt->close();
$conn->close();
?>
<!-- Main Content -->
<div class="main-content" id="main-content">
    <h4 class="mb-3">My Library</h4>
<div class="row">
    <?php foreach ($files as $file): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card p-3">
                <div class="mb-2">
                    <strong>Date:</strong> <?= $file['uploaded_at'] ?>
                </div>
                <div class="mb-2">
                    <strong>Description:</strong><br>
                    <?= nl2br(htmlspecialchars($file['description'])) ?>
                </div>
                <div class="mb-2">
                    <strong>File:</strong><br>
                    <a href="view_file.php?id=<?= $file['id'] ?>" target="_blank">
                        <?= htmlspecialchars(basename($file['file_path'])) ?>
                    </a>
                </div>
                <div>
                    <strong>Status:</strong><br>
                    <?php
                        $status = htmlspecialchars($file['status']);
                        $statusColor = match($status) {
                            'Completed' => 'success',
                            'Under Process' => 'warning',
                            'File Uploaded' => 'secondary',
                            default => 'dark',
                        };
                    ?>
                    <span class="badge bg-<?= $statusColor ?>"><?= $status ?></span>
                </div><br>
				<div class="mb-2"><strong>Result:</strong><br>
					<span class="ms-1"><a href="<?= $file['admin_file_path'] ?>" target="_blank"><?= basename($file['admin_file_path']) ?></a></span>
				</div><br>
				<div><strong>Note:</strong><br><?= htmlspecialchars($file['note']) ?></div>
				
            </div>
        </div>
    <?php endforeach; ?>
</div>

</div>
</body>
</html>
