<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file_id = $_POST['file_id'];
    $note = $_POST['note'];

    $stmt = $conn->prepare("UPDATE design_uploads SET note = ? WHERE id = ?");
    $stmt->bind_param("si", $note, $file_id);
    $stmt->execute();

    echo $note; // Return the updated note content as a response

    $stmt->close();
    $conn->close();
}
?>
