<?php
include_once("./Show/show_student_details.php");
?>
/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $dept_name = $_POST['dept_name'];
    $batch = $_POST['batch'];
    $section = $_POST['section'];
    $contact1 = $_POST['contact1'];
    $contact2 = $_POST['contact2'];
    $email = $_POST['email'];
    $post = $_POST['post'];

    $sql = "INSERT INTO Student(Name, Dept_Name, Batch, Section, Contact1, Contact2,Email,Post) VALUES ('$name', '$dept_name', '$batch', '$section', '$contact1', '$contact2', '$email', '$post')";
    
    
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
        fetch("add_student_details.php", {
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
