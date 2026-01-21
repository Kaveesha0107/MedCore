<?php
include 'config.php';

if (isset($_GET['cv_name'])) {
    $cv_name = urldecode($_GET['cv_name']);
    
    // Fetch the file path and name from the database
    $sql = "SELECT cv, cv_name FROM staffrequest WHERE cv_name = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('s', $cv_name);
    $stmt->execute();
    $stmt->bind_result($cvFilePath, $cvName);
    $stmt->fetch();
    
    if ($cvFilePath) {
        // Determine the content type based on the file extension
        $fileExtension = pathinfo($cvName, PATHINFO_EXTENSION);
        switch (strtolower($fileExtension)) {
            case 'pdf':
                $contentType = 'application/pdf';
                break;
            case 'doc':
                $contentType = 'application/msword';
                break;
            case 'docx':
                $contentType = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                break;
            default:
                $contentType = 'application/octet-stream';
        }

        // Set headers for file download
        header('Content-Type: ' . $contentType);
        header('Content-Disposition: attachment; filename="' . basename($cvName) . '"');
        header('Content-Length: ' . filesize($cvFilePath));

        // Output the file content
        readfile($cvFilePath);
        exit();
    } else {
        echo "CV not found.";
    }

    $stmt->close();
    $con->close();
} else {
    echo "Invalid request.";
}
?>
