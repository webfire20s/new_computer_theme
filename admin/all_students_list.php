<?php
require_once 'includes/header.php';

// Action Logic
if (isset($_GET['action'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    
    if ($_GET['action'] == 'del') {
        $con->query("UPDATE students SET is_deleted = 1 WHERE id = '$id'");
        echo '<script>alert("Student moved to recycle bin.");window.location.href="all_students_list.php"</script>';
    }

    if ($_GET['action'] == 'changeStatus') {
        $val = $_GET['val'] ? 0 : 1;
        $con->query("UPDATE students SET status = '$val' WHERE id = '$id'");
        echo '<script>alert("Status Updated.");window.location.href="all_students_list.php"</script>';
    }

    if ($_GET['action'] == 'recycle') {
        $con->query("UPDATE students SET is_deleted = 0 WHERE id = '$id'");
        echo '<script>alert("Student Restored.");window.location.href="all_students_list.php"</script>';
    }

    if ($_GET['action'] == 'delete') {
        $con->query("DELETE FROM students WHERE id = '$id'");
        echo '<script>alert("Student deleted permanently.");window.location.href="all_students_list.php"</script>';
    }
}

$get = $con->query("SELECT * FROM students WHERE is_deleted = 0 ORDER BY enrollment_no ASC");
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4 d-flex align-items-center justify-content-between">
            <div>
                <h3 class="fw-bold text-dark mb-1">Manage Students</h3>
                <p class="text-muted fs-12 mb-0">Complete list of all registered students and status management.</p>
            </div>
            <a href="student_form.php" class="btn btn-primary shadow-sm">
                <i class="feather-user-plus me-2"></i>Register New
            </a>
        </div>

        <div class="card border-0 shadow-sm mb-5">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-primary">Active Students List</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-4">
                    <table id="centerTable" class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Enrollment</th>
                                <th>Date</th>
                                <th>Photo</th>
                                <th>Name & Father</th>
                                <th>Course/Center</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($g = $get->fetch_assoc()) {
                                $c = $con->query("SELECT * FROM courses WHERE id = '".$g['course_id']."'")->fetch_assoc();
                                $ce = $con->query("SELECT * FROM centers WHERE id = '".$g['center_id']."'")->fetch_assoc();
                                $statusClass = $g['status'] ? 'btn-soft-success' : 'btn-soft-danger';
                                $statusIcon = $g['status'] ? 'feather-toggle-right' : 'feather-toggle-left';
                                ?>
                                <tr>
                                    <td><span class="badge bg-soft-primary text-primary"><?= $g['enrollment_no'] ?></span></td>
                                    <td class="fs-12"><?= date('d M, Y', strtotime($g['timestamp'])) ?></td>
                                    <td>
                                        <img class="rounded border" style="width:45px; height:55px; object-fit: cover;" src="../uploads/students/<?= $g['photo'] ?>">
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $g['name'] ?></div>
                                        <div class="fs-11 text-muted">F: <?= $g['father'] ?></div>
                                    </td>
                                    <td>
                                        <div class="fs-12 fw-semibold text-truncate" style="max-width:150px;"><?= $ce['institute_name'] ?></div>
                                        <div class="badge bg-soft-info text-info fs-10"><?= isset($c['course_name']) ? $c['course_name'] : 'N/A' ?></div>
                                    </td>
                                    <td class="text-center">
                                        <a href="?action=changeStatus&id=<?= $g['id'] ?>&val=<?= $g['status'] ?>" class="btn btn-icon <?= $statusClass ?>">
                                            <i class="<?= $statusIcon ?>"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="/view_enrollment.php?enrollment_no=<?= $g['enrollment_no'] ?>" class="btn btn-icon btn-soft-warning" title="Print Certificate">
                                                <i class="feather-printer"></i>
                                            </a>
                                            <a href="edit_student.php?id=<?= $g['id'] ?>" class="btn btn-icon btn-soft-info" title="Edit">
                                                <i class="feather-edit-3"></i>
                                            </a>
                                            <a target="_blank" href="/get_icard.php?id=<?= $g['id'] ?>" class="btn btn-icon btn-soft-primary" title="ID Card">
                                                <i class="feather-credit-card"></i>
                                            </a>
                                            <a href="?action=del&id=<?= $g['id'] ?>" class="btn btn-icon btn-soft-danger" onclick="return confirm('Move to recycle bin?')" title="Delete">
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

        <div class="card shadow-sm border-top border-danger border-3">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-danger"><i class="feather-refresh-ccw me-2"></i>Recycle Bin / Deleted Students</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-4">
                    <table id="recycleTable" class="table table-sm table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Enrollment</th>
                                <th>Name</th>
                                <th>Center</th>
                                <th class="text-center">Restore</th>
                                <th class="text-center">Purge</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $getRecycle = $con->query("SELECT * FROM students WHERE is_deleted = 1");
                            while($g = $getRecycle->fetch_assoc()) {
                                $ce = $con->query("SELECT * FROM centers WHERE id = '".$g['center_id']."'")->fetch_assoc();
                                ?>
                                <tr>
                                    <td><?= $g['enrollment_no'] ?></td>
                                    <td class="fw-bold"><?= $g['name'] ?></td>
                                    <td class="fs-12"><?= $ce['institute_name'] ?></td>
                                    <td class="text-center">
                                        <a href="?action=recycle&id=<?= $g['id'] ?>" class="btn btn-sm btn-soft-success" onclick="return confirm('Restore this student?')">
                                            <i class="feather-rotate-ccw me-1"></i> Restore
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="?action=delete&id=<?= $g['id'] ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('PERMANENTLY DELETE THIS RECORD?')">
                                            <i class="feather-x-circle me-1"></i> Purge
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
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
    // Main Table
    $('#centerTable').DataTable({
        dom: "<'row px-2'<'col-md-6'B><'col-md-6'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row px-2'<'col-md-5'i><'col-md-7'p>>",
        buttons: ['copy', 'excel', 'pdf', 'print'],
        language: { search: "", searchPlaceholder: "Search students..." }
    });

    // Recycle Table
    $('#recycleTable').DataTable({
        searching: false,
        lengthChange: false
    });
});
</script>

<?php include 'includes/footer.php'; ?>