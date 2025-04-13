<?php
include_once("./Show/show_sponsor_details.php");
?>
/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sponsor_name = $_POST['sponsorName'];
    $organization = $_POST['organization'];
    $all_status = $_POST['all_status'];
    $contact1 = $_POST['contact1'];
    $contact2 = $_POST['contact2'];
    $email = $_POST['email'];

    $sql = "INSERT INTO Sponsor_Details (Name, Organization, ALL_Status, Contact1, Contact2, Email) VALUES ('$sponsor_name', '$organization', '$all_status', '$contact1', '$contact2', '$email')";
    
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
        fetch("add_sponsor_details.php", {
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
