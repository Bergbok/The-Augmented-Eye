<?php
    session_start();
?>

<html>
    <head>
        <link rel='stylesheet' href='/styles.css'>
        <link rel='icon' href='/images/favicon.ico'>
    </head>

    <?php
        include_once 'profile-preview.php';
    ?>

    <body>
        <div class='header center pixel-text'>
            <img src='/images/logo.png' alt='The Augmented Eye Logo'></img>
            <ul class='header-tabs'>
                <li><a href='/'>Home</a></li>
                <li><a href='/news'>News</a></li>
                <li><a href='/galleries'>Galleries</a></li>
                <li><a href='/contact'>Contact</a></li>
                <li><a href='/about'>About</a></li>
            </ul>
            <?php
                include_once 'scripts/login-handler.php';

                if (is_admin()) {
                    echo '<ul class=\'header-tabs\'>';
                    echo '  <li><a href=\'/newsletter\'>Newsletter</a></li>';
                    echo '  <li><a href=\'/user-stats\'>User Stats</a></li>';
                    echo '  <li><a href=\'/article-stats\'>Article Stats</a></li>';
                    echo '</ul>';
                }
            ?>
        </div>
    </body>
</html>
