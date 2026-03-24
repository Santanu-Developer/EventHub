<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Sponsor Amount</h2>
            <div class="mb-4">
                <a href="add_sponsor_payment.php" class="btn btn-secondary">Add Sponsor Payment</a>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Payment List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Sponsor Name</th>
                                <th>Event Name</th>
                                <th>Sponsor Amount</th>
                                <th>Payment Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Sponsor_Amount";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $sponsor_name = htmlspecialchars($row["Sponsor_Name"]);
                                    $event_name = htmlspecialchars($row["Event_Name"]);
                                    $payment = htmlspecialchars($row["Sponsor_Amount"]);
                                    $payment_date = htmlspecialchars($row["Date"]);

                                    echo "<tr>
                                            <td>$sponsor_name</td>
                                            <td>$event_name</td>
                                            <td>$payment</td>
                                            <td>$payment_date</td>
                                            <td>
                                                <a href='edit_sponsor_payment.php?Sponsor_Name=" . urlencode($sponsor_name) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_sponsor_payment.php?Sponsor_Name=" . urlencode($sponsor_name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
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

