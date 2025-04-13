/* add_event_type.php */
<?php
include 'db.php';
include_once("header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Event Types</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Event Type</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Event List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Event Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="eventTableBody">
                                <?php
                                $sql = "SELECT * FROM Event_Type";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $row["Event_Type"] . "</td>";
                                        echo "<td>" . $row["Status"] . "</td>";
                                        echo "<td>
                                        <a href='edit_event_type.php?Event_Type=" . urlencode($row["Event_Type"]) . "' class='btn btn-secondary'>Edit</a>
                                        <a href='delete_event_type.php?Event_Type=" . urlencode($row["Event_Type"]) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this event type?');\">Delete</a>
                                      </td>";
                                    echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>No events found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <?php include_once("footer.php"); ?>
    </div>
</div>


<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEventModalLabel">Add Event Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <label for="eventType" class="form-label">Event Type</label>
                        <input type="text" class="form-control" id="eventType" name="eventType" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

/*Insert into database*/
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventType = $_POST['eventType'];
    $status = $_POST['status'];

    $sql = "INSERT INTO Event_Type (Event_Type, Status) VALUES ('$eventType', '$status')";
    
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
        fetch("add_event_type.php", {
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
