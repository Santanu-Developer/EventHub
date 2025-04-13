<?php
include_once("./Show/show_post_details.php");
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post_name = trim($_POST['postName']);
    $status = trim($_POST['status']);

    if ($post_name && $status) {
        $stmt = $conn->prepare("INSERT INTO Post (Post_Name, Status) VALUES (?, ?)");
        $stmt->bind_param("ss", $post_name, $status);
        echo $stmt->execute() ? "success" : "Error: " . $stmt->error;
    } else {
        echo "Error: All fields are required.";
    }
    exit();
}

?>

<script>
    document.getElementById('addEventModal').addEventListener('shown.bs.modal', function () {
    this.removeAttribute('aria-hidden');
        let formData = new FormData(this);
        fetch("add_post_details.php", {
            method: "POST",
            body: formData
        }).then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                document.getElementById("addEventForm").reset();
                let modal = bootstrap.Modal.getInstance(document.getElementById('addEventModal'));
                modal.hide();
                location.reload();
            } else {
                alert(data);
            }
        });
    });
</script>