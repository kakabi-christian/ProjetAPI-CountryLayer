<?php
// public/api.php
require_once __DIR__ . '/../includes/functions.php';
$config = require __DIR__ . '/../config.php';

// Récupération des paramètres
$action = $_GET['action'] ?? 'all';
$query  = $_GET['query'] ?? '';
$apiKey = $config['COUNTRYLAYER_API_KEY'];
$base   = rtrim($config['API_BASE'], '/');

// Vérifie que la clé API est définie
if (empty($apiKey)) {
    jsonResponse(['error' => 'server_missing_api_key'], 500);
}

// Détermine l'endpoint à appeler
switch ($action) {
    case 'all':
        $endpoint = "/all";
        break;
    case 'name':
        if (!$query) jsonResponse(['error' => 'missing_query_parameter'], 400);
        $endpoint = "/name/" . rawurlencode($query);
        break;
    case 'capital':
        if (!$query) jsonResponse(['error' => 'missing_query_parameter'], 400);
        $endpoint = "/capital/" . rawurlencode($query);
        break;
    case 'region':
        if (!$query) jsonResponse(['error' => 'missing_query_parameter'], 400);
        $endpoint = "/region/" . rawurlencode($query);
        break;
    case 'language':
    case 'currency':
        // On fera un filtre après récupération de "all"
        $endpoint = "/all";
        break;
    default:
        jsonResponse(['error' => 'invalid_action'], 400);
}

// URL complète avec clé API
$url = $base . $endpoint . '?access_key=' . urlencode($apiKey);

// Fonction pour appeler l'API (cURL d'abord, puis file_get_contents)
function fetchApi($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, "CountryExplorer/1.0");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Accept: application/json"]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $result = curl_exec($ch);
        if ($result !== false) {
            curl_close($ch);
            return $result;
        }
        $curlError = curl_error($ch);
        curl_close($ch);
    }

    if (ini_get('allow_url_fopen')) {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: CountryExplorer/1.0\r\nAccept: application/json\r\n"
            ]
        ]);
        $result = @file_get_contents($url, false, $context);
        if ($result !== false) return $result;
    }

    $message = $curlError ?? 'Unable to fetch API data';
    return json_encode(['error' => 'api_request_failed', 'message' => $message]);
}

// Appel API
$result = fetchApi($url);
$data = json_decode($result, true);

if ($data === null) {
    jsonResponse(['error' => 'invalid_api_response', 'raw' => $result], 502);
}

// Filtrage pour language ou currency
if (in_array($action, ['language', 'currency'])) {
    $filtered = [];
    foreach ($data as $country) {
        if ($action === 'language') {
            if (!empty($country['languages'])) {
                foreach ($country['languages'] as $lang) {
                    if (stripos($lang['name'], $query) !== false) {
                        $filtered[] = $country;
                        break;
                    }
                }
            }
        } elseif ($action === 'currency') {
            if (!empty($country['currencies'])) {
                foreach ($country['currencies'] as $cur) {
                    if (stripos($cur['name'], $query) !== false) {
                        $filtered[] = $country;
                        break;
                    }
                }
            }
        }
    }
    $data = $filtered;
}

// Normaliser la réponse en tableau même si un seul pays
if (!is_array($data)) $data = [$data];

// Nettoyage des champs manquants
foreach ($data as &$country) {
    $country['languages'] = $country['languages'] ?? [];
    $country['currencies'] = $country['currencies'] ?? [];
    $country['flag'] = $country['flag'] ?? '';
    $country['alpha3Code'] = $country['alpha3Code'] ?? '';
}

jsonResponse($data, 200);
