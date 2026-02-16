<?php

require_once 'includes/header.php';

if (($_GET['action'] ?? '') == 'changeStatus') {
    $val = $_GET['val'] ? 0 : 1;
    $id = $_GET['id'];
    $con->query("UPDATE `certificates` SET `status`= '$val' WHERE id = '$id'");
    echo '<script>alert("Changed Successfully.");window.location.href="create_certificate.php"</script>';
}

if (($_POST['status'] ?? '') == 'certificate') {
    $chk = $con->query("SELECT * FROM certificates where enrollment_no = '".$_POST['enrollment_no']."'");
    if (!($chk->num_rows)) {   
        $id = $_POST['enrollment_no'];
        $st = $con->query("SELECT * FROM students WHERE enrollment_no = '$id'");
        if ($st->num_rows) {
            $st = $st->fetch_assoc();
            $dob = $st['dob'];
            $sql = "INSERT INTO `certificates` (`certificate_no`,`grade`, `enrollment_no`, `session`, `dob`, `issue_date`, `serial_no`, `total_marks`, `obtain_marks`, `percentage`) VALUES
                    ('".$_POST['certificate_no']."','".$_POST['grade']."', '$id', '".$_POST['session_y']."', '$dob', '".$_POST['issue_date']."', '".$_POST['serial_no']."', '".$_POST['total_marks']."', '".$_POST['obtain_marks']."', '".$_POST['percentage']."')";
            $ins = $con->query($sql);
            if (!$ins) {
                print_r($con->error);
                exit;
            }
            echo '<script>alert("Certificate Create success.");location.href="create_certificate.php"</script>';
        } else {
            echo '<script>alert("Something went wrong.");location.href="create_certificate.php"</script>';
        }
    } else {
        die('bye');
    }
}

if (($_GET['action'] ?? '') == 'del') {
    $con->query("DELETE FROM certificates where id = '".$_GET['id']."'");
    echo '<script>alert("Certificate Deleted.");location.href="create_certificate.php"</script>';
}
?>

