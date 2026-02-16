<?
require_once 'includes/header.php';
$action = $_GET['action'] ?? ''; 
$status = $_POST['status'] ?? '';
if($status == 'course')
{
	$chk = $con->query("SELECT * FROM courses where course_name = '".$_POST['course_name']."' AND duration = '".$_POST['duration']."'");
	if($chk->num_rows)
	{
		echo '<script>alert("Course already exists.");location.href="courses.php"</script>';
	}
	else
	{
		$con->query("INSERT INTO `courses` (`id`, `timestamp`,`course_code`,`categary`, `course_name`, `duration`, `short_name`) VALUES (NULL, CURRENT_TIMESTAMP,'".$_POST['course_code']."','".$_POST['categary']."', '".$_POST['course_name']."', '".$_POST['duration']."', '".$_POST['short_name']."')");
		echo '<script>alert("Course successfully add.");location.href="courses.php"</script>';
	}
}

if($action == 'del') {
	$con->query("DELETE FROM courses where id  = '".$_GET['id']."'");
	$con->query("DELETE FROM subjects where course_id = '".$_GET['id']."'");
	echo '<script>alert("Course successfully delete.");location.href="courses.php"</script>';
}

if (isset($_POST['status']) && $_POST['status'] == 'subjects') {

    // basic sanitization (recommended)
    $course_id      = $_POST['course_id'];
    $semester       = $_POST['semester']; // semester_id from semesters table
    $subject_name   = trim($_POST['subject_name']);

    $theory_max     = $_POST['theory_max'] ?? 0;
    $theory_min     = $_POST['theory_min'] ?? 0;
    $practical_max  = $_POST['practical_max'] ?? 0;
    $practical_min  = $_POST['practical_min'] ?? 0;
    $max_marks      = $_POST['max_marks'];
    $min_marks      = $_POST['min_marks'];

    // 🔒 Check duplicate subject (course + semester + subject)
    $chk = $con->query("
        SELECT id FROM subjects 
        WHERE course_id = '$course_id' 
        AND semester = '$semester'
        AND subject_name = '$subject_name'
    ");

    if ($chk->num_rows == 0) {
        
        $sql = "
            INSERT INTO subjects 
            (
                semester,
                course_id,
                subject_name,
                theory_max,
                theory_min,
                practical_max,
                practical_min,
                max_marks,
                min_marks,
                timestamp
            ) 
            VALUES 
            (
                '$semester',
                '$course_id',
                '$subject_name',
                '$theory_max',
                '$theory_min',
                '$practical_max',
                '$practical_min',
                '$max_marks',
                '$min_marks',
                CURRENT_TIMESTAMP
            )
        ";

        $con->query($sql);

        echo '<script>alert("Subject successfully added.");location.href="courses.php"</script>';

    } else {
        echo '<script>alert("Subject already exists for this course & semester.");history.back();</script>';
    }
}


if($action == 'sub_del')
{
	$con->query("DELETE FROM subjects where id = '".$_GET['sub_id']."'");
	echo '<script>alert("Subject Deleted.");location.href="courses.php"</script>';
}
if(($_POST['status'] ?? '') == 'course_update')
{
        $id = $_POST['id'];
        $course_name = $_POST['course_name'];
        $short_name  = $_POST['short_name'];
		$con->query("UPDATE `courses` SET `course_name`='$course_name',`short_name`='$short_name',`duration`=[value-5] WHERE $id");
		echo '<script>alert("Subject successfully saved.");location.href="courses.php"</script>';
}
?>
<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Course Management</h3>
            <p class="text-muted fs-12 mb-0">Add, edit, or categorize your educational programs.</p>
        </div>

        <?php
        $status = 'course';
        $input = $name = $short_name = $duration = '';
        
        if(isset($_GET['action']) && $_GET['action'] == 'edit'){
             $id = mysqli_real_escape_string($con, $_GET['id']);
             $chk = $con->query("SELECT * FROM courses where id = '".$id."'");
             if($chk->num_rows)
             {
                 $row = $chk->fetch_assoc();
                 $id = $row['id'];
                 $name = $row['course_name'];
                 $short_name = $row['short_name'];
                 $duration = $row['duration'];
                 $input = '<input type="hidden" name="id" value="'.$id.'">';
                 $status = 'course_update';
             }
        }
        ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-primary">
                    <i class="feather-book-open me-2"></i><?= (($_GET['action'] ?? '') == 'edit') ? 'Edit Course' : 'Add New Course' ?>
                </h5>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <?= $input ?>
                    <div class="row g-3 align-items-end">
                        <div class="col-xl-3 col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Course Category</label>
                            <select class="form-select shadow-none" name="categary" required>
                                <option value="">-- Select Category --</option>
                                <?php
                                    $get = $con->query("SELECT * FROM site_courses");
                                    while($row = $get->fetch_assoc()){
                                        echo '<option value="'.$row['id'].'">'.$row['title'].'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-xl-2 col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Course Code</label>
                            <input type="text" name="course_code" class="form-control shadow-none" placeholder="e.g. CS101" required>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Course Name</label>
                            <input type="text" name="course_name" class="form-control shadow-none" placeholder="Full Course Title" required value="<?= htmlspecialchars($name) ?>">
                        </div>

                        <div class="col-xl-2 col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Short Name</label>
                            <input type="text" name="short_name" class="form-control shadow-none" placeholder="e.g. BCA" value="<?= htmlspecialchars($short_name) ?>">
                        </div>

                        <div class="col-xl-2 col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Duration</label>
                            <input type="text" name="duration" class="form-control shadow-none" placeholder="e.g. 3 Years" required value="<?= htmlspecialchars($duration) ?>">
                        </div>

                        <div class="col-xl-12 text-end mt-4">
                            <button class="btn btn-primary shadow-sm px-4" type="submit" name="status" value="<?= $status ?>">
                                <i class="feather-save me-1"></i> Save Course
                            </button>
                            <?php if(isset($_GET['action']) && $_GET['action'] == 'edit'): ?>
                                <a href="courses.php" class="btn btn-soft-secondary px-4">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        
	    <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-dark">Existing Courses</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="fs-11 text-uppercase fw-bold">Code</th>
                                <th class="fs-11 text-uppercase fw-bold">Course Name</th>
                                <th class="fs-11 text-uppercase fw-bold">Category</th>
                                <th class="fs-11 text-uppercase fw-bold">Duration</th>
                                <th class="fs-11 text-uppercase fw-bold">Short Name</th>
                                <th class="text-center fs-11 text-uppercase fw-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $get = $con->query("SELECT * FROM courses ORDER BY id DESC");
                                while ($g = $get->fetch_assoc()) {
                                    $course_cat = $con->query("SELECT title FROM site_courses WHERE id = '" . $g['categary'] . "'")->fetch_assoc();
                            ?>
                                <tr>
                                    <td><span class="badge bg-soft-primary text-primary"><?= $g['course_code'] ?></span></td>
                                    <td class="fw-bold text-dark"><?= ucwords($g['course_name']) ?></td>
                                    <td><?= $course_cat['title'] ?></td>
                                    <td><?= $g['duration'] ?></td>
                                    <td><code class="text-secondary"><?= $g['short_name'] ?></code></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-icon btn-soft-info btn-sm" href="?id=<?= $g['id'] ?>&action=edit">
                                                <i class="feather-edit-3"></i>
                                            </a>
                                            <a class="btn btn-icon btn-soft-danger btn-sm" href="?id=<?= $g['id'] ?>&action=del" onclick="return confirm('Are you sure?')">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-danger">
                    <i class="feather-plus-square me-2"></i>Add Subjects to Course
                </h5>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Select Course</label>
                            <select class="form-select shadow-none" name="course_id" required>
                                <option value="">-- Select Course --</option>
                                <?php
                                $course_list = $con->query("SELECT * FROM courses");
                                while ($c = $course_list->fetch_assoc()) {
                                    echo '<option value="'.$c['id'].'">'.ucwords($c['course_name']).'</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Semester</label>
                            <select class="form-select shadow-none" name="semester" required>
                                <option value="">-- Select Semester --</option>
                                <?php
                                $semesters = $con->query("SELECT * FROM semesters WHERE status = 1 ORDER BY id ASC");
                                while ($s = $semesters->fetch_assoc()) {
                                    echo '<option value="'.$s['id'].'">'.ucwords($s['semester_name']).'</option>';
                                }
                                ?>
                            </select>
                        </div>


                        <!-- Subject Name -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Subject Name</label>
                            <input type="text" class="form-control shadow-none" name="subject_name" required placeholder="e.g. Fundamental of IT">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-primary fs-11 text-uppercase">Theory Max Marks</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="feather-bookmark text-primary"></i></span>
                                <input type="number" min="0" class="form-control shadow-none" name="theory_max" placeholder="Max">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-primary fs-11 text-uppercase">Theory Min Marks</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="feather-target text-primary"></i></span>
                                <input type="number" min="0" class="form-control shadow-none" name="theory_min" placeholder="Min">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-success fs-11 text-uppercase">Practical Max Marks</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="feather-layers text-success"></i></span>
                                <input type="number" min="0" class="form-control shadow-none" name="practical_max" placeholder="Max">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-success fs-11 text-uppercase">Practical Min Marks</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="feather-check-circle text-success"></i></span>
                                <input type="number" min="0" class="form-control shadow-none" name="practical_min" placeholder="Min">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark fs-11 text-uppercase">Total Max Marks</label>
                            <input type="number" min="0" class="form-control shadow-none border-dark-soft" name="max_marks" required placeholder="Aggregate Max">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark fs-11 text-uppercase">Total Min Marks</label>
                            <input type="number" min="0" class="form-control shadow-none border-dark-soft" name="min_marks" required placeholder="Aggregate Min">
                        </div>

                        <div class="col-md-12 mt-4">
                            <button class="btn btn-danger btn-lg shadow-sm w-100" type="submit" name="status" value="subjects">
                                <i class="feather-plus-circle me-1"></i> Add Subject to Course
                            </button>
                        </div>

                    </div> 
                </form>
            </div> 


        <!-- List Subjects -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 text-dark">
                    <i class="feather-list me-2"></i>List Subjects
                </h5>
                <span class="badge bg-soft-info text-info fs-11">Filter by Course</span>
            </div>
            
            <div class="card-body">
                <form>
                    <div class="row mb-4">
                        <div class="col-md-6 mx-auto">
                            <div class="text-center mb-3">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Select Course to View Subjects</label>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="feather-search text-muted"></i></span>
                                <select class="form-select shadow-none get_subject" name="course_id" required>
                                    <option value="">-- Select Course --</option>
                                    <?php
                                    $course_list = $con->query("SELECT * FROM courses");
                                    while ($c = $course_list->fetch_assoc()) {
                                        echo '<option value="'.$c['id'].'">'.ucwords($c['course_name']).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="row">
                    <div class="col-12">
                        <div id="data" class="list">
                            <div class="text-center p-5 text-muted">
                                <i class="feather-info mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                                <p>Please select a course above to display its subjects.</p>
                            </div>
                        </div>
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
	$('.get_subject').change(function(){
		// alert($(this).val());
		var  dataString = 'course_id='+$(this).val()+'&status=get_subjects';
		$.ajax({
				url:"Ajax.php",
				type:"POST",
				data:dataString,
				beforeSend:function()
				{
					$('.list').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
				},
				success:function($_res)
				{
					$('.list').html($_res);
				},
				complete:function()
				{

				}
		});
	})
</script>