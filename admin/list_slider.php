<?
require_once 'includes/header.php';
if(isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = $_GET['id'];
    $chk = $con->query("SELECT * FROM sliders where id = '$id'")->fetch_assoc();
    
    if(file_exists("../uploads/".$chk['image'])) {
        unlink("../uploads/".$chk['image']);
    }
    
    $con->query("DELETE FROM `sliders` WHERE `sliders`.`id` = '$id'");
    echo '<script>alert("Slider Deleted.");location.href="list_slider.php"</script>';
}
$slider = $con->query("SELECT * FROM sliders");
?>
<div class="col-lg-12">
    <div class="card stretch stretch-full">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title">Slider Management</h5>
            <span class="badge bg-soft-primary text-primary">Total Sliders: (<?php echo $slider->num_rows; ?>)</span>
        </div>
        
        <div class="card-body custom-card-action p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Content</th>
                            <th>Type</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $slider = $con->query("SELECT * FROM sliders");
                        while($s = $slider->fetch_assoc()) {
                            // Logic to give Types a nice color badge
                            $typeBadge = ($s['type'] == 'main') ? 'bg-soft-success text-success' : 'bg-soft-info text-info';  
                            echo '<tr>
                                <td>
                                    <div class="avatar-image avatar-lg">
                                        <img src="../uploads/'.$s['image'].'" class="img-fluid rounded" style="width:80px; height:50px; object-fit:cover;" alt="slider">
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;">
                                        '.strip_tags($s['content']).'
                                    </div>
                                </td>
                                <td>
                                    <span class="badge '.$typeBadge.' text-uppercase">'.$s['type'].'</span>
                                </td>
                                <td class="text-end">
                                    <a href="?id='.$s['id'].'&action=del" class="btn btn-sm btn-soft-danger" onclick="return confirm(\'Are you sure you want to delete this slider?\')">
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
<?
include 'includes/footer.php';
?>