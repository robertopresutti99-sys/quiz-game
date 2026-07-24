<?php
header('Content-Type: application/json; charset=utf-8');

// Carica la configurazione delle variabili d'ambiente
require_once __DIR__ . '/config.php';

$url = "https://quizapi.io/api/v1/questions?apiKey=" . QUIZ_API_KEY . "&limit=30&tags=JavaScript";

$response = false;

// Tenta con cURL
if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    curl_setopt($ch, CURLOPT_USERAGENT, 'CodeSprint PHP Proxy');
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        $response = false;
    }
}

// Fallback su file_get_contents se cURL fallisce o non è installato
if ($response === false) {
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: CodeSprint PHP Proxy\r\n",
            "timeout" => 8
        ]
    ];
    $context = stream_context_create($opts);
    $response = @file_get_contents($url, false, $context);
}

if ($response === false) {
    http_response_code(502);
    echo json_encode(["error" => "Impossibile recuperare le domande dall'API esterna."]);
    exit;
}

$rawQuestions = json_decode($response, true);
if (!is_array($rawQuestions)) {
    http_response_code(502);
    echo json_encode(["error" => "Risposta API invalida."]);
    exit;
}

$mappedQuestions = [];

foreach ($rawQuestions as $item) {
    $answersList = [];
    $answerKeys = ['answer_a', 'answer_b', 'answer_c', 'answer_d', 'answer_e', 'answer_f'];
    
    // 1. Estraiamo solo le risposte compilate (non nulle)
    foreach ($answerKeys as $key) {
        if (isset($item['answers'][$key]) && $item['answers'][$key] !== null && $item['answers'][$key] !== '') {
            $answersList[] = $item['answers'][$key];
        }
    }

    // 2. Trova l'indice della risposta corretta
    $correctIndex = 0;
    foreach ($answerKeys as $key) {
        if (isset($item['correct_answers'][$key . '_correct']) && $item['correct_answers'][$key . '_correct'] === 'true') {
            $correctValue = $item['answers'][$key] ?? null;
            if ($correctValue !== null) {
                $foundIndex = array_search($correctValue, $answersList);
                if ($foundIndex !== false) {
                    $correctIndex = $foundIndex;
                }
            }
            break;
        }
    }

    // 3. Estrae i tag
    $tags = [];
    if (isset($item['tags']) && is_array($item['tags'])) {
        foreach ($item['tags'] as $t) {
            if (isset($t['name'])) {
                $tags[] = strtolower($t['name']);
            }
        }
    }
    if (empty($tags)) {
        $tags = ['javascript'];
    }

    $mappedQuestions[] = [
        'question' => $item['question'],
        'answers' => $answersList,
        'correct' => $correctIndex,
        'tags' => $tags
    ];
}

echo json_encode($mappedQuestions, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
