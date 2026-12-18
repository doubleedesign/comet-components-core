<?php
use Doubleedesign\Comet\Core\Menu;
use Doubleedesign\Comet\Core\{Paragraph};

// Attribute keys from component JSON definition
$attributeKeys = ['classes', 'tagName', 'testId'];
// Filter the request query vars to only those matching the above
$attributes = array_filter($_REQUEST, fn($key) => in_array($key, $attributeKeys), ARRAY_FILTER_USE_KEY);

$component = new Menu($attributes, array(
	[
		'title'           => 'Home',
		'id'              => 'menu-item-1',
		'link_attributes' => ['href' => '/'],
	],
	[
		'title'           => 'About',
		'id'              => 'menu-item-2',
		'link_attributes' => ['href' => '/about'],
	],
	[
		'title'           => 'Services',
		'id'              => 'menu-item-3',
		'isCurrentParent' => 'true', // example of parent item styling
		'link_attributes' => ['href' => '/services'],
		'children'        => [
			[
				'title'           => 'Service example 1',
				'id'              => 'menu-item-4',
				'link_attributes' => ['href' => '/services/example-1', 'aria-current' => 'page'], // example of current page styling
			],
			[
				'title'           => 'Service example 2',
				'id'              => 'menu-item-5',
				'link_attributes' => ['href' => '/services/example-2'],
			],
		],
	],
	[
		'title'           => 'Contact',
		'id'              => 'menu-item-6',
		'link_attributes' => ['href' => '/contact'],
	],
	[
		'title' => 'Registration',
		'id' => 'menu-item-7',
		'link_attributes' => ['href' => '/registration', 'target' => '_blank'],
	]
));

$component->render();
