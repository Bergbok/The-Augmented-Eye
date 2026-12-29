<?php

include_once 'ftp-handler.php';

session_start();

header('X-Content-Type-Options: nosniff');

if (isset($_GET['gallery_id']) && isset($_GET['image_name'])) {
    $image = get_gallery_image($_GET['gallery_id'], $_GET['image_name']);
    header('Content-Type: ' . (getimagesizefromstring($image)['mime'] ?? 'application/octet-stream'));
    echo $image;
} else {
    echo 'Failed to get image, $_GET values not set';
}
