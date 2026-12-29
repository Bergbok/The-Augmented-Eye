<?php
    include_once 'header.php';
?>

<html>
    <head>
        <title> Registration </title>
    </head>

    <body>
        <div class='centered-column pixel-text'>
             <form method='POST' enctype='multipart/form-data'>
                <fieldset>

                    <legend class='center'><strong>Registration</strong></legend>

                    <p> This is a public demo: please use made-up details. Data gets wiped whenever the server goes to sleep. </p>

                    <label class='required' for='name'>Name:</label>
                    <input required type='text' id='name' name='new_user_name'></input>

                    <br/><br/>

                    <label class='required' for='surname'>Surname:</label>
                    <input required type='text' id='surname' name='new_user_surname'></input>

                    <br/><br/>

                    <label class='required' for='gender'>Gender:</label>
                    <select id='gender' name='new_user_gender'>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>

                    <br/><br/>

                    <label class='required' for='birthday'>Birthday:</label>
                    <input required type='date' id='birthday' name='new_user_birthday'></input>

                    <br/><br/>

                    <label class='required' for='email'>Email:</label>
                    <input required type='text' id='email' name='new_user_email'></input>

                    <br/><br/>

                    <label for='contact'>Contact Number:</label>
                    <input type='number' id='contact' name='new_user_contact_num'></input>

                    <br/><br/>

                    <label for='newsletter' class='checkbox-label'>Receive newsletters via e-mail? </label>
                    <input type='checkbox' class='checkbox' name='new_user_subscribed_to_newsletter' value='Yes'></input>

                    <br/><br/>

                    <label for='profile_picture'>Profile Picture:</label>
                    <input type='file' id='profile_picture' name='new_profile_picture'></input>

                    <br/><br/>

                    <input class='submit-button' type='submit' value='Register' name='Register'></input>

                </fieldset>

                <?php
                    if (isset($_REQUEST['Register'])) {
                        include_once 'scripts/form-validation.php';

                        if (validate_registration()) {
                            include_once 'scripts/password-generator.php';
                            include_once 'scripts/database-handler.php';

                            $columns = '*';
                            $table = 'users';
                            $where_clause = 'user_email = :user_email';
                            $where_values = [
                                'user_email' => htmlspecialchars($_POST['new_user_email']),
                            ];

                            $user_info = select($columns, $table, $where_clause, $where_values);

                            !empty($user_info) ? $user_exists = true : $user_exists = false;

                            if ($user_exists) {
                                echo '<p class=\'error-message\'> Existing account found for provided email, could not create account </p>';
                            } else {
                                $column_names = 'user_password, user_name, user_surname, user_gender, user_birthday, user_email, user_contact_num, user_subscribed_to_newsletter, user_registration_datetime';

                                $prepared_statement = ':new_user_password, :new_user_name, :new_user_surname, :new_user_gender, :new_user_birthday, :new_user_email, :new_user_contact_num, :new_user_subscribed_to_newsletter, :newuser_RegistrationDate';

                                $values = [
                                    'new_user_password' => generate_password(mt_rand(15, 30)),
                                    'new_user_name' => htmlspecialchars($_POST['new_user_name']),
                                    'new_user_surname' => htmlspecialchars($_POST['new_user_surname']),
                                    'new_user_gender' => htmlspecialchars($_POST['new_user_gender']),
                                    'new_user_birthday' => $_POST['new_user_birthday'],
                                    'new_user_email' => htmlspecialchars($_POST['new_user_email']),
                                    'new_user_contact_num' => htmlspecialchars($_POST['new_user_contact_num']),
                                    'new_user_subscribed_to_newsletter' => isset($_POST['new_user_subscribed_to_newsletter']) ? 1 : 0,
                                    'newuser_RegistrationDate' => date('Y-m-d H:i:s'),
                                ];

                                if (insert('users', $column_names, $prepared_statement, $values)) {
                                    include_once 'scripts/email-handler.php';

                                    if (send_password()) {
                                        echo '<div class=\'centered-text\'>';
                                        echo '  <p> Successfully created account, check your email for your password. </p>';
                                        echo '  <a class=\'dark-text\' href=\'/login\'> LOGIN </a>';
                                        echo '</div>';
                                    } else {
                                        echo '<div class=\'centered-text\'>';
                                        echo '  <p> Successfully created account, couldn\'t send you your password via email though :( </p>';
                                        echo '  <p> Here it is instead: <code>' . $values['new_user_password'] . '</code> </p>';
                                        echo '  <a class=\'dark-text\' href=\'/login\'> LOGIN </a>';
                                        echo '</div>';
                                    }

                                    if (isset($_FILES['new_profile_picture']) && $_FILES['new_profile_picture']['error'] == 0) {
                                        include_once 'scripts/ftp-handler.php';

                                        upload_profile_picture_from_registration(htmlspecialchars($_POST['new_user_email']));
                                    }
                                } else {
                                    echo '<p class=\'error-message\'> Couldn\'t create account </p>';
                                }
                            }
                        }
                    }
                ?>
            </form>
        </div>
    </body>
</html>
