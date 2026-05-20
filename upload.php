<?php
header('Content-Type: application/json');

if (isset($_POST['submit']) && isset($_FILES['image'])) {

    $apiKey = 'pk_3f48d96dbfeb4f35edf75ee94242f509';   

    if (empty($apiKey)) {
        echo json_encode(['status' => 'error', 'message' => 'API Key Not Found']);
        exit;
    }

    $file = $_FILES['image'];
    $fileTmpPath = $file['tmp_name'];
    $fileName = basename($file['name']);

    $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedTypes)) {
        echo json_encode(['status' => 'error', 'message' => 'Only JPG, PNG, WEBP not allowed ']);
        exit;
    }

    // API Call
    $ch = curl_init('https://api.poof.bg/v1/remove');

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["x-api-key: " . $apiKey]);

    $postFields = [
        'image_file' => new CURLFile($fileTmpPath, $file['type'], $fileName),
        'format'     => 'png',
        'size'       => 'full',
        'crop'       => 'false'
    ];

    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

    curl_close($ch);

    if ($httpCode == 200 && strpos($contentType, 'image') !== false) {
        
        $resultFileName = 'result_' . time() . '.png';
        $resultPath = 'results/' . $resultFileName;

        if (file_put_contents($resultPath, $response)) {
            echo json_encode([
                'status' => 'success',
                'result_url' => 'results/' . $resultFileName,
                'filename'   => $resultFileName
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Image not saved ']);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'API Error: ' . substr($response, 0, 200)
        ]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>