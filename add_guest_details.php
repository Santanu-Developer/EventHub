/*Insert into database*/
<?php
include_once("./Show/show_guest_details.php");
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $guestName = $_POST['guestName'];
    $designation = $_POST['designation'];
    $organization = $_POST['organization'];
    $dept = $_POST['dept'];
    $qualification = $_POST['qualification'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    $sql = "INSERT INTO Guest_Details (Guest_Name, Designation, Organization, Dept, Qualification, Contact, Email) VALUES ('$guestName', '$designation', '$organization', '$dept', '$qualification', '$contact', '$email')";
    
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
        fetch("add_guest_details.php", {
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

</body>
</html>