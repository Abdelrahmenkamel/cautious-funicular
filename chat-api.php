<?php

$apiKey = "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";

$data = json_decode(file_get_contents("php://input"), true);
$userMessage = $data["message"];

$url = "https://api.openai.com/v1/chat/completions";

$postData = [
    "model" => "gpt-4o-mini",
    "messages" => [
        ["role" => "system", "content" => "أنت مساعد ذكي لمكتبة جامعية. ساعد الطلاب في الكتب والبحث العلمي."],
        ["role" => "user", "content" => $userMessage]
    ],
    "temperature" => 0.7
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

$response = curl_exec($ch);
curl_close($ch);

echo $response;