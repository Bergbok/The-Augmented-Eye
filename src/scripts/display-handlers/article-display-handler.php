<?php

include_once dirname(__DIR__) . '/database-handler.php';

/**
 * displays article
 * @param array $article_info array of article row selected from the database
 *
 * @return void
 */
function show_article_info(array $article_info): void
{
    $author_name = get_article_author_name($article_info['article_author_id'], 'full');

    echo '<title> ' . $article_info['article_title'] . ' </title>';
    echo '<div class=\'centered-column pixel-text\'>';
    echo '  <article>';
    echo '      <div class=\'article-header\'>';
    echo '          <h1 align=left>' . $article_info['article_title'] . '</h1>';
    echo '          <h2 align=left> By: <a href=\'/profile?profileID=' . $article_info['article_author_id'] . '\'>' . $author_name . '</a></h2>';
    echo '          <h3 align=left> Published @ ' . $article_info['article_publish_datetime'] . '</h3>';
    echo '          <h4 align=left> Views: ' . $article_info['article_view_count'] . '</h4>';
    echo '      </div>';
    echo '      <p class=\'article-text\'>' . $article_info['article_text'] . '</p>';
    echo '  </article>';

    show_article_tags($article_info['article_id']);

    echo '<hr>';
    echo '<br>';

    show_article_sharing_options();

    echo '<br>';

    show_article_comment_section($article_info['article_id']);

    echo '</div>';
}

/**
 * displays a message if no articles are found for provided article ID
 * @return void
 */
function show_article_not_found(): void
{
    echo '<h1 class=\'centered-text bright-text pixel-text\'> Article not found :( </h1>';
}

/**
 * displays tags of article
 * @param string $article_id
 *
 * @return void
 */
function show_article_tags(string $article_id): void
{
    $columns = 'tag_id';
    $table = 'article_tags';
    $where_clause = 'article_id = :article_id';
    $where_values = ['article_id' => $article_id];
    $fetch_multiple_rows = true;

    $tag_ids = select($columns, $table, $where_clause, $where_values, $fetch_multiple_rows);

    $tag_names = null;

    foreach ($tag_ids as $rows) {
        foreach ($rows as $column_name => $tag_id) {
            $columns = 'tag_name';
            $table = 'tags';
            $where_clause = 'tag_id = :tag_id';
            $where_values = ['tag_id' => $tag_id];
            $fetch_multiple_rows = true;

            $tag_id_names = select($columns, $table, $where_clause, $where_values, $fetch_multiple_rows);

            foreach ($tag_id_names as $rows) {
                $tag_names .= '<a href=\'/news?tag=' . $rows['tag_name'] . '\'>' . $rows['tag_name'] . '</a>, ';
            }
        }
    }

    if ($tag_names != null) {
        echo '<p class=\'left-aligned-text\'> Tags: ' . rtrim($tag_names, ', ') . '</p>';
    }
}

/**
 * displays buttons for sharing article links
 * @return void
 */
function show_article_sharing_options(): void
{
    $protocol = empty($_SERVER['HTTPS']) ? 'http://' : 'https://';
    $url = rawurlencode($protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);

    echo '<div class=\'share-buttons\'>';
    echo '  <a href=\'https://www.addtoany.com/add_to/copy_link?linkurl=' . $url . '&amp;linkname=\' target=\'_blank\'><img id=\'copy-link\' src=\'https://static.addtoany.com/buttons/link.svg\'></a>';
    echo '  <a href=\'https://www.addtoany.com/add_to/email?linkurl=' . $url . '&amp;linkname=\' target=\'_blank\'><img id=\'email\' src=\'https://static.addtoany.com/buttons/email.svg\'></a>';
    echo '  <a href=\'https://www.addtoany.com/add_to/sms?linkurl=' . $url . '&amp;linkname=\' target=\'_blank\'><img id=\'sms\' src=\'https://static.addtoany.com/buttons/sms.svg\'></a>';
    echo '  <a href=\'https://www.addtoany.com/add_to/whatsapp?linkurl=' . $url . '&amp;linkname=\' target=\'_blank\'><img id=\'whatsapp\' src=\'https://static.addtoany.com/buttons/whatsapp.svg\'></a>';
    echo '  <a href=\'https://www.addtoany.com/add_to/telegram?linkurl=' . $url . '&amp;linkname=\' target=\'_blank\'><img id=\'telegram\' src=\'https://static.addtoany.com/buttons/telegram.svg\'></a>';
    echo '  <a href=\'https://www.addtoany.com/add_to/reddit?linkurl=' . $url . '&amp;linkname=\' target=\'_blank\'><img id=\'reddit\' src=\'https://static.addtoany.com/buttons/reddit.svg\'></a>';
    echo '  <a href=\'https://www.addtoany.com/add_to/microsoft_teams?linkurl=' . $url . '&amp;linkname=\' target=\'_blank\'><img id=\'teams\' src=\'https://static.addtoany.com/buttons/microsoft_teams.svg\'></a>';
    echo '</div>';
}

/**
 * displays article comment section
 * @param int $article_id
 *
 * @return void
 */
