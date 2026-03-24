<?php
include 'db.php';
include_once("header.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM Event_Proposal WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<div class='alert alert-danger'>No data found!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-warning'>Invalid Request!</div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Proposal Details</title>
    <style>
        .table-bordered th, .table-bordered td {
            width: 33.33%;
            vertical-align: middle;
        }

        .remarks-section {
            font-weight: bold;
            margin-top: 10px;
        }

        textarea.form-control {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .btn-save {
            padding: 5px 10px;
            font-size: 14px;
        }

        .view-remarks {
            font-size: 12px;
            text-decoration: underline;
            display: block;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <img src="BrainwareLogo.png" alt="College Logo" style="height: 60px;">
                </div>
                <div>
                    <h2 class="text-center mb-0">Event Proposal Details</h2>
                </div>
                <?php
                    function year($value) {
                        return str_replace('0', 'K', $value);
                    }
                ?>

                <div>
                    <h4 style="font-family: 'Cursive'; color: #2c3e50;">
                        <?php echo year($row['year']); ?>
                    </h4>
                </div>
            </div>

            <div class="card shadow-sm p-4">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="2" class="table-primary text-center">Event Details</th>
                            <th class="table-light text-center">
                                <div class="remarks-section">Remarks</div>
                            </th>
                            <th class="table-light text-center">
                                <div class="remarks-section">View</div>
                            </th>
                        </tr>
                    </thead>
                    <tr>
                        <th>Event ID</th>
                        <td><?= $row['id'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Event Type</th>
                        <td><?= $row['event_type'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Department</th>
                        <td><?= $row['department'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Event Name</th>
                        <td><?= $row['name'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>

                    <thead>
                        <tr>
                            <th colspan="2" class="table-primary text-center">Event Schedule</th>
                        </tr>
                    </thead>
                    <tr>
                        <th>Year</th>
                        <td><?= $row['year'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Session</th>
                        <td><?= $row['session'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <td><?= $row['date'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Time</th>
                        <td><?= $row['time'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Duration</th>
                        <td><?= $row['duration'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <thead>
                        <tr><th colspan="2" class="table-primary text-center">Eligibility</th><th class="table-light"></th></tr>
                    </thead>
                    <tr>
                        <th>Year</th>
                        <td><?= $row['eligible_years'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Year</th>
                        <td><?= $row['eligible_years'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Courses</th>
                        <td><?= $row['eligible_courses'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Departments</th>
                        <td><?= $row['eligible_departments'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>

                    <thead>
                        <tr><th colspan="2" class="table-primary text-center">Participation Details</th><th class="table-light"></th></tr>
                    </thead>
                    <tr>
                        <th>Participation Type</th>
                        <td><?= $row['participation_type'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Capacity</th>
                        <td><?= $row['capacity'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Number of Participants</th>
                        <td><?= $row['participants'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>

                    <thead>
                        <tr><th colspan="2" class="table-primary text-center">Location Details</th><th class="table-light"></th></tr>
                    </thead>
                    <tr>
                        <th>Location Type</th>
                        <td><?= $row['location_type'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <?php if ($row['location_type'] === 'incampus'): ?>
                        <tr>
                            <th>Incampus Type</th>
                            <td><?= $row['incampus_type'] ?></td>
                            <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                        </tr>
                        <tr>
                            <th>Room</th>
                            <td><?= $row['room'] ?></td>
                            <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                        </tr>
                        <tr>
                            <th>Ground</th>
                            <td><?= $row['ground'] ?></td>
                            <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                        </tr>
                        <?php else: ?>
                            <tr>
                                <th>Offcampus Location</th>
                                <td><?= $row['offcampus_location'] ?></td>
                                <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                        </tr>
                        <?php endif; ?>
                    <thead>
                        <tr><th colspan="2" class="table-primary text-center">Sponsor Details</th><th class="table-light"></th></tr>
                    </thead>
                    <tr>
                        <th>Sponsor Name</th>
                        <td><?= $row['sponsor_name'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Sponsor Amount</th>
                        <td><?= $row['sponsor_amount'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>

                    <thead>
                        <tr><th colspan="2" class="table-primary text-center">Guest Details</th><th class="table-light"></th></tr>
                    </thead>
                    <tr>
                        <th>Guest Name</th>
                        <td><?= $row['guest_name'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <tr>
                        <th>Guest Amount</th>
                        <td><?= $row['guest_amount'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                    <thead>
                        <tr><th colspan="2" class="table-primary text-center">Description</th><th class="table-light"></th></tr>
                    </thead>
                    <tr>
                        <th>Description</th>
                        <td><?= $row['description'] ?? 'N/A' ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>

                    <thead>
                        <tr><th colspan="2" class="table-primary text-center">Status</th><th class="table-light"></th></tr>
                    </thead>
                    <tr>
                        <th>Status</th>
                        <td><?= $row['status'] == 'A' ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <textarea class="form-control" rows="1" placeholder="Add Remark..." style="flex-grow: 1; margin-right: 10px;"></textarea>
                                <button class="btn btn-sm btn-success btn-save">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a class='btn btn-info btn-sm' title='View'><i class='fas fa-eye'></i></a>
                        </td>
                    </tr>
                </table>
                <a href="show_proposal_form.php" class="btn btn-secondary mt-3">Back to List</a>
            </div>
        </main>
        <?php include_once("footer.php"); ?>
    </div>
</div>
</body>
</html>
