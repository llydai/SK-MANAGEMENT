<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Optional: You can validate if the ID exists first

    $stmt = $conn->prepare("DELETE FROM volunteers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Redirect back to the dashboard
    header("Location: dash-volunteers.php");
    exit();
} else {
    echo "Invalid request.";
}
?>
