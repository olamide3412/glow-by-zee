<script setup>
import { computed } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import CallToAction from '@/Components/Home/CallToAction.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { aboutCopy, company, values } from '@/lib/glowContent';

defineOptions({ layout: Layout });

const page = usePage();
const founder = computed(() => page.props.site?.founder || {});
const founderImage = computed(() => founder.value.image || '/images/clinic/founder-clinic.jpg');
const hasFounder = computed(() => Boolean(founder.value.name || founder.value.bio));

defineProps({
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const breadcrumbs = [
    { label: 'Home', href: '/' },
    { label: 'About Us' },
];
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <PageHeroBanner
            title="About GlowByZee"
            badge="Beauty • Aesthetics • Wellness"
            :subtitle="company.taglines.descriptor"
            :breadcrumbs="breadcrumbs"
        />

        <!-- Intro Story with Waist-Up Framed Clinic Portrait -->
        <section class="py-16 sm:py-20 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-5 flex justify-center" data-aos="fade-right">
                    <div class="w-full max-w-sm rounded-3xl bg-[#FAF6F0] p-3 shadow-lg border border-gold-200/90">
                        <div class="w-full aspect-[4/5] rounded-2xl overflow-hidden bg-burgundy-50">
                            <img
                                :src="founderImage"
                                alt="GlowByZee Aesthetics Clinic Founder in the clinic"
                                class="w-full h-full object-cover object-[center_12%]"
                            />
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-5" data-aos="fade-up">
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">
                        Our Story
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800 leading-tight">
                        {{ company.taglines.primary }}
                    </h2>
                    <div class="h-px w-16 bg-gold-500/70"></div>
                    <p class="text-base sm:text-lg text-burgundy-950/85 leading-relaxed">
                        {{ aboutCopy.intro[0] }}
                    </p>
                    <p class="text-base text-burgundy-950/80 leading-relaxed">
                        {{ aboutCopy.intro[1] }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Mission & Vision -->
        <section class="py-16 bg-[#FAF6F0] border-y border-gold-200/70">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="rounded-3xl bg-white border border-gold-200/80 p-8 sm:p-10 shadow-2xs" data-aos="fade-up">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">Our Mission</span>
                    <h3 class="mt-3 font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                        Thoughtful, Personalised Care
                    </h3>
                    <div class="my-4 h-px w-12 bg-gold-500/70"></div>
                    <p class="text-sm sm:text-base text-burgundy-950/80 leading-relaxed">
                        {{ aboutCopy.mission }}
                    </p>
                </div>

                <div class="rounded-3xl bg-white border border-gold-200/80 p-8 sm:p-10 shadow-2xs" data-aos="fade-up" data-aos-delay="100">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">Our Vision</span>
                    <h3 class="mt-3 font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                        A Trusted UK Beauty &amp; Wellness Brand
                    </h3>
                    <div class="my-4 h-px w-12 bg-gold-500/70"></div>
                    <p class="text-sm sm:text-base text-burgundy-950/80 leading-relaxed">
                        {{ aboutCopy.vision }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Our Values -->
        <section class="py-16 sm:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto" data-aos="fade-up">
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">Our Values</span>
                    <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800">
                        Guided by Safety, Integrity &amp; Care
                    </h2>
                    <div class="mx-auto my-5 h-px w-16 bg-gold-500/70"></div>
                </div>

                <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                    <div
                        v-for="(value, idx) in values"
                        :key="value.title"
                        data-aos="fade-up"
                        :data-aos-delay="idx * 60"
                        class="rounded-2xl bg-[#FBF5F5] border border-gold-200/70 p-6 text-center"
                    >
                        <div class="mx-auto w-11 h-11 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700">
                            <font-awesome-icon :icon="['fas', value.icon]" />
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-semibold text-burgundy-800">{{ value.title }}</h3>
                        <p class="mt-2 text-sm text-burgundy-950/75 leading-relaxed">{{ value.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Approach, Quality & Safety, Who We Serve, Brand Promise -->
        <section class="py-16 bg-[#FBF5F5] border-t border-gold-200/70">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="rounded-2xl bg-white border border-gold-200/80 p-7" data-aos="fade-up">
                    <h3 class="font-serif text-2xl font-semibold text-burgundy-800">What Makes Us Different</h3>
                    <p class="mt-3 text-sm sm:text-base text-burgundy-950/80 leading-relaxed">
                        {{ aboutCopy.whatMakesUsDifferent }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-7" data-aos="fade-up" data-aos-delay="60">
                    <h3 class="font-serif text-2xl font-semibold text-burgundy-800">Our Commitment to Quality &amp; Safety</h3>
                    <p class="mt-3 text-sm sm:text-base text-burgundy-950/80 leading-relaxed">
                        {{ aboutCopy.qualityAndSafety }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-7" data-aos="fade-up" data-aos-delay="120">
                    <h3 class="font-serif text-2xl font-semibold text-burgundy-800">Who We Serve</h3>
                    <p class="mt-3 text-sm sm:text-base text-burgundy-950/80 leading-relaxed">
                        {{ aboutCopy.whoWeServe }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-7" data-aos="fade-up" data-aos-delay="180">
                    <h3 class="font-serif text-2xl font-semibold text-burgundy-800">Our Brand Promise</h3>
                    <p class="mt-3 text-sm sm:text-base text-burgundy-950/80 leading-relaxed">
                        {{ aboutCopy.brandPromise }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Optional Meet the Founder (shown only when configured in Settings) -->
        <section v-if="hasFounder" class="py-16 bg-white border-t border-gold-200/70">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-[#FAF6F0] border border-gold-200/80 p-8 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center" data-aos="fade-up">
                    <div v-if="founder.image" class="md:col-span-4 flex justify-center">
                        <img
                            :src="founder.image"
                            :alt="founder.name || 'Founder'"
                            class="w-48 h-56 sm:w-56 sm:h-64 rounded-2xl object-cover object-[center_12%] shadow-md border border-gold-200"
                        />
                    </div>
                    <div :class="founder.image ? 'md:col-span-8' : 'md:col-span-12'">
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">Meet the Founder</span>
                        <h2 v-if="founder.name" class="mt-2 font-serif text-3xl font-semibold text-burgundy-800">{{ founder.name }}</h2>
                        <p v-if="founder.title" class="text-sm font-medium text-burgundy-700/80 mt-0.5">{{ founder.title }}</p>
                        <div class="my-4 h-px w-14 bg-gold-500/70"></div>
                        <p v-if="founder.bio" class="text-sm sm:text-base text-burgundy-950/80 leading-relaxed whitespace-pre-line">{{ founder.bio }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partnerships -->
        <section class="py-14 bg-white border-t border-gold-200/70">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">Collaborations</span>
                <h2 class="mt-2 font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                    Professional Partnerships
                </h2>
                <p class="mt-3 text-sm sm:text-base text-burgundy-950/80 leading-relaxed">
                    {{ aboutCopy.partnerships }}
                </p>
                <div class="mt-6">
                    <Link href="/contact" class="btn-secondary inline-flex items-center gap-2 text-sm">
                        <span>Get in Touch</span>
                        <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs" />
                    </Link>
                </div>
            </div>
        </section>

        <CallToAction />
    </div>
</template>
