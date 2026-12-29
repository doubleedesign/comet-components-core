<?php
namespace Doubleedesign\Comet\Core;

/**
 * Banner component
 *
 * @package Doubleedesign\Comet\Core
 * @version 1.0.0
 * @description A "hero" banner with an image background and optional overlay, with a container for inner content. Supports parallax effect, minHeight and maxHeight.
 */
#[AllowedTags([Tag::SECTION])]
#[DefaultTag(Tag::SECTION)]
class Banner extends LayoutComponent {
	use ColorPair;
	use LayoutAlignment;

	/**
	 * @var int $contentMaxWidth
	 * @description The maximum width of the content area as a percentage of the container
	 */
	protected int $contentMaxWidth = 50;

	/**
	 * @var string $backgroundType
	 * @supported-values 'overlay', 'content'
	 */
	protected string $backgroundType = 'content';

	/**
	 * @var int $overlayOpacity
	 * @description The opacity of the overlay on top of the image (set to 0 to disable the overlay)
	 */
	protected int $backgroundOpacity = 0;

	/**
	 * @var array $imageProps
	 * @description The properties of the background image, as per the fields of the CoverImage component
	 */
	protected array $imageProps = [];

	/**
	 * @var array<Heading|Paragraph|ButtonGroup|ListComponent|Copy|PreprocessedHTML> $innerComponents
	 */
	protected array $innerComponents;

	public function __construct(array $attributes, array $innerComponents) {
		$this->backgroundType = $attributes['backgroundType'] ?? $this->backgroundType;
		$this->backgroundOpacity = $attributes['backgroundOpacity'] ?? $this->backgroundOpacity;
		$this->imageProps = $attributes['imageProps'] ?? $this->imageProps;
		$this->contentMaxWidth = $attributes['contentMaxWidth'] ?? $this->contentMaxWidth;
		$this->set_color_pair($attributes);
		$attributes['style'] = array(
			...$attributes['style'] ?? [],
			'background-image' => $this->imageProps['src'] ? "url({$this->imageProps['src']})" : ''
		);

		if ($this->backgroundType === 'overlay' && $attributes['backgroundColor'] && $attributes['backgroundColor'] !== 'transparent') {
			$attributes['style'][] = ['--overlay-opacity' => $this->backgroundOpacity / 100];
		}

		parent::__construct($attributes, $innerComponents, 'components.Banner.banner');

		$updatedInnerComponents = array(
			new CoverImage([
				...$this->imageProps,
				'context' => 'banner'
			]),
			new Group([
				'context'   => 'banner',
				'shortName' => 'content',
				'data-size' => $this->size->value,
				...($this->hAlign && !$this->hAlign->isDefault() ? ['data-halign' => $this->hAlign->value] : []),
				...($this->vAlign && !$this->vAlign->isDefault() ? ['data-valign' => $this->vAlign->value] : [])
			],
				[new Group([
					'shortName'  => 'inner',
					'style'      => ['max-width' => $this->contentMaxWidth . '%'],
					...($this->backgroundType === 'content' ? ['backgroundColor' => $attributes['backgroundColor'] ?? null] : []),
				], $innerComponents)]
			)
		);

		$this->innerComponents = $updatedInnerComponents;
	}

	protected function get_html_attributes(): array {
		$attributes = parent::get_html_attributes();
		// Don't pass layout attributes to the wrapper that will be applied to inner components
		$attributes = array_filter($attributes, function ($key) {
			return !in_array($key, ['data-size', 'data-halign', 'data-valign']);
		}, ARRAY_FILTER_USE_KEY);

		// However, pass colour stuff so it's available at the top level for easier theme-level customisation
		if ($this->colorTheme) {
			$attributes['data-color-theme'] = $this->colorTheme->value;
		}

		if( $this->backgroundColor) {
			$attributes['data-background'] = $this->backgroundColor->value;
		}

		return $attributes;
	}
}
