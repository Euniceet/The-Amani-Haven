<?php

declare(strict_types=1);

require 'includes/database.php';


$sql = "INSERT INTO features (feature_name, category, tier)
SELECT :feature_name, :category, :tier
WHERE NOT EXISTS (
    SELECT 1 FROM features
    WHERE feature_name = :existing_name
)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'feature_name' => 'Pool',
    'category' => 'Water',
    'tier' => 'Economy',
    'existing_name' => 'Pool'
]);

$stmt->execute([
    'feature_name' => 'Scuba diving',
    'category' => 'Water',
    'tier' => 'Basic',
    'existing_name' => 'Scuba diving'
]);

$stmt->execute([
    'feature_name' => 'Small cinema',
    'category' => 'Media',
    'tier' => 'Premium',
    'existing_name' => 'Small cinema'
]);

$stmt->execute([
    'feature_name' => 'Poolside relaxation',
    'category' => 'Experiences',
    'tier' => 'Economy',
    'existing_name' => 'Poolside relaxation'
]);

$stmt->execute([
    'feature_name' => 'Tropical gardens',
    'category' => 'Experiences',
    'tier' => 'Basic',
    'existing_name' => 'Tropical gardens'
]);

$stmt->execute([
    'feature_name' => 'Spa and wellness',
    'category' => 'Experiences',
    'tier' => 'Premium',
    'existing_name' => 'Spa and wellness'
]);

$stmt->execute([
    'feature_name' => 'Private beach dinner',
    'category' => 'Experiences',
    'tier' => 'Superior',
    'existing_name' => 'Private beach dinner'
]);
