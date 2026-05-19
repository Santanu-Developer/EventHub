<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Sponsor Amount</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Sponsor Amount</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Payment List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Sponsor Name</th>
                                    <th>Event Name</th>
                                    <th>Sponsor Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sponsorTableBody">
                                <?php
                                $sql = "SELECT * FROM Sponsor_Amount";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $sponsorNameRaw = (string) ($row["Sponsor_Name"] ?? '');
                                        $eventNameRaw = (string) ($row["Event_Name"] ?? '');
                                        $dateRaw = (string) ($row["Date"] ?? '');
                                        $sponsor_name = htmlspecialchars($sponsorNameRaw, ENT_QUOTES, 'UTF-8');
                                        $event_name = htmlspecialchars($eventNameRaw, ENT_QUOTES, 'UTF-8');
                                        $payment = htmlspecialchars((string) ($row["Sponsor_Amount"] ?? ''), ENT_QUOTES, 'UTF-8');
                                        $payment_date = htmlspecialchars($dateRaw, ENT_QUOTES, 'UTF-8');

                                        echo "<tr>
                                                <td>$sponsor_name</td>
                                                <td>$event_name</td>
                                                <td>$payment</td>
                                                <td>$payment_date</td>
                                                <td>
                                                    <a href='edit_sponsor_payment.php?Sponsor_Name=" . urlencode($sponsorNameRaw) . "&Event_Name=" . urlencode($eventNameRaw) . "&Date=" . urlencode($dateRaw) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_sponsor_payment.php?Sponsor_Name=" . urlencode($sponsorNameRaw) . "&Event_Name=" . urlencode($eventNameRaw) . "&Date=" . urlencode($dateRaw) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>No Payment Records Found</td></tr>";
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
                <h5 class="modal-title" id="addEventModalLabel">Add Sponsor Amount</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm" method="POST">
                    <div class="mb-3">
                        <label for="sponsorName" class="form-label">Sponsor Name</label>
                        <input type="text" class="form-control" id="sponsorName" name="sponsorName" required>
                    </div>
                    <div class="mb-3">
                        <label for="eventName" class="form-label">Event Name</label>
                        <select class="form-select" id="eventName" name="eventName" required>
                        <option value="">Select Event</option>
                        <?php
                            $sql = "SELECT * FROM Event_Type";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $eventName = $row["Event_Type"];
                                    echo "<option value=\"$eventName\">$eventName</option>";
                                }
                            }   
                        ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Sponsor Amount</label>
                        <input type="number" class="form-control" id="amount" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="paymentDate" class="form-label">Payment Date</label>
                        <input type="date" class="form-control" id="paymentDate" name="paymentDate" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
