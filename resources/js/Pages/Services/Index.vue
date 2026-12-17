<script setup>
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import CallToAction from '@/Components/Home/CallToAction.vue';
import { Link } from '@inertiajs/vue3';
import { disclaimer } from '@/lib/glowContent';

defineOptions({ layout: Layout });

defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const breadcrumbs = [
    { label: 'Home', href: '/' },
    { label: 'Treatments' },
];
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <PageHeroBanner
            title="Our Treatments"
            badge="Beauty • Skin • Body • Wellness"
            subtitle="GlowByZee offers a range of beauty, skin, body-care and wellness services. Treatment availability and suitability are confirmed through the appropriate consultation and assessment."
            :breadcrumbs="breadcrumbs"
        />

        <!-- Quick Category Jump Links -->
        <section v-if="categories.length" class="bg-white border-b border-gold-200/70 sticky top-[72px] sm:top-[80px] z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 overflow-x-auto scrollbar-hide">
                <div class="flex items-center gap-2 min-w-max">
                    <a
                        v-for="cat in categories"
                        :key="cat.id"
                        :href="`#${cat.slug}`"
                        class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium bg-[#FBF5F5] text-burgundy-800 border border-gold-200/80 hover:bg-burgundy-700 hover:text-white hover:border-burgundy-700 transition-colors"
                    >
                        {{ cat.name }}
                    </a>
                </div>
            </div>
        </section>

        <!-- Categories & Treatment Cards -->
        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                <div
                    v-for="category in categories"
                    :key="category.id"
                    :id="category.slug"
                    class="scroll-mt-36"
                >
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-gold-200/80">
                        <div>
                            <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">
                                <font-awesome-icon v-if="category.icon" :icon="['fas', category.icon]" class="text-rose-accent" />
                                <span>Category</span>
                            </div>
                            <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800">
                                {{ category.name }}
                            </h2>
                            <p v-if="category.description" class="mt-2 text-sm sm:text-base text-burgundy-950/75 max-w-2xl">
                                {{ category.description }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <Link
                            v-for="service in category.services"
                            :key="service.id"
                            :href="`/services/${service.slug}`"
                            class="group rounded-2xl bg-gradient-to-b from-[#FBF5F5] to-[#FAF6F0] border border-gold-200/80 p-6 flex flex-col justify-between transition-all duration-300 hover:shadow-lg hover:border-burgundy-300"
                        >
                            <div>
                                <!-- Tone-on-tone branded visual header -->
                                <div class="h-28 rounded-xl bg-gradient-to-br from-blush/35 via-[#FBF5F5] to-gold-100/70 border border-gold-200/60 flex items-center justify-center mb-5">
                                    <div class="w-12 h-12 rounded-full bg-white/90 border border-gold-200 flex items-center justify-center text-burgundy-700 shadow-2xs group-hover:bg-burgundy-700 group-hover:text-white transition-colors">
                                        <font-awesome-icon :icon="['fas', service.icon || category.icon || 'spa']" class="text-lg" />
                                    </div>
                                </div>

                                <h3 class="font-serif text-2xl font-semibold text-burgundy-800 group-hover:text-burgundy-700 transition-colors">
                                    {{ service.name }}
                                </h3>

                                <p v-if="service.summary" class="mt-2.5 text-sm text-burgundy-950/75 leading-relaxed">
                                    {{ service.summary }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-gold-200/70 flex items-center justify-between text-sm font-semibold text-burgundy-700">
                                <span>Learn more</span>
                                <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs transition-transform group-hover:translate-x-1" />
                            </div>
                        </Link>
                    </div>
                </div>

                <!-- Standard Clinical / Suitability Notice -->
                <div class="rounded-2xl bg-[#FAF6F0] border border-gold-200 p-6 sm:p-8 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shrink-0">
                        <font-awesome-icon :icon="['fas', 'circle-info']" />
                    </div>
                    <div>
                        <h3 class="font-serif text-xl font-semibold text-burgundy-800">Consultation &amp; Suitability Notice</h3>
                        <p class="mt-1.5 text-sm text-burgundy-950/80 leading-relaxed">
                            {{ disclaimer }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <CallToAction />
    </div>
</template>
