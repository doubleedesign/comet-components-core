<?php
use Doubleedesign\Comet\Core\{ContentImageBasic, Gallery};

require_once __DIR__ . '/../../../../../../tests/browser/utils.php';
$attributeKeys = comet_get_attribute_keys_from_json_doc('Gallery');

// Filter the request query vars to only those matching the JSON doc
$attributes = array_filter($_REQUEST, fn($key) => in_array($key, $attributeKeys), ARRAY_FILTER_USE_KEY);

$innerComponents = [];
for ($i = 1; $i <= 8; $i++) {
    $innerComponents[] = new ContentImageBasic(
        [
            'src'     => "https://cometcomponents.io/tests/assets/thumbnails/example-image-{$i}.jpg",
            'href'     => "https://cometcomponents.io/tests/assets/example-image-{$i}.jpg",
            'alt'     => "Image {$i}",
            'caption' => "Caption for image {$i}"
        ],
    );
}

$component = new Gallery($attributes, $innerComponents);
$component->render();
