/* add_event_type.php */
<?php
include_once("./Show/show_event.php");
?>

/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventType = $_POST['eventType'];
    $status = $_POST['status'];

    $sql = "INSERT INTO Event_Type (Event_Type, Status) VALUES ('$eventType', '$status')";
    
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
        fetch("add_event.php", {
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
