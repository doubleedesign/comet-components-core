<script lang="ts">

type LightboxConfig = {
	iconPrefix?: string;
	closeIconClass?: string;
	prevIconClass?: string;
	nextIconClass?: string;
};

type GalleryItem = {
	url: string;
	caption?: string;
	alt?: string;
};

export default {
	name: 'Gallery Lightbox',
	inheritAttrs: false,
	props: {
		lightboxConfig: String
	},
	computed: {
		filteredAttrs() {
			const { 'lightbox-config': excluded, ...rest } = this.$attrs;

			return rest;
		},
		showCaptions() {
			return this.items.some(item => item.caption);
		},
		animate() {
			return !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		},
	},
	data() {
		const config: LightboxConfig = JSON.parse(this.lightboxConfig || '{}');

		return {
			items: [] as Array<GalleryItem>,
			busy: false,
			currentIndex: null as number | null,
			prevIndex: null as number | null,
			nextIndex: null as number | null,
			iconPrefix: config?.iconPrefix ?? 'fa-solid',
			closeIconClass: config?.closeIconClass ?? 'fa-times',
			prevIconClass: config?.prevIconClass ?? 'fa-arrow-left',
			nextIconClass: config?.nextIconClass ?? 'fa-arrow-right',
		};
	},
	mounted() {
		const links = Array.from(this.$refs.thumbnails.querySelectorAll('a'));
		links.forEach((link: HTMLAnchorElement, index: number) => {
			link.setAttribute('data-index', index.toString());
			const image = link.querySelector('img');
			this.items.push({
				url: link.getAttribute('href') || '',
				caption: link.getAttribute('data-caption') || '',
				alt: image?.getAttribute('alt') || ''
			});
		});

		this.$refs.lightbox.parentElement.style.opacity = 1;
	},
	methods: {
		handleThumbClick(event: MouseEvent) {
			// Ignore a click if the lightbox is transitioning in or out
			if (this.busy) return;

			event.preventDefault();
			event.stopPropagation();
			const link = (event.target as HTMLElement).closest('a');
			if (!link) return;

			const index = link ? parseInt(link.getAttribute('data-index') || '0', 10) : 0;
			this.loadItem(index);
		},
		handleKeyDown(event: KeyboardEvent) {
			switch (event.key) {
				case 'ArrowLeft':
					event.preventDefault();
					this.previousItem();
					break;
				case 'ArrowRight':
					event.preventDefault();
					this.nextItem();
					break;
				case 'Escape':
					event.preventDefault();
					this.closeLightbox();
					break;
			}
		},
		withBusyState(onDone?: () => void) {
			// Transition on the "overlay" property is required for pure CSS transition-out, but is not supported in Firefox or Safari at the time of writing.
			// Using busy state with respect to transition timing works around that.
			// Note that waiting to update the busy state is not necessary for transitions to work in Firefox and Safari on open, only on close,
			// but it makes sense semantically to be consistent when it is transitioning in both directions.
			if (!this.animate) {
				this.busy = false;
				onDone?.();

				return;
			}

			this.busy = true;
			// transitionend event doesn't fire on dialog open in Edge/Chrome, so firing on toggle too makes it match Firefox's transitionend.
			// Just need to ensure if the transition timing is changed in the CSS, this is updated too.
			this.$refs.lightbox.addEventListener('toggle', (event: ToggleEvent) => {
				this.busy = false;
				this.withTimeout(onDone);
			}, { once: true });
			// Note: No, we can't just use toggle for both, because we need Firefox to wait for the opacity transition before closing.
			// (Not an issue in Edge/Chrome, because they support overlay as a transition property which works for the close animation without extra JS).
			this.$refs.lightbox.addEventListener('transitionend', (event: TransitionEvent) => {
				this.busy = false;
				onDone?.();
			}, { once: true });
		},
		withTimeout(callback?: () => void, delay: number = 500) {
			setTimeout(() => {
				callback?.();
			}, delay);
		},
		openLightbox() {
			if (this.$refs.lightbox.open) return;

			this.$refs.lightbox.showModal();
			this.withBusyState();
		},
		closeLightbox() {
			this.withBusyState(() => {
				this.$refs.lightbox.close();
				this.reset();
			});
		},
		reset() {
			this.currentIndex = null;
			this.prevIndex = null;
			this.nextIndex = null;
		},
		maybeCloseLightbox(event: MouseEvent | KeyboardEvent) {
			if (event.type === 'keydown') {
				this.handleKeyDown(event as KeyboardEvent);

				return;
			}

			const clickedElement = event.target as HTMLElement;
			// If you click on the dialog directly but not the elements inside, you probably clicked on the backdrop, so close the lightbox.
			// (Note: This relies on some CSS to work, ensuring there is no "whitespace" that can be clicked on that would close the lightbox unintentionally)
			const wasClickOutsideContent = clickedElement.tagName === 'DIALOG' || event.target === this.$refs.lightbox;
			if (wasClickOutsideContent) {
				this.closeLightbox();
			}
		},
		loadItem(index: number) {
			if (this.items[index]) {
				this.currentIndex = index;
				this.prevIndex = (index - 1 + this.items.length) % this.items.length;
				this.nextIndex = (index + 1) % this.items.length;
				this.openLightbox();
			}
		},
		// TODO: Add swipe gestures for previous and next navigation on touchscreens
		previousItem() {
			// Determine the previous index, wrapping around to the last item if at the beginning of the list
			const newIndex = (this.currentIndex !== null) ? (this.currentIndex - 1 + this.items.length) % this.items.length : 0;
			this.loadItem(newIndex);
		},
		nextItem() {
			// Determine the next index, wrapping around to the first item if at the end of the list
			const newIndex = (this.currentIndex !== null) ? (this.currentIndex + 1) % this.items.length : 0;
			this.loadItem(newIndex);
		}
	}
};
</script>

