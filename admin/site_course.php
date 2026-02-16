<? require_once 'includes/header.php';
if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $con->query("INSERT INTO `site_courses` (`id`, `timestamp`,`title`, `eligibility`, `duration`, `content`) VALUES (NULL, CURRENT_TIMESTAMP, '".$_POST['title']."', '".$_POST['eligibility']."', '".$_POST['duration']."', '".$_POST['content']."')");
    echo '<script>alert("Course add successfully");location.href="site_course.php"</script>';
}
// Check if 'type' is set in the URL before comparing its value
if(isset($_GET['type']) && $_GET['type'] == 'delete')
{
    // Sanitize the ID to keep your database safe
    $id = mysqli_real_escape_string($con, $_GET['id']);
    
    $con->query("DELETE FROM site_courses where id = '$id'");
    echo '<script>alert("Delete success");location.href="site_course.php"</script>';
}
?>
<div class="row">
    <div class="col-lg-12">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">Add Course Category</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Course Category Title</label>
                            <input type="text" class="form-control" name="title" placeholder="Enter Course Title" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Eligibility</label>
                            <input type="text" class="form-control" name="eligibility" placeholder="Enter Eligibility" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Duration</label>
                            <input type="text" class="form-control" name="duration" placeholder="Enter Duration" required>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="feather-save me-2"></i>Submit Course
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">Course Category List</h5>
            </div>
            <div class="card-body custom-card-action p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Eligibility</th>
                                <th>Duration</th>
                                <th>Edit</th>
                                <th class="text-end">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $i=1;
                                $get = $con->query("SELECT * FROM site_courses");
                                while($g = $get->fetch_assoc())
                                {
                                    echo '<tr>
                                            <td><span class="text-muted">'.$i++.'</span></td>
                                            <td><span class="text-dark fw-bold">'.ucwords($g['title']).'</span></td>
                                            <td>'.$g['eligibility'].'</td>
                                            <td><span class="badge bg-soft-info text-info">'.$g['duration'].'</span></td>
                                            <td>
                                                <a onclick="return confirm(\'Are you sure?\')" href="edit_site_course.php?id='.$g['id'].'&type=edit" class="btn btn-sm btn-soft-primary">
                                                    <i class="feather-edit-3"></i>
                                                </a>
                                            </td>
                                            <td class="text-end">
                                                <a onclick="return confirm(\'Are you sure?\')" href="?id='.$g['id'].'&type=delete" class="btn btn-sm btn-soft-danger">
                                                    <i class="feather-trash-2"></i>
                                                </a>
                                            </td>
                                    </tr>';
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

<? require_once 'includes/footer.php'?>