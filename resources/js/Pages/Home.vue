<script setup>
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import HeroSection from '@/Components/Home/HeroSection.vue';
import ServicePillars from '@/Components/Home/ServicePillars.vue';
import VideoShowcase from '@/Components/Home/VideoShowcase.vue';
import WhyChooseUs from '@/Components/Home/WhyChooseUs.vue';
import ProcessSection from '@/Components/Home/ProcessSection.vue';
import Testimonials from '@/Components/Home/Testimonials.vue';
import CallToAction from '@/Components/Home/CallToAction.vue';
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { aboutCopy } from '@/lib/glowContent';

defineOptions({ layout: Layout });

const page = usePage();
const socials = computed(() => page.props.site?.socials || []);
const founderImage = computed(() => page.props.site?.founder?.image || '/images/clinic/founder-clinic.jpg');

defineProps({
    heroSlides: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
    featuredServices: {
        type: Array,
        default: () => [],
    },
    testimonials: {
        type: Array,
        default: () => [],
    },
    clinicVideos: {
        type: Array,
        default: () => [],
    },
    seo: {
        type: Object,
        default: () => ({}),
    },
});
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <!-- Hero & Factual Trust Strip -->
        <HeroSection :hero-slides="heroSlides" />

        <!-- 5 Treatment Categories Grid -->
        <ServicePillars :categories="categories" />

        <!-- Inside GlowByZee Video Showcase -->
        <VideoShowcase :videos="clinicVideos" />

        <!-- About Teaser (2-column with waist-up clinic portrait) -->
        <section class="py-16 sm:py-20 bg-[#FAF6F0] border-y border-gold-200/70">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-5 flex justify-center" data-aos="fade-right">
                    <div class="w-full max-w-sm rounded-3xl bg-white p-3 shadow-lg border border-gold-200/90">
                        <div class="w-full aspect-[4/5] rounded-2xl overflow-hidden bg-burgundy-50">
                            <img
                                :src="founderImage"
                                alt="GlowByZee Aesthetics Clinic Founder"
                                class="w-full h-full object-cover object-[center_12%]"
                            />
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7 text-center lg:text-left" data-aos="fade-up">
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">
                        About GlowByZee
                    </span>
                    <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800 leading-tight">
                        Personalised Self-Care in a Welcoming Environment
                    </h2>
                    <div class="mx-auto lg:mx-0 my-5 h-px w-16 bg-gold-500/70"></div>
                    <p class="text-base sm:text-lg text-burgundy-950/85 leading-relaxed">
                        {{ aboutCopy.intro[0] }}
                    </p>
                    <p class="mt-4 text-base text-burgundy-950/75 leading-relaxed">
                        {{ aboutCopy.intro[1] }}
                    </p>
                    <div class="mt-8">
                        <Link href="/about" class="btn-secondary inline-flex items-center gap-2 text-sm">
                            <span>Read Our Story</span>
                            <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs" />
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why GlowByZee (5 Values) -->
        <WhyChooseUs />

        <!-- What to Expect (Consultation-led Process) -->
        <ProcessSection />

        <!-- Approved Client Testimonials (hidden when empty) -->
        <Testimonials :items="testimonials" />

        <!-- Social Media Call-out (shown only when social links are configured in Settings) -->
        <section v-if="socials.length" class="py-14 bg-white border-t border-gold-200/60">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-gradient-to-r from-[#FBF5F5] via-[#FAF6F0] to-[#F5E6EA] border border-gold-200/80 p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6" data-aos="fade-up">
                    <div class="text-center md:text-left">
                        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">
                            <font-awesome-icon :icon="['fab', socials[0].icon]" class="text-base" />
                            <span>Follow Our Journey</span>
                        </span>
                        <h2 class="mt-2 font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                            Connect with Us Online
                        </h2>
                        <p class="mt-2 text-sm sm:text-base text-burgundy-950/75">
                            Explore treatment highlights and self-care updates across our official social channels.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-2.5 shrink-0">
                        <a
                            v-for="item in socials"
                            :key="item.key"
                            :href="item.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-primary inline-flex items-center gap-2 text-sm"
                        >
                            <font-awesome-icon :icon="['fab', item.icon]" class="text-base" />
                            <span>{{ item.label }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Closing CTA Banner -->
        <CallToAction />
    </div>
</template>
