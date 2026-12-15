<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'database.php';

if (!isset($_GET['id'])) {
    header("Location: projects.php");
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM blogs WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: projects.php");
    exit;
}

$isVideo = !empty($row['blog_video']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Project - Admin Panel</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/img/logo/logo-black.webp" />
    <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <!-- Sidebar Start -->
        <aside class="left-sidebar top-0">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="index.php" class="text-nowrap logo-img">
                        <img src="../../assets/img/logo/logo-black.webp" alt="" style="width:150px;"/>
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-6"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <?php include('nav.php'); ?>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <?php include('header.php'); ?>
            <!--  Header End -->
            <div class="body-wrapper-inner">
                <div class="container-fluid" style="max-width:1600px!important;padding-top:120px;">
                    <!--  Row 1 -->
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-center">
                                <h3><?= $isVideo ? 'Edit Project Video' : 'Edit Project' ?></h3>
                                <a href="projects.php" class="btn btn-primary m-1"><i class="ti ti-left-arrow"></i> Go Back</a>
                            </div>
                        <div class="col-md-8 col-12">
                            <?php if (!empty($_SESSION['error'])) { ?>
                                <div class="alert alert-danger text-danger mt-2">
                                    <?= htmlspecialchars($_SESSION['error']); ?>
                                </div>
                                <?php unset($_SESSION['error']); ?>
                            <?php } ?>
                            
                            <div class="card mt-2">
                                <div class="card-body">
                                    <?php if ($isVideo) { ?>
                                        <form method="POST" action="update-blog.php" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="project_type" value="video">

                                            <div class="mb-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" class="form-control" name="blog_title"
                                                    value="<?= htmlspecialchars($row['blog_title'] ?? '') ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Update Video (Leave blank to keep current video)</label>
                                                <br>
                                                <video id="currentVideoPreview" src="uploads/projects/<?= htmlspecialchars($row['blog_video']) ?>" controls preload="metadata" style="width:260px; max-width:100%; margin-bottom:6px;"></video>
                                                <p id="videoPreviewStatus" class="small text-muted mb-2">Current video</p>
                                                <input type="file" class="form-control" id="videoFileInput" name="blog_video" accept="video/*">
                                            </div>

                                            <button type="submit" class="btn btn-primary">Update Video</button>
                                        </form>
                                    <?php } else { ?>
                                        <form method="POST" action="update-blog.php" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="project_type" value="project">
    
                                            <div class="mb-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" class="form-control" name="blog_title"
                                                    value="<?= htmlspecialchars($row['blog_title'] ?? '') ?>">
                                            </div>
    
                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea name="blog_description" id="editor_description" rows="3"><?= htmlspecialchars($row['blog_description'] ?? '') ?></textarea>
                                            </div>
                                            
                                             <div class="mb-3">
                                                <label class="form-label">Blog Meta Title</label>
                                                <textarea class="form-control" name="blog_meta_title" rows="3"><?= htmlspecialchars($row['blog_meta_title'] ?? '') ?></textarea>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Blog Meta Description</label>
                                                <textarea class="form-control" name="blog_meta_description" rows="3"><?= htmlspecialchars($row['blog_meta_description'] ?? '') ?></textarea>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Slug for URL</label>
                                                <textarea class="form-control" name="slug" rows="3"><?= htmlspecialchars($row['slug'] ?? '') ?></textarea>
                                            </div>
    
                                            <div class="mb-3">
                                                <label class="form-label">Other Details</label>
                                                <textarea name="blog_details" id="editor_details" rows="8"><?= htmlspecialchars($row['blog_details'] ?? '') ?></textarea>
                                            </div>
    
                                            <div class="mb-3">
                                                <label class="form-label">Start Date</label>
                                                <input type="date" class="form-control" name="blog_date" value="<?= htmlspecialchars($row['blog_date'] ?? '') ?>">
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">End Date</label>
                                                <input type="date" class="form-control" name="end_date" value="<?= htmlspecialchars($row['end_date'] ?? '') ?>">
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Location</label>
                                                <input type="text" class="form-control" name="blog_location"
                                                    value="<?= htmlspecialchars($row['blog_location'] ?? '') ?>">
                                            </div>
    
                                            <div class="mb-3">
                                                <label class="form-label">Update Image (Leave blank to keep current image)</label>
                                                <br>
                                                <?php if ($row['blog_image']) { ?>
                                                    <img src="uploads/projects/<?= htmlspecialchars($row['blog_image']) ?>" style="width:150px; margin-bottom:10px;">
                                                <?php } ?>
                                                <input type="file" class="form-control" name="blog_image" accept="image/*">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Update Video (Leave blank to keep current video)</label>
                                                <input type="hidden" name="remove_project_video" id="removeProjectVideoInput" value="0">
                                                <div id="projectVideoPreviewWrap" class="<?= empty($row['project_video']) ? 'd-none' : '' ?> mb-2">
                                                    <video id="projectVideoPreview" src="<?= !empty($row['project_video']) ? 'uploads/projects/' . htmlspecialchars($row['project_video']) : '' ?>" controls preload="metadata" style="width:260px; max-width:100%; display:block; margin-bottom:8px;"></video>
                                                    <button type="button" id="btnDeleteProjectVideo" class="btn btn-danger btn-sm">Delete Video</button>
                                                </div>
                                                <div id="projectVideoDeletedNotice" class="d-none mb-2">
                                                    <span class="text-danger small me-2">Video will be removed when you click Update Project.</span>
                                                    <button type="button" id="btnUndoProjectVideo" class="btn btn-outline-secondary btn-sm">Undo</button>
                                                </div>
                                                <p id="projectVideoStatus" class="small text-success d-none mb-2"></p>
                                                <input type="file" class="form-control" id="projectVideoFileInput" name="project_video" accept="video/*">
                                            </div>
    
                                            <button type="submit" class="btn btn-primary">Update Project</button>
                                        </form>
                                    <?php } ?>
    
                                </div>
    
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/js/sidebarmenu.js"></script>
    <script src="./assets/js/app.min.js"></script>
    <script src="./assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="./assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="./assets/js/dashboard.js"></script>
    <?php if ($isVideo) { ?>
    <script>
        const videoFileInput = document.getElementById('videoFileInput');
        const currentVideoPreview = document.getElementById('currentVideoPreview');
        const videoPreviewStatus = document.getElementById('videoPreviewStatus');
        let previewObjectUrl = null;

        if (videoFileInput && currentVideoPreview) {
            videoFileInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                }

                previewObjectUrl = URL.createObjectURL(file);
                currentVideoPreview.src = previewObjectUrl;
                currentVideoPreview.load();

                if (videoPreviewStatus) {
                    videoPreviewStatus.textContent = 'New video selected (click Update Video to save)';
                    videoPreviewStatus.classList.remove('text-muted');
                    videoPreviewStatus.classList.add('text-success');
                }
            });
        }
    </script>
    <?php } else { ?>
    <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(
            document.querySelector('#editor_description')
        ).catch(error => console.error(error));

        ClassicEditor.create(
            document.querySelector('#editor_details')
        ).catch(error => console.error(error));

        const removeProjectVideoInput = document.getElementById('removeProjectVideoInput');
        const projectVideoPreviewWrap = document.getElementById('projectVideoPreviewWrap');
        const projectVideoPreview = document.getElementById('projectVideoPreview');
        const projectVideoDeletedNotice = document.getElementById('projectVideoDeletedNotice');
        const projectVideoStatus = document.getElementById('projectVideoStatus');
        const btnDeleteProjectVideo = document.getElementById('btnDeleteProjectVideo');
        const btnUndoProjectVideo = document.getElementById('btnUndoProjectVideo');
        const projectVideoFileInput = document.getElementById('projectVideoFileInput');
        const originalProjectVideoSrc = projectVideoPreview ? projectVideoPreview.getAttribute('src') : '';
        let projPreviewUrl = null;

        if (btnDeleteProjectVideo) {
            btnDeleteProjectVideo.addEventListener('click', function () {
                if (removeProjectVideoInput) removeProjectVideoInput.value = '1';
                if (projectVideoPreviewWrap) projectVideoPreviewWrap.classList.add('d-none');
                if (projectVideoDeletedNotice) projectVideoDeletedNotice.classList.remove('d-none');
                if (projectVideoFileInput) projectVideoFileInput.value = '';
                if (projectVideoStatus) projectVideoStatus.classList.add('d-none');
            });
        }

        if (btnUndoProjectVideo) {
            btnUndoProjectVideo.addEventListener('click', function () {
                if (removeProjectVideoInput) removeProjectVideoInput.value = '0';
                if (projectVideoDeletedNotice) projectVideoDeletedNotice.classList.add('d-none');
                if (originalProjectVideoSrc && projectVideoPreviewWrap && projectVideoPreview) {
                    projectVideoPreview.src = originalProjectVideoSrc;
                    projectVideoPreview.load();
                    projectVideoPreviewWrap.classList.remove('d-none');
                }
            });
        }

        if (projectVideoFileInput && projectVideoPreview && projectVideoPreviewWrap) {
            projectVideoFileInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (projPreviewUrl) {
                    URL.revokeObjectURL(projPreviewUrl);
                }

                projPreviewUrl = URL.createObjectURL(file);
                projectVideoPreview.src = projPreviewUrl;
                projectVideoPreview.load();

                if (removeProjectVideoInput) removeProjectVideoInput.value = '0';
                if (projectVideoDeletedNotice) projectVideoDeletedNotice.classList.add('d-none');
                projectVideoPreviewWrap.classList.remove('d-none');
                if (projectVideoStatus) {
                    projectVideoStatus.textContent = 'New video selected (click Update Project to save)';
                    projectVideoStatus.classList.remove('d-none');
                }
            });
        }
    </script>
    <?php } ?>

    <!-- solar icons -->
    <script>
        document.querySelectorAll('.card-body form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (form.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = 'true';
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const hasFile = Array.from(form.querySelectorAll('input[type="file"]')).some(input => input.files && input.files.length > 0);
                    submitBtn.disabled = true;
                    submitBtn.textContent = hasFile ? 'Uploading...' : 'Updating...';
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>
