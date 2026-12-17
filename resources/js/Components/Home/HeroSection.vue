<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { company, trustPoints } from '@/lib/glowContent';

const props = defineProps({
    heroSlides: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const logoUrl = computed(() => page.props.site?.logo_url || '/images/logo.png');
const validPhotos = computed(() => (props.heroSlides || []).filter((s) => s && s.value).map((s) => s.value));
const activeSlide = ref(0);
let slideTimer = null;

onMounted(() => {
    if (validPhotos.value.length > 1) {
        slideTimer = setInterval(() => {
            activeSlide.value = (activeSlide.value + 1) % validPhotos.value.length;
        }, 5000);
    }
});

onUnmounted(() => {
    if (slideTimer) clearInterval(slideTimer);
});
</script>

<template>
    <section class="relative overflow-hidden bg-gradient-to-br from-[#FBF5F5] via-[#FAF6F0] to-[#F5E6EA]">
        <!-- Soft organic light orbs -->
        <div class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-blush/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-gold-200/45 blur-3xl"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Typography & CTAs -->
                <div class="lg:col-span-7 text-center lg:text-left" data-aos="fade-up">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/85 border border-gold-200 text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700 shadow-2xs">
                        {{ company.sector }}
                    </span>

                    <h1 class="mt-6 font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold text-burgundy-800 tracking-tight leading-[1.12]">
                        {{ company.taglines.primary }}
                    </h1>

                    <p class="mt-5 text-base sm:text-lg text-burgundy-950/80 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        A welcoming destination for personalised beauty, skin and wellness experiences in the United Kingdom.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5">
                        <Link
                            href="/book"
                            class="btn-primary w-full sm:w-auto text-center text-sm sm:text-base px-8 py-3.5 inline-flex items-center justify-center gap-2"
                        >
                            <span>Book a Consultation</span>
                            <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs" />
                        </Link>
                        <Link
                            href="/services"
                            class="btn-secondary w-full sm:w-auto text-center text-sm sm:text-base px-8 py-3.5"
                        >
                            View Treatments
                        </Link>
                    </div>
                </div>

                <!-- Right Brand Showcase Card (uses uploaded hero photos if configured in Settings, else clean logo card) -->
                <div class="lg:col-span-5 flex justify-center" data-aos="fade-left" data-aos-delay="120">
                    <div v-if="validPhotos.length" class="relative w-full max-w-md rounded-3xl bg-white p-3 shadow-xl border border-gold-200/90 overflow-hidden">
                        <div class="relative w-full aspect-[4/5] rounded-2xl overflow-hidden bg-burgundy-50">
                            <img
                                v-for="(src, idx) in validPhotos"
                                :key="src + idx"
                                :src="src"
                                alt="GlowByZee Aesthetics Clinic"
                                class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
                                :class="idx === activeSlide ? 'opacity-100' : 'opacity-0 pointer-events-none'"
                            />
                        </div>
                        <div v-if="validPhotos.length > 1" class="mt-2.5 flex items-center justify-center gap-1.5">
                            <button
                                v-for="(_, idx) in validPhotos"
                                :key="idx"
                                type="button"
                                @click="activeSlide = idx"
                                class="h-1.5 rounded-full transition-all"
                                :class="idx === activeSlide ? 'w-6 bg-burgundy-700' : 'w-1.5 bg-gold-300'"
                                :aria-label="`View photo ${idx + 1}`"
                            ></button>
                        </div>
                    </div>
                    <div v-else class="w-full max-w-md rounded-3xl bg-white p-8 sm:p-10 shadow-xl border border-gold-200/90 text-center">
                        <img
                            :src="logoUrl"
                            alt="GlowByZee Aesthetics Clinic"
                            class="mx-auto w-full max-w-[300px] h-auto object-contain"
                        />
                        <div class="mx-auto my-6 h-px w-20 bg-gold-500/70"></div>
                        <p class="font-serif italic text-lg text-burgundy-800">
                            "{{ company.taglines.social }}"
                        </p>
                        <p class="mt-2 text-xs uppercase tracking-[0.2em] text-burgundy-700/75">
                            Adults Only
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Factual Trust Strip -->
        <div class="relative z-10 bg-white/85 backdrop-blur-sm border-y border-gold-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <ul class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-center">
                    <li
                        v-for="point in trustPoints"
                        :key="point.label"
                        class="flex items-center justify-center gap-2 text-xs sm:text-sm font-medium text-burgundy-800"
                    >
                        <font-awesome-icon :icon="['fas', point.icon]" class="text-rose-accent shrink-0" />
                        <span>{{ point.label }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</template>
