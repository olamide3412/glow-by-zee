<script setup>
import { computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { company, disclaimer } from '@/lib/glowContent';
import { generateWhatappLink } from '@/Utils/whatsappLinkGen';

defineOptions({ layout: Layout });

const props = defineProps({
    services: {
        type: Array,
        default: () => [],
    },
    preselectedTreatment: {
        type: String,
        default: '',
    },
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const page = usePage();
const today = new Date().toISOString().split('T')[0];

const form = useForm({
    service_type: props.preselectedTreatment || '',
    preferred_date: '',
    preferred_slot: 'morning',
    name: '',
    phone: '',
    email: '',
    notes: '',
});

const breadcrumbs = [
    { label: 'Home', href: '/' },
    { label: 'Book a Consultation' },
];

const bookingReference = computed(() => page.props.flash?.booking_reference);
const whatsappFollowup = computed(() => page.props.flash?.whatsapp_link);
const phone = computed(() => page.props.site?.phone || company.phone);
const telHref = computed(() => `tel:${page.props.site?.phone_international || company.phoneInternational}`);
const directWhatsapp = computed(() =>
    generateWhatappLink(
        page.props.site?.whatsapp || company.whatsappNumber,
        "Hello GlowByZee, I'd like to book a consultation."
    )
);

const submit = () => {
    form.post('/book', {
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
            title="Book a Consultation"
            badge="Appointments"
            subtitle="Request a personalised beauty, skin, aesthetics or wellness consultation. We'll contact you to confirm your appointment."
            :breadcrumbs="breadcrumbs"
        />

        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Form Column -->
                <div class="lg:col-span-8">
                    <!-- Success Confirmation Card -->
                    <div
                        v-if="bookingReference"
                        class="mb-8 rounded-3xl bg-[#FBF5F5] border border-burgundy-200 p-7 sm:p-8 space-y-4"
                    >
                        <div class="flex items-center gap-3 text-burgundy-800">
                            <font-awesome-icon :icon="['fas', 'circle-check']" class="text-2xl text-burgundy-700" />
                            <h2 class="font-serif text-2xl font-semibold">Consultation Request Received</h2>
                        </div>
                        <p class="text-sm sm:text-base text-burgundy-950/85">
                            Thanks. We'll contact you to confirm your appointment.
                        </p>
                        <p class="text-sm text-burgundy-800">
                            Your booking reference: <strong class="font-semibold">{{ bookingReference }}</strong>
                        </p>
                        <div v-if="whatsappFollowup" class="pt-2">
                            <a
                                :href="whatsappFollowup"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium transition-colors"
                            >
                                <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-base" />
                                <span>Continue on WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <form @submit.prevent="submit" class="rounded-3xl bg-[#FAF6F0] border border-gold-200/90 p-7 sm:p-9 space-y-6">
                        <div>
                            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                                Consultation Details
                            </h2>
                            <p class="mt-1 text-sm text-burgundy-950/70">
                                Choose your preferred treatment and date window. Our services are for adults only.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label for="service_type">Preferred Treatment *</label>
                                <select id="service_type" v-model="form.service_type" required class="mt-1.5">
                                    <option value="" disabled>Select a treatment or consultation</option>
                                    <option value="General Consultation">General Consultation (Discuss Options)</option>
                                    <option v-for="svc in services" :key="svc.id" :value="svc.slug">
                                        {{ svc.name }}
                                    </option>
                                </select>
                                <p v-if="form.errors.service_type" class="error">{{ form.errors.service_type }}</p>
                            </div>

                            <div>
                                <label for="preferred_date">Preferred Date *</label>
                                <input
                                    id="preferred_date"
                                    v-model="form.preferred_date"
                                    type="date"
                                    :min="today"
                                    required
                                    class="mt-1.5"
                                />
                                <p v-if="form.errors.preferred_date" class="error">{{ form.errors.preferred_date }}</p>
                            </div>

                            <div>
                                <label for="preferred_slot">Preferred Time Window *</label>
                                <select id="preferred_slot" v-model="form.preferred_slot" required class="mt-1.5">
                                    <option value="morning">Morning</option>
                                    <option value="afternoon">Afternoon</option>
                                    <option value="evening">Evening</option>
                                </select>
                                <p v-if="form.errors.preferred_slot" class="error">{{ form.errors.preferred_slot }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="name">Full Name *</label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    placeholder="Your full name"
                                    class="mt-1.5"
                                />
                                <p v-if="form.errors.name" class="error">{{ form.errors.name }}</p>
                            </div>

                            <div>
                                <label for="phone">Phone / WhatsApp Number *</label>
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    required
                                    placeholder="e.g. 07450 031259"
                                    class="mt-1.5"
                                />
                                <p v-if="form.errors.phone" class="error">{{ form.errors.phone }}</p>
                            </div>

                            <div>
                                <label for="email">Email Address *</label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    placeholder="you@example.com"
                                    class="mt-1.5"
                                />
                                <p v-if="form.errors.email" class="error">{{ form.errors.email }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="notes">Notes (Optional)</label>
                                <textarea
                                    id="notes"
                                    v-model="form.notes"
                                    rows="4"
                                    placeholder="Share any preferred days or general questions..."
                                    class="mt-1.5"
                                ></textarea>
                                <p class="mt-1.5 text-xs text-burgundy-950/65">
                                    Please don't include medical details here. Suitability is discussed during your consultation.
                                </p>
                                <p v-if="form.errors.notes" class="error">{{ form.errors.notes }}</p>
                            </div>
                        </div>

                        <div class="pt-2 space-y-3">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="btn-primary w-full sm:w-auto px-10 py-3.5 text-sm"
                            >
                                {{ form.processing ? 'Submitting...' : 'Request Consultation' }}
                            </button>
                            <p class="text-xs text-burgundy-950/65">
                                By submitting, you agree to us contacting you about your booking request. See our
                                <a href="/privacy-policy" class="text-link">Privacy Policy</a>.
                            </p>
                        </div>
                    </form>
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-4 space-y-6">
                    <div class="rounded-3xl bg-[#FBF5F5] border border-gold-200/80 p-7 space-y-4">
                        <h3 class="font-serif text-2xl font-semibold text-burgundy-800">Prefer to Message Us?</h3>
                        <p class="text-sm text-burgundy-950/75 leading-relaxed">
                            You can also reach GlowByZee Aesthetics Clinic directly by phone, WhatsApp or email.
                        </p>
                        <div class="space-y-3 pt-1">
                            <a
                                :href="directWhatsapp"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full py-3 px-5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors"
                            >
                                <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-base" />
                                <span>WhatsApp {{ phone }}</span>
                            </a>
                            <a
                                :href="telHref"
                                class="btn-secondary w-full text-center inline-flex items-center justify-center gap-2 text-sm"
                            >
                                <font-awesome-icon :icon="['fas', 'phone']" class="text-xs" />
                                <span>Call {{ phone }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-[#FAF6F0] border border-gold-200/80 p-7 space-y-2.5">
                        <h3 class="font-serif text-xl font-semibold text-burgundy-800">Suitability &amp; Assessment</h3>
                        <p class="text-sm text-burgundy-950/75 leading-relaxed">
                            {{ disclaimer }}
                        </p>
                    </div>
                </aside>
            </div>
        </section>
    </div>
</template>
