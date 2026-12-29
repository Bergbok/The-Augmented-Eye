<?php
    include_once 'header.php';
?>

<html>
    <head>
        <title> Home </title>
    </head>

    <body>
        <div class='centered-column pixel-text centered-text'>
            <h1> Welcome to The Augmented Eye </h1>
            <div class='article-text centered-text'>
                <p > School project from 2023. </p>
                <p > <a href='https://github.com/Bergbok/The-Augmented-Eye'> GitHub </a> </p>
            </div>
            <fieldset id='newest-article-preview'>
                <h2> Newest articles </h2>
                <hr>
                <br>
                <div id='article-list'>
                    <?php
                        include_once 'scripts/display-handlers/article-display-handler.php';
                        show_article_links('article_publish_datetime', 'DESC', 3);
                        echo '<h2><a class=\'dark-text\' href=\'/news\'> View More Here </a></h2>';
                        echo '<br>';
                    ?>
                </div>
            </fieldset>
            <br><br>
            <a href='https://hypnospace.fandom.com/wiki/Beefbrain'>
                <img width=30% src='/images/beefbrainshieldbadge.webp' alt='This brain is protected by BEEFBRAIN SHIELD PRO'></img>
            </a>
        </div>
    </body>
</html>
