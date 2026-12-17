<script setup>
import { computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import { useForm, usePage, Link } from '@inertiajs/vue3';
import { company } from '@/lib/glowContent';
import { generateWhatappLink } from '@/Utils/whatsappLinkGen';

defineOptions({ layout: Layout });

defineProps({
    services: {
        type: Array,
        default: () => [],
    },
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const page = usePage();
const site = computed(() => page.props.site || {});
const phone = computed(() => site.value.phone || company.phone);
const telHref = computed(() => `tel:${site.value.phone_international || company.phoneInternational}`);
const email = computed(() => site.value.email || company.email);
const address = computed(() => site.value.address || 'United Kingdom');
const hours = computed(() => site.value.hours || '');
const socials = computed(() => site.value.socials || []);
const whatsappHref = computed(() =>
    site.value.whatsapp
        ? generateWhatappLink(site.value.whatsapp, "Hello GlowByZee, I'd like to make an enquiry.")
        : ''
);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    service_interest: '',
    message: '',
    b_field: '',
});

const breadcrumbs = [
    { label: 'Home', href: '/' },
    { label: 'Contact Us' },
];

const submit = () => {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <PageHeroBanner
            title="Contact Us"
            badge="Get in Touch"
            subtitle="Have a question about our treatments or consultations? Reach out to GlowByZee Aesthetics Clinic by phone, WhatsApp, email or the enquiry form below."
            :breadcrumbs="breadcrumbs"
        />

        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Contact Details -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="rounded-3xl bg-[#FBF5F5] border border-gold-200/80 p-7 sm:p-8 space-y-6">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">
                                GlowByZee Aesthetics Clinic
                            </span>
                            <h2 class="mt-2 font-serif text-3xl font-semibold text-burgundy-800">
                                We'd Love to Hear From You
                            </h2>
                            <div class="my-4 h-px w-14 bg-gold-500/70"></div>
                            <p class="text-sm text-burgundy-950/75 leading-relaxed">
                                {{ company.taglines.descriptor }}
                            </p>
                        </div>

                        <ul class="space-y-4 text-sm">
                            <li v-if="phone" class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shrink-0">
                                    <font-awesome-icon :icon="['fas', 'phone']" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Phone</p>
                                    <a :href="telHref" class="text-base font-medium text-burgundy-950 hover:text-burgundy-700">
                                        {{ phone }}
                                    </a>
                                </div>
                            </li>

                            <li v-if="whatsappHref" class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-full bg-white border border-gold-200 flex items-center justify-center text-emerald-700 shrink-0">
                                    <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-lg" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">WhatsApp</p>
                                    <a :href="whatsappHref" target="_blank" rel="noopener noreferrer" class="text-base font-medium text-burgundy-950 hover:text-burgundy-700">
                                        Message us on WhatsApp
                                    </a>
                                </div>
                            </li>

                            <li v-if="email" class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shrink-0">
                                    <font-awesome-icon :icon="['fas', 'envelope']" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Email</p>
                                    <a :href="`mailto:${email}`" class="text-base font-medium text-burgundy-950 hover:text-burgundy-700 break-all">
                                        {{ email }}
                                    </a>
                                </div>
                            </li>

                            <li v-if="address" class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shrink-0">
                                    <font-awesome-icon :icon="['fas', 'location-dot']" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Location</p>
                                    <p class="text-base font-medium text-burgundy-950">{{ address }}</p>
                                </div>
                            </li>

                            <li v-if="hours" class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shrink-0">
                                    <font-awesome-icon :icon="['fas', 'clock']" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Opening Hours</p>
                                    <p class="text-base font-medium text-burgundy-950">{{ hours }}</p>
                                </div>
                            </li>

                            <li v-for="item in socials" :key="item.key" class="flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700 shrink-0">
                                    <font-awesome-icon :icon="['fab', item.icon]" class="text-base" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">{{ item.label }}</p>
                                    <a :href="item.url" target="_blank" rel="noopener noreferrer" class="text-base font-medium text-burgundy-950 hover:text-burgundy-700 break-all">
                                        Follow us on {{ item.label }}
                                    </a>
                                </div>
                            </li>
                        </ul>

                        <div class="pt-2">
                            <Link href="/book" class="btn-primary w-full text-center block text-sm">
                                Book a Consultation
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Enquiry Form -->
                <div class="lg:col-span-7">
                    <form @submit.prevent="submit" class="rounded-3xl bg-[#FAF6F0] border border-gold-200/90 p-7 sm:p-9 space-y-5">
                        <!-- Honeypot -->
                        <input v-model="form.b_field" type="text" name="b_field" class="hidden" tabindex="-1" autocomplete="off" />

                        <div>
                            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                                Send an Enquiry
                            </h2>
                            <p class="mt-1 text-sm text-burgundy-950/70">
                                Please don't include medical details here. Suitability is discussed during your consultation.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label for="contact-name">Full Name *</label>
                                <input id="contact-name" v-model="form.name" type="text" required placeholder="Your full name" class="mt-1.5" />
                                <p v-if="form.errors.name" class="error">{{ form.errors.name }}</p>
                            </div>

                            <div>
                                <label for="contact-email">Email Address *</label>
                                <input id="contact-email" v-model="form.email" type="email" required placeholder="you@example.com" class="mt-1.5" />
                                <p v-if="form.errors.email" class="error">{{ form.errors.email }}</p>
                            </div>

                            <div>
                                <label for="contact-phone">Phone / WhatsApp *</label>
                                <input id="contact-phone" v-model="form.phone" type="tel" required placeholder="07450 031259" class="mt-1.5" />
                                <p v-if="form.errors.phone" class="error">{{ form.errors.phone }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="contact-service">Treatment of Interest (Optional)</label>
                                <select id="contact-service" v-model="form.service_interest" class="mt-1.5">
                                    <option value="">General Enquiry</option>
                                    <option v-for="svc in services" :key="svc.id" :value="svc.name">
                                        {{ svc.name }}
                                    </option>
                                </select>
                                <p v-if="form.errors.service_interest" class="error">{{ form.errors.service_interest }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="contact-message">Message *</label>
                                <textarea
                                    id="contact-message"
                                    v-model="form.message"
                                    rows="5"
                                    required
                                    placeholder="How can we help you?"
                                    class="mt-1.5"
                                ></textarea>
                                <p v-if="form.errors.message" class="error">{{ form.errors.message }}</p>
                            </div>
                        </div>

                        <div class="pt-2 space-y-3">
                            <button type="submit" :disabled="form.processing" class="btn-primary w-full sm:w-auto px-10 py-3.5 text-sm">
                                {{ form.processing ? 'Sending...' : 'Send Enquiry' }}
                            </button>
                            <p class="text-xs text-burgundy-950/65">
                                By submitting, you agree to us contacting you about your enquiry. See our
                                <Link href="/privacy-policy" class="text-link">Privacy Policy</Link>.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</template>
