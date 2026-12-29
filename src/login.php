<?php
    include_once 'header.php';
?>

<html>
    <head>
        <title> Login </title>
    </head>

    <body>
        <div class='centered-column pixel-text'>
            <form method='POST'>
                <fieldset>

                    <legend class='center'><strong>Login</strong></legend>

                    <label class='required' for='email'>Email:</label>
                    <input required type='text' id='email' name='user_email'></input>

                    <br/><br/>

                    <label class='required' for='password'>Password:</label>
                    <input required type='password' id='password' name='user_password'></input>

                    <br/><br/>

                    <input class='submit-button' type='submit' value='Login' name='Login'></input>

                </fieldset>

                <?php
                    if (isset($_REQUEST['Login'])) {
                        include_once 'scripts/form-validation.php';

                        if (validate_login()) {
                            include_once('scripts/login-handler.php');

                            if (login()) {
                                echo '<p> Successfully logged in! </p> <br>';
                                header('Location: /');
                            } else {
                                echo '<p class=\'centered-text error-message\'> No accounts found for given email/password combination. </p> <br>';
                            }
                        }
                    }
                ?>

                <br></br>
                <form>
                    <fieldset>

                        <legend class='center'><strong>Don't have an account?</strong></legend>

                        <button class='submit-button' onclick="location.href='/register'" type='button'>Register</button>

                    </fieldset>
                </form>
            </form>
        </div>
    </body>
</html>
