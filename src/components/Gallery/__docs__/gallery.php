<?php
use Doubleedesign\Comet\Core\Gallery;
use Doubleedesign\Comet\Core\{ContentImageBasic};
require_once __DIR__ . '/../../../../../../tests/browser/utils.php';
$attributeKeys = comet_get_attribute_keys_from_json_doc('Gallery');

echo print_r($attributeKeys, true);

// Filter the request query vars to only those matching the JSON doc
$attributes = array_filter($_REQUEST, fn($key) => in_array($key, $attributeKeys), ARRAY_FILTER_USE_KEY);

$innerComponents = [];

$component = new Gallery($attributes, $innerComponents);
$component->render();
