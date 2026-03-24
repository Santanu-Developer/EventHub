<?php
include 'db.php';
include_once("header.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
        <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Colorful Event Proposal Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .custom-field {
      padding: 15px;
      border-radius: 15px;
      margin-bottom: 1.5rem;
      color: #212529;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .field-primary     { background-color: #e7f1ff; }
    .field-secondary   { background-color: #f8f9fa; }
    .field-success     { background-color: #e8f5e9; }
    .field-info        { background-color: #e3f2fd; }
    .field-warning     { background-color: #fff3cd; }
    .field-light       { background-color: #fefefe; }

    .form-control, .form-select, textarea {
      border-radius: 10px !important;
      border: 1px solid #ced4da;
    }

    label {
      font-weight: 600;
    }

    .form-title {
      text-align: center;
      font-size: 1.8rem;
      font-weight: bold;
      margin-bottom: 2rem;
    }

    .btn-action {
      min-width: 120px;
      border-radius: 10px;
    }

    @media (max-width: 576px) {
      .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
<div class="container py-5 px-3 px-md-5">
  <div class="form-title">Event Proposal Form</div>
  <form action="submit_proposall.php" method="POST">
    <div class="row top">
      <!-- Event Type -->
      <div class="col-md-6 custom-field field-primary">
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
      <div class="col-md-6 custom-field field-info">
      <label for="dept" class="form-label">Organization Name</label>
                    <select class="form-select" id="dept" name="dept" required>
                    <option value="">Select Department</option>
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

      <div class="col-md-4 custom-field field-success">
        <label for="eventYear" class="form-label">Event Year</label>
        <select class="form-select" id="eventYear">
          <script>
            document.write('<option value="">Select Year</option>');
            const year = new Date().getFullYear();
            for (let i = 0; i < 6; i++) {
              document.write(`<option value="${year + i}">${year + i}</option>`);
            }
          </script>
        </select>
      </div>

      <div class="col-md-4 custom-field field-info">
      <label class="form-label">Event Session</label>
                <select class="form-select" name="session" required>
                    <option value="">Select Session</option>
                    <option value="odd">Odd</option>
                    <option value="even">Even</option>
                </select>
      </div>

      <div class="col-md-4 custom-field field-warning">
        <label for="eventTime" class="form-label">Event Time</label>
        <input type="time" class="form-control" id="eventTime">
      </div>
      
      <div class="row mt-3">
        <div class="col-md-6 custom-field field-warning">
          <label for="eventDate" class="form-label">Event Date</label>
          <input type="date" class="form-control" id="eventDate">
        </div>

        <div class="col-md-6 custom-field field-warning">
            <label class="form-label">Event Duration(in days)</label>
            <input type="text" name="duration" required>
        </div>
      </div>

      <div class="mt-3 custom-field field-primary">
          <label class="form-label">Event Name</label>
          <input type="text" name="name" required>
      </div>

      <!-- Eligible Fields -->
      <div class="col-md-4 custom-field field-light">
      <label class="form-label">Eligible Year</label>
                <select class="form-select" name="year[]" multiple required>
                    <option value="1st">1st Year</option>
                    <option value="2nd">2nd Year</option>
                    <option value="3rd">3rd Year</option>
                    <option value="4th">Final Year</option>
                </select>
      </div>

      <div class="col-md-4 custom-field field-light">
      <label class="form-label d-block">Eligible Course</label>
                <?php 
                $query = "SELECT * FROM Courses";
                $result = mysqli_query($conn, $query);
                while($row = mysqli_fetch_assoc($result)) { 
                    $courseId = $row['id'];
                    $courseName = $row['Course_Name'];
                    ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="course[]" value="<?= $courseName ?>" id="course<?= $courseId ?>">
                        <label class="form-check-label" for="course<?= $courseId ?>">
                        <?= $courseName ?>
                        </label>
                    </div>
                <?php } ?>
      </div>

      <div class="col-md-4 custom-field field-light">
      <label class="form-label d-block">Eligible Department</label>
                <?php 
                $query = "SELECT * FROM Department";
                $result = mysqli_query($conn, $query);
                while($row = mysqli_fetch_assoc($result)) { 
                    $deptId = $row['Id'];
                    $deptName = $row["Department"];
                    ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="departement[]" value="<?= $deptName ?>" id="department<?= $deptId ?>">
                        <label class="form-check-label" for="department<?= $deptId ?>">
                        <?= $deptName ?>
                        </label>
                    </div>
                <?php } ?>
      </div>

        <div class="mt-3 custom-field field-primary">
          <label class="form-label">Participants Capacity</label>
          <input type="number" name="capacity" required>
      </div>

        <!-- Group/Single Selection -->
        <div class="mt-3 custom-field field-success">
          <label class="form-label">Participation Type</label>
          <select class="form-select" id="groupType" name="groupType" required>
            <option value="">Select Participation Type</option>
            <option value="single">Single</option>
            <option value="group">Group</option>
          </select>
        </div>

        <!-- Number of Participants (Only visible if Group is selected) -->
        <div class="mt-3" id="participantsDiv" style="display: none;">
          <label class="form-label">Number of Participants</label>
          <input type="number" name="participants" min="1">
        </div>

        <!-- Location Selection -->
        <div class="mt-3 custom-field field-secondary">
            <label class="form-label">Event Location</label>
            <select class="form-select" id="location" name="location" required>
                <option value="">Select Location</option>
                <option value="incampus">In Campus</option>
                <option value="offcampus">Off Campus</option>
            </select>
        </div>

         <!-- If In Campus -->
         <div class="mt-3 custom-field field-secondary" id="incampusOptions" style="display: none;">
            <label class="form-label">Select Location</label>
            <select class="form-select" id="incampusType" name="incampusType">
                <option value="">Select Room Or Ground</option>
                <option value="room">Room</option>
                <option value="ground">Ground</option>
            </select>
            
        </div>

        <!-- Room Selection -->
        <div class="mt-3 custom-field field-info" id="roomSelect" style="display: none;">
        <label for="room" class="form-label">Room</label>
                    <select class="form-select" id="room" name="room">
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
        <div class="mt-3 custom-field field-info" id="groundSelect" style="display: none;">
        <label for="ground" class="form-label">Ground</label>
                    <select class="form-select" id="ground" name="ground">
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
        <div class="mt-3 custom-field field-warning" id="offcampusInput" style="display: none;">
            <label class="form-label">Enter Location</label>
            <input type="text"  name="offcampusLocation">
        </div>

       <!-- Sponsor Selection -->
       <div class="mt-3 custom-field field-warning">
            <label for="sponsor" class="form-label">Sponsor Name</label>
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

         <div class="mt-3 custom-field field-warning">
            <label class="form-label">Sponsor Amount</label>
            <input type="text"  id="sponsorAmount" name="sponsorAmount">
        </div>


        <!-- Guest Selection -->
        <div class="mt-3 custom-field field-secondary">
            <label for="sponsor" class="form-label">Guest Name</label>
            <select class="form-select" id="guest" name="guest" required>
            <option value="">Select Guest</option>
            <?php
            $sql = "SELECT * FROM Guest_Payment";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $guest = $row["Guest_Name"];
                    $amount = $row["Payment"];
                    echo "<option value=\"$guest\" data-amount=\"$amount\">$guest</option>";
                }
            }
            ?>
            </select>
         </div>

         <div class="mt-3 custom-field field-warning">
            <label class="form-label">Guest Amount</label>
            <input type="text"  id="guestAmount" name="guestAmount">
        </div>


        <div class="mt-3 custom-field field-light">
            <label for="description">Event Description:</label>
            <textarea  id="description" name="description" rows="4" cols="50" placeholder="Enter details here..."></textarea>
        </div>

      <!-- Buttons -->
      <div class="col-12 d-flex justify-content-end gap-3">
        <button type="reset" class="btn btn-secondary btn-action
        <button type="reset" class="btn btn-secondary btn-action">Cancel</button>
        <button type="submit" class="btn btn-primary btn-action">Submit</button>
      </div>
    </div>
  </form>
</div>

<script>
$(document).ready(function() {
    // Toggle location options
    $('#location').change(function() {
        if ($(this).val() === 'incampus') {
            $('#incampusOptions').show();
            $('#offcampusInput').hide();
        } else if ($(this).val() === 'offcampus') {
            $('#incampusOptions').hide();
            $('#offcampusInput').show();
        } else {
            $('#incampusOptions').hide();
            $('#offcampusInput').hide();
        }
    });

    // Toggle room/ground selection for in-campus events
    $('#incampusType').change(function() {
        if ($(this).val() === 'room') {
            $('#roomSelect').show();
            $('#groundSelect').hide();
        } else if ($(this).val() === 'ground') {
            $('#groundSelect').show();
            $('#roomSelect').hide();
        } else {
            $('#roomSelect').hide();
            $('#groundSelect').hide();
        }
    });

    // Toggle participants field for group participation
    $('#groupType').change(function() {
        if ($(this).val() === 'group') {
            $('#participantsDiv').show();
        } else {
            $('#participantsDiv').hide();
        }
    });

    // Show sponsor and guest amounts when options are selected
    $('#sponsor').change(function() {
        let amount = $(this).find(':selected').data('amount');
        $('#sponsorAmount').val(amount);
    });

    $('#guest').change(function() {
        let amount = $(this).find(':selected').data('amount');
        $('#guestAmount').val(amount);
    });
});

// $(document).ready(function() {
//     $('input, select, textarea').on('focus', function() {
//         $('html, body').animate({
//             scrollTop: $(this).offset().top - 100  
//         }, 500);
//     });
// });


</script>
</body>
</html>




