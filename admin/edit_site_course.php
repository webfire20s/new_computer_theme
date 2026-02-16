<?
require_once 'includes/header.php';
if($_POST['status']=='update')
{
		
			$con->query("UPDATE `site_courses` SET `title` = '".$_POST['title']."', `eligibility` = '".$_POST['eligibility']."', `duration` = '".$_POST['duration']."', `content` = '".$_POST['content']."' WHERE `site_courses`.`id` = '".$_GET['id']."'");
			
			echo '<script>alert("Details are update success.");location.href="edit_site_course.php?id='.$_GET['id'].'"</script>';
}
$get = $con->query("SELECT * FROM site_courses where id = '".$_GET['id']."'")->fetch_assoc();
?>
<div class="row">
    <div class="col-lg-12">
        <div class="card stretch stretch-full">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title">Edit Site Course</h5>
                <a href="site_course.php" class="btn btn-sm btn-light">
                    <i class="feather-arrow-left me-2"></i>Back to List
                </a>
            </div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Course Title</label>
                            <input type="text" class="form-control" name="title" placeholder="Enter Course Title" value="<?= $get['title'];?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Eligibility</label>
                            <input type="text" class="form-control" name="eligibility" placeholder="Enter Eligibility" value="<?= $get['eligibility'];?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Duration</label>
                            <input type="text" class="form-control" name="duration" placeholder="Enter Duration" value="<?= $get['duration'];?>" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Course Content</label>
                            <textarea class="form-control ckeditor" name="content">
                                <?= $get['content'];?>
                            </textarea>
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-primary" type="submit" name="status" value="update">
                                <i class="feather-save me-2"></i> Update Course
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?
include 'includes/footer.php';
?>