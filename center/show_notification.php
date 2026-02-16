<?
require_once 'includes/header.php';
?>
<div class="card stretch stretch-full border border-dashed border-success">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title text-success">
            <i class="feather-bell me-2"></i> All Notifications
        </h5>
        <div class="card-header-action">
            <span class="badge bg-soft-success text-success">Announcement Center</span>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-soft-light">
                    <tr>
                        <th class="ps-4" style="width: 150px;">Date</th>
                        <th>Message Notification</th>
                        <th class="text-end pe-4" style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $center_id = isset($_GET['id']) ? $con->real_escape_string($_GET['id']) : 0;
                        $mess = $con->query("SELECT * FROM message_to_center WHERE center_id = '$center_id' ORDER BY id DESC");
                        if($mess->num_rows > 0) {
                            while($m = $mess->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark"><?=date('d M, Y', strtotime($m['timestamp']))?></span>
                                            <small class="text-muted fs-10"><?=date('h:i A', strtotime($m['timestamp']))?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-wrap" style="min-width: 250px;">
                                            <p class="mb-0 text-dark"><?= htmlspecialchars($m['message']) ?></p>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="?message_id=<?=$m['id']?>&action=del&id=<?=$_GET['id']?>" 
                                           class="btn btn-sm btn-soft-danger btn-icon" 
                                           onclick="return confirm('Are you sure you want to delete this notification?')"
                                           title="Remove Notification">
                                            <i class="feather-trash-2"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="3" class="text-center py-5 text-muted">
                                    <i class="feather-mail fs-1 mb-2 d-block"></i>
                                    No notifications found for this center.
                                  </td></tr>';
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-footer bg-soft-success border-top-0">
        <p class="mb-0 fs-11 text-success">
            <i class="feather-info me-1"></i> Notifications are automatically archived after 90 days.
        </p>
    </div>
</div>
<?
include 'includes/footer.php';
?>