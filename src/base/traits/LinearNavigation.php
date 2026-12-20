<?php
namespace Doubleedesign\Comet\Core;

trait LinearNavigation {
    protected string $prevIconClass = 'fa-arrow-left';
    protected string $nextIconClass = 'fa-arrow-right';

    protected function set_linear_nav_icon_classes(array $attributes): void {
        $this->prevIconClass = $attributes['prevIconClass'] ?? $this->prevIconClass;
        $this->nextIconClass = $attributes['nextIconClass'] ?? $this->nextIconClass;
    }
}
