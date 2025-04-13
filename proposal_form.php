<?php
include 'db.php'; // Database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color:rgb(66, 156, 204);
            padding: 40px 0;
            overflow-x: hidden;
        }

        .container {
            padding-top: 0;
            /* padding-bottom: 0;
            background-color: white; */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            margin: 0 auto;
            max-width: 800px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-top: 20px;
            margin-bottom: 20px;
             
        }

        .sticky-heading {
            position: sticky;
            top: 0;
            background-color: white;
            padding: 15px;
            z-index: 1000;
            margin-bottom: 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        form .form-label {
            font-weight: 500;
            margin-bottom: 5px;
        }

        input, select, textarea {
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }
        textarea {
          width: 100%; 
          height: auto;
          min-height: 100px; 
          padding: 10px;
          border: 1px solid #ccc;
          border-radius: 5px;
          font-size: 16px;
          resize: vertical;
        }

    </style>
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4 sticky-heading">Event Proposal</h2>
    <form action="submit_proposal.php" method="POST">
        <div class="row top">
            <!-- Event Type -->
            <div class="col-md-6">
            <label for="eventType" class="form-label">Event Type</label>
                    <select class="form-select" id="eventType" name="eventType" required>
                    <option value="">Select Event</option>
                    <?php
                        $sql = "SELECT * FROM Event_Type";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $event = $row["Event_Type"];
                                echo "<option value=\"$event\">$event</option>";
                            }
                        }
                    ?>
                    </select>
            </div>

            <!-- Department -->
            <div class="col-md-6">
            <label for="dept" class="form-label">Department</label>
                    <select class="form-select" id="dept" name="dept" required>
                    <option value="">Select Event</option>
                    <?php
                        $sql = "SELECT * FROM Department";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $dept = $row["Department"];
                                echo "<option value=\"$dept\">$dept</option>";
                            }
                        }
                    ?>
                    </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label class="form-label">Year</label>
                <input type="text" name="year" pattern="\d{4}" title="Enter a valid 4-digit year" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Session</label>
                <select class="form-select" name="session" required>
                    <option value="">Select Session</option>
                    <option value="odd">Odd</option>
                    <option value="even">Even</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date"  name="date" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Time</label>
                <input type="time"  name="time" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" required>
            </div>
        </div>

        <!-- Group/Single Selection -->
        <div class="mt-3">
            <label class="form-label">Participation Type</label>
            <select class="form-select" id="groupType" name="groupType" required>
                <option value="">Select Participation Type</option>
                <option value="single">Single</option>
                <option value="group">Group</option>
            </select>
        </div>
        <div class="mt-3" id="participantsDiv" style="display: none;">
            <label class="form-label">Number of Participants</label>
            <input type="number"  name="participants" min="1">
        </div>

        <!-- Location Selection -->
        <div class="mt-3">
            <label class="form-label">Location</label>
            <select class="form-select" id="location" name="location" required>
                <option value="">Select Location</option>
                <option value="incampus">In Campus</option>
                <option value="offcampus">Off Campus</option>
            </select>
        </div>

        <!-- If In Campus -->
        <div class="mt-3" id="incampusOptions" style="display: none;">
            <label class="form-label">Select Location</label>
            <select class="form-select" id="incampusType" name="incampusType">
                <option value="">Select Room Or Ground</option>
                <option value="room">Room</option>
                <option value="ground">Ground</option>
            </select>
            
        </div>
        <!-- Room Selection -->
        <div class="mt-3" id="roomSelect" style="display: none;">
        <label for="room" class="form-label">Room</label>
                    <select class="form-select" id="room" name="room" required>
                    <option value="">Select Room</option>
                    <?php
                        $sql = "SELECT * FROM Room_Type";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $room = $row["Room_Type"];
                                echo "<option value=\"$room\">$room</option>";
                            }
                        }
                    ?>
                    </select>
        </div>

        <!-- Ground Selection -->
        <div class="mt-3" id="groundSelect" style="display: none;">
        <label for="ground" class="form-label">Ground</label>
                    <select class="form-select" id="ground" name="ground" required>
                    <option value="">Select Ground</option>
                    <?php
                        $sql = "SELECT * FROM Ground";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $ground = $row["Ground_Name"];
                                echo "<option value=\"$ground\">$ground</option>";
                            }
                        }
                    ?>
                    </select>
        </div>

        <!-- Off Campus Location Input -->
        <div class="mt-3" id="offcampusInput" style="display: none;">
            <label class="form-label">Enter Location</label>
            <input type="text"  name="offcampusLocation">
        </div>


         <!-- Sponsor Selection -->
         <div class="mt-3">
            <label for="sponsor" class="form-label">Sponsor</label>
            <select class="form-select" id="sponsor" name="sponsor" required>
            <option value="">Select Sponsor</option>
            <?php
            $sql = "SELECT * FROM Sponsor_Amount";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $sponsor = $row["Sponsor_Name"];
                    $amount = $row["Sponsor_Amount"];
                    echo "<option value=\"$sponsor\" data-amount=\"$amount\">$sponsor</option>";
                }
            }
            ?>
            </select>
         </div>

        <div class="mt-3">
            <label class="form-label">Sponsor Amount</label>
            <input type="text"  id="sponsorAmount" name="sponsorAmount">
        </div>

        <div class="mt-3">
            <label for="description">Description:</label>
            <textarea  id="description" name="description" rows="4" cols="50" placeholder="Enter details here..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-3 w-100" row="30" col="10">Submit</button>
    </form>
</div>

<script>
$(document).ready(function() {
    // Group Type Change
    $('#groupType').change(function() {
        if ($(this).val() == 'group') {
            $('#participantsDiv').show();
        } else {
            $('#participantsDiv').hide();
        }
    });

    // Location Selection
    $('#location').change(function() {
        let loc = $(this).val();
        if (loc == 'incampus') {
            $('#incampusOptions').show();
            $('#offcampusInput').hide();
        } else {
            $('#incampusOptions').hide();
            $('#roomSelect').hide();
            $('#groundSelect').hide();
            $('#offcampusInput').show();
        }
    });
    
    // In Campus Type Selection
    $('#incampusType').change(function() {
        let type = $(this).val();
        if (type == 'room') {
            $('#roomSelect').show();
            $('#groundSelect').hide();
        } else if (type == 'ground') {
            $('#groundSelect').show();
            $('#roomSelect').hide();
        } else {
            $('#roomSelect').hide();
            $('#groundSelect').hide();
        }
    });
    
    // Sponsor Selection Amount Auto-Fill
    $('#sponsor').change(function() {
    let amount = $(this).find(':selected').data('amount');
    if (amount) {
        $('#sponsorAmount').val(amount);
    } else {
        $('#sponsorAmount').val('');
    }
    });
});
$(document).ready(function() {
    $('input, select, textarea').on('focus', function() {
        $('html, body').animate({
            scrollTop: $(this).offset().top - 100  
        }, 500);
    });
});


</script>
</body>
</html>


