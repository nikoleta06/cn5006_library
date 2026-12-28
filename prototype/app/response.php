<?php

/**
 * Στέλνει μια HTTP απόκριση σε μορφή JSON 
 * και τερματίζει την εκτέλεση του script.
 * 
 * @param int $status Ο κωδικός κατάστασης HTTP.
 * @param array $response Τα δεδομένα που θα επιστραφούν στο client.
 * @return void
 */
function send_json(int $status, array $response): void
{
    //1. Set the HTTP status code
    http_response_code($status);

    //2. Tell the browser that the answer is JSON(utf-8)
    header('Content-Type: application/json; charset=utf-8');
 
    //3. Do not store the answer in the browser cache
    header('Cache-Control: no-store');
    
    //4. The browser must not guess a different content type
    header('X-Content-Type-Options: nosniff');

    //5. Print the array as JSON and stop the script
    echo json_encode($response, JSON_UNESCAPED_UNICODE);

    exit;
}