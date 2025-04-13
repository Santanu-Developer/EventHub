<?php
include 'db.php';

if (isset($_GET['Event_Type'])) {
    $eventType = urldecode($_GET['Event_Type']);

    $sql = "DELETE FROM Event_Type WHERE Event_Type = '$eventType'";

    if ($conn->query($sql) === TRUE) {
        header("Location: add_event.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request!";
}

$conn->close();
?>
