<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { company } from '@/lib/glowContent';
import { generateWhatappLink } from '@/Utils/whatsappLinkGen';

const page = usePage();
const currentYear = new Date().getFullYear();

const site = computed(() => page.props.site || {});
const siteName = computed(() => site.value.name || company.name);
const logoUrl = computed(() => site.value.logo_url || '/images/logo.png');
const phone = computed(() => site.value.phone || company.phone);
const telHref = computed(() => `tel:${site.value.phone_international || company.phoneInternational}`);
const email = computed(() => site.value.email || company.email);
const address = computed(() => site.value.address || 'United Kingdom');
const hours = computed(() => site.value.hours || '');
const socials = computed(() => site.value.socials || []);
const legalEntity = computed(() => site.value.legal_entity_name || '');
const companyNumber = computed(() => site.value.company_number || '');
const vatNumber = computed(() => site.value.vat_number || '');
const whatsappHref = computed(() =>
    site.value.whatsapp
        ? generateWhatappLink(site.value.whatsapp, "Hello GlowByZee, I'd like to book a consultation.")
        : ''
);
const enableBrochure = computed(() => Boolean(site.value.enable_profile_download && site.value.company_profile_url));
const hasBlogPosts = computed(() => Boolean(page.props.nav?.has_blog_posts));
</script>

<template>
    <footer class="bg-burgundy-800 text-white">
        <!-- Soft Blush Contact Strip -->
        <div class="bg-blush/90 text-burgundy-950 border-y border-gold-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm">
                <p class="font-medium text-center sm:text-left">
                    {{ company.taglines.closing }}
                </p>
                <Link
                    href="/book"
                    class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-burgundy-700 hover:bg-burgundy-800 text-white font-semibold text-xs uppercase tracking-wider transition-colors shrink-0"
                >
                    <span>Book a Consultation</span>
                    <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-[11px]" />
                </Link>
            </div>
        </div>

        <!-- Main Footer Columns -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-12 gap-10">
            <!-- Brand Column -->
            <div class="md:col-span-5 space-y-4">
                <Link href="/" class="inline-block bg-white rounded-2xl px-4 py-2.5 shadow-sm">
                    <img
                        :src="logoUrl"
                        :alt="siteName"
                        class="h-14 w-auto object-contain"
                    />
                </Link>
                <p class="text-sm text-burgundy-100/90 leading-relaxed max-w-sm">
                    {{ company.taglines.descriptor }}
                </p>
                <p class="text-xs uppercase tracking-[0.18em] text-gold-200 font-medium">
                    {{ company.sector }}
                </p>
            </div>

            <!-- Quick Links -->
            <div class="md:col-span-3 space-y-3">
                <h3 class="font-serif text-xl font-semibold text-white">Quick Links</h3>
                <ul class="space-y-2 text-sm text-burgundy-100/85">
                    <li><Link href="/" class="hover:text-gold-200 transition-colors">Home</Link></li>
                    <li><Link href="/about" class="hover:text-gold-200 transition-colors">About GlowByZee</Link></li>
                    <li><Link href="/services" class="hover:text-gold-200 transition-colors">Treatments</Link></li>
                    <li><Link href="/book" class="hover:text-gold-200 transition-colors">Book a Consultation</Link></li>
                    <li><Link href="/contact" class="hover:text-gold-200 transition-colors">Contact Us</Link></li>
                    <li><Link href="/faq" class="hover:text-gold-200 transition-colors">FAQs</Link></li>
                    <li><Link href="/testimonials" class="hover:text-gold-200 transition-colors">Client Reviews</Link></li>
                    <li v-if="hasBlogPosts"><Link href="/blog" class="hover:text-gold-200 transition-colors">Journal</Link></li>
                    <li v-if="enableBrochure">
                        <a
                            :href="site.company_profile_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 hover:text-gold-200 transition-colors"
                        >
                            <font-awesome-icon :icon="['fas', 'file-pdf']" class="text-xs text-gold-200" />
                            <span>Company Profile (PDF)</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact & Dynamic Social Links -->
            <div class="md:col-span-4 space-y-3">
                <h3 class="font-serif text-xl font-semibold text-white">Get in Touch</h3>
                <ul class="space-y-2.5 text-sm text-burgundy-100/90">
                    <li v-if="phone">
                        <a :href="telHref" class="inline-flex items-center gap-2.5 hover:text-gold-200 transition-colors">
                            <font-awesome-icon :icon="['fas', 'phone']" class="text-gold-200 w-4" />
                            <span>{{ phone }}</span>
                        </a>
                    </li>
                    <li v-if="whatsappHref">
                        <a :href="whatsappHref" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 hover:text-gold-200 transition-colors">
                            <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-gold-200 w-4" />
                            <span>WhatsApp: {{ site.whatsapp || phone }}</span>
                        </a>
                    </li>
                    <li v-if="email">
                        <a :href="`mailto:${email}`" class="inline-flex items-center gap-2.5 hover:text-gold-200 transition-colors break-all">
                            <font-awesome-icon :icon="['fas', 'envelope']" class="text-gold-200 w-4" />
                            <span>{{ email }}</span>
                        </a>
                    </li>
                    <li v-if="address" class="inline-flex items-start gap-2.5">
                        <font-awesome-icon :icon="['fas', 'location-dot']" class="text-gold-200 w-4 mt-1 shrink-0" />
                        <span>{{ address }}</span>
                    </li>
                    <li v-if="hours" class="inline-flex items-start gap-2.5">
                        <font-awesome-icon :icon="['fas', 'clock']" class="text-gold-200 w-4 mt-1 shrink-0" />
                        <span>{{ hours }}</span>
                    </li>
                </ul>

                <div v-if="socials.length" class="pt-3 flex flex-wrap items-center gap-2.5">
                    <a
                        v-for="item in socials"
                        :key="item.key"
                        :href="item.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 hover:bg-white/20 text-xs font-medium text-white transition-colors"
                        :aria-label="`Follow ${siteName} on ${item.label}`"
                    >
                        <font-awesome-icon :icon="['fab', item.icon]" />
                        <span>{{ item.label }}</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 pb-24 md:py-5 flex flex-col lg:flex-row items-center justify-between gap-3 text-xs text-burgundy-100/75">
                <div class="text-center lg:text-left space-y-1">
                    <p>&copy; {{ currentYear }} {{ siteName }}. All rights reserved.</p>
                    <p v-if="legalEntity || companyNumber || vatNumber" class="text-burgundy-100/60">
                        <span v-if="legalEntity">{{ legalEntity }}</span>
                        <span v-if="companyNumber"> · Company No. {{ companyNumber }}</span>
                        <span v-if="vatNumber"> · VAT No. {{ vatNumber }}</span>
                    </p>
                </div>
                <p class="text-center text-burgundy-100/65">
                    Developed by <span class="text-burgundy-100/85">Danalytika Atlas Solution Ltd</span> &amp; <span class="text-burgundy-100/85">Skynet Digital Limited</span>
                </p>
                <div class="flex items-center gap-5 shrink-0">
                    <Link href="/privacy-policy" class="hover:text-gold-200 transition-colors">Privacy Policy</Link>
                    <Link href="/terms" class="hover:text-gold-200 transition-colors">Terms of Service</Link>
                </div>
            </div>
        </div>
    </footer>
</template>
