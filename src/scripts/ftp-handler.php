<?php

/**
 * establishes a connection to the FTP server
 * @return bool | FTP\Connection returns false if connection could not be established, FTP\Connection otherwise
 */
function connect_to_ftp_server(): bool|FTP\Connection
{
    $ftp_hostname = getenv('FTP_HOST') ?: '127.0.0.1';
    $ftp_username = getenv('FTP_USER');
    $ftp_password = getenv('FTP_PASS');

    $ftp_connection = ftp_connect($ftp_hostname);
    if (!$ftp_connection) {
        echo '<p class=\'centered-text error-message\'> Could not connect to FTP server </p>';
        return false;
    }

    if (!ftp_login($ftp_connection, $ftp_username, $ftp_password)) {
        echo '<p class=\'centered-text error-message\'> Could not login to FTP </p>';
        return false;
    }

    ftp_pasv($ftp_connection, true);

    return $ftp_connection;
}

/**
 * closes a connection to the FTP server
 * @param FTP\Connection $ftp_connection FTP connection to close
 *
 * @return bool returns true on success or false on failure
 */
function close_ftp_connection(FTP\Connection $ftp_connection): bool
{
    return ftp_close($ftp_connection);
}

/**
 * uploads a profile picture to the FTP server & updates user_profile_picture_filename of user in database
 * @param string $where_clause which users user_profile_picture_filename field to update
 * @param array $where_values values for $where_clause
 *
 * @return bool returns true on success or false on failure
 */
function upload_profile_picture(string $where_clause, array $where_values): bool
{
    $is_valid_upload = true;

    $connection = null;
    $mime_type = get_image_mime_type($_FILES['new_profile_picture']['tmp_name']);

    if ($mime_type === null) {
        echo '<p class=\'centered-text error-message\'> Filetype not supported </p>';
        $is_valid_upload = false;
    }

    if ($is_valid_upload) {
        include_once 'database-handler.php';

        $columns = 'user_id';
        $table = 'users';

        $user_info = select($columns, $table, $where_clause, $where_values);

        !empty($user_info) ? $user_exists = true : $user_exists = false;

        if (!$user_exists) {
            echo '<p class=\'centered-text error-message\'> Couldn\'t set profile picture, user not found </p>';
            $is_valid_upload = false;
        }
    }

    if ($is_valid_upload) {
        $connection = connect_to_ftp_server();

        if (is_bool($connection)) {
            echo '<p class=\'centered-text error-message\'> Couldn\'t establish connection to FTP server. </p>';
            $is_valid_upload = false;
        } else {
            $remote_filetype = substr($mime_type, strpos($mime_type, '/') + 1);
            $remote_filename = 'Profile-Pictures/' . $user_info['user_id'] . '.' . $remote_filetype;
            $local_filename = $_FILES['new_profile_picture']['tmp_name'];

            $upload_status = ftp_put($connection, $remote_filename, $local_filename, FTP_BINARY);

            if (!$upload_status) {
                echo '<p class=\'centered-text error-message\'> Could not upload file to: ' . $remote_filename . ' from: ' . $local_filename . '</p>';
                $is_valid_upload = false;
            } else {
                echo '<p class=\'centered-text\'> Profile picture uploaded </p>';
                include_once 'database-handler.php';

                $set_clause = 'user_profile_picture_filename = :picture_name';

                $where_clause = 'user_id = :user_id';

                $values = [
                    'picture_name' => $user_info['user_id'] . '.' . $remote_filetype,
                    'user_id' => $user_info['user_id'],
                ];
                update('users', $set_clause, $where_clause, $values);
            }
        }
    }

    if ($connection instanceof FTP\Connection) {
        close_ftp_connection($connection);
    }

    return $is_valid_upload;
}

/**
 * updates a logged in users profile picture
 * @return bool returns true on success or false on failure
 */
function update_profile_picture(): bool
{
    $where_clause = 'user_id = :user_id';
    $where_values = [
        'user_id' => $_SESSION['user_id'],
    ];

    return upload_profile_picture($where_clause, $where_values);
}

/**
 * uploads a profile picture for a user upon registration
 * @param string $email email of users profile picture to update
 *
 * @return bool returns true on success or false on failure
 */
