<?php
require_once 'includes/header.php';
require_once 'helpers/winner_certificate.php';

$winner = new Winner_certificate($con);

// Action: Change Status
if (isset($_GET['action']) && $_GET['action'] == 'changeStatus'){
    $id = intval($_GET['id']);
    $val = htmlspecialchars($_GET['val']);
    $winner->id = $id;
    $winner->getById();
    $winner->status = $val == 'active' ? 'draft' : 'active';
    if($winner->update()){
        echo '<script>alert("Status changed successfully!");window.location.href="create_winner_certificate.php"</script>';
    } else {
        echo '<script>alert("Error: Unable to change status.");window.location.href="create_winner_certificate.php"</script>';
    }
}

// Action: Delete
if (isset($_GET['action']) && $_GET['action'] == 'del'){
    $id = intval($_GET['id']);
    $winner->id = $id;
    $winner->getById();
    if($winner->delete()){
        echo '<script>alert("Deleted successfully!");window.location.href="create_winner_certificate.php"</script>';
    } else {
        echo '<script>alert("Error: Unable to delete.");window.location.href="create_winner_certificate.php"</script>';
    }
}

// Action: Save
if (isset($_POST['action']) && $_POST['action'] == 'save') {
    $winner->name = $_POST['name'];
    $winner->father = $_POST['father'];
    $winner->center_id = $_POST['center_id'];
    $winner->enrollment_no = $_POST['enrollment_no'];
    $winner->grade = $_POST['grade'];
    $winner->issue_date = $_POST['issue_date'];
    $winner->status = $_POST['status'];
    $winner->certificate_no = $_POST['certificate_no'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = photo_upload('image', 'winner');
        if ($image['status']) {
            $winner->image = $image['file_name'];
        } else {
            echo '<script>alert("Image not uploaded");window.location.href="create_winner_certificate.php"</script>';
            exit;
        }
    } else {
        echo '<script>alert("Image not uploaded");window.location.href="create_winner_certificate.php"</script>';
        exit;
    }

    if ($winner->save()) {
        echo '<script>alert("Winner certificate created successfully!");window.location.href="create_winner_certificate.php"</script>';
    } else {
        echo '<script>alert("Error: Unable to create winner certificate.");window.location.href="create_winner_certificate.php"</script>';
    }
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Winner Certificates</h3>
            <p class="text-muted fs-12 mb-0">Manage and issue certificates for competition winners.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-award me-2"></i>Generate Winner Certificate</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Winner Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter Full Name" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Father's Name</label>
                                <input type="text" class="form-control" name="father" placeholder="Enter Father's Name" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Select Center</label>
                                <select name="center_id" class="form-control form-select" required>
                                    <option value="">-- Choose Center --</option>
                                    <?php
                                    $get = $con->query("SELECT * FROM centers ");
                                    while ($row = $get->fetch_assoc()) {
                                        echo '<option value="' . $row['id'] . '">' . $row['institute_name'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Enrollment No.</label>
                                <input type="text" class="form-control" name="enrollment_no" placeholder="ENR-00X" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Certificate No.</label>
                                <input type="text" class="form-control" name="certificate_no" placeholder="CERT-00X" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Grade/Position</label>
                                <input type="text" class="form-control" name="grade" placeholder="e.g. 1st Rank" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Issue Date</label>
                                <input type="date" class="form-control" name="issue_date" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Status</label>
                                <select class="form-control form-select" name="status" required>
                                    <option value="draft">Draft</option>
                                    <option value="active" selected>Active</option>
                                </select>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label class="form-label fw-semibold">Winner Photo</label>
                                <input type="file" class="form-control" name="image" required>
                            </div>

                            <div class="col-md-12 mt-4">
                                <button type="submit" name="action" value="save" class="btn btn-primary shadow-sm">
                                    <i class="feather-plus-circle me-2"></i>Create Winner Certificate
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Recent Winner Records</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Cert No.</th>
                                        <th>Winner Details</th>
                                        <th>Enrollment</th>
                                        <th>Grade</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = $winner->getAll();
                                    foreach ($result as $g) {
                                        $statusClass = $g['status'] == 'active' ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger';
                                        ?>
                                        <tr>
                                            <td><span class="fw-bold"><?= htmlspecialchars($g['certificate_no']) ?></span></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($g['name']) ?></div>
                                                </div>
                                            </td>
                                            <td><?= htmlspecialchars($g['enrollment_no']) ?></td>
                                            <td><span class="badge bg-soft-primary text-primary fs-11"><?= htmlspecialchars($g['grade']) ?></span></td>
                                            <td>
                                                <a href="?action=changeStatus&id=<?= $g['id'] ?>&val=<?= $g['status'] ?>" 
                                                   class="badge <?= $statusClass ?> border-0 text-capitalize">
                                                   <?= htmlspecialchars($g['status']) ?>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a target="_blank" href="/winner-certificate.php?enrollment_no=<?= $g['enrollment_no'] ?>" 
                                                       class="btn btn-icon btn-soft-info me-2" title="View Certificate">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="?action=del&id=<?= $g['id'] ?>" 
                                                       class="btn btn-icon btn-soft-danger" 
                                                       onclick="return confirm('Delete this record?')" title="Delete">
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
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>