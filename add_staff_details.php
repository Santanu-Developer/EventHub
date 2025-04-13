<?php
include_once("./Show/show_staff_details.php");
?>

/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $dept_name = $_POST['dept_name'];
    $designation = $_POST['designation'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $post = $_POST['post'];

    $sql = "INSERT INTO Staff(Name, Dept_Name, Designation, Contact,Email,Post) VALUES ('$name', '$dept_name', '$designation', '$contact', '$email', '$post')";
    
    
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
        fetch("add_staff_details.php", {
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
