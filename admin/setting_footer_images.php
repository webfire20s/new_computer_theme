<?php
require_once 'includes/header.php';

// Handle File Upload
if (isset($_POST['submit']) && $_POST['submit'] == 'add') {
    $file = files_upload('file', 'downloads');
    if ($file['status'] == 1) {
        $title = mysqli_real_escape_string($con, $_POST['title']);
        $type = mysqli_real_escape_string($con, $_POST['type']);
        $description = mysqli_real_escape_string($con, $_POST['description']);
        $fileName = $file['file_name'];

        $con->query("INSERT INTO `student_files` (`title`, `type`, `description`, `file`) VALUES ('$title', '$type', '$description', '$fileName')");
        echo '<script>alert("Brand Uploaded Successfully.");window.location.href="setting_footer_images.php"</script>';
    } else {
        echo '<script>alert("Error in file uploading.");window.location.href="setting_footer_images.php"</script>';
    }
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = intval($_GET['id']);
    $con->query("DELETE FROM `student_files` WHERE `id` = '$id'");
    echo '<script>alert("Deleted Successfully.");window.location.href="setting_footer_images.php"</script>';
}

$type = 'footer_brands';
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Footer Brands Management</h3>
            <p class="text-muted fs-12 mb-0">Upload and manage partner or brand logos displayed in the website footer.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-plus-circle me-2"></i>Add New Brand</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="type" value="<?= $type ?>">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Brand Logo</label>
                                    <input type="file" name="file" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Brand Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter Brand Name" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Redirect Link</label>
                                    <input type="text" name="description" class="form-control" placeholder="Enter Website URL (Optional)">
                                </div>
                                <div class="col-12 mt-3">
                                    <button class="btn btn-primary shadow-sm" name="submit" value="add" type="submit">
                                        <i class="feather-upload me-1"></i> Add Brand
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Active Brands</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0 data-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Brand Title</th>
                                        <th>Target Link</th>
                                        <th>Preview</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = $con->query("SELECT * FROM student_files WHERE `type` = '$type' ORDER BY id DESC");
                                    if ($get->num_rows > 0) {
                                        while ($m = $get->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td class="fw-bold text-dark"><?= htmlspecialchars($m['title']) ?></td>
                                                <td><code class="fs-11"><?= htmlspecialchars($m['description']) ?></code></td>
                                                <td>
                                                    <div class="avatar avatar-lg border bg-light p-1 rounded">
                                                        <img src="../uploads/downloads/<?= $m['file'] ?>" class="img-fluid" style="height: 40px; object-fit: contain;">
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <a href="?id=<?= $m['id'] ?>&action=del" class="btn btn-icon btn-soft-danger" onclick="return confirm('Remove this brand?')">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="4" class="text-center py-5 text-muted">No brands uploaded yet.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
    // AJAX for other rows if needed
    $('.deleteRow').click(function(){
        if(!confirm('Delete this item?')) return;
        var id = $(this).data('id');
        var table = $(this).data('table');
        $.ajax({
            url: 'Ajax.php',
            type: 'post',
            dataType: 'json',
            data: {id: id, table: table, status: 'deleteRow'},
            success: function(res){
                alert(res);
                window.location.reload();
            }
        });
    });
</script>