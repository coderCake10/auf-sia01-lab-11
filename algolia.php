<?php
require_once __DIR__ . '/vendor/autoload.php';

use Algolia\AlgoliaSearch\SearchClient;

$client = SearchClient::create(
    'GS89XFNEP6', 
    '2006e0d96a85eb913a1f1f6488308b71'
);
$index = $client->initIndex('Index');

$pdo = new PDO('mysql:host=localhost;dbname=sia_lab_act_11', 'root', '');

$query = $pdo->query("SELECT id, title, overview, genre, release_date, vote_average, poster_url FROM moviedb");
$movies = $query->fetchAll(PDO::FETCH_ASSOC);

$records = array_map(function ($movie) {
    $movie['objectID'] = $movie['id']; 
    
    $movie['release_year'] = date('Y', strtotime($movie['release_date']));
    
    return $movie;
}, $movies);

try {
    $index->saveObjects($records);
    echo "Successfully synced " . count($records) . " movies to Algolia!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}