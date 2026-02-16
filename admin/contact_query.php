<?php
require_once 'includes/header.php';

// Handle Delete Logic
if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = intval($_GET['id']);
    $con->query("DELETE FROM contact_query WHERE id = '$id'");
    echo '<script>alert("Query Deleted Successfully");location.href="contact_query.php"</script>';
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4 d-flex align-items-center justify-content-between">
            <div>
                <h3 class="fw-bold text-dark mb-1">Contact Queries</h3>
                <p class="text-muted fs-12 mb-0">Review and manage messages received from your website contact form.</p>
            </div>
            <div class="badge bg-soft-primary text-primary p-2 px-3">
                <i class="feather-mail me-1"></i> Inbox
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-dark">Message Logs</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table id="centerTable" class="table table-hover align-middle mb-0 data-table">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 100px;">Date</th>
                                <th>Sender Details</th>
                                <th>Contact Info</th>
                                <th style="width: 30%;">Message</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $get = $con->query("SELECT * FROM contact_query ORDER BY id DESC");
                            if ($get->num_rows > 0) {
                                while ($g = $get->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark fs-12">
                                                <?= date('d M, Y', strtotime($g['timestamp'])) ?>
                                            </span>
                                            <div class="fs-10 text-muted"><?= date('h:i A', strtotime($g['timestamp'])) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark text-capitalize"><?= ucwords($g['name']) ?></div>
                                            <div class="fs-11 text-muted">Web Inquiry</div>
                                        </td>
                                        <td>
                                            <div class="fs-13"><i class="feather-mail text-primary me-1" style="font-size: 10px;"></i> <?= $g['email'] ?></div>
                                            <div class="fs-13"><i class="feather-phone text-success me-1" style="font-size: 10px;"></i> <?= $g['mobile'] ?></div>
                                        </td>
                                        <td>
                                            <div class="text-muted fs-12 lh-base" style="max-height: 60px; overflow-y: auto;">
                                                <?= htmlspecialchars($g['message']) ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <a href="?id=<?= $g['id'] ?>&action=del" 
                                               class="btn btn-icon btn-soft-danger" 
                                               onclick="return confirm('Are you sure you want to delete this query?')"
                                               title="Delete Query">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center py-5 text-muted">No contact queries found.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
include 'includes/footer.php';
?>