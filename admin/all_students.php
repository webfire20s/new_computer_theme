<?php
require_once 'includes/header.php';
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

<div class="content-wrapper">
    <div class="content-body">
        <div class="page-header px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
            <div class="page-header-left">
                <h3 class="page-title text-dark fw-bold mb-0">Student Directory</h3>
                <p class="text-muted fs-12 mb-0">Manage and export all student records by institute.</p>
            </div>
            <div class="page-header-right">
                <a href="student_form.php" class="btn btn-primary btn-sm">
                    <i class="feather-user-plus me-2"></i>Add New Student
                </a>
            </div>
        </div>

        <div class="main-content p-4">
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <form action="" method="get" class="row align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label fw-bold">Select Institute / संस्थान का चयन करें</label>
                                    <select class="form-control form-select" name="center_id" required onchange="this.form.submit()">
                                        <option value="">-- View All Centers --</option>
                                        <?php
                                            $center = $con->query("SELECT id, institute_name FROM centers");
                                            while($c = $center->fetch_assoc()) {
                                                $selected = (isset($_GET['center_id']) && $_GET['center_id'] == $c['id']) ? 'selected' : '';
                                                echo '<option value="'.$c['id'].'" '.$selected.'>'.$c['institute_name'].'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-info w-100">Filter</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php 
                    if(isset($_GET['center_id'])) {
                        $center_id = mysqli_real_escape_string($con, $_GET['center_id']);
                        
                        // Optimized Query with Joins
                        $query = "SELECT s.*, c.course_name, ce.institute_name 
                                  FROM students s 
                                  LEFT JOIN courses c ON s.course_id = c.id 
                                  LEFT JOIN centers ce ON s.center_id = ce.id 
                                  WHERE s.center_id = '$center_id' AND s.status = 1";
                        
                        $get = $con->query($query);
                    ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="mb-0 text-primary fw-bold">Student Records</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive p-4">
                                <table id="studentTable" class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Registration</th>
                                            <th>Profile</th>
                                            <th>Enrollment No.</th>
                                            <th>Student Details</th>
                                            <th>Institute & Course</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if($get->num_rows > 0) {
                                            while($g = $get->fetch_assoc()) {
                                                ?>
                                                <tr>
                                                    <td>
                                                        <span class="text-dark fw-bold"><?= date('d M, Y', strtotime($g['timestamp'])) ?></span>
                                                    </td>
                                                    <td>
                                                        <img class="rounded shadow-sm border" style="width:50px; height:60px; object-fit: cover;" src="../uploads/students/<?= $g['photo'] ?>" alt="Profile">
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary"><?= $g['enrollment_no'] ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold text-dark"><?= $g['name'] ?></div>
                                                        <div class="fs-12 text-muted">S/O: <?= $g['father'] ?></div>
                                                    </td>
                                                    <td>
                                                        <div class="text-truncate" style="max-width: 200px;"><?= $g['institute_name'] ?></div>
                                                        <div class="badge bg-soft-info text-info fs-11"><?= $g['course_name'] ?></div>
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="edit_student.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-icon btn-soft-primary" title="Edit Student">
                                                            <i class="feather-edit-3"></i>
                                                        </a>
                                                        <a href="view_student.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-icon btn-soft-info" title="View Details">
                                                            <i class="feather-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php 
                    } else {
                        echo '<div class="alert alert-custom bg-soft-info text-info border-info"><i class="feather-info me-2"></i> Please select an institute above to view student records.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#studentTable').DataTable({
        dom: "<'row px-4 py-3'<'col-md-6'B><'col-md-6'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row px-4 py-3'<'col-md-5'i><'col-md-7'p>>",
        buttons: [
            { extend: 'copy', className: 'btn btn-light btn-sm' },
            { extend: 'excel', className: 'btn btn-light btn-sm' },
            { extend: 'pdf', className: 'btn btn-light btn-sm' },
            { extend: 'print', className: 'btn btn-light btn-sm' }
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search student...",
            paginate: {
                previous: "<i class='feather-chevron-left'></i>",
                next: "<i class='feather-chevron-right'></i>"
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>