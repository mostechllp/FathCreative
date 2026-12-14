<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'database.php';
include '../helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST)) {
    $_SESSION['error'] = "Uploaded file exceeds server post size limit.";
    header("Location: projects.php");
    exit;
}

$id          = intval($_POST['id'] ?? 0);
$projectType = $_POST['project_type'] ?? 'project';

if ($projectType === 'video') {
    $title = trim($_POST['blog_title'] ?? '');

    if ($title === '') {
        $_SESSION['error'] = "Title is required.";
        header("Location: edit-project.php?id=" . $id);
        exit;
    }

    if (!empty($_FILES['blog_video']['name'])) {
        if ($_FILES['blog_video']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Video upload failed. Please try again.";
            header("Location: edit-project.php?id=" . $id);
            exit;
        }

        $ext = strtolower(pathinfo($_FILES['blog_video']['name'], PATHINFO_EXTENSION));
        $allowedVideoExts = ['mp4', 'webm', 'mov', 'm4v', 'ogg'];

        if (!in_array($ext, $allowedVideoExts, true)) {
            $_SESSION['error'] = "Invalid video format. Allowed: mp4, webm, mov, m4v, ogg.";
            header("Location: edit-project.php?id=" . $id);
            exit;
        }

        $uploadDir = __DIR__ . '/uploads/projects/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $oldVideoName = null;
        $oldStmt = $conn->prepare("SELECT blog_video FROM blogs WHERE id = ? LIMIT 1");
        if ($oldStmt) {
            $oldStmt->bind_param("i", $id);
            $oldStmt->execute();
            $oldRes = $oldStmt->get_result();
            if ($oldRow = $oldRes->fetch_assoc()) {
                $oldVideoName = $oldRow['blog_video'] ?? null;
            }
        }

        $videoName = time() . '_' . basename($_FILES['blog_video']['name']);
        if (!move_uploaded_file($_FILES['blog_video']['tmp_name'], $uploadDir . $videoName)) {
            $_SESSION['error'] = "Failed to save uploaded video.";
            header("Location: edit-project.php?id=" . $id);
            exit;
        }

        $stmt = $conn->prepare("UPDATE blogs SET blog_title = ?, blog_video = ? WHERE id = ?");
        if (!$stmt) {
            $_SESSION['error'] = "Database error: " . $conn->error;
            header("Location: edit-project.php?id=" . $id);
            exit;
        }
        $stmt->bind_param("ssi", $title, $videoName, $id);
    } else {
        $oldVideoName = null;
        $stmt = $conn->prepare("UPDATE blogs SET blog_title = ? WHERE id = ?");
        if (!$stmt) {
            $_SESSION['error'] = "Database error: " . $conn->error;
            header("Location: edit-project.php?id=" . $id);
            exit;
        }
        $stmt->bind_param("si", $title, $id);
    }

    if (!$stmt->execute()) {
        $_SESSION['error'] = "Failed to update project video: " . $stmt->error;
        header("Location: edit-project.php?id=" . $id);
        exit;
    }

    if (!empty($oldVideoName) && isset($videoName) && $oldVideoName !== $videoName) {
        $oldPath = __DIR__ . '/uploads/projects/' . basename($oldVideoName);
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    $_SESSION['success'] = "Project video updated successfully.";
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
$location    = $_POST['blog_location'];
$slug_url    = $_POST['slug'];

// Fetch current slug/title first
$current = $conn->query("SELECT blog_title, slug FROM blogs WHERE id = " . intval($id))->fetch_assoc();

if ($current['slug'] !== $slug_url || $current['slug'] == NULL) {
    $slug = $slug_url;
} else {
    $slug = $current['slug']; 
}

$projVideoColCheck = mysqli_query($conn, "SHOW COLUMNS FROM `blogs` LIKE 'project_video'");
if ($projVideoColCheck && mysqli_num_rows($projVideoColCheck) === 0) {
    mysqli_query($conn, "ALTER TABLE `blogs` ADD COLUMN `project_video` varchar(255) DEFAULT NULL AFTER `blog_video`");
}

$newProjectVideoName = null;
$oldProjectVideoName = null;
$removeProjectVideo = ($_POST['remove_project_video'] ?? '0') === '1';

if (!empty($_FILES['project_video']['name'])) {
    if ($_FILES['project_video']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = "Project video upload failed. Please try again.";
        header("Location: edit-project.php?id=" . $id);
        exit;
    }

    $ext = strtolower(pathinfo($_FILES['project_video']['name'], PATHINFO_EXTENSION));
    $allowedVideoExts = ['mp4', 'webm', 'mov', 'm4v', 'ogg'];

    if (!in_array($ext, $allowedVideoExts, true)) {
        $_SESSION['error'] = "Invalid video format. Allowed: mp4, webm, mov, m4v, ogg.";
        header("Location: edit-project.php?id=" . $id);
        exit;
    }

    $oldVidRes = $conn->query("SELECT project_video FROM blogs WHERE id = " . intval($id) . " LIMIT 1");
    if ($oldVidRes && ($oldVidRow = $oldVidRes->fetch_assoc())) {
        $oldProjectVideoName = $oldVidRow['project_video'] ?? null;
    }

    $uploadDir = __DIR__ . '/uploads/projects/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newProjectVideoName = time() . '_' . basename($_FILES['project_video']['name']);
    if (!move_uploaded_file($_FILES['project_video']['tmp_name'], $uploadDir . $newProjectVideoName)) {
        $_SESSION['error'] = "Failed to save uploaded project video.";
        header("Location: edit-project.php?id=" . $id);
        exit;
    }
} elseif ($removeProjectVideo) {
    $oldVidRes = $conn->query("SELECT project_video FROM blogs WHERE id = " . intval($id) . " LIMIT 1");
    if ($oldVidRes && ($oldVidRow = $oldVidRes->fetch_assoc())) {
        $oldProjectVideoName = $oldVidRow['project_video'] ?? null;
    }
}

$setFields = "slug=?, blog_title=?, blog_description=?, blog_meta_title=?, blog_meta_description=?, blog_details=?, blog_date=?, end_date=?, blog_location=?";
$types = "sssssssss";
$params = [$slug, $title, $description, $blog_meta_title, $blog_meta_description, $details, $date, $end_date, $location];

if (!empty($_FILES['blog_image']['name'])) {
    $imageName = time() . '_' . basename($_FILES['blog_image']['name']);
    move_uploaded_file(
        $_FILES['blog_image']['tmp_name'],
        __DIR__ . '/uploads/projects/' . $imageName
    );
    $setFields .= ", blog_image=?";
    $types .= "s";
    $params[] = $imageName;
}

if ($newProjectVideoName !== null) {
    $setFields .= ", project_video=?";
    $types .= "s";
    $params[] = $newProjectVideoName;
} elseif ($removeProjectVideo) {
    $setFields .= ", project_video=NULL";
}

$types .= "i";
$params[] = $id;

$stmt = $conn->prepare("UPDATE blogs SET $setFields WHERE id=?");
if (!$stmt) {
    $_SESSION['error'] = "Database error: " . $conn->error;
    header("Location: edit-project.php?id=" . $id);
    exit;
}

$stmt->bind_param($types, ...$params);
if (!$stmt->execute()) {
    $_SESSION['error'] = "Failed to update project: " . $stmt->error;
    header("Location: edit-project.php?id=" . $id);
    exit;
}

if (!empty($oldProjectVideoName) && (($newProjectVideoName !== null && $oldProjectVideoName !== $newProjectVideoName) || $removeProjectVideo)) {
    $oldPath = __DIR__ . '/uploads/projects/' . basename($oldProjectVideoName);
    if (is_file($oldPath)) {
        @unlink($oldPath);
    }
}

$_SESSION['success'] = "Project updated successfully.";

header("Location: projects.php");
exit;
