<?php
include 'db.php';

if (isset($_GET['Guest_Name'])) {
    $guestName = urldecode($_GET['Guest_Name']);

    $sql = "DELETE FROM Guest_Details WHERE Guest_Name = '$guestName'";

    if ($conn->query($sql) === TRUE) {
        header("Location: add_guest_details.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request!";
}

$conn->close();
?>