<template>
    <div ref="thumbnails" v-bind="filteredAttrs" @click="handleThumbClick">
        <slot></slot>
    </div>
    <dialog ref="lightbox" class="gallery__lightbox" :aria-busy="busy" closedby="none" @keydown="handleKeyDown" @click="maybeCloseLightbox">
        <button class="gallery__lightbox__close" @click="closeLightbox" aria-label="Close lightbox">
            <i :class="[iconPrefix, closeIconClass]"></i>
        </button>
        <div class="gallery__lightbox__nav">
            <button aria-label="Previous image" @click="previousItem">
                <i :class="[iconPrefix, prevIconClass]"></i>
            </button>
            <button aria-label="Next image" @click="nextItem" autofocus>
                <i :class="[iconPrefix, nextIconClass]"></i>
            </button>
        </div>
        <div class="gallery__lightbox__content">
            <transition-group name="items">
                <figure v-for="item in [items[prevIndex], items[currentIndex], items[nextIndex]]"
                        :key="item?.url"
                        :data-status="item === items[prevIndex] ? 'previous' : item === items[currentIndex] ? 'current' : 'next'"
                        :aria-hidden="item !== items[currentIndex]"
                >
                    <img :src="item?.url" :alt="item?.alt ?? ''" loading="lazy" />
                    <figcaption v-if="showCaptions">{{ item?.caption ?? "" }}</figcaption>
                </figure>
            </transition-group>
        </div>
    </dialog>
</template>

<style lang="css">
.gallery__lightbox {
    opacity: 0;
    height: 90dvh;
    max-width: 1600px;
    transition: opacity 500ms ease, overlay 500ms ease allow-discrete, display 500ms ease allow-discrete;
    @media (prefers-reduced-motion: reduce) {
        transition: none;
    }

    &::backdrop {
        background-color: rgba(0, 0, 0, 0);
        transition: background-color 500ms ease, overlay 500ms ease allow-discrete, display 500ms ease allow-discrete;
        @media (prefers-reduced-motion: reduce) {
            transition: none;
        }
    }

    &[open] {
        opacity: 1;

        @starting-style {
            opacity: 0;
        }

        &::backdrop {
            background-color: rgba(0, 0, 0, 0.8);

            @starting-style {
                background-color: rgba(0, 0, 0, 0);
            }
        }
    }

    button {
        cursor: pointer;
        border: 0;
        background: transparent;
        color: var(--readable-color-black, #fff);
        opacity: 0.65;
        padding: var(--spacing-sm, 0.75rem);
        transition: color 0.3s ease, opacity  0.3s ease;
        @media (prefers-reduced-motion: reduce) {
            transition: none;
        }

        &:hover, &:focus, &:active {
            opacity: 1;
            color: var(--color-accent, #fff);
        }
    }
}

/** Animating close relies on transitioning the "overlay" property, but at the time of writing that isn't supported in Firefox or Safari,
    so using busy state here (with it set in the JS with respect to transition timing) works around that. */
.gallery__lightbox[aria-busy="true"] {
    opacity: 0;

    &::backdrop {
        background-color: rgba(0, 0, 0, 0);
    }
}

.gallery__lightbox__content {
    position: absolute;
    inset: 0 0 0 0;
    height: 100%;
    background: var(--color-black, #000);
    color: var(--readable-color-black, #fff);
    overflow-x: hidden;

    figure {
        margin: 0;
        height: 100%;
        width: 100%;
        padding-block: var(--spacing-md, 1rem);
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        opacity: 0;
        transition-timing-function: ease-in-out;
        transition-duration: 500ms;
        transition-delay: 500ms;

        @media (prefers-reduced-motion: reduce) {
            transition: none;
        }

        &[data-status="previous"],
        &[data-status="next"] {
            z-index: 0;
            transition-property: opacity, z-index, transform;
        }

        &[data-status="previous"] {
            transform: translateX(-100px);
        }

        &[data-status="current"] {
            opacity: 1;
            z-index: 50;
            transform: translateX(0);
            transition-property: opacity, z-index;
            transition-delay: 600ms;
        }

        &[data-status="next"] {
            transform: translateX(100px);
        }

        &:has(figcaption) {
            padding-block-end: 0;
        }

        img {
            height: 100%;
            width: auto;
            display: block;
            margin: 0 auto;
        }

        figcaption {
            background: var(--color-black, #000);
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: var(--font-size-sm, 0.875rem);
            min-height: var(--font-size-sm, 0.875rem);
            box-sizing: content-box;
            padding: var(--spacing-sm, 0.75rem);
            text-align: center;
            z-index: 120;
        }
    }
}

.gallery__lightbox__nav {
    position: absolute;
    inset: 0 0 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;

    button {
        font-size: var(--font-size-lg, 2em);
        position: relative;
        z-index: 100;
        height: 100%;
        display: flex;
        align-items: center;
    }
}

.gallery__lightbox__close {
    font-size: var(--font-size-md, 1em);
    position: absolute;
    top: 0;
    right: 0;
    z-index: 110;
}

</style>

