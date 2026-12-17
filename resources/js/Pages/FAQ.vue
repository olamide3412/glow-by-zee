<script setup>
import { ref, computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import CallToAction from '@/Components/Home/CallToAction.vue';
import { usePage } from '@inertiajs/vue3';
import { company, faqs as baseFaqs } from '@/lib/glowContent';

defineOptions({ layout: Layout });

defineProps({
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const page = usePage();
const faqs = computed(() => {
    const livePhone = page.props.site?.phone || company.phone;
    const liveEmail = page.props.site?.email || company.email;
    return baseFaqs.map((item) => ({
        ...item,
        answer: item.answer
            .replaceAll(company.phone, livePhone)
            .replaceAll(company.email, liveEmail),
    }));
});

const openIndex = ref(0);
const toggle = (idx) => {
    openIndex.value = openIndex.value === idx ? null : idx;
};

const breadcrumbs = [
    { label: 'Home', href: '/' },
    { label: 'FAQs' },
];
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <PageHeroBanner
            title="Frequently Asked Questions"
            badge="Client Information"
            subtitle="Helpful answers about consultations, suitability assessments and booking with GlowByZee Aesthetics Clinic."
            :breadcrumbs="breadcrumbs"
        />

        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
                <div
                    v-for="(item, idx) in faqs"
                    :key="item.question"
                    class="rounded-2xl bg-[#FAF6F0] border border-gold-200/80 overflow-hidden"
                >
                    <button
                        type="button"
                        @click="toggle(idx)"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-[#FBF5F5] transition-colors"
                        :aria-expanded="openIndex === idx"
                    >
                        <span class="font-serif text-xl font-semibold text-burgundy-800">
                            {{ item.question }}
                        </span>
                        <font-awesome-icon
                            :icon="['fas', 'chevron-down']"
                            class="text-burgundy-700 text-xs transition-transform duration-200 shrink-0"
                            :class="openIndex === idx ? 'rotate-180' : ''"
                        />
                    </button>
                    <div v-if="openIndex === idx" class="px-6 pb-5 text-sm sm:text-base text-burgundy-950/80 leading-relaxed border-t border-gold-200/60 pt-4">
                        {{ item.answer }}
                    </div>
                </div>
            </div>
        </section>

        <CallToAction />
    </div>
</template>
