<?php
require_once 'includes/header.php';

if(isset($_GET['action']) && $_GET['action'] == 'del') {
    if (file_exists("../uploads/centers/" . $_GET['file']))
        unlink("../uploads/centers/" . $_GET['file']);
    $con->query("DELETE FROM `centers` WHERE id = '" . $_GET['id'] . "'");
    echo '<script>alert("Institute is deleted.");location.href="edit_center.php"</script>';
}
if(isset($_GET['btn']) && $_GET['btn'] == 'active') {
    $con->query("UPDATE `centers` SET `status` = '1' WHERE `centers`.`id` = '" . $_GET['id'] . "'");
    echo '<script>alert("Status is Active");location.href="edit_center.php"</script>';
}
if(isset($_GET['btn']) && $_GET['btn'] == 'deactive') {
    $con->query("UPDATE `centers` SET `status` = '0' WHERE `centers`.`id` = '" . $_GET['id'] . "'");
    echo '<script>alert("Status is Deactive");location.href="edit_center.php"</script>';
}

// Define date filters
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

// Build the SQL query for filtering by date range
$dateFilter = "";
if (!empty($startDate) && !empty($endDate)) {
    $dateFilter = "AND DATE(timestamp) BETWEEN '" . $startDate . "' AND '" . $endDate . "'";
}

$query = "SELECT * FROM centers WHERE 1 " . $dateFilter;
$get = $con->query($query);
?>

<!-- Include jQuery and DataTables CSS/JS here -->
<script src="https://cdn.jsdelivr.net/gh/davidshimjs/qrcodejs/qrcode.min.js"></script>

<div id="qrcodeModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather-award me-2 text-primary"></i>Download Center Certificate
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center py-4">
                    <div id="qrcode-container" class="border p-3 bg-white shadow-sm"></div>
                </div>
                <p class="text-center text-muted small">Scan the QR code to verify or download the certificate.</p>
            </div>
        </div>
    </div>
</div>

<div class="row align-items-center">
    <div class="col-xl-6 col-md-8">
        <form method="GET">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title"><i class="feather-calendar me-2"></i>Filter By Date</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <div class="form-group">
                                <label class="form-label" for="start-date">Start Date</label>
                                <input type="date" id="start-date" name="start_date" value="<?= htmlspecialchars($_GET['start_date'] ?? '') ?>" class="form-control">
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="form-group">
                                <label class="form-label" for="end-date">End Date</label>
                                <input type="date" id="end-date" name="end_date" value="<?=htmlspecialchars($_GET['end_date'] ?? '')?>" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="feather-filter me-2"></i>Apply Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="col-xl-6 col-md-4 d-flex justify-content-md-start justify-content-start mt-3 mt-md-0">
        <a href="../center_login.php" class="btn btn-success shadow-sm">
            <i class="feather-plus-circle me-2"></i>Center Login
        </a>
    </div>
</div>

<!--<div id="qrcode-container"></div>-->

<div class="card stretch stretch-full mt-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title"><i class="feather-list me-2"></i>All Centers</h5>
        <div class="card-header-action">
            <span class="badge bg-soft-success text-success">Total Centers: <?php echo $get->num_rows; ?></span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="centerTable" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Auth No.</th>
                        <th>Date</th>
                        <th>Institute ID</th>
                        <th>Institute Name</th>
                        <th>Location</th>
                        <th>Head / Owner</th>
                        <th>Mobile</th>
                        <th>Certificate</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($g = $get->fetch_assoc()) {
                        $s = $con->query("SELECT state_name FROM states where id = '" . $g['state_id'] . "'")->fetch_assoc();
                        $c = $con->query("SELECT city_name FROM city where id = '" . $g['city_id'] . "'")->fetch_assoc();
                        
                        $statusBtn = ($g['status'] == 1) 
                            ? '<a href="?btn=deactive&id=' . $g['id'] . '" class="badge bg-soft-success text-success border-0">Active</a>' 
                            : '<a href="?btn=active&id=' . $g['id'] . '" class="badge bg-soft-danger text-danger border-0">Deactive</a>';
                    ?>
                        <tr>
                            <td><span class="text-muted fw-semibold"><?php echo $g['sr_no']; ?>.</span></td>
                            <td><span class="fw-bold text-dark"><?php echo $g['authorization_no']; ?></span></td>
                            <td><?php echo date('d-M-y', strtotime($g['timestamp'])); ?></td>
                            <td><span class="badge border border-gray-300 text-dark"><?php echo $g['center_number']; ?></span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="fw-bold text-dark"><?php echo $g['institute_name']; ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="small text-muted text-truncate" style="max-width: 150px;" title="<?php echo $g['center_full_address']; ?>">
                                    <?php echo $g['center_full_address']; ?>
                                </div>
                                <div class="fs-10 fw-bold"><?php echo $c['city_name'] . ', ' . $s['state_name']; ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="img-fluid rounded-circle me-2" style="width:30px;height:30px;object-fit:cover;" src="../uploads/centers/<?php echo $g['image']; ?>" onerror="this.src='../assets/images/default-user.png'">
                                    <div class="small fw-bold"><?php echo $g['name']; ?></div>
                                </div>
                            </td>
                            <td><?php echo $g['contact_number']; ?></td>
                            <td>
                                <a target="_blank" href="/admin/get_center_certificate.php?view=<?php echo $g['center_number']; ?>" class="btn btn-sm btn-soft-primary">
                                    <i class="feather-eye"></i>
                                </a>
                            </td>
                            <td><?php echo $statusBtn; ?></td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="wallet.php?center=<?php echo $g['id']; ?>" class="btn btn-sm btn-soft-warning" title="Wallet">
                                        <i class="feather-credit-card"></i>
                                    </a>
                                    <a href="center_update.php?id=<?php echo $g['id']; ?>" class="btn btn-sm btn-soft-info" title="Edit">
                                        <i class="feather-edit"></i>
                                    </a>
                                    <a href="?action=del&id=<?php echo $g['id']; ?>" class="btn btn-sm btn-soft-danger delete-button-confirm" data-id="<?php echo $g['id']; ?>" title="Delete">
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


<script>
    $(document).ready(function() {
        // Initialize DataTable with Duralux-style defaults
        var table = $('#centerTable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "info": true,
            "language": {
                "search": "_INPUT_",
                "searchPlaceholder": "Search centers..."
            }
        });

        // Custom search input listener (if you have a separate search box)
        $('#table-search').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Initialize QRCode once
        var qrcode = new QRCode(document.getElementById("qrcode-container"), {
            width: 200,
            height: 200
        });

        // Handle click on the certificate QR trigger
        $(document).on('click', '.show-qr', function(event) {
            event.preventDefault();
            var centerNumber = $(this).data('id');
            var qrUrl = '<?php echo $_ENV['BASE_URL']; ?>center/get_center_certificate.php?status=certificate&center_number=' + centerNumber;

            // Clear previous QR and generate new one
            $('#qrcode-container').html(""); 
            new QRCode(document.getElementById("qrcode-container"), {
                text: qrUrl,
                width: 180,
                height: 180
            });

            // Show Bootstrap 5 Modal
            var myModal = new bootstrap.Modal(document.getElementById('qrcodeModal'));
            myModal.show();
        });

        // Modern Delete Confirmation with SweetAlert2
        $(document).on('click', '.delete-button-confirm', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');

            Swal.fire({
                title: "Are you sure?",
                text: "This center record will be permanently deleted!",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel",
                customClass: {
                    confirmButton: "btn btn-danger me-2",
                    cancelButton: "btn btn-light"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });
</script>

<?php
include 'includes/footer.php';
?>

