<html>
    <body>
        <div class='pixel-text bright-text'>
            <?php
                if (isset($_SESSION['user_name']) && $_SESSION['user_name'] != null) {
                    echo '<img class=\'pfp-preview top-left\' src=\'/scripts/get-profile-picture?user_id=' . $_SESSION['user_id'] . '\'></img>';
                    echo '<li class=\'dropdown bright-text top-left\'>';
                    echo '  <p>Welcome back, ' . $_SESSION['user_name'] . '</p>';
                    echo '  <ul class=\'dropdown-items\'>';
                    echo '      <li><a class=\'bright-text\' href=\'/profile?profileID=' . $_SESSION['user_id'] . '\'>View Profile</a></li>';
                    echo '      <li><a class=\'bright-text\' href=\'/logout\'>Logout</a></li>';
                    echo '  </ul>';
                    echo '</li>';
                } else {
                    echo '<img class=\'pfp-preview top-left\' src=\'/images/pfp-placeholder.png\'>';
                    echo '<a class=\'top-left bright-text\' href=\'/login\'><u>Login / Register</u></a>';
                }
                echo '</img>';
            ?>
        </div>
    </body>
</html>