function upload_profile_picture_from_registration(string $email): bool
{
    $where_clause = 'user_email = :email';
    $where_values = [
        'email' => $email,
    ];

    return upload_profile_picture($where_clause, $where_values);
}

/**
 * gets binary data of user profile picture
 * returns pfp-placeholder.png if it can't find a profile picture for $user_id
 * @param int $user_id determines which users profile picture to get
 *
 * @return string binary data for image
 */
function get_profile_picture(int $user_id): string
{
    include_once 'database-handler.php';

    $columns = 'user_profile_picture_filename';
    $table = 'users';
    $where_clause = 'user_id = :user_id';
    $where_values = ['user_id' => $user_id];

    $user_info = select($columns, $table, $where_clause, $where_values);

    !empty($user_info) ? $user_exists = true : $user_exists = false;

    if ($user_exists && $user_info['user_profile_picture_filename'] != null) {
        $picture_filename = $user_info['user_profile_picture_filename'];
    } else {
        $picture_filename = 'pfp-placeholder.png';
    }

    $picture_path = 'Profile-Pictures/' . $picture_filename;

    $connection = connect_to_ftp_server();

    ob_start();
    $result = ftp_get($connection, "php://output", $picture_path, FTP_BINARY);
    $binary = ob_get_contents();
    ob_end_clean();

    return $binary;
}

/**
 * uploads images to a gallery
 * @param array $file_list files to upload
 * @param string $save_dir directory to save images to
 *
 * @return bool returns true on success or false on failure
 */
function upload_gallery(array $file_list, string $save_dir): bool
{
    for ($i = 0 ; $i < count($file_list['name']) ; $i++) {
        $is_valid_upload = true;

        if (get_image_mime_type($file_list['tmp_name'][$i]) === null) {
            echo '<p class=\'centered-text error-message\'> Filetype not supported, could not upload: ' . htmlspecialchars($file_list['name'][$i]) . ' </p>';
            $is_valid_upload = false;
        }

        if ($is_valid_upload) {
            $connection = connect_to_ftp_server();

            if (is_bool($connection)) {
                echo '<p class=\'centered-text error-message\'> Couldn\'t establish connection to FTP server. </p>';
                $is_valid_upload = false;
            } else {
                // fails harmlessly if the directory already exists
                @ftp_mkdir($connection, $save_dir);

                $safe_name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file_list['name'][$i]));
                $remote_filename = $save_dir . '/' . $safe_name;
                $local_filename = $file_list['tmp_name'][$i];

                $upload_status = ftp_put($connection, $remote_filename, $local_filename, FTP_BINARY);

                if (!$upload_status) {
                    echo '<p class=\'centered-text error-message\'> Could not upload file to: ' . $remote_filename . ' from: ' . $local_filename . '</p>';
                    $is_valid_upload = false;
                }
            }
        }
    }

    return $is_valid_upload;
}

/**
 * gets image from a gallery
 * @param string $gallery_id
 * @param string $image_name
 *
 * @return string
 */
function get_gallery_image(string $gallery_id, string $image_name): string
{
    $picture_path = '/Galleries/' . (int) $gallery_id . '/' . basename($image_name);

    $connection = connect_to_ftp_server();

    ob_start();
    $result = ftp_get($connection, "php://output", $picture_path, FTP_BINARY);
    $binary = ob_get_contents();
    ob_end_clean();

    return $binary;
}

/**
 * gets list of images in a gallery
 * @param string $dir directory to scan for images, /Galleries by default
 *
 * @return array returns an array of file names
 */
function get_gallery_image_list($dir = '/Galleries'): array
{
    $image_list = [];
    $connection = connect_to_ftp_server();

    foreach (ftp_nlist($connection, $dir) ?: [] as $file) {
        $image_list[] = basename($file);
    }

    natsort($image_list);

    return $image_list;
}

/**
 * checks the contents of an uploaded file, since the type the browser reports can't be trusted
 * @param string $path file to check
 *
 * @return string | null MIME type if the file is a JPEG, PNG, GIF or WebP image, null otherwise
 */
function get_image_mime_type(string $path): ?string
{
    $info = $path !== '' ? @getimagesize($path) : false;
    $mime_type = $info['mime'] ?? null;

    return in_array($mime_type, ['image/jpeg', 'image/png', 'image/gif', 'image/webp']) ? $mime_type : null;
}
