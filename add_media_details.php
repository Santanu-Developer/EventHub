<?php
include_once("./Show/show_media_details.php");
?>
/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mediaType = $_POST['mediaType'];
    $details = $_POST['details'];
    $status = $_POST['status'];

    $sql = "INSERT INTO Media(Media_Type,Details, Status) VALUES ('$mediaType', '$details','$status')";
    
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
        fetch("add_media_details.php", {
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
