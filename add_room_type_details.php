<?php
include_once("./Show/show_room_type_details.php");
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roomType = $conn->real_escape_string($_POST['roomType']);

    $sql = "INSERT INTO Room_Type(Room_Type) VALUES ('$roomType')";
    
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
        fetch("add_room_type_details.php", {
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

    document.addEventListener("DOMContentLoaded", function() {
        let table = document.getElementById("datatablesSimple");
        if (table) {
            new simpleDatatables.DataTable(table);
        } else {
            console.error("Table element not found!");
        }
    });
</script>
</body>
</html>
