<script setup>
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const title = computed(() => props.seo?.title || 'GlowByZee Aesthetics Clinic | Beauty, Aesthetics & Wellness in the UK');
const description = computed(() => props.seo?.description || 'A welcoming destination for personalised beauty, skin and wellness experiences in the United Kingdom.');
const canonical = computed(() => props.seo?.canonical || '');
const robots = computed(() => props.seo?.robots || 'index, follow');
const ogImage = computed(() => props.seo?.ogImage || props.seo?.image || '/images/og-default.jpg');
const ogType = computed(() => props.seo?.ogType || props.seo?.type || 'website');
const keywords = computed(() => props.seo?.keywords || 'GlowByZee Aesthetics Clinic, GlowByZee, beauty clinic UK, aesthetics clinic United Kingdom, personalised skin care, wellness UK');
const jsonLdString = computed(() => {
    if (!props.seo?.jsonLd || (Array.isArray(props.seo.jsonLd) && props.seo.jsonLd.length === 0)) {
        return null;
    }
    return JSON.stringify(props.seo.jsonLd);
});
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta head-key="description" name="description" :content="description" />
        <meta head-key="keywords" name="keywords" :content="keywords" />
        <meta head-key="robots" name="robots" :content="robots" />

        <link v-if="canonical" head-key="canonical" rel="canonical" :href="canonical" />
        <link v-if="canonical" head-key="hreflang-gb" rel="alternate" hreflang="en-GB" :href="canonical" />
        <link v-if="canonical" head-key="hreflang-default" rel="alternate" hreflang="x-default" :href="canonical" />

        <meta head-key="og:type" property="og:type" :content="ogType" />
        <meta head-key="og:site_name" property="og:site_name" content="GlowByZee Aesthetics Clinic" />
        <meta head-key="og:locale" property="og:locale" content="en_GB" />
        <meta head-key="og:title" property="og:title" :content="title" />
        <meta head-key="og:description" property="og:description" :content="description" />
        <meta v-if="canonical" head-key="og:url" property="og:url" :content="canonical" />
        <meta v-if="ogImage" head-key="og:image" property="og:image" :content="ogImage" />
        <meta head-key="og:image:alt" property="og:image:alt" :content="title" />

        <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
        <meta head-key="twitter:title" name="twitter:title" :content="title" />
        <meta head-key="twitter:description" name="twitter:description" :content="description" />
        <meta v-if="ogImage" head-key="twitter:image" name="twitter:image" :content="ogImage" />

        <component
            is="script"
            v-if="jsonLdString"
            head-key="page-jsonld"
            type="application/ld+json"
            v-text="jsonLdString"
        />
    </Head>
</template>
