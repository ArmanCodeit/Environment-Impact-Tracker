<?php
include 'db.php';

define("GEMINI_API_KEY", "AIzaSyA7nf11P940hPMxvZ4JMKpIDDFIjGEyql4"); // Replace with your actual Gemini API key

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userMessage = trim($_POST["message"]);

    if (!empty($userMessage)) {
        // Call Google Gemini API
        $botResponse = getAIResponse($userMessage);

        // Save chat to database
        $stmt = $conn->prepare("INSERT INTO messages (user_message, bot_response) VALUES (?, ?)");
        $stmt->bind_param("ss", $userMessage, $botResponse);
        $stmt->execute();
        $stmt->close();

        // Return bot response
        echo json_encode(["reply" => $botResponse]);
    }
}

function getAIResponse($userMessage) {
    $model_name = "gemini-1.5-pro-latest"; // Replace with the correct model name from Step 1
    $api_url = "https://generativelanguage.googleapis.com/v1alpha/models/$model_name:generateContent?key=" . GEMINI_API_KEY;

    $postData = json_encode([
        "contents" => [
            [
                "parts" => [
                    ["text" => "You are an AI assistant specializing in environmental awareness. Answer this: " . $userMessage]
                ]
            ]
        ]
    ]);

    $headers = [
        "Content-Type: application/json"
    ];

    // cURL request to Google Gemini API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $responseData = json_decode($result, true);

    // Debugging - Print response and errors
    if ($http_code !== 200) {
        return "API Error: " . ($responseData['error']['message'] ?? "Unknown error.");
    }

    return $responseData["candidates"][0]["content"]["parts"][0]["text"] ?? "Sorry, I couldn't process that.";
}
