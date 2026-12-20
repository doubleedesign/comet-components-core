@if($attributes['data-lightbox'] === 'true')
	@php
		$directChildren = collect($children);
		$thumbnailGroup = $directChildren->first(fn ($child) => $child instanceof \Doubleedesign\Comet\Core\Group);
		// Closures allow access to the protected methods of the Group that we expect to be wrapping the thumbnails
		$groupAttrs = array_merge(
			(fn () => $this->get_html_attributes())->call($thumbnailGroup),
			['class' => join(' ', (fn () => $this->get_filtered_classes())->call($thumbnailGroup))],
		);
		$thumbnails = (fn () => $this->innerComponents)->call($thumbnailGroup);

		$otherChildren = $directChildren->filter(fn ($child) => $child !== $thumbnailGroup);
		// We expect the thumbnail group (which we want to render inside the Vue component slot) to be either
		// first or last, but we need to check and render other children in the correct place
		$groupIsFirst = $directChildren->first() === $thumbnailGroup;

		$attrsToPasstoVue = new \Illuminate\View\ComponentAttributeBag($groupAttrs);
	@endphp
	@opentag($tag) @class($classes) @attributes($attributes)>
		@if(!$groupIsFirst)
			@include('components._blade-partials.children', ['children' => $otherChildren])
		@endif
		<gallery-lightbox {{ $attrsToPasstoVue }} lightbox-config="{{ json_encode($lightboxConfig) }}">
			@include('components._blade-partials.children', ['children' => $thumbnails])
		</gallery-lightbox>
		@if($groupIsFirst)
			@include('components._blade-partials.children', ['children' => $otherChildren])
		@endif
	@closetag($tag)
@else
	@include('components._blade-partials.basic')
@endif
