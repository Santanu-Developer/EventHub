<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Event Details</h2>
            <div class="mb-4">
                <a href="add_event_type.php" class="btn btn-secondary">Add Event Type</a>
            </div>
            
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Event_Type";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row["Event_Type"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["Status"]) . "</td>";
                                    echo "<td>
                                            <a href='edit_event_type.php?Event_Type=" . urlencode($row["Event_Type"]) . "' class='btn btn-secondary'>Edit</a>
                                            <a href='delete_event_type.php?Event_Type=" . urlencode($row["Event_Type"]) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this event type?');\">Delete</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No events found</td></tr>";
                            }
                            
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</div>
