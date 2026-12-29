<?php
    include_once 'header.php';
?>

<html>
    <head>
        <title> Compose Article </title>
    </head>

    <body>
        <div class='centered-column pixel-text'>
            <form method='POST'>
                <?php
                    include_once('scripts/login-handler.php');

                    if (!is_logged_in()) {
                        echo '<div class=\'centered-text\'';
                        echo '<p> Login to be able to post. </p>';
                        echo '<a class=\'dark-text\' href=\'/login\'> LOGIN </a>';
                        echo '</div>';
                    } else {
                        echo '<div class=\'centered-text\'>';
                        echo '<label class=\'required\' for=\'name\'>Title:</label>';
                        echo '<input required type=\'text\' id=\'titleInput\' name=\'article_title\'></input>';
                        echo '<h3> Content: </h1>';
                        echo '<textarea required name=\'article_text\' placeholder=\'Please ensure your article is at least 50 characters\'></textarea>';
                        echo '<p> Tags: </p>';
                        echo '<div class=\'multiselect-help\'';
                        echo '<p> for windows: hold down the control (ctrl) button to select multiple option</p>';
                        echo '<p> for mac: hold down the command button to select multiple options </p>';
                        echo '</div>';
                        echo '</div>';
                        echo '<select id=\'article_tags\' name=\'article_tags[]\' multiple style=\'width:100%;\'>';

                        include_once('scripts/database-handler.php');

                        $columns = 'tag_id, tag_name';
                        $table = 'tags';
                        $fetch_multiple_rows = true;

                        $tags = select($columns, $table, '', [], $fetch_multiple_rows);

                        foreach ($tags as $rows) {
                            echo '<option value=\'' . $rows['tag_id'] . '\'>' . $rows['tag_name'] . '</option>';
                        }

                        echo '</select>';

                        echo '<br><br>';
                        echo '<input class=\'submit-button\' type=\'submit\' value=\'Submit\' name=\'submit_article\'></input>';

                        if (isset($_REQUEST['submit_article'])) {
                            include_once('scripts/form-validation.php');

                            if (validate_article()) {
                                include_once('scripts/database-handler.php');

                                $column_names = 'article_author_id, article_title, article_text, article_publish_datetime';

                                $prepared_statement = ':article_author_id, :article_title, :article_text, :article_publish_datetime';

                                $values = [
                                    'article_author_id' => $_SESSION['user_id'],
                                    'article_title' => htmlspecialchars($_POST['article_title']),
                                    'article_text' => nl2br(htmlspecialchars($_POST['article_text'])),
                                    'article_publish_datetime' => date('Y-m-d H:i:s'),
                                ];

                                if (insert('articles', $column_names, $prepared_statement, $values)) {
                                    echo '<p class=\'centered-text\'> Successfully submitted article. </p>';
                                    if (isset($_POST['article_tags'])) {
                                        // will probably insert tags for the wrong article if the user has posted 2 identical articles
                                        $column_names = 'article_id';
                                        $table = 'articles';
                                        $where_clause = 'article_author_id = :article_author_id AND article_title = :article_title AND article_text = :article_text';
                                        $where_values = [
                                            'article_author_id' => $_SESSION['user_id'],
                                            'article_title' => htmlspecialchars($_POST['article_title']),
                                            'article_text' => nl2br(htmlspecialchars($_POST['article_text'])),
                                        ];
                                        $fetch_multiple_rows = false;
                                        $order_by_column = 'article_publish_datetime';
                                        $order_by_direction = 'DESC';

                                        $article_id = select($column_names, $table, $where_clause, $where_values, $fetch_multiple_rows, $order_by_column, $order_by_direction);

                                        $column_names = 'article_id, tag_id';
                                        $prepared_statement = ':article_id, :tag_id';

                                        foreach ($_POST['article_tags'] as $tag_id) {
                                            $values = [
                                                'article_id' => $article_id['article_id'],
                                                'tag_id' => $tag_id,
                                            ];

                                            insert('article_tags', $column_names, $prepared_statement, $values);
                                        }
                                    }
                                } else {
                                    echo '<p> Couldn\'t submit article. </p>';
                                }
                            }
                        }
                    }
                ?>
            </form>
        </div>
    </body>
</html>
