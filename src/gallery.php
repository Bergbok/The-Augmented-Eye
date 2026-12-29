<?php
    include_once 'header.php';
?>

<html>
    <body>
        <?php
            include_once 'scripts/display-handlers/gallery-display-handler.php';

            if (isset($_GET['viewGallery'])) {
                include_once 'scripts/database-handler.php';

                $columns = '*';
                $table = 'galleries';
                $where_clause = 'gallery_id = :id';
                $where_values = [
                    'id' => $_GET['viewGallery'],
                ];

                $gallery_info = select($columns, $table, $where_clause, $where_values);

                !empty($gallery_info) ? $gallery_exists = true : $gallery_exists = false;

                if ($gallery_exists) {
                    show_gallery_info($gallery_info);
                    include_once 'scripts/database-handler.php';
                    increment_gallery_view_count($gallery_info['gallery_id']);
                } else {
                    show_gallery_not_found();
                }
            } else {
                show_gallery_not_found();
            }
        ?>
    </body>
</html>
