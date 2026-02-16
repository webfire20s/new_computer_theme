<?php
require_once 'includes/header.php';

// Handle Image Upload
if (isset($_POST['status']) && $_POST['status'] == 'Manage') {
    $title = $_POST['title'] ?? '';

    // 1. Check if title exists using Prepared Statement
    $stmt = $con->prepare("SELECT id FROM manage_downloads WHERE title = ?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $chk = $stmt->get_result();

    if ($chk->num_rows === 0) {
        $stmt->close();

        // 2. Use your secure_upload function
        // Ensure this function in header.php matches the name you gave it!
        $image = secure_upload('image', 'downloads'); 
        
        if ($image['status'] == 1) {
            $fileName = $image['file_name'];

            // 3. Insert using Prepared Statement
            $insert = $con->prepare("INSERT INTO `manage_downloads` (`title`, `image`) VALUES (?, ?)");
            $insert->bind_param("ss", $title, $fileName);
            
            if ($insert->execute()) {
                echo '<script>alert("Image Uploaded Successfully."); location.href="manage_download.php";</script>';
            } else {
                echo '<script>alert("Database Error.");</script>';
            }
            $insert->close();
        } else {
            $errorMsg = strip_tags($image['error']);
            echo '<script>alert("'.$errorMsg.'"); location.href="manage_download.php";</script>';
        }
    } else {
        $stmt->close();
        echo '<script>alert("Title already exists."); location.href="manage_download.php";</script>';
    }
}

// Handle Delete Logic
if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = intval($_GET['id']);

    // 4. Also delete the physical file to save server space
    $find = $con->prepare("SELECT image FROM manage_downloads WHERE id = ?");
    $find->bind_param("i", $id);
    $find->execute();
    $res = $find->get_result()->fetch_assoc();
    
    if ($res && !empty($res['image'])) {
        $filePath = "../uploads/downloads/" . $res['image'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $del = $con->prepare("DELETE FROM manage_downloads WHERE id = ?");
    $del->bind_param("i", $id);
    
    if ($del->execute()) {
        echo '<script>alert("Image Deleted Successfully"); location.href="manage_download.php";</script>';
    }
    $del->close();
}
?>
<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4 d-flex align-items-center justify-content-between">
            <div>
                <h3 class="fw-bold text-dark mb-1">Manage Downloads</h3>
                <p class="text-muted fs-12 mb-0">Upload assets and manage downloadable content for the portal.</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Manage Downloads</li>
                </ol>
            </nav>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-upload-cloud me-2"></i>Add New Download Asset</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data" class="row align-items-end g-3">
                            <input type="hidden" name="status" value="Manage">
                            
                            <div class="col-md-5">
                                <label class="form-label fw-semibold text-dark">Image Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter Image Title" required>
                            </div>
                            
                            <div class="col-md-5">
                                <label class="form-label fw-semibold text-dark">Select Image Asset</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            
                            <div class="col-md-2">
                                <button class="btn btn-primary w-100 shadow-sm" type="submit">
                                    <i class="feather-plus me-1"></i> Add Asset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Stored Assets</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table id="centerTable" class="table table-hover align-middle mb-0 data-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Image Title</th>
                                        <th>Preview</th>
                                        <th>Direct URL</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = $con->query("SELECT * FROM manage_downloads ORDER BY id DESC");
                                    if ($get->num_rows > 0) {
                                        while ($m = $get->fetch_assoc()) {
                                            $fullUrl = BASE_URL . "uploads/downloads/" . $m['image'];
                                            ?>
                                            <tr>
                                                <td class="fw-bold text-dark text-capitalize"><?= htmlspecialchars($m['title']) ?></td>
                                                <td>
                                                    <div class="avatar avatar-xl">
                                                        <img src="../uploads/downloads/<?= $m['image'] ?>" class="rounded shadow-sm border" style="width: 60px; height: 60px; object-fit: cover;">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group input-group-sm" style="max-width: 250px;">
                                                        <input type="text" class="form-control bg-light border-0" value="<?= $fullUrl ?>" id="myInput_<?= $m['id'] ?>" readonly>
                                                        <button class="btn btn-soft-primary" type="button" id="btn_<?= $m['id'] ?>" onclick="copyUrl(<?= $m['id'] ?>)">
                                                            <i class="feather-copy"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <a href="?id=<?= $m['id'] ?>&action=del" 
                                                       class="btn btn-icon btn-soft-danger" 
                                                       onclick="return confirm('Remove this asset permanently?')">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="4" class="text-center py-5 text-muted">No assets found.</td></tr>';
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