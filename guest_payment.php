<?php
include 'db.php';
include_once("includes/header.php");
?>

<div id="layoutSidenav">
    <?php include_once("includes/sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Guest Payment</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Guest Amount</button>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i> Payment List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Guest Name</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="guestTableBody">
                                <?php
                                $sql = "SELECT * FROM Guest_Payment";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $guestName = (string) ($row["Guest_Name"] ?? '');
                                        $payment = (string) ($row["Payment"] ?? '');
                                        $status = (string) ($row["Status"] ?? '');
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($guestName, ENT_QUOTES, 'UTF-8') . "</td>";
                                        echo "<td>" . htmlspecialchars($payment, ENT_QUOTES, 'UTF-8') . "</td>";
                                        echo "<td>" . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . "</td>";
                                        echo "<td>
                                                <a href='edit_guest_payment.php?Guest_Name=" . urlencode($guestName) . "&Payment=" . urlencode($payment) . "&Status=" . urlencode($status) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_guest_payment.php?Guest_Name=" . urlencode($guestName) . "&Payment=" . urlencode($payment) . "&Status=" . urlencode($status) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure?');\">Delete</a>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4'>No Payment Record found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <?php include_once("includes/footer.php"); ?>
    </div>
</div>

<!-- Add Guest Payment Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Guest Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <label for="guestName" class="form-label">Guest Name</label>
                        <input type="text" class="form-control" id="guestName" name="guestName" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment" class="form-label">Payment</label>
                        <input type="number" class="form-control" id="payment" name="payment" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="Complete">Complete</option>
                            <option value="Due">Due</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("addEventForm").addEventListener("submit", function(event) {
    event.preventDefault();
    let formData = new FormData(this);

    fetch("add_guest_payment.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "success") {
            document.getElementById("addEventForm").reset();
            let modal = bootstrap.Modal.getInstance(document.getElementById('addEventModal'));
            modal.hide();
            location.reload();
        } else {
            alert("Error: " + data);
        }
    })
    .catch(error => console.error("Fetch error:", error));
});
</script>

