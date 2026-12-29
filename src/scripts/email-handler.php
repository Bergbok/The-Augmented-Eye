<?php

// sender address, mail() also needs a working sendmail for anything to actually be delivered
$from = getenv('MAIL_FROM') ?: 'no-reply@example.com';

include_once 'scripts/database-handler.php';

/**
 * send users password to them upon registration
 * @return bool returns true on success or false on failure
 */
function send_password(): bool
{
    $columns = '*';
    $table = 'users';
    $where_clause = 'user_email = :email';
    $where_values = [
        'email' => htmlspecialchars($_POST['new_user_email']),
    ];

    $user_info = select($columns, $table, $where_clause, $where_values);

    !empty($user_info) ? $user_exists = true : $user_exists = false;

    if (!$user_exists) {
        return false;
    } else {
        global $from;

        $headers = 'from:' . $from;

        $to = $_POST['new_user_email'];

        $subject = 'The Augemented Eye Password';

        $message = 'Your password is: ' . $user_info['user_password'];

        $message =  str_replace('\n.', '\n..', $message);

        $sent = mail($to, $subject, $message, $headers);

        if (!$sent) {
            return false;
        } else {
            return true;
        }
    }
}

/**
 * sends newsletter to newsletter subscribers
 * @return bool returns true on success or false on failure
 */
function send_newsletter(): bool
{
    $subscribers = get_newsletter_subscriber_emails();

    !empty($subscribers) ? $newsletter_has_subscribers = true : $newsletter_has_subscribers = false;

    if (!$newsletter_has_subscribers) {
        echo '<p class=\'error-message\'> Newsletter has no subscribers </p><br>';
        return false;
    } else {
        $sent_count = 0;
        $failed_count = 0;

        foreach ($subscribers as $recipient_email) {
            if ($recipient_email != null) {
                global $from;

                $headers = 'from:' . $from;

                $to = $recipient_email;

                $subject = $_POST['newsletter_subject'];

                $message =  str_replace('\n.', '\n..', $_POST['newsletter_body']);

                mail($to, $subject, $message, $headers) ? $sent_count++ : $failed_count++;
            }
        }

        if ($failed_count > 0) {
            echo '<p class=\'error-message\'> Couldn\'t send ' . $failed_count . ' email(s), is email set up on this server? </p>';
        }
        if ($sent_count > 0) {
            echo '<p> Newsletter sent to ' . $sent_count . ' subscriber(s) </p>';
        }

        return true;
    }
}

/**
 * gets newsletter subscriber emails
 * @return array array of emails
 */
function get_newsletter_subscriber_emails(): array
{
    $recipient_emails = [];

    $columns = 'user_email';
    $table = 'users';
    $where_clause = 'user_subscribed_to_newsletter = 1';
    $fetch_multiple_rows = true;

    $subscribers = select($columns, $table, $where_clause, [], $fetch_multiple_rows);

    foreach ($subscribers as $rows) {
        foreach ($rows as $email) {
            array_push($recipient_emails, $email);
        }
    }

    return $recipient_emails;
}
