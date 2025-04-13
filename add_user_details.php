<?php
include_once("./Show/show_user_details.php");
?>
/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $dept = $_POST['dept'];
    $status = $_POST['status'];

    $sql = "INSERT INTO Users(User_name, Pass, Role, Status, Dept) VALUES ('$username', '$password', '$role', '$status', '$dept')";
    
    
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
        fetch("add_user_details.php", {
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
