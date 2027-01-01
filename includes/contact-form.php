<?php
// Handles the form on contact.php and emails it to the garage.
$contactTo = 'popularautoservices@gmail.com';

// Sender address. It must belong to this website's own domain.
// If messages do not arrive, create an address in cPanel > Email Accounts
// and put it here, for example 'website@yourdomain.com'.
$contactFrom = '';

$formStatus = '';

function field($key)
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

// Refills the form after an error; empty once the message is sent.
function old($key)
{
    global $formStatus;
    return $formStatus === 'sent' ? '' : htmlspecialchars(field($key), ENT_QUOTES, 'UTF-8');
}

if (isset($_GET['sent'])) {
    $formStatus = 'sent';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Line breaks are removed so nobody can add their own mail headers.
    $oneLine = function ($key) {
        return substr(preg_replace('/[\r\n\t\0]+/', ' ', field($key)), 0, 150);
    };
    $name = $oneLine('name');
    $email = $oneLine('email');
    $phone = $oneLine('phone');
    $subject = $oneLine('subject');
    $message = substr(field('message'), 0, 5000);

    if (field('website') !== '') {
        // Hidden box filled in: almost certainly a spam bot. Do not send.
        header('Location: contact.php?sent=1#contactForm');
        exit;
    }
    if ($name === '' || $phone === '' || $subject === '' || $message === '') {
        $formStatus = 'Please fill in every box.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formStatus = 'Please enter a valid email address.';
    } else {
        if ($contactFrom === '') {
            $host = preg_replace('/^www\./', '', strtolower($_SERVER['SERVER_NAME']));
            $contactFrom = 'website@' . preg_replace('/[^a-z0-9.-]/', '', $host);
        }
        $body = "New message from the website\r\n\r\n"
            . "Name: $name\r\nEmail: $email\r\nPhone: $phone\r\nSubject: $subject\r\n\r\n"
            . $message . "\r\n";
        $headers = "From: Popular Auto Services Website <$contactFrom>\r\n"
            . "Reply-To: $email\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8";
        $mailSubject = '=?UTF-8?B?' . base64_encode('Website: ' . $subject) . '?=';

        if (mail($contactTo, $mailSubject, $body, $headers, '-f' . $contactFrom)) {
            header('Location: contact.php?sent=1#contactForm');
            exit;
        }
        $formStatus = 'Sorry, your message could not be sent. Please call +44 7973489539 or email popularautoservices@gmail.com.';
    }
}
