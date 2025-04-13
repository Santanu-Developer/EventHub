/*Insert into database*/
<?php
include_once("./Show/show_rented_place.php");
?>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $rent = $_POST['rent'];
    $capacity = $_POST['capacity'];
    $booking_date = $_POST['bookingDate'];
    $booked_by = $_POST['bookedBy'];

    $sql = "INSERT INTO Rented_Place(Name, Address, Contact, Rent, Capacity, Booking_Date, Booked_By) VALUES ('$name', '$address', '$contact', '$rent', '$capacity', '$booking_date', '$booked_by')";
    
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
        fetch("add_rented_place.php", {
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
