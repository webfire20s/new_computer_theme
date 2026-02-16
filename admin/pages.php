<?php
require_once 'includes/header.php';

// It's good to keep error reporting on during development, 
// but remember to turn it off in production!
error_reporting(E_ALL); 
ini_set('display_errors', 1);

if (isset($_POST['status']) && $_POST['status'] == 'add_page') {
    
    // 1. Get raw inputs (we will sanitize via Prepared Statements)
    $pageName = $_POST['page_name'] ?? '';
    $content  = $_POST['content'] ?? '';

    // 2. Check if the page exists using a Prepared Statement
    $stmt = $con->prepare("SELECT id FROM his_page WHERE page_name = ?");
    $stmt->bind_param("s", $pageName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $stmt->close(); // Close the check statement

        // 3. Insert new page using Prepared Statement
        $insertPage = $con->prepare("INSERT INTO `his_page` 
            (`page_header`, `timestamp`, `page_name`, `content`, `status`, `default_page`, `redirect`) 
            VALUES ('N/A', CURRENT_TIMESTAMP, ?, ?, '1', '0', '0')");
        
        $insertPage->bind_param("ss", $pageName, $content);
        
        if ($insertPage->execute()) {
            // 4. Get the ID of the page we just inserted (Safer than running another SELECT)
            $lastPageId = $con->insert_id;

            // 5. Insert into web_schema
            $schemaStmt = $con->prepare("INSERT INTO `web_schema` (`type`, `page_id`) VALUES ('content', ?)");
            $schemaStmt->bind_param("i", $lastPageId);
            $schemaStmt->execute();
            $schemaStmt->close();

            echo '<script>alert("Page Added Successfully"); location.href="pages.php"</script>';
        } else {
            echo '<script>alert("Database Error: Could not save page.");</script>';
        }
        $insertPage->close();
    } else {
        $stmt->close();
        echo '<script>alert("Page with the same name already exists");</script>';
    }
}
?>

<!-- Main content -->
<div class="main-content">
    <div class="content-area">
        <section class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title text-center w-100">Add Page</h5>
                        </div>
                        <div class="card-body">
                            <form action="" method="post" novalidate="novalidate" class="AddPage">
                                <input type="hidden" name="status" value="add_page">
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Page Name</label>
                                    <input name="page_name" type="text" class="form-control" placeholder="Enter Page Name" required="">
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Page Content</label>
                                    <textarea class="form-control ckeditor" name="content" placeholder="Enter Page Content"></textarea>
                                </div>
                                
                                <div class="text-start">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="feather-plus me-2"></i>Add Page
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
