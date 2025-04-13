/*Insert into database*/
<?php
include_once("./Show/show_guest_payments.php");
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $guestName = $_POST['guestName'];
    $payment = $_POST['payment'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO Guest_Payment (Guest_Name, Payment, Status) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $guestName, $payment, $status);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    exit();
}

?>

<script>
    document.getElementById("addEventForm").addEventListener("submit", function(event) {
        event.preventDefault();
        let formData = new FormData(this);
        fetch("add_guest_payment.php", {
            method: "POST",
            body: formData
        }).then(response => response.text())
        .then(data => {
            document.getElementById("addEventForm").reset();
            let modal = bootstrap.Modal.getInstance(document.getElementById('addEventModal'));
            modal.hide();
            location.reload();
        });
    });
</script>
