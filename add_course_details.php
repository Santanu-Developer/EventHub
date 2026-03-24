<?php
include_once("./Show/show_courses_details.php");
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $courseName = $conn->real_escape_string($_POST['courseName']);
    $status = $conn->real_escape_string($_POST['status']);

    $sql = "INSERT INTO Courses(Course_Name, Status) VALUES ('$courseName', '$status')";
    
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
        fetch("add_course_details.php", {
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
