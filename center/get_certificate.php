<?
// error_reporting(E_ALL);ini_set('display_errors',1);
if(($_POST['status'] ?? '')=='get_certificate')
{
    
    require_once 'includes/config.php';
	// print_r($_POST);exit;
	$certificate_no = $_POST['certificate_no'];
	// $arr = explode('/',$certificate_no);
	// $certificate_id = $arr[2];
	$admit 	= $con->query("SELECT * FROM certificates where certificate_no = '".$certificate_no."'");
	if(!$admit->num_rows){
    	echo '<script>alert("Certificate not found.");location.href="get_certificate.php"</script>';
    	return false;
    }
	$a = $admit->fetch_assoc();
	$enrollment_no = $a['enrollment_no'];
	$stu 	= $con->query("SELECT * FROM students where enrollment_no = '".$enrollment_no."' and center_id = '".$_SESSION['center']['id']."'");
	if($stu->num_rows>0 && $admit->num_rows>0)
	{
		$s = $stu->fetch_assoc();
		$r = $con->query("SELECT * FROM results WHERE enrollment_no = '".$s['enrollment_no']."'")->fetch_assoc();
		$c = $con->query("SELECT * FROM centers where id = '".$_SESSION['center']['id']."'")->fetch_assoc();
		// print_r($r);exit;
		$course = $con->query("SELECT * FROM courses where id = '".$s['course_id']."'")->fetch_assoc();
        
		$bg = '../format/certificate.jpg';
		$enroll_no = $s['enrollment_no'];
		$photo = '../uploads/students/'.$s['photo'];
		$name = $s['name'];
		$father = $s['father'];
        $serial_no = $a['serial_no'];
		$duration = $course['duration'];
		$dob = date("m-d-Y",strtotime($s['dob']));
        $issue_date = $a['issue_date'];
        $certificate_number = $c['id'];
        $du_start = date("d-m-Y",strtotime($s['dur_start']));
        $serial = $a['id'];
        $du_end = date("d-m-Y",strtotime($s['dur_ends']));
        $grade = $r['grade'];
        $isu_date = date("d-m-Y", strtotime($issue_date));
		$course_name = $course['course_name'];
		$course_short_name = $course['short_name'];
		$center_code = $c['center_number'];
		$center_name = $c['institute_name'];
		$course = $course['course_name'];

		$session = $a['session'];
		include '../certificate-backup-12-07-24.php';
		exit;
		?>
		<div class="row justify-content-center">
			<div class="col-xxl-6 col-xl-8 col-lg-10">
				<div class="card stretch stretch-full border border-2 border-double border-primary shadow-lg">
					<div class="card-header d-flex align-items-center justify-content-between bg-soft-primary-light">
						<h5 class="card-title text-primary text-uppercase fw-bolder">Course Completion Certificate</h5>
						<div class="card-header-action">
							<span class="badge bg-soft-primary text-primary border border-primary-subtle">
								<i class="feather-shield me-1"></i> Verified Record
							</span>
						</div>
					</div>
					
					<div class="card-body p-5" id="printableArea">
						<div class="text-center mb-4">
							<h2 class="text-dark fw-bold mb-1"><?=$c['institute_name']?></h2>
							<p class="text-muted text-uppercase ls-2 fs-11">Academic Achievement Recognition</p>
							<hr class="w-25 mx-auto border-primary">
						</div>

						<div class="table-responsive mt-4">
							<table class="table table-borderless align-middle">
								<tbody class="text-dark">
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal" style="width: 35%;">Enrollment Number</th>
										<td class="py-3 fw-bold fs-14"><?=$s['enrollment_no']?></td>
									</tr>
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal">Examination Roll No.</th>
										<td class="py-3 fw-bold"><?=$a['roll_no']?></td>
									</tr>
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal">Student Name</th>
										<td class="py-3 fw-bold text-uppercase fs-15"><?=ucwords($s['name'])?></td>
									</tr>
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal">Father's Name</th>
										<td class="py-3"><?=ucwords($s['father'])?></td>
									</tr>
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal">Mother's Name</th>
										<td class="py-3"><?=ucwords($s['mother'])?></td>
									</tr>
									<tr>
										<th class="py-3 text-muted fw-normal">Course Completed</th>
										<td class="py-3 text-primary fw-bolder fs-14 text-uppercase"><?=$course['course_name']?></td>
									</tr>
								</tbody>
							</table>
						</div>

						<div class="row mt-5 pt-4 align-items-end">
							<div class="col-6 text-center">
								<div class="border-bottom border-dark w-75 mx-auto"></div>
								<p class="mt-2 fs-10 text-muted text-uppercase">Registrar Signature</p>
							</div>
							<div class="col-6 text-center">
								<div class="border-bottom border-dark w-75 mx-auto"></div>
								<p class="mt-2 fs-10 text-muted text-uppercase">Director / Principal</p>
							</div>
						</div>
					</div>
					
					<div class="card-footer d-flex justify-content-end gap-2 bg-light">
						<button type="button" class="btn btn-primary" onclick="printDiv('printableArea')">
							<i class="feather-print me-2"></i> Print Certificate
						</button>
					</div>
				</div>
			</div>
		</div>
		<?
	}
	else
	{
		echo '<script>alert("Enrollment does not match, or the student is not aligned with your center.");location.href="get_certificate.php"</script>';
	}
}
else
{
    require_once 'includes/header.php';
    echo '<br><div class="ContentHolder"><div class="container">';
?>
<div class="row justify-content-center">
    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8">
        <div class="card stretch stretch-full border border-dashed border-danger">
            <div class="card-header">
                <h5 class="card-title text-danger">Verify Certificate</h5>
            </div>
            
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-4">
                        <label class="form-label">Certificate No.</label>
                        <div class="input-group">
                            <span class="input-group-text bg-soft-danger text-danger">
                                <i class="feather-award"></i>
                            </span>
                            <input type="text" class="form-control" name="certificate_no" placeholder="e.g. CERT-2025-001" required>
                        </div>
                        <div class="form-text fs-10 text-muted mt-2">
                            Enter the unique identification number found at the bottom of the certificate.
                        </div>
                    </div>

                    <div class="d-grid mt-2">
                        <button class="btn btn-danger" type="submit" name="status" value="get_certificate">
                            <i class="feather-check-circle me-2"></i> Verify & View
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-footer bg-soft-danger border-top-0">
                <p class="mb-0 fs-11 text-danger text-center">
                    <i class="feather-shield me-1"></i> Secure Verification System
                </p>
            </div>
        </div>
    </div>
</div>
<?
}
echo '</div></div>';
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


