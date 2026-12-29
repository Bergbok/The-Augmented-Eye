<?php

include_once 'ftp-handler.php';

session_start();

header('X-Content-Type-Options: nosniff');

$image = get_profile_picture((int) ($_GET['user_id'] ?? -1));

header('Content-Type: ' . (getimagesizefromstring($image)['mime'] ?? 'application/octet-stream'));
echo $image;
