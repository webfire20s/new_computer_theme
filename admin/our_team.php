<?php include 'includes/header.php'; ?>

<?php
// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $con->query("DELETE FROM `team` WHERE `id` = $id");
    echo '<script>alert("Member removed successfully");location.href="our_team.php"</script>';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_FILES['image']['name'])) {
        $image = photo_upload('image', 'team');
        if ($image['status']) {
            $name = mysqli_real_escape_string($con, $_POST['name']);
            $job = mysqli_real_escape_string($con, $_POST['job']);

            $con->query("INSERT INTO `team` (`id`, `name`, `job`, `image`) VALUES (NULL, '$name', '$job', '".$image['file_name']."')");
            echo '<script>alert("Success");location.href="our_team.php"</script>';
        } else {
            echo '<script>alert("Error in image uploading...");location.href="our_team.php"</script>';
        }
    }
}

// Fetch all team members
$query = "SELECT * FROM team ORDER BY id DESC";
$result = $con->query($query);
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Our Team Management</h3>
            <p class="text-muted fs-12 mb-0">Manage your organization's team members and their roles.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary">Add Team Member</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-user"></i></span>
                                    <input type="text" class="form-control" name="name" placeholder="Enter Name" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Designation / Role</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-tag"></i></span>
                                    <input type="text" class="form-control" name="job" placeholder="e.g. Managing Director" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Profile Photo</label>
                                <input type="file" name="image" class="form-control" required>
                                <div class="form-text fs-11 text-muted">Square ratio images work best for profiles.</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 shadow-sm" name="submit">
                                <i class="feather-plus-circle me-2"></i>Add Member
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary">Team Directory</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Member Info</th>
                                        <th>Designation</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img class="rounded-circle shadow-sm border me-3" 
                                                             style="width:45px; height:45px; object-fit: cover;" 
                                                             src="../uploads/team/<?= $row['image'] ?>" 
                                                             alt="Member">
                                                        <span class="fw-bold text-dark"><?= $row['name'] ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-primary text-primary fs-11"><?= $row['job'] ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="?action=delete&id=<?= $row['id'] ?>" 
                                                       class="btn btn-icon btn-soft-danger" 
                                                       onclick="return confirm('Are you sure you want to remove this member?')"
                                                       title="Delete Member">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="3" class="text-center py-4 text-muted">No team members found.</td></tr>';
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