<?php
    include_once 'header.php';
?>

<html>
    <body>
        <?php
            include_once 'scripts/display-handlers/profile-display-handler.php';
            if (isset($_GET['profileID'])) {
                include_once 'scripts/database-handler.php';

                $columns = '*';
                $table = 'users';
                $where_clause = 'user_id = :user_id';
                $where_values = ['user_id' => $_GET['profileID']];

                $user_info = select($columns, $table, $where_clause, $where_values);

                !empty($user_info) ? $user_exists = true : $user_exists = false;

                if ($user_exists) {
                    show_profile_info($user_info);
                } else {
                    show_profile_not_found();
                }
            } else {
                show_profile_not_found();
            }
        ?>
    </body>

</html>
