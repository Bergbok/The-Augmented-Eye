<?php

include_once dirname(__DIR__) . '/database-handler.php';
include_once dirname(__DIR__) . '/ftp-handler.php';

/**
 * displays gallery information
 * @param array $gallery_info array of gallery row from database
 *
 * @return void
 */
function show_gallery_info(array $gallery_info): void
{
    $author_name = get_gallery_author_name($gallery_info['gallery_author_id'], 'full');

    echo '<title> ' . $gallery_info['gallery_title'] . ' </title>';
    echo '<div class=\'centered-column pixel-text\'>';
    echo '  <article>';
    echo '      <div class=\'article-header\'>';
    echo '          <h1 align=left>' . $gallery_info['gallery_title'] . '</h1>';
    echo '          <h2 align=left> By: <a href=\'/profile?profileID=' . $gallery_info['gallery_author_id'] . '\'>' . $author_name . '</a></h2>';
    echo '          <h3 align=left> Published @ ' . $gallery_info['gallery_publish_datetime'] . '</h3>';
    echo '          <h4 align=left> Views: ' . $gallery_info['gallery_view_count'] . '</h4>';
    echo '      </div>';
    echo '  </article>';

    show_gallery_images($gallery_info);
}

/**
 * displays a message if no gallery are found for provided article ID
 * @return void
 */
function show_gallery_not_found(): void
{
    echo '<h1 class=\'centered-text bright-text pixel-text\'> Gallery not found :( </h1>';
}

/**
 * displays gallery images
 * @param array $gallery_info
 *
 * @return void
 */
function show_gallery_images(array $gallery_info): void
{
    $gallery_id = $gallery_info['gallery_id'];

    $image_list = get_gallery_image_list('/Galleries/' . $gallery_id);

    echo '<div class=\'center\'>';

    foreach ($image_list as $image_name) {
        echo '<img style=\'width:100%;\' src=\'/scripts/get-gallery-picture?gallery_id=' . $gallery_id . '&image_name=' . rawurlencode($image_name) . '\'></img>';
        echo '<br>';
    }

    echo '</div>';
}

/**
 * shows links for galleries based on sorting order
 * @param string $order_by_column what column in the articles table to sort based off (valid values: gallery_id, gallery_author_id, gallery_title, gallery_publish_datetime, gallery_view_count)
 * @param string $order_by_direction what direction to sort (ASC or DESC)
 * @param int $row_limit max amount of rows to retrieve
 *
 * @return void
 */
function show_gallery_links(string $order_by_column, string $order_by_direction, int $row_limit): void
{
    // these end up in the query string itself, so only known values are allowed
    if (!in_array($order_by_column, ['gallery_title', 'gallery_publish_datetime', 'gallery_view_count', 'gallery_id', 'gallery_author_id'], true)) {
        $order_by_column = 'gallery_publish_datetime';
    }
    $order_by_direction = $order_by_direction === 'ASC' ? 'ASC' : 'DESC';
    $row_limit = max(1, min($row_limit, 500));

    $columns = '*';
    $table = 'galleries';
    $fetch_multiple_rows = true;

    $galleries = select($columns, $table, '', [], $fetch_multiple_rows, $order_by_column, $order_by_direction, $row_limit);

    foreach ($galleries as $rows) {
        unset($article_id, $article_title, $article_author);

        foreach ($rows as $column => $value) {
            switch ($column) {
                case 'gallery_id':
                    $gallery_id = $value;
                    break;
                case 'gallery_title':
                    $gallery_title = $value;
                    break;
                case 'gallery_author_id':
                    $gallery_author_id = $value;
                    break;
            }
        }

        if (isset($gallery_id, $gallery_title, $gallery_author_id)) {
            echo '<a class=\'article-link\' href=\'/gallery?viewGallery=' . $gallery_id . '\'>' . $gallery_title . '</a>';

            echo '<br>';
            echo '<br>';
            echo '<hr>';
            echo '<br>';
        }
    }
}
