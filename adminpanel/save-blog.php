<?php
session_start();
include 'database.php';
include '../helpers.php';

$projectType = $_POST['project_type'] ?? 'project';

if ($projectType === 'video') {
    $title = trim($_POST['blog_title'] ?? '');

    if ($title === '' || empty($_FILES['blog_video']['name'])) {
        $_SESSION['error'] = "Title and video file are required.";
        header("Location: add-project.php?type=video");
        exit;
    }

    if ($_FILES['blog_video']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = "Video upload failed. Please try again.";
        header("Location: add-project.php?type=video");
        exit;
    }

    $ext = strtolower(pathinfo($_FILES['blog_video']['name'], PATHINFO_EXTENSION));
    $allowedVideoExts = ['mp4', 'webm', 'mov', 'm4v', 'ogg'];

    if (!in_array($ext, $allowedVideoExts, true)) {
        $_SESSION['error'] = "Invalid video format. Allowed: mp4, webm, mov, m4v, ogg.";
        header("Location: add-project.php?type=video");
        exit;
    }

    $uploadDir = __DIR__ . '/uploads/projects/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $videoName = time() . '_' . basename($_FILES['blog_video']['name']);
    if (!move_uploaded_file($_FILES['blog_video']['tmp_name'], $uploadDir . $videoName)) {
        $_SESSION['error'] = "Failed to save uploaded video.";
        header("Location: add-project.php?type=video");
        exit;
    }

    $colCheck = mysqli_query($conn, "SHOW COLUMNS FROM `blogs` LIKE 'blog_video'");
    if ($colCheck && mysqli_num_rows($colCheck) === 0) {
        mysqli_query($conn, "ALTER TABLE `blogs` ADD COLUMN `blog_video` varchar(255) DEFAULT NULL AFTER `blog_image`");
    }

    $stmt = $conn->prepare("INSERT INTO blogs (blog_title, blog_video) VALUES (?, ?)");
    if (!$stmt) {
        $_SESSION['error'] = "Database error: " . $conn->error;
        header("Location: add-project.php?type=video");
        exit;
    }

    $stmt->bind_param("ss", $title, $videoName);
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Failed to save project video: " . $stmt->error;
        header("Location: add-project.php?type=video");
        exit;
    }

    $_SESSION['success'] = "Project video added successfully.";
    header("Location: projects.php");
    exit;
}

$title       = $_POST['blog_title'];
$description = $_POST['blog_description'];
$blog_meta_title = $_POST['blog_meta_title'];
$blog_meta_description = $_POST['blog_meta_description'];
$details     = $_POST['blog_details'];
$date        = $_POST['blog_date'];
$end_date        = $_POST['end_date'];
$location        = $_POST['blog_location'];
$slug = $_POST['slug'];

$imageName = null;
$projectVideoName = null;

if (!empty($_FILES['blog_image']['name'])) {
    $imageName = time() . '_' . basename($_FILES['blog_image']['name']);
    move_uploaded_file(
        $_FILES['blog_image']['tmp_name'],
        __DIR__ . '/uploads/projects/' . $imageName
    );
}

if (!empty($_FILES['project_video']['name'])) {
    if ($_FILES['project_video']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = "Project video upload failed. Please try again.";
        header("Location: add-project.php");
        exit;
    }

    $ext = strtolower(pathinfo($_FILES['project_video']['name'], PATHINFO_EXTENSION));
    $allowedVideoExts = ['mp4', 'webm', 'mov', 'm4v', 'ogg'];

    if (!in_array($ext, $allowedVideoExts, true)) {
        $_SESSION['error'] = "Invalid video format. Allowed: mp4, webm, mov, m4v, ogg.";
        header("Location: add-project.php");
        exit;
    }

    $uploadDir = __DIR__ . '/uploads/projects/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $projectVideoName = time() . '_' . basename($_FILES['project_video']['name']);
    if (!move_uploaded_file($_FILES['project_video']['tmp_name'], $uploadDir . $projectVideoName)) {
        $_SESSION['error'] = "Failed to save uploaded project video.";
        header("Location: add-project.php");
        exit;
    }
}

$projVideoColCheck = mysqli_query($conn, "SHOW COLUMNS FROM `blogs` LIKE 'project_video'");
if ($projVideoColCheck && mysqli_num_rows($projVideoColCheck) === 0) {
    mysqli_query($conn, "ALTER TABLE `blogs` ADD COLUMN `project_video` varchar(255) DEFAULT NULL AFTER `blog_video`");
}

$stmt = $conn->prepare("
    INSERT INTO blogs
    (slug, blog_title, blog_description, blog_meta_title, blog_meta_description, blog_details, blog_date, end_date, blog_location, blog_image, project_video)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    $_SESSION['error'] = "Database error: " . $conn->error;
    header("Location: add-project.php");
    exit;
}

$stmt->bind_param(
    "sssssssssss",  
    $slug,
    $title,
    $description,
    $blog_meta_title,
    $blog_meta_description,
    $details,
    $date,
    $end_date,
    $location,
    $imageName,
    $projectVideoName
    );

$stmt->execute();

$_SESSION['success'] = "Project added successfully.";

header("Location: projects.php");
exit;
