<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$server = "localhost";
$username = "root";
$password = "";
$database = "studymatejiit";

$conn = mysqli_connect($server, $username, $password, $database);

if (!$conn) {
    die("Database Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resourceType = $_POST['resourceType'];
    $chapter_id = $_POST['chapter_id'];

    if ($resourceType == 'pdf') {
        // $uploadDir = '../uploads/pdf/';
        
        // if (!is_dir($uploadDir)) {
        //     if (!mkdir($uploadDir, 0777, true)) {
        //         die("Failed to create upload directory: $uploadDir");
        //     }
        // }

        // if (isset($_FILES['pdfFile']) && $_FILES['pdfFile']['error'] === UPLOAD_ERR_OK) {
        //     $fileTmpPath = $_FILES['pdfFile']['tmp_name'];
        //     $fileName = basename($_FILES['pdfFile']['name']);
        //     $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        //     if ($fileExtension === 'pdf') {
        //         $newFileName = uniqid() . '-' . $fileName;
        //         $destination = $uploadDir . $newFileName;
                $filename=$_FILES['pdfFile']['name'];
                $tempfile=$_FILES['pdfFile']['temp_name'];
                $folder="labproject/uploads/pdf/".$filename;
                $sql2="INSERT INTO `resources` (`chapter_id`,`file_url`,`type`) VALUES('$chapter_id','$filename','pdf')";
                $result=mysqli_query($conn,$sql2);
                move_uploaded_file($tempfile,$folder);
                // if (move_uploaded_file($fileTmpPath, $destination)) {
                //     $sql = "INSERT INTO `resources` (chapter_id, file_url, type) VALUES (?, ?, 'pdf')";
                //     $stmt = mysqli_prepare($conn, $sql);
                //     mysqli_stmt_bind_param($stmt, "is", $chapter_id, $destination);

                //     if (mysqli_stmt_execute($stmt)) {
                //         echo "PDF uploaded and saved successfully.";
                //     } else {
                //         echo "Database error: " . mysqli_error($conn);
                //     }

                //     mysqli_stmt_close($stmt);
                // } else {
                //     echo "Failed to move file to $destination.";
                // }
        //     } else {
        //         echo "Invalid file type. Only PDFs are allowed.";
        //     }
        // } else {
        //     echo "File upload error: " . $_FILES['pdfFile']['error'];
        // }
    } elseif ($resourceType == 'video') {
        $resourceLink = $_POST['resourceLink'];
        $sql = "INSERT INTO `resources` (chapter_id, video_url, type) VALUES (?, ?, 'video')";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $chapter_id, $resourceLink);

        if (mysqli_stmt_execute($stmt)) {
            echo "Video added successfully.";
        } else {
            echo "Error adding video: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } elseif ($resourceType == 'tutorial') {
        $resourceLink = $_POST['resourceLink'];
        $sql = "INSERT INTO `resources` (chapter_id, tutorial_url, type) VALUES (?, ?, 'tutorial')";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $chapter_id, $resourceLink);

        if (mysqli_stmt_execute($stmt)) {
            echo "Tutorial added successfully.";
        } else {
            echo "Error adding tutorial: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Invalid resource type.";
    }
}

mysqli_close($conn);
?>

