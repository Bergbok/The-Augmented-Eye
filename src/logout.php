<?php
    header('refresh:3;url=/');
    include_once 'header.php';
    include_once 'scripts/login-handler.php';
    logout();
?>

<html>
    <head>
        <title> Logged Out! </title>
    </head>

    <body>
        <script>alert('Logged out! Redirecting to homepage in 3 seconds.')</script>
        <h1 class='centered-text pixel-text bright-text'> You've been logged out, cya</h1>

        <div class='bottom-left'>
            <img src='/images/wave.gif' alt='Bye :)'></img>
        </div>
    </body>

</html>
