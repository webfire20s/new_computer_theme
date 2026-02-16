<?php
if(($_REQUEST['status'] ?? '')=='center_certificate')

{
    
    require_once 'includes/config.php';

$admit = $con->query("SELECT * FROM centers where center_number  = '".$_REQUEST['center_number']."'");


	if($admit->num_rows>0)
	{

		$a = $admit->fetch_assoc();
// print_r($a);exit;
		 $c = $con->query("SELECT * FROM centers where id = '" . $s['center_id'] . "'")->fetch_assoc();
        
      
// print_r($a);exit;
		$course = $con->query("SELECT * FROM courses where id = '".$s['course_id']."'")->fetch_assoc();
		
		$bg = '../format/center_certificate.jpg';
		$img = '../uploads/centers/'.$a['image'];
		$photo = '../uploads/students/'.$s['photo'];
		$sign = '../uploads/centers/'.$a['sign'];
 		$name = $a['name'];
 		$center_number = $a['center_number'];
// 		$sl = str_pad($a['id'], 4, '0', STR_PAD_LEFT);
        $issue_date = $a['timestamp'];
        $isu_date = date("d-m-y", strtotime($issue_date));
        list($day, $month, $year) = explode('-', $isu_date);
		$center_code = $c['center_number'];
		$center_name = $a['institute_name'];
	    $city = $city['city'];
	    $state = $city['state'];
	    $session = $a['session'];
	    $valid_upto = $a['valid_upto'];
	    $valid = date("d-m-Y",strtotime($valid_upto));
	    
		$center_add = $a['center_full_address'];
		
// // $center_add = $a['center_full_address'];
// $address_parts = preg_split('/,/', $center_add, 3);

// // Now $address_parts is an array containing the three parts of the address
// $part1 = isset($address_parts[0]) ? trim($address_parts[0]) : '';
// $part2 = isset($address_parts[1]) ? trim($address_parts[1]) : '';
// $part3 = isset($address_parts[2]) ? trim($address_parts[2]) : '';

// You can use $part1, $part2, and $part3 as needed

// 		echo "Day: $day, Month: $month, Year: $year";
		$sign = '../uploads/centers/'.$c['sign'];
		include '../center_certificate.php';
		exit;
		?>
		<div class="row justify-content-center">
			<div class="col-xxl-6 col-xl-8 col-lg-10">
				<div class="card stretch stretch-full border border-2 border-double border-primary shadow-lg">
					<div class="card-header d-flex align-items-center justify-content-between bg-soft-primary-light">
						<h5 class="card-title text-primary text-uppercase fw-bolder">Center Authorization Certificate</h5>
						<div class="card-header-action">
							<span class="badge bg-soft-primary text-primary border border-primary-subtle">
								<i class="feather-shield me-1"></i> Verified Record
							</span>
						</div>
					</div>
					
					<div class="card-body p-5" id="printableArea">
						<div class="text-center mb-5">
							<h2 class="text-dark fw-bold mb-1"><?= htmlspecialchars($c['institute_name']) ?></h2>
							<p class="text-muted text-uppercase ls-2 fs-11">Authorized Learning Center</p>
							<div class="d-flex justify-content-center align-items-center gap-3">
								<hr class="flex-grow-1 border-primary">
								<i class="feather-award text-primary fs-4"></i>
								<hr class="flex-grow-1 border-primary">
							</div>
						</div>

						<div class="table-responsive">
							<table class="table table-borderless align-middle">
								<tbody class="text-dark">
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal" style="width: 40%;">Enrollment Number</th>
										<td class="py-3 fw-bold fs-14"><?= $s['enrollment_no'] ?></td>
									</tr>
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal">Examination Roll No.</th>
										<td class="py-3 fw-bold"><?= $a['roll_no'] ?></td>
									</tr>
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal">Authorized Student Name</th>
										<td class="py-3 fw-bold text-uppercase fs-15"><?= ucwords($s['name']) ?></td>
									</tr>
									<tr class="border-bottom">
										<th class="py-3 text-muted fw-normal">Parentage</th>
										<td class="py-3">
											<span class="text-muted">F:</span> <?= ucwords($s['father']) ?> <br>
											<span class="text-muted">M:</span> <?= ucwords($s['mother']) ?>
										</td>
									</tr>
									<tr>
										<th class="py-3 text-muted fw-normal">Enrolled Course</th>
										<td class="py-3 text-primary fw-bolder fs-14 text-uppercase"><?= $course['course_name'] ?></td>
									</tr>
								</tbody>
							</table>
						</div>

						<div class="row mt-5 pt-4 align-items-end">
							<div class="col-6 text-center">
								<div class="border-bottom border-dark w-75 mx-auto"></div>
								<p class="mt-2 fs-10 text-muted text-uppercase">Center In-Charge</p>
							</div>
							<div class="col-6 text-center">
								<div class="border-bottom border-dark w-75 mx-auto"></div>
								<p class="mt-2 fs-10 text-muted text-uppercase">Director Seal</p>
							</div>
						</div>
					</div>
					
					<div class="card-footer d-flex justify-content-end bg-light p-3">
						<button type="button" class="btn btn-primary btn-lg px-5 shadow-sm" onclick="printDiv('printableArea')">
							<i class="feather-print me-2"></i> Print Authorization
						</button>
					</div>
				</div>
			</div>
		</div>
		<?
	}
	else
	{
		echo '<script>alert("Enrollment or date of birth not matched.");location.href="get_franchise_certificate.php"</script>';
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
                <h5 class="card-title text-danger">Verify Center Authorization</h5>
            </div>
            
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-4">
                        <label class="form-label">Center Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-soft-danger text-danger">
                                <i class="feather-home"></i>
                            </span>
                            <input type="text" class="form-control" name="center_number" placeholder="Enter Center No. (e.g. CEN-101)" required>
                        </div>
                        <div class="form-text fs-11 text-muted mt-2">
                            Enter the unique Authorization Code provided to the study center.
                        </div>
                    </div>

                    <div class="d-grid mt-2">
                        <button class="btn btn-danger shadow-sm" type="submit" name="status" value="center_certificate">
                            <i class="feather-search me-2"></i> Find Center Details
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-footer bg-soft-danger border-top-0 py-3">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="feather-check-circle text-danger me-2"></i>
                    <p class="mb-0 fs-11 text-danger fw-medium">Official Verification Portal</p>
                </div>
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


