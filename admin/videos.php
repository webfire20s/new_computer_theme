<?php
require_once 'includes/header.php';

// Handle Video Update
if (isset($_POST['status']) && $_POST['status'] == 'Video') {
    $video_url = mysqli_real_escape_string($con, $_POST['video_url']);
    // Updating ID 1 as per your original logic
    $sql = "UPDATE `videos` SET `video_url` = '$video_url' WHERE `videos`.`id` = 1";
    $con->query($sql);
    echo '<script>alert("Video Updated Successfully.");location.href="videos.php"</script>';
}

// Handle Delete (if you decide to use it in the UI)
if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = intval($_GET['id']);
    $con->query("DELETE FROM `videos` WHERE `videos`.`id` = '$id'");
    echo '<script>alert("Video Deleted.");location.href="videos.php"</script>';
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Video Management</h3>
            <p class="text-muted fs-12 mb-0">Update the featured video and manage your gallery.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-video me-2"></i>Featured Video</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <input type="hidden" name="status" value="Video">
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">YouTube Video URL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-link"></i></span>
                                    <input type="text" class="form-control" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required>
                                </div>
                                <div class="form-text fs-11 mt-2">Paste the full YouTube URL from your browser.</div>
                            </div>

                            <div class="d-grid mt-4">
                                <button class="btn btn-primary shadow-sm" type="submit">
                                    <i class="feather-refresh-cw me-2"></i>Update Video
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-dark">Live Preview Gallery</h5>
                        <span class="badge bg-soft-info text-info fs-11">Current Videos</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php
                            $video = $con->query("SELECT * FROM videos");
                            if ($video->num_rows > 0) {
                                while($v = $video->fetch_assoc()) {
                                    // Logic to convert watch URL to embed URL
                                    $url = str_replace('watch?v=','embed/', $v['video_url']);
                                    // Remove extra parameters if present (like &ab_channel)
                                    $url = explode('&', $url)[0];
                                    ?>
                                    <div class="col-md-6">
                                        <div class="position-relative overflow-hidden rounded shadow-sm bg-light">
                                            <div class="ratio ratio-16x9">
                                                <iframe src="<?= $url ?>" 
                                                        title="YouTube video" 
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                        allowfullscreen></iframe>
                                            </div>
                                            <div class="p-2 d-flex justify-content-between align-items-center bg-white border-top">
                                                <span class="fs-11 text-muted text-truncate me-2"><?= htmlspecialchars($v['video_url']) ?></span>
                                                <a href="?action=del&id=<?= $v['id'] ?>" 
                                                   class="btn btn-sm btn-icon btn-soft-danger" 
                                                   onclick="return confirm('Delete this video?')">
                                                    <i class="feather-trash-2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<div class="col-12 text-center py-5">
                                        <i class="feather-video text-muted" style="font-size: 3rem;"></i>
                                        <p class="text-muted mt-3">No videos available.</p>
                                      </div>';
                            }
                            ?>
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