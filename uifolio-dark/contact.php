<?php

// configure
$from = 'TRIJE Contact Form <info@trije.sk>';
$sendTo = 'TRIJE <info@trije.sk>'; // Add Your Email
$subject = 'Nová správa z kontaktného formulára';
$fields = array('name' => 'Meno', 'subject' => 'Predmet', 'email' => 'Email', 'message' => 'Správa'); // array variable name => Text to appear in the email
$okMessage = 'Správa bola úspešne odoslaná. Ďakujeme, čoskoro sa vám ozveme!';
$errorMessage = 'Pri odosielaní formulára sa vyskytla chyba. Skúste to prosím neskôr';

// let's do the sending

try
{
    $emailText = "Máte novú správu z kontaktného formulára\n=============================\n";

    foreach ($_POST as $key => $value) {

        if (isset($fields[$key])) {
            $emailText .= "$fields[$key]: $value\n";
        }
    }

    $headers = array('Content-Type: text/plain; charset="UTF-8";',
        'From: ' . $from,
        'Reply-To: ' . $_POST['email'],
        'Return-Path: ' . $from,
    );
    
    mail($sendTo, $subject, $emailText, implode("\n", $headers));

    $responseArray = array('type' => 'success', 'message' => $okMessage);
}
catch (\Exception $e)
{
    $responseArray = array('type' => 'danger', 'message' => $errorMessage);
}

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $encoded = json_encode($responseArray);

    header('Content-Type: application/json');

    echo $encoded;
}
else {
    echo $responseArray['message'];
}
