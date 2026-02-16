<?php
    include 'includes/header.php';

    // Handle delete request
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $con->query("DELETE FROM `news` WHERE `id` = $id");
        echo '<script>alert("News deleted successfully");location.href="news.php"</script>';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_FILES['image']['name'])) {
            $image = photo_upload('image', 'news');
            if ($image['status']) {
                $heading = mysqli_real_escape_string($con, $_POST['heading']);
                $description = mysqli_real_escape_string($con, $_POST['description']);
                $date = mysqli_real_escape_string($con, $_POST['date']);
                
                $con->query("INSERT INTO `news` (`id`, `timestamp`, `image`, `date`, `heading`, `description`) 
                VALUES (NULL, CURRENT_TIMESTAMP, '".$image['file_name']."','".$date."','".$heading."','".$description."')");
                echo '<script>alert("News added successfully");location.href="news.php"</script>';
            } else {
                echo '<script>alert("Error in image uploading...");location.href="news.php"</script>';
            }
        }
    }

    // Fetch all news
    $query = "SELECT * FROM `news` ORDER BY id DESC";
    $result = $con->query($query);
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">News & Announcements</h3>
            <p class="text-muted fs-12 mb-0">Post and manage latest updates for the institute website.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-plus-circle me-2"></i>Add Recent News</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">News Image</label>
                                <input class="form-control" name="image" type="file" required>
                                <div class="form-text fs-11 mt-1">Recommended size: 800x600px</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Publication Date</label>
                                <input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Heading</label>
                                <input type="text" class="form-control" name="heading" placeholder="Enter news title" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Description</label>
                                <textarea class="form-control" name="description" rows="4" placeholder="Brief summary of the news..." required></textarea>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary shadow-sm">
                                    <i class="feather-save me-2"></i>Publish News
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Live News Feed</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0 data-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 80px;">Image</th>
                                        <th>Details</th>
                                        <th>Date</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                ?>
                                                <tr>
                                                    <td>
                                                        <div class="avatar avatar-lg">
                                                            <img src="../uploads/news/<?= $row['image'] ?>" class="rounded shadow-sm" style="width: 60px; height: 45px; object-fit: cover;">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($row['heading']) ?></div>
                                                        <div class="text-muted fs-11 text-truncate" style="max-width: 250px;">
                                                            <?= htmlspecialchars($row['description']) ?>
                                                        </div>
                                                    </td>
                                                    <td class="fs-12"><?= date('d M, Y', strtotime($row['date'])) ?></td>
                                                    <td class="text-center">
                                                        <a href="?action=delete&id=<?= $row['id'] ?>" 
                                                           class="btn btn-icon btn-soft-danger" 
                                                           onclick="return confirm('Permanently delete this news item?')"
                                                           title="Delete News">
                                                            <i class="feather-trash-2"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="4" class="text-center py-5 text-muted">No news updates posted yet.</td></tr>';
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

<?php
    include 'includes/footer.php';
?>