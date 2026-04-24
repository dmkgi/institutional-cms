<?php
// Reusable Functions

function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function check_admin_session() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ../login.php');
        exit;
    }
}

function upload_image($file) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!isset($file['tmp_name']) || $file['error'] !== 0) {
        return ['success' => false, 'message' => 'No file uploaded'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File size exceeds 5MB limit'];
    }
    
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_ext, $allowed)) {
        return ['success' => false, 'message' => 'Invalid file format'];
    }
    
    $upload_dir = __DIR__ . '/../uploads/news/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $filename = uniqid() . '_' . time() . '.' . $file_ext;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'path' => 'uploads/news/' . $filename];
    }
    
    return ['success' => false, 'message' => 'Failed to upload file'];
}

function delete_image($image_path) {
    if (!empty($image_path) && file_exists($image_path)) {
        unlink($image_path);
    }
}

function get_file_size_formatted($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 2) . ' ' . $units[$pow];
}

function format_date($date) {
    return date('F j, Y', strtotime($date));
}

function format_datetime($datetime) {
    return date('F j, Y \a\t g:i A', strtotime($datetime));
}
?>