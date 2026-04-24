<?php
session_start();
include 'config/database.php';
include 'config/functions.php';

check_admin_session();

$edit_mode = false;
$news = null;

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM news WHERE id = $id");
    if ($result->num_rows === 1) {
        $news = $result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title'] ?? '');
    $date = $_POST['date'] ?? '';
    $department = sanitize_input($_POST['department'] ?? '');
    $content = $_POST['content'] ?? ''; // Allow HTML from editor
    
    if (empty($title) || empty($date) || empty($department) || empty($content)) {
        $error = "All fields are required";
    } else {
        $image_path = $news['image_path'] ?? '';
        
        if (!empty($_FILES['image']['tmp_name'])) {
            $upload_result = upload_image($_FILES['image']);
            if ($upload_result['success']) {
                if (!empty($news['image_path']) && file_exists($news['image_path'])) {
                    unlink($news['image_path']);
                }
                $image_path = $upload_result['path'];
            } else {
                $error = $upload_result['message'];
            }
        }
        
        if (!isset($error)) {
            if ($edit_mode) {
                $id = (int)$_GET['id'];
                $stmt = $conn->prepare("UPDATE news SET title = ?, date = ?, department = ?, content = ?, image_path = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $title, $date, $department, $content, $image_path, $id);
                $success_msg = "News updated successfully";
            } else {
                $stmt = $conn->prepare("INSERT INTO news (title, date, department, content, image_path) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $title, $date, $department, $content, $image_path);
                $success_msg = "News created successfully";
            }
            
            if ($stmt->execute()) {
                $success = $success_msg;
                $edit_mode = false;
                $news = null;
            } else {
                $error = "Database error: " . $stmt->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $edit_mode ? 'Edit News' : 'Add News'; ?> - Institutional CMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tiny.cloud/1/hkyt7okh2ken4pe7x7ztpa3gz7vovwzerz955nqadf9pi7gi/tinymce/6/tinymce.min.js"></script>
    <script>
    tinymce.init({
        selector: '#content',
        api_key: 'hkyt7okh2ken4pe7x7ztpa3gz7vovwzerz955nqadf9pi7gi',
        height: 400,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | removeformat | help',
        automatic_uploads: true,
        file_picker_types: 'image',
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr, formData;
            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            
            xhr.open('POST', 'upload_image.php');
            
            formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            
            xhr.onload = function() {
                var json;
                if (xhr.status === 403) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }
                if (xhr.status < 200 || xhr.status >= 300) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }
                json = JSON.parse(xhr.responseText);
                if (!json || typeof json.location != 'string') {
                    failure('Invalid JSON: ' + xhr.responseText);
                    return;
                }
                success(json.location);
            };
            
            xhr.onerror = function () {
                failure('Image upload failed');
            };
            
            xhr.send(formData);
        }
    });
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #333; color: white; padding: 20px; }
        .sidebar h2 { margin-bottom: 30px; font-size: 18px; }
        .sidebar a { display: block; padding: 12px; color: #ccc; text-decoration: none; margin-bottom: 10px; border-radius: 5px; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #667eea; color: white; }
        .sidebar .logout { margin-top: 30px; background: #d32f2f; padding: 12px; text-align: center; border-radius: 5px; cursor: pointer; }
        .main { flex: 1; padding: 40px; }
        h1 { color: #333; margin-bottom: 30px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 800px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; color: #333; margin-bottom: 8px; font-weight: 500; }
        input[type="text"], input[type="date"], textarea, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit; }
        textarea { resize: vertical; min-height: 150px; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102, 126, 234, 0.3); }
        .button-group { display: flex; gap: 10px; margin-top: 30px; }
        button { padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: transform 0.2s; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-secondary { background: #ddd; color: #333; }
        .btn-secondary:hover { background: #ccc; }
        .success { background: #efe; color: #3c3; padding: 12px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #3c3; }
        .error { background: #fee; color: #c33; padding: 12px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #c33; }
        .image-preview { margin-top: 10px; max-width: 300px; }
        .image-preview img { max-width: 100%; height: auto; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>CMS Admin</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_news.php">Manage News</a>
            <a href="news_form.php" class="active">Add News</a>
            <a href="manage_events.php">Manage Events</a>
            <a href="event_form.php">Add Event</a>
            <a href="index.php" target="_blank">View Site</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
        
        <div class="main">
            <h1><?php echo $edit_mode ? 'Edit News' : 'Add New News'; ?></h1>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">News Title</label>
                        <input type="text" id="title" name="title" value="<?php echo $news['title'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" value="<?php echo $news['date'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="department">Department</label>
                        <input type="text" id="department" name="department" value="<?php echo $news['department'] ?? ''; ?>" placeholder="e.g., Administration, Academic, Sports" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content</label>
                        <textarea id="content" name="content" required><?php echo $news['content'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">News Image</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <small style="color: #666;">Accepted formats: JPG, PNG, GIF, WebP (Max 5MB)</small>
                        <?php if (!empty($news['image_path']) && file_exists($news['image_path'])): ?>
                            <div class="image-preview">
                                <p>Current Image:</p>
                                <img src="<?php echo htmlspecialchars($news['image_path']); ?>" alt="Current">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn-primary"><?php echo $edit_mode ? 'Update News' : 'Create News'; ?></button>
                        <a href="manage_news.php" class="btn-secondary" style="padding: 12px 30px; text-decoration: none; display: flex; align-items: center;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        tinymce.init({
            selector: '#content',
            plugins: 'link image code',
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | link image code',
            height: 300
        });
    </script>
</body>
</html>