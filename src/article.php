<?php
    include_once 'header.php';
?>

<html>
    <body>
        <?php
            include_once 'scripts/display-handlers/article-display-handler.php';

            if (isset($_GET['viewArticle'])) {
                include_once 'scripts/database-handler.php';

                $columns = '*';
                $table = 'articles';
                $where_clause = 'article_id = :article_id';
                $where_values = [
                    'article_id' => $_GET['viewArticle'],
                ];

                $article_info = select($columns, $table, $where_clause, $where_values);

                !empty($article_info) ? $article_exists = true : $article_exists = false;

                if ($article_exists) {
                    show_article_info($article_info);
                    include_once 'scripts/database-handler.php';
                    increment_article_view_count($article_info['article_id']);
                } else {
                    show_article_not_found();
                }
            } else {
                show_article_not_found();
            }

            if (isset($_REQUEST['post_comment']) && isset($_SESSION['user_id'])) {
                include_once 'scripts/form-validation.php';
                if (validate_comment()) {
                    include_once 'scripts/database-handler.php';

                    $column_names = 'article_id, comment_poster_id, comment_text, comment_post_datetime';

                    $prepared_statement = ':article_id, :comment_poster_id, :comment_text, :comment_post_datetime';

                    $values = [
                        'article_id' => $_GET['viewArticle'],
                        'comment_poster_id' => $_SESSION['user_id'],
                        'comment_text' => nl2br(htmlspecialchars($_POST['new_comment_text'])),
                        'comment_post_datetime' => date('Y-m-d H:i:s'),
                    ];

                    if (insert('comments', $column_names, $prepared_statement, $values)) {
                        header('Location: ' . $_SERVER['REQUEST_URI']);
                    }
                }
            }
        ?>
    </body>
</html>
