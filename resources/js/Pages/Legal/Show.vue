<script setup>
import { computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import { usePage } from '@inertiajs/vue3';
import { company, disclaimer } from '@/lib/glowContent';

defineOptions({ layout: Layout });

const page = usePage();
const siteName = computed(() => page.props.site?.name || company.name);
const email = computed(() => page.props.site?.email || company.email);
const mailHref = computed(() => `mailto:${email.value}`);
const phone = computed(() => page.props.site?.phone || company.phone);
const telHref = computed(() => `tel:${page.props.site?.phone_international || company.phoneInternational}`);

const props = defineProps({
    pageSlug: {
        type: String,
        required: true,
    },
    pageTitle: {
        type: String,
        required: true,
    },
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const breadcrumbs = [
    { label: 'Home', href: '/' },
    { label: props.pageTitle },
];
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <PageHeroBanner
            :title="pageTitle"
            badge="Legal & Privacy"
            :breadcrumbs="breadcrumbs"
        />

        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 text-burgundy-950/85 leading-relaxed">
                <!-- UK GDPR Privacy Policy -->
                <template v-if="pageSlug === 'privacy-policy'">
                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">1. Who We Are</h2>
                        <p>
                            This Privacy Policy explains how <strong>{{ company.name }}</strong> ("we", "us", "our") collects and uses personal data when you use our website, in accordance with the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018.
                        </p>
                        <p>
                            <strong>Data Controller:</strong> {{ siteName }} (United Kingdom)<br />
                            <strong>Contact Email:</strong>
                            <a :href="mailHref" class="text-link ml-1">{{ email }}</a><br />
                            <strong>Phone:</strong>
                            <a :href="telHref" class="text-link ml-1">{{ phone }}</a>
                        </p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">2. Personal Data We Collect</h2>
                        <p>Through this website, we collect only the information you choose to provide when you:</p>
                        <ul class="list-disc pl-6 space-y-1.5">
                            <li>Submit a contact enquiry (name, email address, phone number, treatment of interest and message).</li>
                            <li>Request a consultation or appointment (name, email address, phone number, preferred treatment, preferred date/time window and optional notes).</li>
                            <li>Contact us directly via WhatsApp, phone or email.</li>
                        </ul>
                        <p class="p-4 rounded-xl bg-[#FBF5F5] border border-gold-200/80 text-sm">
                            <strong>Health information:</strong> We do <strong>not</strong> collect medical or health information through our website forms. Any suitability and health considerations are discussed privately during your consultation.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">3. How We Use Your Data &amp; Lawful Basis</h2>
                        <p>We use your personal data to respond to enquiries, arrange and confirm consultations or appointments, and communicate with you about our services. Our lawful basis is taking steps at your request prior to entering into a contract, our legitimate interest in responding to client enquiries, and your consent where applicable.</p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">4. Cookies &amp; Essential Technical Data</h2>
                        <p>This website uses essential session and security cookies (such as CSRF protection) required for forms and page navigation to function safely. We do not use advertising trackers.</p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">5. Data Retention</h2>
                        <p>We keep enquiry and booking details only for as long as reasonably necessary to respond to your request, manage appointments, and meet applicable legal or professional obligations.</p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">6. Your Rights Under UK GDPR</h2>
                        <p>You have the right to request:</p>
                        <ul class="list-disc pl-6 space-y-1.5">
                            <li>Access to the personal data we hold about you.</li>
                            <li>Rectification of inaccurate or incomplete data.</li>
                            <li>Erasure of your personal data in applicable circumstances.</li>
                            <li>Restriction of, or objection to, processing.</li>
                            <li>Data portability where applicable.</li>
                        </ul>
                        <p>
                            To exercise any of these rights, please email
                            <a :href="mailHref" class="text-link">{{ email }}</a>.
                            You also have the right to lodge a complaint with the UK Information Commissioner's Office (ICO) at
                            <a href="https://ico.org.uk" target="_blank" rel="noopener noreferrer" class="text-link">ico.org.uk</a>.
                        </p>
                    </div>
                </template>

                <!-- Terms of Service -->
                <template v-else-if="pageSlug === 'terms'">
                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">1. General Information</h2>
                        <p>
                            This website is operated by <strong>{{ company.name }}</strong> (United Kingdom). Content on this website is provided for general information purposes only and does not constitute medical advice.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">2. Consultations, Suitability &amp; Adults Only</h2>
                        <p>{{ disclaimer }}</p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">3. Appointment Requests</h2>
                        <p>
                            Submitting a booking or enquiry form on this website is a request for a consultation or appointment and does not guarantee availability until confirmed directly by {{ company.name }}.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">4. Contact</h2>
                        <p>
                            If you have questions about these Terms of Service, please contact us at
                            <a :href="mailHref" class="text-link">{{ email }}</a>
                            or call <a :href="telHref" class="text-link">{{ phone }}</a>.
                        </p>
                    </div>
                </template>
            </div>
        </section>
    </div>
</template>