function show_article_comment_section(int $article_id): void
{
    echo '<h2 class=\'centered-text\'> Comments: </h2>';

    if (isset($_SESSION['logged_in'])) {
        echo '<form method=\'POST\'>';
        echo '<fieldset>';
        echo '<legend class=\'center\'><strong> Comment as: ' . $_SESSION['user_name'] . '</strong></legend>';
        echo '<textarea required name=\'new_comment_text\'></textarea>';
        echo '<input type=\'submit\' class=\'submit-button\' value=\'POST\' name=\'post_comment\'></input>';
        echo '</fieldset>';
        echo '</form>';
    } else {
        echo '<p class=\'centered-text\'> Login to be able to comment. </p>';
        echo '<p class=\'centered-text\'><a class=\'dark-text\' href=\'/login\'> LOGIN </a></p>';
    }

    $columns = '*';
    $table = 'comments';
    $where_clause = 'article_id = :article_id';
    $where_values = ['article_id' => $_GET['viewArticle']];
    $fetch_multiple_rows = true;
    $order_by_column = 'comment_post_datetime';
    $order_by_direction = 'DESC';

    $post_comments = select($columns, $table, $where_clause, $where_values, $fetch_multiple_rows, $order_by_column, $order_by_direction);

    !empty($post_comments) ? $has_comments = true : $has_comments = false;

    if (!$has_comments) {
        echo '<p class=\'centered-text\'> This article has no comments, be the first to post one! </p>';
    } else {
        foreach ($post_comments as $comment) {
            $poster_info = get_comment_poster_info($comment['comment_poster_id']);
            echo '<fieldset>';
            echo '<img class=\'pfp-preview comment\' src=\'/scripts/get-profile-picture?user_id=' . $poster_info['user_id'] . '\'>';
            echo '<h3 align=left> &nbsp;By: <a href=\'/profile?profileID=' . $poster_info['user_id'] . '\'>' . $poster_info['user_name'] . ' ' . $poster_info["user_surname"] . '</a></h3>';
            $time_ago = time_ago(time() - strtotime($comment['comment_post_datetime']));
            if ($time_ago != '') {
                echo '<h4> Posted @ ' . $comment['comment_post_datetime'] . '<br> (' . $time_ago . ' ago)</h4>';
            } else {
                echo '<h4> Posted @ ' . $comment['comment_post_datetime'] . '<br> (posted very recently)</h4>';
            }
            echo '<br>';
            echo '<p>' . $comment['comment_text'] . '</p>';
            echo '<br>';
            echo '</fieldset>';
        }
    }
}

/**
 * displays human readble time
 * @param int $timestamp time in seconds
 *
 * @return string returns string in format of X day(s) X hour(s) X minute(s) X second(s)
 */
function time_ago(int $timestamp): string
{
    $periods = ['day' => 86400, 'hour' => 3600, 'minute' => 60, 'second' => 1];
    $timeago = '';

    foreach ($periods as $period_alias => $seconds) {
        $num_of_periods_elapsed = floor($timestamp / $seconds);
        $timestamp -= ($num_of_periods_elapsed * $seconds);

        if ($num_of_periods_elapsed > 1) {
            $timeago .= $num_of_periods_elapsed . ' ' . $period_alias . 's ';
        }
    }

    return trim($timeago);
}

/**
 * shows links for articles based on sorting order
 * @param string $order_by_column what column in the articles table to sort based off (valid values: article_id, article_author_id, article_title, article_text, article_publish_datetime, article_view_count)
 * @param string $order_by_direction what direction to sort (ASC or DESC)
 * @param int $row_limit max amount of rows to retrieve
 *
 * @return void
 */
function show_article_links(string $order_by_column, string $order_by_direction, int $row_limit): void
{
    // these end up in the query string itself, so only known values are allowed
    if (!in_array($order_by_column, ['article_title', 'article_publish_datetime', 'article_view_count', 'article_id', 'article_author_id', 'article_text'], true)) {
        $order_by_column = 'article_publish_datetime';
    }
    $order_by_direction = $order_by_direction === 'ASC' ? 'ASC' : 'DESC';
    $row_limit = max(1, min($row_limit, 500));

    $columns = '*';
    $table = 'articles';
    $fetch_multiple_rows = true;

    $articles = select($columns, $table, '', [], $fetch_multiple_rows, $order_by_column, $order_by_direction, $row_limit);

    foreach ($articles as $rows) {
        unset($article_id, $article_title, $article_author);

        foreach ($rows as $column => $value) {
            switch ($column) {
                case 'article_id':
                    $article_id = $value;
                    break;
                case 'article_title':
                    $article_title = $value;
                    break;
                case 'article_author_id':
                    $article_author_id = $value;
                    break;
            }
        }

        if (isset($article_id, $article_title, $article_author_id)) {
            echo '<a class=\'article-link\' href=\'/article?viewArticle=' . $article_id . '\'>' . $article_title . '</a>';
            echo '<br>';
            echo '<br>';
            echo '<hr>';
            echo '<br>';
        }
    }
}
