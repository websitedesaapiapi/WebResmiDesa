<?php
// functions.php
require_once __DIR__ . '/config.php';

function make_slug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

function upload_image($field_name, $upload_dir = 'uploads') {
    if (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    if (!in_array($_FILES[$field_name]['type'], $allowed)) {
        return null;
    }

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0775, true);
    }

    $ext = pathinfo($_FILES[$field_name]['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . uniqid() . '.' . $ext;
    $dest = rtrim($upload_dir, '/') . '/' . $filename;

    if (move_uploaded_file($_FILES[$field_name]['tmp_name'], $dest)) {
        return $filename;
    }

    return null;
}

function is_logged_in() {
    return isset($_SESSION['admin_id']);
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>
