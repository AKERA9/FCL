<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "Please login first.";
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $description = $_POST['description'] ?? '';
    $order_type = $_POST['order_type'] ?? '';
    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($_FILES["design_file"])) {
        $fileName = basename($_FILES["design_file"]["name"]);
        $targetFile = $uploadDir . time() . "_" . $fileName;

        if (move_uploaded_file($_FILES["design_file"]["tmp_name"], $targetFile)) {
            // Add the status column and set it to "File Uploaded"
            $status = "File Uploaded";  // Set default status to "File Uploaded"

            // Modify the SQL query to include the status column
            $sql = "INSERT INTO design_uploads (user_id, file_path, description, order_type, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issss", $user_id, $targetFile, $description, $order_type, $status);
            $stmt->execute();
            $stmt->close();

            echo "✅ Your file has been uploaded successfully! It's now in the 'File Uploaded' stage.";
        } else {
            echo "❌ Oops, something went wrong. Failed to move the uploaded file.";
        }
    } else {
        echo "❌ No file uploaded. Please choose a file to upload.";
    }
}
?>
