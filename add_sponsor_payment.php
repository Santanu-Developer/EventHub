<?php
include_once("./Show/show_sponsor_payment.php");
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sponsorName = $conn->real_escape_string($_POST['sponsorName']);
    $eventName = $conn->real_escape_string($_POST['eventName']);
    $amount = $conn->real_escape_string($_POST['amount']);
    $paymentDate = $conn->real_escape_string($_POST['paymentDate']);

    $sql = "INSERT INTO Sponsor_Amount (Sponsor_Name, Event_Name, Sponsor_Amount, Date) 
            VALUES ('$sponsorName', '$eventName', '$amount', '$paymentDate')";
    
    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }
    exit();
}
?>

<script>
    document.getElementById("addEventForm").addEventListener("submit", function(event) {
        event.preventDefault();
        let formData = new FormData(this);
        fetch("add_sponsor_payment.php", {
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