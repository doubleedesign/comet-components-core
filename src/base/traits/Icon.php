<?php
namespace Doubleedesign\Comet\Core;

/**
 * Trait for assigning a single icon to a component that supports one.
 */
trait Icon {
    /**
     * @var ?string $iconPrefix
     * @description Icon prefix class name
     * @default-value fa-solid
     */
    protected ?string $iconPrefix;

    /**
     * @var ?string $icon
     * @description Icon class name
     */
    protected ?string $icon;

    protected function set_icon_from_attrs(array $attributes, ?string $default = null): void {
        if (!isset($attributes['icon']) && $default === null) {
            return;
        }

        $this->iconPrefix = $attributes['iconPrefix'] ?? Config::getInstance()->get('icon_prefix');
        $this->icon = $attributes['icon'] ?? $default ?? null;
    }
}
