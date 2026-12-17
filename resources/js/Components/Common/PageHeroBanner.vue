<script setup>
import { ref, onMounted, watch } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    breadcrumbs: {
        type: Array,
        default: () => [],
    },
    badge: {
        type: String,
        default: '',
    },
});

const titleVisible = ref(false);

function playFadeIn() {
    titleVisible.value = false;
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            titleVisible.value = true;
        });
    });
}

onMounted(playFadeIn);
watch(() => props.title, playFadeIn);
</script>

<template>
    <section class="relative w-full overflow-hidden bg-gradient-to-br from-[#FBF5F5] via-[#FAF6F0] to-[#F5E6EA] border-b border-gold-200/80 select-none">
        <!-- Soft decorative radial glow -->
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-blush/35 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-64 w-64 rounded-full bg-gold-200/40 blur-3xl"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 flex flex-col justify-between">
            <div data-aos="fade-up" data-aos-duration="700">
                <div v-if="badge" class="mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold uppercase tracking-[0.18em] bg-white/80 text-burgundy-700 border border-gold-200">
                        {{ badge }}
                    </span>
                </div>

                <h1 :class="['page-title font-serif text-3xl sm:text-4xl md:text-5xl font-semibold text-burgundy-800 tracking-tight leading-tight', { 'is-visible': titleVisible }]">
                    {{ title }}
                </h1>

                <p v-if="subtitle" class="mt-3 max-w-2xl text-base text-burgundy-950/75 leading-relaxed">
                    {{ subtitle }}
                </p>

                <div class="mt-5 h-px w-16 bg-gold-500/70"></div>
            </div>

            <nav v-if="breadcrumbs && breadcrumbs.length" class="mt-6 flex items-center flex-wrap gap-2 text-xs sm:text-sm font-medium text-burgundy-700/80" aria-label="Breadcrumb">
                <template v-for="(item, idx) in breadcrumbs" :key="idx">
                    <Link
                        v-if="item.href"
                        :href="item.href"
                        class="hover:text-burgundy-800 hover:underline underline-offset-4 transition-colors truncate max-w-[200px] sm:max-w-none"
                    >
                        {{ item.label }}
                    </Link>
                    <span v-else class="text-burgundy-900 font-semibold truncate max-w-[220px] sm:max-w-md">
                        {{ item.label }}
                    </span>
                    <span v-if="idx < breadcrumbs.length - 1" class="text-gold-600/70">/</span>
                </template>
            </nav>
        </div>
    </section>
</template>

<style scoped>
.page-title {
    opacity: 0.25;
    transition: opacity 0.5s ease-out;
}
.page-title.is-visible {
    opacity: 1;
}
</style>
