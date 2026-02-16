<?php
require_once 'includes/header.php';

if (($_GET['action'] ?? '') == 'changeStatus') {
    $val = $_GET['val'] ? 0 : 1;
    $id = $_GET['id'];
    $con->query("UPDATE `results` SET `status`= '$val' WHERE id = '$id'");
    echo '<script>alert("Changed Successfully.");window.location.href="create_result.php"</script>';
}

if (($_POST['status'] ?? '') == 'create_result') {
    $chk = $con->query("
    SELECT id 
    FROM results 
    WHERE enrollment_no = '".$_POST['enrollment_no']."'
    AND semester_id = '".$_POST['semester_id']."'
");
if ($chk->num_rows > 0) {
        echo '<script>
            alert("Result for this semester already exists!");
            location.href="create_result.php";
        </script>';
        exit;
    }
if (!$chk->num_rows) {
        $res = $con->query("INSERT INTO `results` 
(`roll_no`,`session`,`serial_no`,`issue_date`,`course_id`,`enrollment_no`,
`center_id`,`grade`,`result`,`semester_id`) 
VALUES 
(
'".$_POST['roll_no']."',
'".$_POST['session-year']."',
'".$_POST['serial_no']."',
'".$_POST['issue_date']."',
'".$_POST['course_id']."',
'".$_POST['enrollment_no']."',
'".$_SESSION['center']['id']."',
'".$_POST['grade']."',
'".$_POST['result']."',
'".$_POST['semester_id']."'
)");

        if ($res) {
            $result_id = $con->insert_id;  // Get the last inserted result_id

            // Insert marks data into marks_table
            if (isset($_POST['marks']) && is_array($_POST['marks'])) {
                
                // foreach ($_POST['marks'] as $subject_id => $marks) {
                //     $con->query("INSERT INTO `marks_table` (`result_id`, `marks`, `subject_id`) VALUES 
                //     ('$result_id', '$marks', '$subject_id')");
                    
                // }
                foreach($_POST['subject_id'] as $index => $sub_id){
                    $marks = $_POST['marks'][$index];
                    $con->query("INSERT INTO `marks_table` (`id`, `timestamp`, `result_id`, `marks`, `subject_id`) VALUES (NULL, CURRENT_TIMESTAMP, '$result_id', '$marks', '$sub_id')");
                }
                
                echo '<script>alert("marks submitted successfully");location.href="create_result.php";</script>';
            }

            echo '<script>alert("Result Created Successfully uploaded.");location.href="create_result.php";</script>';
        } else {
            print_r($con->error);
            exit;
        }
    } else {
        die('hi');
    }
}

if (($_GET['action'] ?? '') == 'del') {
    $con->query("DELETE FROM results where id = '" . $_GET['id'] . "'");
    $con->query("DELETE FROM marks_table where result_id = '" . $_GET['id'] . "'");
    echo '<script>alert("Result Deleted.");location.href="create_result.php"</script>';
}
?>

<div class="row">
    <div class="col-12">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">Create Result</h5>
            </div>
            <div class="card-body">
                <?php
                $student = $con->query("SELECT * FROM students WHERE `status` = '1' AND center_id = '" . $_SESSION['center']['id'] . "'");
                if ($student->num_rows > 0){
                ?>
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Enrollment No.</label>
                                <select class="form-control get_roll" name="enrollment_no" required data-select2-selector="default">
                                    <option value="">--Select--</option>
                                    <?php
                                    while ($stu = $student->fetch_assoc()) {
                                        echo '<option value="' . $stu['enrollment_no'] . '">' . $stu['enrollment_no'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Roll No. <span id="load" class="ms-1"></span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-hash"></i></span>
                                    <input id="roll" type="number" class="form-control" name="roll_no" placeholder="Roll Number">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Issue Date <span id="load" class="ms-1"></span></label>
                                <input type="date" class="form-control" name="issue_date">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Serial No. <span id="load" class="ms-1"></span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-list"></i></span>
                                    <input type="text" class="form-control" name="serial_no" placeholder="Enter Serial No.">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Session <span id="load" class="ms-1"></span></label>
                                <input type="text" class="form-control" name="session-year" placeholder="e.g. 2025-26">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Semester</label>
                                <select name="semester_id" class="form-control" required data-select2-selector="default">
                                    <option value="">-- Select Semester --</option>
                                    <?php
                                    $semesters = $con->query("SELECT * FROM semesters WHERE status = 1");
                                    while ($sem = $semesters->fetch_assoc()) {
                                        echo '<option value="'.$sem['id'].'">'.$sem['semester_name'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Course <span id="load" class="ms-1"></span></label>
                                <input type="hidden" name="course_id" id="course_id" value="">
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-light"><i class="feather-book-open"></i></span>
                                    <input type="text" class="form-control get_subject" id="data" value="" readonly placeholder="Auto-filled">
                                </div>
                            </div>
                
                
                            <?
                                if (isset($_POST['status']) && $_POST['status'] == 'subjects') {
                                // Get the course ID from the POST data
                                $course_id = $_POST['course_id'];
                            
                                // Fetch subjects for the specific course
                                $subjectsQuery = $con->query("SELECT * FROM subjects WHERE course_id = '" . $course_id . "'");
                                
                                // Create a string to store the HTML
                                $subjectHTML = '';
                            
                                // Fetch subjects and add them to the HTML string
                                while ($subject = $subjectsQuery->fetch_assoc()) {
                                    $subjectHTML .= '<div class="form-group col-md-4">' .
                                                    '<label>' . $subject['subject_name'] . '</label>' .
                                                    '<input type="number" class="form-control" name="marks[' . $subject['id'] . ']" placeholder="Enter marks for ' . $subject['subject_name'] . '" required>' .
                                                    '</div>';
                                }
                            
                                // Return the HTML response
                                echo $subjectHTML;
                                exit;
                            }
                            ?>
                            <div id="list" class="row mt-3"></div>

                            <div class="row mt-4">
                                <div class="col-12 text-end">
                                    <button type="submit" name="status" value="create_result" class="btn btn-primary px-4">
                                        <i class="feather-save me-2"></i> Submit Result
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                <?php 
                } else {
                    // Enhanced Duralux Alert for "No Students"
                    echo '
                    <div class="alert alert-soft-danger d-flex align-items-center mt-4" role="alert">
                        <i class="feather-alert-octagon me-3"></i>
                        <div>
                            <strong>Student Not Available:</strong> No active students found for your center.
                        </div>
                    </div>';
                }
                ?>
                    <div class="card-footer p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-soft-light">
                                    <tr>
                                        <th class="ps-4">Enrollment No.</th>
                                        <th>Roll No.</th>
                                        <th>Course Name</th>
                                        <th>Semester</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = $con->query("SELECT * FROM results");
                                    while ($g = $get->fetch_assoc()) {
                                        // Fetch Semester Name
                                        $sem_query = $con->query("SELECT semester_name FROM semesters WHERE id = '".$g['semester_id']."'");
                                        $sem = $sem_query->fetch_assoc();

                                        // Fetch Course Name
                                        $course_query = $con->query("SELECT course_name FROM courses WHERE id = '" . $g['course_id'] . "'");
                                        $c = $course_query->fetch_assoc();

                                        echo '<tr>
                                            <td class="ps-4 fw-bold text-dark">' . $g['enrollment_no'] . '</td>
                                            <td><span class="badge bg-soft-primary text-primary">' . $g['roll_no'] . '</span></td>
                                            <td>' . ($c['course_name'] ?? "N/A") . '</td>
                                            <td>' . ($sem['semester_name'] ?? "-") . '</td>
                                            <td class="text-end pe-4">
                                                <a href="?id=' . $g['id'] . '&action=del&center_id=' . ($_GET['center_id'] ?? "") . '" 
                                                class="btn btn-sm btn-light-danger" 
                                                onclick="return confirm(\'Are you sure you want to delete this result?\')">
                                                    <i class="feather-trash-2"></i>
                                                </a>
                                            </td>
                                        </tr>';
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

<?
include 'includes/footer.php';
?>
<script type="text/javascript">
    $(document).ready(function() {
        $('.get_subject').on('change', function() {
            get_subject();
        });
    });

  function get_subject() {
    var dataString = 'course_id=' + $('#course_id').val() + '&status=subjects';
    $.ajax({
        url: "../admin/Ajax.php",
        type: "POST",
        data: dataString,
        beforeSend: function() {
            $('#list').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
        },
        success: function(response) {
            // Append the HTML directly to the form
            $('#list').html(response);
        },
        complete: function() {}
    });
}


</script>
<script type="text/javascript">
    $('.get_roll').change(function() {
        var dataString = 'enrollment_no=' + $(this).val() + '&status=get_roll';
        $.ajax({
            url: "../admin/Ajax.php",
            type: "POST",
            data: dataString,
            beforeSend: function() {
                $('#load').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
            },
            success: function(res) {
                var data = res.split('|');
                $('#roll').val(data[0]);
                $('#course_id').val(data[1]);
                $('#data').val(data[2]);
                return get_subject();
            },
            complete: function() {
                $('#load').html('<i class="text-success"><i class="fa fa-check-circle"></i> Complete</i>');
            }
        });
    })
</script>

