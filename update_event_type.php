<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventType = $_POST['eventType'];
    $status = $_POST['status'];

    $sql = "UPDATE Event_Type SET Status = '$status' WHERE Event_Type = '$eventType'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Event Type updated successfully!');
                window.location.href = 'add_event.php';
              </script>";
    } else {
        echo "<script>
                alert('Error updating event type: " . $conn->error . "');
                window.history.back();
              </script>";
    }
}

$conn->close();
?>
