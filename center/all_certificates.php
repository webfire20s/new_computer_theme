<?

if(($_POST['status'] ?? '')=='all_documents')
{
    require_once 'includes/config.php';
	
	$admit = $con->query("SELECT * FROM admit_card where admit_card.enrollment_no = '".$_POST['enrollment_no']."'");
	
	$stu = $con->query("SELECT * FROM students where enrollment_no = '".$_POST['enrollment_no']."' AND dob = '".$_POST['dob']."'");
	$result = $con->query("SELECT * FROM results where results.enrollment_no = '".$_POST['enrollment_no']."'");
// 	print_r($result);
// 	exit;
// 	print_r($result);
	if($stu->num_rows>0 || $admit->num_rows>0)
	{
		$s = $stu->fetch_assoc();
		$a = $admit->fetch_assoc();
		$r = $result->fetch_assoc();
		$c = $con->query("SELECT * FROM centers where id = '".$s['center_id']."'")->fetch_assoc();
		$course = $con->query("SELECT * FROM courses where id = '".$s['course_id']."'")->fetch_assoc();
		
// 		$bg = '../format/admit_card.jpg';
		$enroll_no = $s['enrollment_no'];
		$photo = '../uploads/students/'.$s['photo'];
		$name = $s['name'];
		$father = $s['father'];
		$dob = $s['dob'];
// 		$roll_no = isset($a['roll_no']) ? $a['roll_no'] : 'N/A';
        $roll_no = $r['roll_no'];
		$sl = str_pad($a['id'], 4, '0', STR_PAD_LEFT);
		$course_name = $course['course_name'];
		$course_short_name = $course['short_name'];
		$exam_date = $a['exam_date'];
		$exam_time = $a['exam_time'];
		$exam_center = $a['exam_center'];
		$center_code = $c['center_number'];
		$center_name = $c['institute_name'];
// 		include '../admit_card.php';
// 		exit;
//         if ($_POST['status'] == 'get_certificate') {
//             include '../get_certificate.php';
//             exit;
//         } 
//         else if ($_POST['status'] == 'get_result') {
//              include '../result.php';
//             exit;
//         } else if ($_POST['status'] == 'get_id_card') {
//             include '../get_id_card.php';
//         } else if($_POST['status'] == 'get_admit_card'){
//             include '../admit_card.php';
// 		exit;
//         }
        include 'includes/header.php';
		?>

	<style>
        .all-forms {
            display: flex;
        }
        .all-forms form {
            margin-right: 10px;
        }
        .student-photo {
            max-width: 100px;
            max-height: 80px;
            border: 1px solid black;
        }
        .box-header h2 {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="row">
        <div class="col-12">
            <div class="card stretch stretch-full">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title">Student Academic Dossier</h5>
                    <div class="card-header-action">
                        <span class="badge bg-soft-warning text-warning">Full Record View</span>
                    </div>
                </div>
                
                <div class="card-body p-0" id="printableArea">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-soft-light">
                                <tr>
                                    <th class="ps-4">Photo</th>
                                    <th>Student Details</th>
                                    <th>Enrollment / Roll</th>
                                    <th>Parentage</th>
                                    <th class="text-end pe-4">Document Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">
                                        <div class="avatar-image avatar-lg rounded border border-2 border-primary-subtle p-1">
                                            <img src="<?=$photo?>" alt="Student" class="img-fluid rounded">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bolder text-dark fs-14 text-uppercase"><?= ucwords($s['name']) ?></div>
                                        <span class="text-muted fs-11">Active Student</span>
                                    </td>
                                    <td>
                                        <div class="text-dark fw-medium">EN: <span class="text-primary"><?=$s['enrollment_no']?></span></div>
                                        <div class="text-muted fs-12">RN: <?=$a['roll_no']?></div>
                                    </td>
                                    <td>
                                        <div class="fs-12 text-muted">F: <span class="text-dark fw-medium"><?= ucwords($s['father']) ?></span></div>
                                        <div class="fs-12 text-muted">M: <span class="text-dark fw-medium"><?= ucwords($s['mother']) ?></span></div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex flex-wrap justify-content-end gap-2">
                                            <form action="<?=BASE_URL?>center/get_id_card.php" method="post" target="_blank" class="d-inline">
                                                <input type="hidden" name="enrollment_no" value="<?=$enroll_no?>">
                                                <input type="hidden" name="dob" value="<?=$dob?>">
                                                <button class="btn btn-sm btn-light-danger" type="submit" name="status" value="id_card" title="ID Card">
                                                    <i class="feather-user me-1"></i> ID
                                                </button>
                                            </form>

                                            <form action="<?=BASE_URL?>center/get_admit_card.php" method="post" target="_blank" class="d-inline">
                                                <input type="hidden" name="enrollment_no" value="<?=$enroll_no?>">
                                                <input type="hidden" name="dob" value="<?=$dob?>">
                                                <button class="btn btn-sm btn-light-info" type="submit" name="status" value="admit_card" title="Admit Card">
                                                    <i class="feather-file-text me-1"></i> Admit
                                                </button>
                                            </form>

                                            <form action="<?=BASE_URL?>center/get_result.php" method="post" target="_blank" class="d-inline">
                                                <input type="hidden" name="roll_no" value="<?=$roll_no?>">
                                                <input type="hidden" name="dob" value="<?=$dob?>">
                                                <button type="submit" class="btn btn-sm btn-light-success" name="status" value="result" title="Academic Result">
                                                    <i class="feather-trending-up me-1"></i> Result
                                                </button>
                                            </form>

                                            <form action="<?=BASE_URL?>center/get_certificate.php" method="post" target="_blank" class="d-inline">
                                                <input type="hidden" name="enrollment_no" value="<?=$enroll_no?>">
                                                <input type="hidden" name="dob" value="<?=$dob?>">
                                                <button class="btn btn-sm btn-light-primary" type="submit" name="status" value="get_certificate" title="Degree Certificate">
                                                    <i class="feather-award me-1"></i> Cert.
                                                </button>
                                            </form>

                                            <form action="<?=BASE_URL?>center/get_fee_card.php" method="post" target="_blank" class="d-inline">
                                                <input type="hidden" name="enrollment_no" value="<?=$enroll_no?>">
                                                <input type="hidden" name="dob" value="<?=$dob?>">
                                                <button type="submit" class="btn btn-sm btn-light-warning" name="status" value="fee_card" title="Fee Ledger">
                                                    <i class="feather-credit-card me-1"></i> Fees
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <span class="fs-11 text-muted">Note: Actions will open in a new browser tab.</span>
                    <button class="btn btn-light-brand" onclick="printDiv('printableArea')">
                        <i class="feather-print me-2"></i> Print Summary
                    </button>
                </div>
            </div>
        </div>
    </div>
		<?
		include 'footer.php';
	}
	else
	{
		echo '<script>alert("Enrollment or date of birth not matched.");location.href="all_certificates.php"</script>';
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
                <h5 class="card-title text-danger">Search Student Dossier</h5>
            </div>
            
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-4">
                        <label class="form-label text-dark fw-semibold">Enrollment No.</label>
                        <div class="input-group">
                            <span class="input-group-text bg-soft-danger text-danger">
                                <i class="feather-user-check"></i>
                            </span>
                            <input type="text" class="form-control" name="enrollment_no" placeholder="Enter Enrollment No." required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-dark fw-semibold">Date of Birth</label>
                        <div class="input-group">
                            <span class="input-group-text bg-soft-danger text-danger">
                                <i class="feather-calendar"></i>
                            </span>
                            <input type="date" class="form-control" name="dob" required>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-danger btn-lg shadow-sm" type="submit" name="status" value="all_documents">
                            <i class="feather-folder me-2"></i> Access All Documents
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-footer bg-soft-danger border-top-0 py-3">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="feather-info text-danger me-2"></i>
                    <p class="mb-0 fs-11 text-danger">Enter valid credentials to retrieve student records.</p>
                </div>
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