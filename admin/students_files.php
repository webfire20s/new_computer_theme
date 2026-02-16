<?php
require_once 'includes/header.php';

// Handle Add File
if (isset($_POST['submit']) && $_POST['submit'] == 'add') {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    
    $file = files_upload('file', 'downloads');
    if ($file['status'] == 1) {
        $fileName = $file['file_name'];
        $con->query("INSERT INTO `student_files` (`title`, `type`, `description`, `file`) VALUES ('$title', '$type', '$description', '$fileName')");
        echo '<script>alert("File Uploaded Successfully.");location.href="students_files.php"</script>';
    } else {
        echo '<script>alert("Error in file uploading.");location.href="students_files.php"</script>';
    }
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = intval($_GET['id']);
    $con->query("DELETE FROM `student_files` WHERE `id` = '$id'");
    echo '<script>alert("Deleted Successfully.");location.href="students_files.php"</script>';
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Student Download Section</h3>
            <p class="text-muted fs-12 mb-0">Manage study materials, PDF notes, and media files for students.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-plus-circle me-2"></i>Add New Material</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Material Type</label>
                                <select name="type" class="form-select shadow-none">
                                    <?php
                                    $arr = ['image', 'pdf', 'video'];
                                    foreach ($arr as $val) {
                                        echo '<option value="' . $val . '">' . ucwords($val) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Chapter 1 Notes" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Brief details about the file..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Select File</label>
                                <input type="file" name="file" class="form-control" required>
                            </div>

                            <div class="d-grid mt-4">
                                <button class="btn btn-primary shadow-sm" name="submit" value="add" type="submit">
                                    <i class="feather-upload me-2"></i>Publish Material
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Material Inventory</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0 data-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>File Details</th>
                                        <th>Type</th>
                                        <th>URL Link</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = $con->query("SELECT * FROM student_files ORDER BY id DESC");
                                    if ($get->num_rows > 0) {
                                        while ($m = $get->fetch_assoc()) {
                                            $fullUrl = BASE_URL . "uploads/downloads/" . $m['file'];
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-bold text-dark text-capitalize"><?= htmlspecialchars($m['title']) ?></div>
                                                    <div class="fs-11 text-muted text-truncate" style="max-width: 200px;"><?= htmlspecialchars($m['description']) ?></div>
                                                </td>
                                                <td>
                                                    <?php
                                                    $badgeClass = 'bg-soft-primary text-primary';
                                                    if ($m['type'] == 'pdf') $badgeClass = 'bg-soft-danger text-danger';
                                                    if ($m['type'] == 'video') $badgeClass = 'bg-soft-success text-success';
                                                    ?>
                                                    <span class="badge <?= $badgeClass ?> text-uppercase fs-10"><?= $m['type'] ?></span>
                                                </td>
                                                <td>
                                                    <div class="input-group input-group-sm" style="max-width: 180px;">
                                                        <input type="text" class="form-control bg-light border-0 fs-10" value="<?= $fullUrl ?>" id="myInput_<?= $m['id'] ?>" readonly>
                                                        <button class="btn btn-soft-primary" type="button" id="btn_<?= $m['id'] ?>" onclick="copyUrl(<?= $m['id'] ?>)">
                                                            <i class="feather-copy" style="font-size: 12px;"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center">
                                                        <a href="../uploads/downloads/<?= $m['file'] ?>" target="_blank" class="btn btn-icon btn-soft-info me-2" title="View File">
                                                            <i class="feather-eye"></i>
                                                        </a>
                                                        <a href="?id=<?= $m['id'] ?>&action=del" class="btn btn-icon btn-soft-danger" onclick="return confirm('Delete this material?')" title="Delete">
                                                            <i class="feather-trash-2"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        echo '<tr><td colspan="4" class="text-center py-5 text-muted">No materials uploaded.</td></tr>';
										}
                                    ?>
                                </tbody>
                            </table>
                        </div>
										} else {
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function copyUrl(id) {
    var copyText = document.getElementById("myInput_" + id);
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    document.execCommand("copy");
    
    var btn = document.getElementById('btn_' + id);
    var originalHtml = btn.innerHTML;
    btn.innerHTML = '<i class="feather-check"></i>';
    btn.classList.replace('btn-soft-primary', 'btn-success');
    
    setTimeout(function() {
        btn.innerHTML = originalHtml;
        btn.classList.replace('btn-success', 'btn-soft-primary');
    }, 2000);
}
</script>