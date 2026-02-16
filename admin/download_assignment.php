<?php
// Prevent any accidental output before headers
ob_start();

if (isset($_GET['file'])) {
    // 1. Security: Use basename() to strip any directory paths (like ../)
    // This ensures the user can only request a file, not a path.
    $file = basename($_GET['file']); 
    
    // 2. Define the absolute base path
    $baseDir = realpath(__DIR__ . '/../uploads/assignment/');
    $filepath = $baseDir . DIRECTORY_SEPARATOR . $file;

    // 3. Security: Check if file exists AND is actually within the assignment folder
    if (!empty($file) && file_exists($filepath) && is_file($filepath)) {
        
        // 4. Security: Detect the correct MIME type dynamically
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filepath);
        finfo_close($finfo);

        // 5. Clean the output buffer to prevent file corruption
        if (ob_get_level()) ob_end_clean();

        // 6. Set headers for secure force download
        header("Content-Description: File Transfer");
        header("Content-Type: " . $mimeType);
        // Use quotes around filename to handle spaces safely
        header("Content-Disposition: attachment; filename=\"" . $file . "\"");
        header("Expires: 0");
        header("Cache-Control: must-revalidate");
        header("Pragma: public");
        header("Content-Length: " . filesize($filepath));

        // 7. Stream the file
        readfile($filepath);
        exit;
    } else {
        // Use a generic error to avoid revealing path info to attackers
        http_response_code(404);
        echo "Error: The requested file does not exist or access is denied.";
    }
} else {
    http_response_code(400);
    echo "Invalid request.";
}
?>
