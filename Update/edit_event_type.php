/* edit_event_type.php */
<?php
include 'db.php';
include_once("header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Edit Event Type</h2>
                <?php
                $eventType = '';
                if (isset($_POST['Event_Type'])) {
                    $eventType = $_POST['Event_Type'];
                } elseif (isset($_GET['Event_Type'])) {
                    $eventType = $_GET['Event_Type'];
                }
                
                if ($eventType !== '') {
                    $sql = "SELECT * FROM Event_Type WHERE Event_Type = '$eventType'";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                    } else {
                        echo "<p>No such Event Type found in database.</p>";
                    }
                } else {
                    echo "<p>No Event Type provided.</p>";
                }
                
                ?>
                <form method="POST" action="update_event_type.php">
                    <div class="mb-3">
                        <label for="eventType" class="form-label">Event Type</label>
                        <input type="text" class="form-control" id="eventType" name="eventType" 
                        value="<?php echo isset($row['Event_Type']) ? $row['Event_Type'] : ''; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                        <option value="Active" <?php echo (isset($row['Status']) && $row['Status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo (isset($row['Status']) && $row['Status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>

                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
            </div>
        </main>
        <?php include_once("footer.php"); ?>
    </div>
</div>
