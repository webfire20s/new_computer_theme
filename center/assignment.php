<?php
    include 'includes/header.php';

if (($_GET['action'] ?? '') == 'delete') {
    $id = $_GET['id'];
    
    $con->query("Delete from `assignment` WHERE id = '$id'");
    echo '<script>alert("Document is deleted.");window.location.href="assignment.php"</script>';
}


// if($_POST['status']=='study_material')
// {
// 		$img = photo_upload('image','study_material');
// 		if($img['status']){
// 		    $image = $img['file_name'];
// 		}else{
// 		    $image= $img['error'];
		
// 		}
// 		print_r($img);
		
// // 		echo $image;
// // 		exit;
		
// 		$con->query("INSERT INTO `study_material` (file,description) VALUE ('".$_POST['image']."','".$_POST['description']."')");
// 		echo '<script>alert("Study material Uploaded Succesfully")</script>';
// // 			$con->query("INSERT INTO `students` (`dur_start`,`dur_ends`,`id`, `timestamp`, `enrollment_no`, `name`, `gender`, `father`, `mother`, `dob`, `mobile`, `email`,`address`, `state`, `distric`, `exam_pass`, `marks`, `board`, `year`, `username`, `password`, `course_id`, `center_id`, `photo`, `transection_id`, `status`) VALUES ('".$_POST['dur_start']."','".$_POST['dur_ends']."',NULL, CURRENT_TIMESTAMP, '".$_POST['enrollment_no']."', '".$_POST['name']."', '".$_POST['gender']."', '".$_POST['father']."', '".$_POST['mother']."', '".$_POST['dob']."', '".$_POST['mobile']."', '".$_POST['email']."', '".$_POST['address']."','".$_POST['state']."', '".$_POST['distric']."', '".$_POST['exam_pass']."', '".$_POST['marks']."', '".$_POST['board']."', '".$_POST['year']."', '".$_POST['username']."', '".$_POST['password']."', '".$_POST['course_id']."', '".$_POST['center_id']."', '".$image."', '', '0')");
// // 		   $id = mysqli_insert_id($con);
// // 			echo '<script>alert("Student Registration Success.");location.href="'.BASE_URL.'student_details.php?id='.$id.'"</script>';

// // 	}
// }
?>

<div class="card stretch stretch-full">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title">All Assignments</h5>
        <div class="card-header-action">
            <span class="badge bg-soft-primary text-primary">Student Tasks</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="centerTable" class="table table-hover mb-0 align-middle">
                <thead class="bg-soft-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Date</th>
                        <th>Document Name</th>
                        <th>Description</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $get = $con->query("SELECT * FROM `assignment` ORDER BY id DESC");
                    $i = 1;
                    if ($get->num_rows > 0) {
                        while ($row = $get->fetch_assoc()) {
                            echo '<tr>
                                    <td class="ps-4 fw-bold">' . $i++ . '</td>
                                    <td>' . date('d M, Y', strtotime($row['date'])) . '</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="feather-edit-3 text-primary me-2"></i>
                                            <span class="text-dark">' . htmlspecialchars($row['file']) . '</span>
                                        </div>
                                    </td>
                                    <td><small class="text-muted">' . htmlspecialchars($row['description']) . '</small></td>
                                    <td class="text-end pe-4">
                                        <a href="download_assignment.php?file=' . urlencode($row['file']) . '" 
                                           target="_blank" 
                                           class="btn btn-sm btn-light-success" 
                                           title="Download Assignment">
                                            <i class="feather-download me-1"></i> Download
                                        </a>
                                    </td>
                                  </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center py-5 text-muted">No assignments uploaded yet.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
    include 'includes/footer.php';
?>