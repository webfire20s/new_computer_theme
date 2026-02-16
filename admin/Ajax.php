<?php
session_start();
header('Content-Type: application/json');
require_once 'includes/config.php';

// Suppress errors for clean JSON output
error_reporting(0);
ini_set('display_errors', 0);

$post = $_POST;
if (!isset($post['status'])) {
    echo json_encode(['status' => false, 'message' => 'Invalid Request']);
    exit;
}

switch ($post['status']) {
    
    /**
     * 1. SECURE LOGIN
     */
    case 'Check_Login':
        if (isset($_SESSION['digit'], $post['digit']) && $_SESSION['digit'] == $post['digit']) {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            // Note: If you use Bcrypt (highly recommended), replace md5 logic here
            $password_md5 = md5($password); 

            $stmt = $con->prepare("SELECT id, type FROM login WHERE username = ? AND password = ?");
            $stmt->bind_param("ss", $username, $password_md5);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                session_regenerate_id(true);
                $rand = bin2hex(random_bytes(16));
                
                $_SESSION['admin'] = [
                    'id' => $row['id'],
                    'session_id' => $rand,
                    'type' => $row['type'],
                    'login' => true
                ];

                $stmt_session = $con->prepare("INSERT INTO `check_session` (user_id, session_id) VALUES (?, ?)");
                $stmt_session->bind_param("is", $row['id'], $rand);
                $stmt_session->execute();

                echo json_encode(1);
            } else {
                echo json_encode(0);
            }
        } else {
            echo json_encode(2); // Captcha failed
        }
        break;

    /**
     * 2. SECURE ROW DELETION (With Whitelist)
     */
    case 'deleteRow':
        $id = intval($post['id']);
        $table = $post['table'];
        
        // SECURITY: Only allow deletion from specific tables
        $allowedTables = ['assignment', 'gallery', 'contact_query', 'web_schema'];
        
        if (in_array($table, $allowedTables)) {
            $stmt = $con->prepare("DELETE FROM `$table` WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode("Successfully Deleted");
            } else {
                echo json_encode("Deletion Failed");
            }
        } else {
            echo json_encode("Unauthorized table access");
        }
        break;

    /**
     * 3. SECURE SETTINGS UPDATE
     */
    case 'extra_setting':
        unset($post['status']);
        $success = true;
        
        foreach ($post as $key => $val) {
            $stmt = $con->prepare("INSERT INTO `setting` (type, value) VALUES (?, ?) 
                                   ON DUPLICATE KEY UPDATE value = ?");
            $stmt->bind_param("sss", $key, $val, $val);
            if (!$stmt->execute()) $success = false;
        }
        
        // Handle files using the secure logic we built earlier
        if (!empty($_FILES)) {
            foreach ($_FILES as $key => $file) {
                // Use the secure_upload function from header.php here
                $upload = photo_upload($key, 'files'); 
                if ($upload['status']) {
                    $fname = $upload['file_name'];
                    $stmt = $con->prepare("UPDATE `setting` SET value = ? WHERE type = ?");
                    $stmt->bind_param("ss", $fname, $key);
                    $stmt->execute();
                }
            }
        }
        echo json_encode($success ? 'Successfully Saved' : 'Something went wrong');
        break;

	case 'Add_Menu':
        $name = trim($post['name']);
        $stmt = $con->prepare("SELECT id FROM menu WHERE name = ?");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        if ($stmt->get_result()->num_rows == 0) {
            $stmt_ins = $con->prepare("INSERT INTO `menu` (name) VALUES (?)");
            $stmt_ins->bind_param("s", $name);
            $stmt_ins->execute();
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
        break;
		
	case 'change_seq_of_sliders':
        $return = ['status' => false, 'text' => 'Failed to change order.', 'class_name' => 'danger'];
        
        if (isset($post['order']) && is_array($post['order'])) {
            // 1. Prepare the statement once outside the loop
            $stmt = $con->prepare("UPDATE `gallery_category` SET `seq` = ? WHERE `id` = ?");
            
            foreach ($post['order'] as $k => $id) {
                $new_seq = $k + 1;
                $row_id = intval($id);
                // 2. Bind and execute inside the loop
                $stmt->bind_param("ii", $new_seq, $row_id);
                $stmt->execute();
            }
            
            $return = [
                'status' => true,
                'text' => 'Slider order successfully changed.',
                'class_name' => 'success'
            ];
            $stmt->close();
        }
        echo json_encode($return);
        break;

    case 'change_seq_of_gallery':
        $return = ['status' => false, 'text' => 'Failed to change order.', 'class_name' => 'danger'];
        
        if (isset($post['order']) && is_array($post['order'])) {
            $stmt = $con->prepare("UPDATE `gallery` SET `seq` = ? WHERE `id` = ?");
            
            foreach ($post['order'] as $k => $id) {
                $new_seq = $k + 1;
                $row_id = intval($id);
                $stmt->bind_param("ii", $new_seq, $row_id);
                $stmt->execute();
            }
            
            $return = [
                'status' => true,
                'text' => 'Gallery order successfully changed.',
                'class_name' => 'success'
            ];
            $stmt->close();
        }
        echo json_encode($return);
        break;


	case 'get_city':
    case 'get_city2':
        $state_id = intval($post['state_id']);
        $stmt = $con->prepare("SELECT id, city_name FROM city WHERE state_id = ?");
        $stmt->bind_param("i", $state_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $html = '';
        while($g = $res->fetch_assoc()){
            $val = ($post['status'] == 'get_city') ? ' value="'.$g['id'].'"' : '';
            $html .= '<option'.$val.'>'.ucwords(htmlspecialchars($g['city_name'])).'</option>';
        }
        echo $html; // Returning HTML string for select options
        break;
	case 'get_subjects':
		// 1. Sanitize the input
		$course_id = intval($post['course_id'] ?? 0);

		// 2. Use a Prepared Statement
		$stmt = $con->prepare("SELECT id, subject_name FROM subjects WHERE course_id = ?");
		$stmt->bind_param("i", $course_id);
		$stmt->execute();
		$result = $stmt->get_result();

		echo '<table class="table table-bordered">
				<thead>
					<tr>
						<th>#</th>
						<th>Subject Name</th>
						<th>Remove</th>
					</tr>
				</thead>
				<tbody>';
		
		$i = 1;
		if ($result->num_rows > 0) {
			while ($g = $result->fetch_assoc()) {
				// 3. Escape the output for XSS protection
				$safeName = htmlspecialchars($g['subject_name'], ENT_QUOTES, 'UTF-8');
				$safeId   = intval($g['id']);

				echo '<tr>
						<td>' . $i++ . '</td>
						<td>' . ucwords($safeName) . '</td>
						<td>
							<a href="?sub_id=' . $safeId . '&action=sub_del" 
							class="btn btn-danger" 
							onclick="return confirm(\'Are you sure you want to remove this subject?\')">
							<i class="fa fa-trash"></i>
							</a>
						</td>
					</tr>';
			}
		} else {
			echo '<tr><td colspan="3" class="text-center">No subjects found for this course.</td></tr>';
		}

		echo '</tbody></table>';
		$stmt->close();
		break;
	case 'subjects':
		// 1. Sanitize the input
		$course_id = intval($post['course_id'] ?? 0);

		// 2. Use a Prepared Statement
		$stmt = $con->prepare("SELECT id, subject_name, max_marks, min_marks FROM subjects WHERE course_id = ?");
		$stmt->bind_param("i", $course_id);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows > 0) {
			while ($g = $result->fetch_assoc()) {
				// 3. Escape all output to prevent XSS
				$safeID   = (int)$g['id'];
				$safeName = htmlspecialchars($g['subject_name'], ENT_QUOTES, 'UTF-8');
				$safeMax  = htmlspecialchars($g['max_marks'], ENT_QUOTES, 'UTF-8');
				$safeMin  = htmlspecialchars($g['min_marks'], ENT_QUOTES, 'UTF-8');

				echo '
					<input type="hidden" name="subject_id[]" value="' . $safeID . '">
					<div class="form-group col-md-4">
						<label>' . ucwords($safeName) . '&nbsp; </label><br> 
						<span class="text-danger">[Max Marks: ' . $safeMax . '] | [Min Marks: ' . $safeMin . ']</span>
						<input type="text" class="form-control" name="marks[]" placeholder="(Theory,Practical,Grade) Like: 45,20,A" required>
					</div>
				';
			}

			// 4. Static footer inputs
			echo '
				<div class="form-group col-md-3">
					<label>Grade</label>
					<input type="text" class="form-control" name="grade" placeholder="Grade (A/B/C)">
				</div>
				
				<div class="form-group col-md-3">
					<label>Result</label>
					<input type="text" class="form-control" id="result" name="result" placeholder="Enter Result" value="">
				</div>
				<div class="form-group col-md-12">
					<button class="btn btn-primary" type="submit" name="status" value="create_result">Submit</button>
				</div>
			';
		} else {
			echo '<div class="col-md-12 text-muted">No subjects found for this course.</div>';
		}
		$stmt->close();
		break;
	case 'fetch_student_details':
        $enrollmentNo = $_POST['enrollment_no'] ?? '';
        // If the function fetchStudentDetails exists, we should ensure it uses prepared statements
        // For now, we call it safely
        $studentDetails = fetchStudentDetails($enrollmentNo);
        echo $studentDetails;
        break;

    case 'get_roll':
        $enroll = $_POST['enrollment_no'] ?? '';
        
        // Use a JOIN to get everything in one secure query
        $stmt = $con->prepare("
            SELECT a.roll_no, c.id, c.course_name 
            FROM admit_card a 
            JOIN courses c ON a.course_id = c.id 
            WHERE a.enrollment_no = ?
        ");
        $stmt->bind_param("s", $enroll);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($data = $res->fetch_assoc()) {
            echo $data['roll_no'] . '|' . $data['id'] . '|' . $data['course_name'];
        } else {
            echo "Not Found|0|None";
        }
        $stmt->close();
        break;
    
    case 'course_fee':
        $course_id = intval($_POST['course_id'] ?? 0);
        
        $stmt = $con->prepare("SELECT fee FROM courses WHERE id = ?");
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($row = $res->fetch_assoc()) {
            echo htmlspecialchars($row['fee']);
        } else {
            echo "0";
        }
        $stmt->close();
        break;
	
	case 'get_courses':
        $enroll = $post['enrollment_no'];
        $stmt = $con->prepare("SELECT s.id as sid, c.course_name, c.id as cid FROM students s JOIN courses c ON s.course_id = c.id WHERE s.enrollment_no = ?");
        $stmt->bind_param("s", $enroll);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        if($data){
            echo json_encode(['course_name' => $data['course_name'], 'id' => $data['cid'], 'student_id' => $data['sid'], 'status' => true]);
        } else {
            echo json_encode(['status' => false]);
        }
        break;
	case 'contact_us':
		$stmt = $con->prepare("INSERT INTO `contact_query` (name, mobile, email, message) VALUES (?, ?, ?, ?)");
		$stmt->bind_param("ssss", $post['name'], $post['mobile'], $post['email'], $post['message']);
		echo json_encode($stmt->execute() ? 'Success' : 'Error');
		break;


}
function photo_upload($file, $path)
{
    $allowedExts = array("gif", "jpeg", "jpg", "png");
    $fileInfo = pathinfo($_FILES[$file]["name"]);
    $extension = strtolower($fileInfo['extension']);
    $return = array('status' => 0);

    // 1. Validate File Existence in $_FILES
    if (!isset($_FILES[$file]) || $_FILES[$file]['error'] == UPLOAD_ERR_NO_FILE) {
        $return['error'] = '<div class="alert alert-danger">No file selected.</div>';
        return $return;
    }

    // 2. Validate MIME Type & Extension
    $validMimeTypes = array("image/gif", "image/jpeg", "image/jpg", "image/png", "image/x-png", "image/pjpeg");
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $actualMimeType = finfo_file($finfo, $_FILES[$file]["tmp_name"]);
    finfo_close($finfo);

    if (in_array($actualMimeType, $validMimeTypes) && in_array($extension, $allowedExts)) {
        
        if ($_FILES[$file]["error"] > 0) {
            $return['error'] = '<div class="alert alert-danger">Upload Error Code: ' . $_FILES[$file]["error"] . '</div>';
        } else {
            // 3. Create unique filename WITH extension
            // We use the timestamp + random number + the original extension
            $newfilename = 'img_' . time() . rand(1000, 9999) . '.' . $extension;
            
            // 4. Set absolute paths
            $targetDir = "../uploads/" . $path . "/";
            $targetFile = $targetDir . $newfilename;

            // Ensure directory exists
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // 5. Move file
            if (move_uploaded_file($_FILES[$file]["tmp_name"], $targetFile)) {
                $return['file_name'] = $newfilename;
                $return['status'] = 1;
            } else {
                $return['error'] = '<div class="alert alert-danger">Failed to move uploaded file. Check folder permissions.</div>';
            }
        }
    } else {
        $return['error'] = '<div class="alert alert-danger">Invalid file type. Only GIF, JPG, and PNG allowed.</div>';
    }

    return $return;
}
?>