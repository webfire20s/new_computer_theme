<?php
require_once 'includes/header.php';

// Pagination Settings
$records_per_page = 10; // Number of records per page
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Search Functionality (Filter)
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Constructing SQL Query with Search and Pagination
$sql = "SELECT * FROM students WHERE center_id = '".$_SESSION['center']['id']."'  AND is_deleted = 0";
if ($search) {
    $sql .= " AND (name LIKE '%$search%' OR enrollment_no LIKE '%$search%' OR email LIKE '%$search%')";
}
// $sql .= " ORDER BY enrollment_no ASC LIMIT $offset, $records_per_page";
$get = $con->query($sql);

// Get total records count for pagination
$count_sql = "SELECT COUNT(*) as total FROM students WHERE center_id = '".$_SESSION['center']['id']."' AND is_deleted = 0";
if ($search) {
    $count_sql .= " AND (name LIKE '%$search%' OR enrollment_no LIKE '%$search%' OR email LIKE '%$search%')";
}
$total_result = $con->query($count_sql)->fetch_assoc();
$total_records = $total_result['total'];
$total_pages = ceil($total_records / $records_per_page);

?>



<div class="row">
    <div class="col-12">
        <div class="card stretch stretch-full">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title">All Students</h5>
                <div class="card-header-action">
                    <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">
                        <i class="feather-refresh-cw me-2"></i> Refresh
                    </a>
                </div>
            </div>
            
            <div class="card-body custom-card-action p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 datatable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Photo</th>
                                <th>Enrollment No.</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>E-Mail ID</th>
                                <th>Course</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while($g = $get->fetch_assoc()) {
                                $c = $con->query("SELECT * FROM courses WHERE id = '".$g['course_id']."'")->fetch_assoc();
                                
                                // Duralux specific badge styling
                                $status = $g['status'] 
                                    ? '<span class="badge bg-soft-success text-success">Active</span>' 
                                    : '<span class="badge bg-soft-warning text-warning">Pending</span>';
                                
                                echo '
                                <tr class="align-middle">
                                    <td>'.date('d M, Y', strtotime($g['timestamp'])).'</td>
                                    <td>
                                        <div class="avatar-image avatar-md">
                                            <img src="../uploads/students/'.$g['photo'].'" alt="" class="img-fluid rounded shadow-sm" style="object-fit: cover; width: 45px; height: 55px;">
                                        </div>
                                    </td>
                                    <td class="fw-bold text-dark">'.$g['enrollment_no'].'</td>
                                    <td>'.$g['name'].'</td>
                                    <td>'.$g['father'].'</td>
                                    <td><a href="mailto:'.$g['email'].'" class="text-muted">'.$g['email'].'</a></td>
                                    <td>'.$c['course_name'].'</td>
                                    <td>'.$status.'</td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="notification.php?id='.$g['id'].'" class="btn btn-sm btn-light-brand" title="Send Notification">
                                                <i class="feather-mail"></i>
                                            </a>
                                            <a href="/view_enrollment.php?enrollment_no='.$g['enrollment_no'].'" class="btn btn-sm btn-primary" title="View Details">
                                                <i class="feather-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer d-flex align-items-center justify-content-between">
                <p class="mb-0 text-muted fs-12">Showing entries...</p>
                </div>
        </div>
    </div>
</div>
<?php
include 'includes/footer.php';
?>
