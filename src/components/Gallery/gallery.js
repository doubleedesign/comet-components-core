import VueLoader from '../../plugins/vue-wrapper/src/vue-loader.js';

const Vue = await VueLoader;
import { loadModule } from '../../plugins/vue-wrapper/src/vue3-sfc-loader.esm.js';
import { getVueSfcLoaderOptions, BASE_PATH } from '../../plugins/vue-wrapper/src/index.js';

Vue.createApp({
	components: {
		GalleryLightbox: Vue.defineAsyncComponent(() => {
			return loadModule(`${BASE_PATH}/src/components/Gallery/gallery.vue`, getVueSfcLoaderOptions());
		}),
	}
}).mount('[data-vue-component="gallery-lightbox"]');

