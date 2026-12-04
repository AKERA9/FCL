<?php
include 'sidebardas.php';

// Get the file ID from the URL
$file_id = $_GET['id'];

// Prepare SQL query to fetch the file details
$sql = "SELECT * FROM design_uploads WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $file_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if file exists
$file = $result->fetch_assoc();

if ($file) {
    // File found, proceed to display
    $file_path = $file['file_path'];
    $file_name = basename($file_path);
    $file_extension = pathinfo($file_path, PATHINFO_EXTENSION);

    // Check if the file exists on the server
    if (file_exists($file_path)) {
        // Display file depending on its type
        if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
            // Display image files
            echo "<img src='$file_path' alt='$file_name' />";
        } elseif (in_array($file_extension, ['pdf', 'docx', 'txt'])) {
            // Display PDF or text files
            echo "<iframe src='$file_path' width='100%' height='600px'></iframe>";
        } else {
            // For other file types, provide a download link
            echo "<a href='$file_path' download>Click here to download the file</a>";
        }
    } else {
        echo "File not found on the server.";
    }
} else {
    echo "File not found.";
}

$stmt->close();
$conn->close();
?>
