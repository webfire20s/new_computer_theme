<?php
include 'includes/header.php';

if (isset($_POST['status']) && $_POST['status'] == 'study_material') {
   

     $linkUrl = $_POST['link_url'];
   
   
    if(!$linkUrl == ''){
       
    $con->query("INSERT INTO `notification` (title,link_url, description) VALUE ('".$_POST['title']."','$linkUrl', '".$_POST['description']."')");

    // print_r($_POST);
    // exit;
    echo '<script>alert("Center Notification Uploaded Succesfully")</script>';
    }
    else{
        echo '<script>alert("Please Fill all Inputs")</script>';
    }
    
}
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    
    $con->query("Delete from `notification` WHERE id = '$id'");
    echo '<script>alert("Center Notification is deleted.");window.location.href="index.php"</script>';
}



?>
<div class="col-lg-12">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">UPLOAD New Notification</h5>
        </div>
        <form method="post" action="" enctype="multipart/form-data">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" placeholder="Enter the Title" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Link URL</label>
                    <input type="text" class="form-control" name="link_url" placeholder="https://example.com/study_material.pdf">
                </div>

                <div class="mb-0">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control" name="description" required>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary" name="status" value="study_material">
                    <i class="feather-save me-2"></i>Save
                </button>
            </div>
        </form>
    </div>
</div>
<div class="col-lg-12">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">Update New Notification</h5>
        </div>
        <div class="card-body custom-card-action p-0">
            <div class="table-responsive">
                <table id="centerTable" class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Document Name / Link</th>
                            <th>Description</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $get = $con->query("SELECT * FROM `notification`");
                        $i = 1;
                        if ($get->num_rows) {
                            while ($row = $get->fetch_assoc()) {
                                echo '<tr>
                                        <td>' . $i++ . '</td>
                                        <td><span class="text-dark fw-bold">' . $row['title'] . '</span></td>
                                        <td><a href="'.$row['link_url'].'" target="_blank" class="text-primary">'.$row['link_url'].'</a></td>
                                        <td>'.$row['description'].'</td>
                                        <td class="text-end">
                                            <a href="?action=delete&id=' . $row['id'] . '" class="btn btn-sm btn-soft-danger" onclick="return confirm(\'Are You Sure You Want to Permanently Delete This Item?\')">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </td>
                                      </tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
include 'includes/footer.php';
?>
