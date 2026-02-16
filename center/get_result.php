<?
if(!isset($_POST['status']))
require_once 'includes/header.php';
error_reporting(E_ALL);
ini_set('display_errors',1);
if(isset($_POST['status']) && $_POST['status']=='result')
{
    require_once 'includes/config.php';
	$result = $con->query("SELECT * FROM results where roll_no = '".$_POST['roll_no']."' and status = 1");
// 	print_r($result);
// 	exit;
	if($result->num_rows)
	{
		$__R = $result->fetch_assoc();
		
		$course = $con->query("SELECT * FROM courses where id = '".$__R['course_id']."'")->fetch_assoc();
		$stu = $con->query("SELECT * FROM students where dob = '".$_POST['dob']."' AND enrollment_no = '".$__R['enrollment_no']."' ");
		if($stu->num_rows)
		{
			$__S = $stu->fetch_assoc();
			$institute = $con->query("SELECT * FROM centers where id = '".$__S['center_id']."'")->fetch_assoc();
			
			 $bg = '../format/marksheet.jpg';
            $enroll_no = $__S['enrollment_no'];
            $photo = '../uploads/students/'.$__S['photo'];
            $serial_no = $__R['serial_no'];
            $sex = ucwords($__S['gender']);
            $name = ucwords($__S['name']);
            $father = ucwords($__S['father']);
            $dob = date('d-m-Y', strtotime($__S['dob']));
            $mother = ucwords($__S['mother']);
            $course_name = ucwords($course['short_name']);
            $duration=$course['duration'];
            $roll_no = $__R['roll_no'];
            $session = $__R['session'];
            $center_name = $institute['institute_name'];
            $issue_date = date('d-m-Y', strtotime($__R['issue_date']));
            $grade = $__R['grade'];

               
            

            include '../result.php';
            
            exit;
			?>
				<div class="row justify-content-center">
					<div class="col-xl-9">
						<div class="card stretch stretch-full border border-dashed border-primary">
							<div class="card-header d-flex align-items-center justify-content-between">
								<h5 class="card-title text-primary">Academic Result</h5>
								<div class="card-header-action">
									<span class="badge bg-soft-success text-success">Verified Record</span>
								</div>
							</div>

							<div class="card-body" id="printableArea">
								<div class="row mb-4 align-items-center">
									<div class="col-md-3 text-center mb-3 mb-md-0">
										<div class="avatar-image border border-2 border-primary p-1 rounded" style="width: 160px; height: 180px; margin: 0 auto;">
											<img src="uploads/students/<?=$__S['photo']?>" class="img-fluid rounded" style="width: 100%; height: 100%; object-fit: cover;" alt="Student Photo">
										</div>
									</div>
									<div class="col-md-9">
										<div class="table-responsive">
											<table class="table table-sm table-borderless mb-0">
												<tbody class="text-dark">
													<tr>
														<th class="bg-soft-light w-25 rounded-start ps-3">Institute Name</th>
														<td class="ps-3 fw-bold text-uppercase border-bottom"><?=$institute['institute_name']?></td>
													</tr>
													<tr>
														<th class="bg-soft-light ps-3">Student Name</th>
														<td class="ps-3 border-bottom"><?=ucwords($__S['name'])?></td>
													</tr>
													<tr>
														<th class="bg-soft-light ps-3">Parent's Name</th>
														<td class="ps-3 border-bottom"><?=ucwords($__S['father'])?> / <?=ucwords($__S['mother'])?></td>
													</tr>
													<tr>
														<th class="bg-soft-light ps-3">Enrollment / Roll</th>
														<td class="ps-3 border-bottom"><span class="fw-bold"><?=$__S['enrollment_no']?></span> / <span class="text-primary fw-bold"><?=$__R['roll_no']?></span></td>
													</tr>
													<tr>
														<th class="bg-soft-light rounded-bottom-start ps-3">Course Name</th>
														<td class="ps-3 border-bottom"><?=$course['course_name']?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>

								<div class="table-responsive">
									<table class="table table-bordered table-hover text-center align-middle">
										<thead class="bg-soft-primary text-primary">
											<tr>
												<th class="text-start ps-3">Subject Name</th>
												<th>Max</th>
												<th>Min</th>
												<th>Obtained</th>
												<th>Result</th>
												<th>Grade</th>
											</tr>
										</thead>
										<tbody class="text-dark">
											<?php
											$marks = $con->query("SELECT * FROM marks_table where result_id = '".$__R['id']."'");
											$rows = $marks->num_rows + 1;
											$i = 1;
											$ttl = 0;
											while($mm = $marks->fetch_assoc())
											{
												$sub = $con->query("SELECT * FROM subjects where id = '".$mm['subject_id']."'")->fetch_assoc();
												echo '<tr>
														<td class="text-start ps-3 fw-medium">'.ucwords($sub['subject_name']).'</td>
														<td>'.$sub['max_marks'].'</td>
														<td>'.$sub['min_marks'].'</td>
														<td class="fw-bold">'.$mm['marks'].'</td>';
														if($i == 1){
															echo '<td rowspan="'.$rows.'" class="bg-soft-light border-start border-end align-middle">
																	<h6 class="mb-0 text-success fw-bolder">'.ucwords($__R['result']).'</h6>
																</td>
																<td rowspan="'.$rows.'" class="bg-soft-light align-middle">
																	<div class="avatar-text avatar-md bg-primary text-white mx-auto rounded-circle">
																		'.strtoupper($__R['grade']).'
																	</div>
																</td>';
														}
												echo '</tr>';
												$ttl += $mm['marks'];
												$i++;
											}
											?>
											<tr class="bg-soft-secondary">
												<th class="text-end pe-3" colspan="3">Grand Total</th>
												<td class="fw-bolder fs-14 text-primary"><?=$ttl?></td>
											</tr>
										</tbody>
									</table>
								</div>
								
								<div class="mt-4 pt-3 border-top d-flex justify-content-between">
									<p class="text-muted fs-11">Date of Issue: <?=date('d-M-Y')?></p>
									<p class="text-muted fs-11">System Generated Marksheet</p>
								</div>
							</div>

							<div class="card-footer d-flex justify-content-end gap-2">
								<button class="btn btn-light-brand" onclick="printDiv('printableArea')">
									<i class="feather-print me-2"></i> Print Result
								</button>
							</div>
						</div>
					</div>
				</div>
			<?
		}
		else
		{
			echo '<script>alert("Date of birth not matched.");location.href="get_result.php"</script>';
		}
	}
	else
	{
		echo '<script>alert("Roll no. not matched.");location.href="get_result.php"</script>';
	}
}
else
{
    
?>
<div class="row justify-content-center">
    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8">
        <div class="card stretch stretch-full border border-dashed border-warning">
            <div class="card-header">
                <h5 class="card-title text-warning">Download Result</h5>
            </div>
            
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-4">
                        <label class="form-label">Roll No.</label>
                        <div class="input-group">
                            <span class="input-group-text bg-soft-warning text-warning">
                                <i class="feather-hash"></i>
                            </span>
                            <input type="text" class="form-control" name="roll_no" placeholder="Enter Roll No." required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Date of Birth</label>
                        <div class="input-group">
                            <span class="input-group-text bg-soft-warning text-warning">
                                <i class="feather-calendar"></i>
                            </span>
                            <input type="date" class="form-control" name="dob" required>
                        </div>
                    </div>

                    <div class="d-grid mt-2">
                        <button class="btn btn-warning text-white" type="submit" name="status" value="result">
                            <i class="feather-download me-2"></i> Fetch & Download
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-footer bg-soft-warning border-top-0">
                <div class="d-flex align-items-center">
                    <i class="feather-alert-circle text-warning me-2"></i>
                    <p class="mb-0 fs-11 text-warning">
                        Results are usually available 15 days after the examination.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?
}
if(!isset($_POST['status']))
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