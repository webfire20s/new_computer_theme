<?php
require_once 'includes/header.php';

// 1. Secure Deletion Logic
if (isset($_GET['action'], $_GET['page_id']) && $_GET['action'] == 'del') {
    
    // Sanitize the ID as an integer to prevent SQL Injection
    $page_id = intval($_GET['page_id']);

    // Use a Prepared Statement for the main page deletion
    $stmt = $con->prepare("DELETE FROM `his_page` WHERE id = ?");
    $stmt->bind_param("i", $page_id);
    
    if ($stmt->execute()) {
        // 2. Database Maintenance: Delete associated schema entry
        $schemaStmt = $con->prepare("DELETE FROM `web_schema` WHERE page_id = ? AND type = 'content'");
        $schemaStmt->bind_param("i", $page_id);
        $schemaStmt->execute();
        $schemaStmt->close();

        echo '<script>alert("Page Deleted Successfully."); location.href="list_page.php";</script>';
    } else {
        echo '<script>alert("Error: Could not delete page.");</script>';
    }
    $stmt->close();
}

// 3. Secure Retrieval Logic
// It's better to fetch pages in descending order so new pages appear at the top
$page_query = $con->query("SELECT * FROM his_page ORDER BY id DESC");
?>
       

    <!-- Main content -->
<section class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card stretch stretch-full">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title">Page List</h5>
                    <a href="pages.php" class="btn btn-sm btn-primary">
                        <i class="feather-plus me-2"></i>Add New Page
                    </a>
                </div>
                
                <div class="card-body custom-card-action p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Page Name</th>
                                    <th>Edit</th>
                                    <th class="text-end">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                // Use the $page_query from the previous step which is ordered by ID
                                while($p = $page_query->fetch_assoc()) {
                                    // 1. Sanitize variables for safe output
                                    $safeId = (int)$p['id'];
                                    $safeName = htmlspecialchars($p['page_name'], ENT_QUOTES, 'UTF-8');
                                    
                                    echo '<tr>
                                            <td><span class="text-muted">' . $i++ . '</span></td>
                                            <td><span class="text-dark fw-bold">' . ucwords($safeName) . '</span></td>
                                            <td>
                                                <a class="btn btn-sm btn-soft-info" href="edit_page.php?page_id=' . $safeId . '">
                                                    <i class="feather-edit-3"></i>
                                                </a>
                                            </td>
                                            <td class="text-end">
                                                <a class="btn btn-sm btn-soft-danger" 
                                                href="?page_id=' . $safeId . '&action=del" 
                                                onclick="return confirm(\'Are you sure you want to delete this page? This cannot be undone.\')">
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
</section>
<?
include 'includes/footer.php';
?>