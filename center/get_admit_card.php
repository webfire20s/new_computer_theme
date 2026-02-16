<?

if(($_POST['status'] ?? '')=='admit_card')
{
    require_once 'includes/config.php';
	
	$admit = $con->query("SELECT * FROM admit_card where admit_card.enrollment_no = '".$_POST['enrollment_no']."'");
	$stu = $con->query("SELECT * FROM students where enrollment_no = '".$_POST['enrollment_no']."' AND dob = '".$_POST['dob']."'");
	if($stu->num_rows>0 && $admit->num_rows>0)
	{
		$s = $stu->fetch_assoc();
		$a = $admit->fetch_assoc();
		$c = $con->query("SELECT * FROM centers where id = '".$s['center_id']."'")->fetch_assoc();
		$course = $con->query("SELECT * FROM courses where id = '".$s['course_id']."'")->fetch_assoc();
		
		$bg = '../format/admit.jpg';
		$enroll_no = $s['enrollment_no'];
		$photo = '../uploads/students/'.$s['photo'];
		$name = $s['name'];
		$father = $s['father'];
		$dob = date("d-m-Y",strtotime($s['dob']));
		$roll_no = isset($a['roll_no']) ? $a['roll_no'] : 'N/A';
		$sl = str_pad($a['id'], 4, '0', STR_PAD_LEFT);
		$course_name = $course['course_name'];
		$course_short_name = $course['short_name'];
		$exam_date = date("d-m-Y",strtotime($a['exam_date']));
		$exam_time = $a['exam_time'];
		$exam_center = $a['exam_center'];
		$center_code = $c['center_number'];
		$center_name = $c['institute_name'];
		include '../admit_card.php';
		exit;
		?>
		
		<div class="row justify-content-center">
			<div class="col-xl-6 col-lg-8 col-md-10">
				<div class="card stretch stretch-full border border-dashed border-primary">
					<div class="card-header d-flex align-items-center justify-content-between">
						<h5 class="card-title text-primary">Admit Card</h5>
						<div class="card-header-action">
							<span class="badge bg-soft-primary text-primary">Official Copy</span>
						</div>
					</div>
					
					<div class="card-body" id="printableArea">
						<div class="table-responsive">
							<table class="table table-bordered table-striped align-middle mb-0">
								<tbody class="text-dark">
									<tr>
										<th class="bg-soft-light w-40">Institute Name</th> 
										<td><?= htmlspecialchars($c['institute_name']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light">Enrollment No.</th> 
										<td class="fw-bold"><?= htmlspecialchars($s['enrollment_no']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light">Roll No.</th> 
										<td class="fw-bold text-primary"><?= htmlspecialchars($a['roll_no']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light">Student Name</th> 
										<td><?= htmlspecialchars($s['name']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light">Father Name</th> 
										<td><?= htmlspecialchars($s['father']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light">Mother Name</th> 
										<td><?= htmlspecialchars($s['mother']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light">Course</th> 
										<td><?= htmlspecialchars($course['course_name']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light">Center Name</th> 
										<td><?= htmlspecialchars($a['exam_center']) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light text-danger">Exam Date</th> 
										<td class="fw-bold"><?= date('d M, Y', strtotime($a['exam_date'])) ?></td>
									</tr>
									<tr>
										<th class="bg-soft-light text-danger">Exam Time</th> 
										<td class="fw-bold"><?= date('h:i A', strtotime($a['exam_time'])) ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					
					<div class="card-footer text-end">
						<button type="button" class="btn btn-light-brand" onclick="printDiv('printableArea')">
							<i class="feather-print me-2"></i> Print Admit Card
						</button>
					</div>
				</div>
			</div>
		</div>		
	<?
	}
	else
	{
		echo '<script>alert("Enrollment or date of birth not matched.");location.href="get_admit_card.php"</script>';
	}
}
else
{
    require_once 'includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8">
        <div class="card stretch stretch-full border border-dashed border-danger">
            <div class="card-header">
                <h5 class="card-title text-danger">Search Admit Card</h5>
            </div>
            
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-4">
                        <label class="form-label">Enrollment No.</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="feather-hash"></i></span>
                            <input type="text" class="form-control" name="enrollment_no" placeholder="Enter Enrollment No." required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Date of Birth</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="feather-calendar"></i></span>
                            <input type="date" class="form-control" name="dob" required>
                        </div>
                    </div>

                    <div class="d-grid mt-2">
                        <button class="btn btn-danger" type="submit" name="status" value="admit_card">
                            <i class="feather-search me-2"></i> Find Admit Card
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-footer bg-soft-danger border-top-0">
                <p class="mb-0 fs-11 text-danger text-center italic">
                    <i class="feather-info me-1"></i> Ensure the details match your registration record.
                </p>
            </div>
        </div>
    </div>
</div>
<?
}
include 'includes/footer.php';
?>
<script type="text/javascript">
	function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>