<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { serviceCategories as fallbackCategories } from '@/lib/glowContent';

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});

const items = computed(() => {
    if (props.categories && props.categories.length) {
        return props.categories.map((cat) => ({
            id: cat.id,
            name: cat.name,
            slug: cat.slug,
            icon: cat.icon || 'spa',
            summary: cat.description,
            services: cat.services || [],
        }));
    }
    return fallbackCategories.map((cat, idx) => ({
        id: idx + 1,
        ...cat,
        services: [],
    }));
});
</script>

<template>
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto" data-aos="fade-up">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">
                    Our Treatments
                </span>
                <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800">
                    Explore Beauty, Skin &amp; Wellness Categories
                </h2>
                <div class="mx-auto my-5 h-px w-16 bg-gold-500/70"></div>
                <p class="text-sm sm:text-base text-burgundy-950/75">
                    Treatment availability and suitability are confirmed through consultation and assessment.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="(category, idx) in items"
                    :key="category.id"
                    data-aos="fade-up"
                    :data-aos-delay="idx * 70"
                    class="group rounded-2xl bg-gradient-to-b from-[#FBF5F5] to-[#FAF6F0] border border-gold-200/80 p-7 flex flex-col justify-between transition-all duration-300 hover:shadow-lg hover:border-burgundy-300"
                >
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shadow-2xs group-hover:bg-burgundy-700 group-hover:text-white transition-colors">
                            <font-awesome-icon :icon="['fas', category.icon]" class="text-lg" />
                        </div>

                        <h3 class="mt-5 font-serif text-2xl font-semibold text-burgundy-800">
                            {{ category.name }}
                        </h3>

                        <p class="mt-2.5 text-sm text-burgundy-950/75 leading-relaxed">
                            {{ category.summary }}
                        </p>

                        <div v-if="category.services?.length" class="mt-4 flex flex-wrap gap-1.5">
                            <Link
                                v-for="svc in category.services.slice(0, 4)"
                                :key="svc.id"
                                :href="`/services/${svc.slug}`"
                                class="text-xs px-2.5 py-1 rounded-full bg-white/90 border border-gold-200/80 text-burgundy-800 hover:bg-burgundy-700 hover:text-white hover:border-burgundy-700 transition-colors"
                            >
                                {{ svc.name }}
                            </Link>
                            <span
                                v-if="category.services.length > 4"
                                class="text-xs px-2.5 py-1 rounded-full bg-burgundy-50 text-burgundy-700"
                            >
                                +{{ category.services.length - 4 }} more
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gold-200/70">
                        <Link
                            :href="`/services#${category.slug}`"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700 hover:text-burgundy-800"
                        >
                            <span>Explore</span>
                            <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs transition-transform group-hover:translate-x-1" />
                        </Link>
                    </div>
                </div>
            </div>

            <div class="mt-10 text-center">
                <Link href="/services" class="btn-primary inline-flex items-center gap-2 text-sm">
                    <span>View All Treatments</span>
                    <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs" />
                </Link>
            </div>
        </div>
    </section>
</template>
