<?php
include_once("./Show/show_room_details.php");
?>
/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_no = $_POST['roomNo'];
    $building_no = $_POST['buildingNo'];
    $building_name = $_POST['buildingName'];
    $room_type = $_POST['roomType'];
    $room_capacity = $_POST['roomCapacity'];

    $sql = "INSERT INTO Room(Building_No, Room_No, Building_Name, Room_Type, Room_Capacity) VALUES ('$building_no', '$room_no', '$building_name', '$room_type', '$room_capacity')";
    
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
        fetch("add_room_details.php", {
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
