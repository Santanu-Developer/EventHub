<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Guest Payment</h2>
            <div class="mb-4">
                <a href="add_guest_payment.php" class="btn btn-secondary">Add Guest Payment</a>
            </div>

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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Guest_Payment";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $guest_name = htmlspecialchars($row["Guest_Name"]);
                                    $payment = htmlspecialchars($row["Payment"]);
                                    $status = htmlspecialchars($row["Status"]);

                                    echo "<tr>
                                            <td>$guest_name</td>
                                            <td>$payment</td>
                                            <td>$status</td>
                                            <td>
                                                <a href='edit_guest_payment.php?Guest_Name=" . urlencode($guest_name) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_guest_payment.php?Guest_Name=" . urlencode($guest_name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center'>No Payment Records Found</td></tr>";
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

