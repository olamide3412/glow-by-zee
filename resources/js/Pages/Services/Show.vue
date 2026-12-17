<script setup>
import { computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { company, disclaimer } from '@/lib/glowContent';
import { generateWhatappLink } from '@/Utils/whatsappLinkGen';

defineOptions({ layout: Layout });

const page = usePage();
const practitionerNote = computed(() => page.props.site?.practitioner_note || '');
const phone = computed(() => page.props.site?.phone || company.phone);
const telHref = computed(() => `tel:${page.props.site?.phone_international || company.phoneInternational}`);

const props = defineProps({
    service: {
        type: Object,
        required: true,
    },
    relatedServices: {
        type: Array,
        default: () => [],
    },
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const breadcrumbs = computed(() => [
    { label: 'Home', href: '/' },
    { label: 'Treatments', href: '/services' },
    { label: props.service.name },
]);

const paragraphs = computed(() => {
    if (!props.service.body) return [];
    return String(props.service.body)
        .split(/\n+/)
        .map((p) => p.trim())
        .filter(Boolean);
});

const benefits = computed(() => Array.isArray(props.service.benefits) ? props.service.benefits : []);
const processSteps = computed(() => Array.isArray(props.service.process) ? props.service.process : []);

const whatsappHref = computed(() =>
    generateWhatappLink(
        page.props.site?.whatsapp || company.whatsappNumber,
        `Hello GlowByZee, I'd like to book a consultation for ${props.service.name}.`
    )
);
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <PageHeroBanner
            :title="service.name"
            :badge="service.category?.name || 'Treatment'"
            :subtitle="service.summary || ''"
            :breadcrumbs="breadcrumbs"
        />

        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Main Content -->
                <div class="lg:col-span-8 space-y-10">
                    <!-- Branded Tone-on-Tone Visual Card -->
                    <div class="rounded-3xl bg-gradient-to-br from-[#FBF5F5] via-[#FAF6F0] to-blush/35 border border-gold-200/80 p-8 sm:p-10 flex items-center gap-6">
                        <div class="w-16 h-16 rounded-2xl bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shadow-sm shrink-0">
                            <font-awesome-icon :icon="['fas', service.icon || service.category?.icon || 'spa']" class="text-2xl" />
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">
                                {{ service.category?.name || 'GlowByZee Treatment' }}
                            </p>
                            <h2 class="mt-1 font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                                {{ service.name }}
                            </h2>
                        </div>
                    </div>

                    <!-- Description Body -->
                    <div class="space-y-4">
                        <p
                            v-for="(para, idx) in paragraphs"
                            :key="idx"
                            class="text-base text-burgundy-950/85 leading-relaxed"
                        >
                            {{ para }}
                        </p>
                    </div>

                    <!-- Supplied Benefits (shown only when present) -->
                    <div v-if="benefits.length" class="rounded-3xl bg-[#FBF5F5] border border-gold-200/80 p-7 sm:p-8">
                        <h3 class="font-serif text-2xl font-semibold text-burgundy-800">Key Benefits</h3>
                        <div class="my-4 h-px w-14 bg-gold-500/70"></div>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <li
                                v-for="(benefit, idx) in benefits"
                                :key="idx"
                                class="flex items-start gap-3 bg-white rounded-xl p-4 border border-gold-200/60"
                            >
                                <font-awesome-icon :icon="['fas', 'circle-check']" class="text-burgundy-700 mt-1 shrink-0" />
                                <span class="text-sm text-burgundy-950/85 leading-relaxed">{{ benefit }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- What to Expect Process -->
                    <div v-if="processSteps.length">
                        <h3 class="font-serif text-2xl font-semibold text-burgundy-800">What to Expect</h3>
                        <div class="my-4 h-px w-14 bg-gold-500/70"></div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div
                                v-for="step in processSteps"
                                :key="step.step"
                                class="rounded-2xl bg-[#FAF6F0] border border-gold-200/80 p-5"
                            >
                                <span class="text-xs font-semibold uppercase tracking-widest text-burgundy-700">Step {{ step.step }}</span>
                                <h4 class="mt-1 font-serif text-xl font-semibold text-burgundy-800">{{ step.title }}</h4>
                                <p class="mt-1.5 text-sm text-burgundy-950/75 leading-relaxed">{{ step.desc }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Standard Suitability Notice (+ optional Practitioner Note from Settings) -->
                    <div class="rounded-2xl bg-[#FAF6F0] border border-gold-200 p-6 flex items-start gap-4">
                        <font-awesome-icon :icon="['fas', 'shield-halved']" class="text-burgundy-700 text-lg mt-0.5 shrink-0" />
                        <div class="space-y-2 text-sm text-burgundy-950/80 leading-relaxed">
                            <p>{{ disclaimer }}</p>
                            <p v-if="practitionerNote" class="font-medium text-burgundy-800">
                                {{ practitionerNote }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar: Book CTA + WhatsApp + Related Treatments -->
                <aside class="lg:col-span-4 space-y-6">
                    <div class="rounded-3xl bg-gradient-to-b from-[#FBF5F5] to-[#FAF6F0] border border-gold-200/90 p-7 shadow-sm sticky top-28 space-y-5">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">
                                Consultation First
                            </span>
                            <h3 class="mt-2 font-serif text-2xl font-semibold text-burgundy-800">
                                Interested in {{ service.name }}?
                            </h3>
                            <p class="mt-2 text-sm text-burgundy-950/75 leading-relaxed">
                                Book a personalised consultation to discuss your goals and confirm suitability.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <Link
                                :href="`/book?treatment=${encodeURIComponent(service.slug)}`"
                                class="btn-primary w-full text-center block text-sm"
                            >
                                Book a Consultation
                            </Link>

                            <a
                                :href="whatsappHref"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full py-2.5 px-5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white font-medium text-sm inline-flex items-center justify-center gap-2 transition-colors"
                            >
                                <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-base" />
                                <span>Enquire on WhatsApp</span>
                            </a>

                            <a
                                :href="telHref"
                                class="btn-secondary w-full text-center inline-flex items-center justify-center gap-2 text-sm"
                            >
                                <font-awesome-icon :icon="['fas', 'phone']" class="text-xs" />
                                <span>Call {{ phone }}</span>
                            </a>
                        </div>

                        <div v-if="relatedServices.length" class="pt-5 border-t border-gold-200/80">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-burgundy-700 mb-3">
                                More in {{ service.category?.name }}
                            </p>
                            <ul class="space-y-2">
                                <li v-for="rel in relatedServices" :key="rel.id">
                                    <Link
                                        :href="`/services/${rel.slug}`"
                                        class="flex items-center justify-between text-sm text-burgundy-950/80 hover:text-burgundy-700 py-1 transition-colors"
                                    >
                                        <span>{{ rel.name }}</span>
                                        <font-awesome-icon :icon="['fas', 'angle-right']" class="text-xs text-gold-600" />
                                    </Link>
                                </li>
                            </ul>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </div>
</template>