<script>
function calculatePercentage() {
    // Get the values from the input fields
    var totalMarks = document.getElementById("totalMarks").value;
    var obtainedMarks = document.getElementById("obtainedMarks").value;
    
    // Check if the values are numbers and not empty
    if (totalMarks && obtainedMarks && !isNaN(totalMarks) && !isNaN(obtainedMarks)) {
        // Calculate the percentage
        var percentage = (obtainedMarks / totalMarks) * 100;
        
        // Set the percentage field with the calculated value
        document.getElementById("percentage").value = percentage.toFixed(2);
    	calGrade();
    } else {
        // If the values are not valid, clear the percentage field
        document.getElementById("percentage").value = "";
    }
}
</script>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Certificate Management</h3>
            <p class="text-muted fs-12 mb-0">Issue new certificates and manage student academic records.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-award me-2"></i>Create New Certificate</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $student = $con->query("SELECT * FROM students");
                        if ($student->num_rows) {
                        ?>
                            <form action="" method="post" enctype="multipart/form-data" class="row">
                                <div class="form-group col-md-4 mb-3">
                                    <label class="form-label fw-semibold text-dark">Enrollment No.</label>
                                    <select class="form-control form-select" name="enrollment_no" required>
                                        <option value="">--Select Student--</option>
                                        <?php
                                        while ($stu = $student->fetch_assoc()) {
                                            $chk = $con->query("SELECT * FROM certificates where enrollment_no = '".$stu['enrollment_no']."'");
                                            if ($chk->num_rows) continue;
                                            echo '<option value="'.$stu['enrollment_no'].'">'.$stu['enrollment_no'].' ('.$stu['name'].')</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group col-md-4 mb-3">
                                    <label class="form-label fw-semibold text-dark">Certificate No.</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="feather-hash"></i></span>
                                        <input type="text" name="certificate_no" class="form-control" placeholder="Enter Certificate Number">
                                    </div>
                                </div>
                                
                                <div class="form-group col-md-4 mb-3">
                                    <label class="form-label fw-semibold text-dark">Issue Date</label>
                                    <input type="date" name="issue_date" class="form-control">
                                </div>

                                <div class="form-group col-md-3 mb-3">
                                    <label class="form-label fw-semibold text-dark">Total Marks</label>
                                    <input type="number" id="totalMarks" name="total_marks" class="form-control" placeholder="Max Marks" oninput="calculateGrade()">
                                </div>

                                <div class="form-group col-md-3 mb-3">
                                    <label class="form-label fw-semibold text-dark">Obtained Marks</label>
                                    <input type="number" id="obtainedMarks" name="obtain_marks" class="form-control" placeholder="Marks Scored" oninput="calculateGrade()">
                                </div>

                                <div class="form-group col-md-3 mb-3">
                                    <label class="form-label fw-semibold text-dark">Percentage (%)</label>
                                    <input type="text" id="percentage" name="percentage" class="form-control bg-light" readonly placeholder="Calculated">
                                </div>

                                <div class="form-group col-md-3 mb-3">
                                    <label class="form-label fw-semibold text-dark">Grade</label>
                                    <input type="text" id="grade" name="grade" class="form-control fw-bold text-primary bg-light" readonly placeholder="Result">
                                </div>

                                <div class="col-md-12 mt-3">
                                    <button class="btn btn-primary shadow-sm" type="submit" name="status" value="certificate">
                                        <i class="feather-save me-2"></i>Submit & Save Certificate
                                    </button>
                                </div>
                            </form>
                        <?php
                        } else {
                            echo '<div class="alert alert-custom bg-soft-danger text-danger border-danger p-4 text-center">No students found in the database.</div>';
                        }
                        ?>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">History of Issued Certificates</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Certificate No.</th>
                                        <th>Enrollment No.</th>
                                        <th>Date of Birth</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = $con->query("SELECT * FROM `certificates` ORDER BY id DESC");
                                    if($get->num_rows > 0) {
                                        while ($g = $get->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td><span class="badge bg-soft-primary text-primary fw-bold"><?= $g['certificate_no'] ?></span></td>
                                                <td class="fw-semibold text-dark"><?= $g['enrollment_no'] ?></td>
                                                <td><?= $g['dob'] ?></td>
                                                <td class="text-center">
                                                    <a href="?action=del&id=<?= $g['id'] ?>" 
                                                       class="btn btn-icon btn-soft-danger" 
                                                       onclick="return confirm('Permanent delete this certificate record?')"
                                                       title="Delete">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="4" class="text-center py-4 text-muted">No certificates issued yet.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
include 'includes/footer.php';
?>

<script type="text/javascript">
$('.get_subject').change(function(){
    var dataString = 'course_id=' + $(this).val() + '&status=subjects';
    $.ajax({
        url: "Ajax.php",
        type: "POST",
        data: dataString,
        beforeSend: function() {
            $('#list').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
        },
        success: function($__res) {
            $('#list').html($__res);
        }
    });
})

$('.get_roll').change(function(){
    var dataString = 'enrollment_no=' + $(this).val() + '&status=get_roll';
    $.ajax({
        url: "Ajax.php",
        type: "POST",
        data: dataString,
        beforeSend: function() {
            $('#load').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
        },
        success: function(res) {
            $('#roll').val(res);
        },
        complete: function() {
            $('#load').html('<i class="text-success"><i class="fa fa-check-circle"></i> Complete</i>');
        }
    });
})
function calGrade() {
    var grade = '';
    var per = $('#percentage').val();

    if (per > 75) {
        grade = 'A';
    } else if (per >= 65 && per <= 75) {
        grade = 'B';
    } else if (per >= 55 && per < 65) {
        grade = 'C';
    } else if (per >= 50 && per < 55) {
        grade = 'D';
    } else {
        grade = 'F'; // Handle percentages less than 50 if needed
    }

    $('input[name="grade"]').val(grade);
}

</script>
