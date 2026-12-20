<?php
use Doubleedesign\Comet\Core\{PostNav};

require_once __DIR__ . '/../../../../../../tests/browser/utils.php';
$attributeKeys = comet_get_attribute_keys_from_json_doc('PostNav');

// Filter the request query vars to only those matching the JSON doc
$attributes = array_filter($_REQUEST, fn($key) => in_array($key, $attributeKeys), ARRAY_FILTER_USE_KEY);
$attributes['links'] = array(
	[
		'href' => 'https://example.com/previous-post',
		'content' => 'Previous Post Title',
	],
	[
		'href' => 'https://example.com/next-post',
		'content' => 'Next Post Title',
	],
);

$component = new PostNav($attributes);
$component->render();
