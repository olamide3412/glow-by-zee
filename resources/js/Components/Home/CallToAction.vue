<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { company } from '@/lib/glowContent';
import { generateWhatappLink } from '@/Utils/whatsappLinkGen';

const page = usePage();
const whatsappHref = computed(() =>
    generateWhatappLink(
        page.props.site?.whatsapp || company.whatsappNumber,
        "Hello GlowByZee, I'd like to book a consultation."
    )
);
</script>

<template>
    <section class="py-16 sm:py-20 bg-gradient-to-br from-burgundy-700 via-burgundy-800 to-burgundy-900 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <span class="text-xs font-semibold uppercase tracking-[0.22em] text-gold-200">
                GlowByZee Aesthetics Clinic
            </span>
            <h2 class="mt-4 font-serif text-3xl sm:text-4xl lg:text-5xl font-semibold text-white leading-tight">
                {{ company.taglines.closing }}
            </h2>
            <div class="mx-auto my-6 h-px w-20 bg-gold-400/70"></div>
            <p class="text-sm sm:text-base text-burgundy-100/90 max-w-xl mx-auto">
                Ready to explore personalised treatments tailored to your goals? Book a consultation or message us directly.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <Link
                    href="/book"
                    class="w-full sm:w-auto px-8 py-3.5 rounded-full bg-white text-burgundy-800 hover:bg-burgundy-50 font-semibold text-sm transition-colors shadow-md"
                >
                    Book a Consultation
                </Link>
                <a
                    :href="whatsappHref"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="w-full sm:w-auto px-8 py-3.5 rounded-full border border-gold-200/70 text-white hover:bg-white/10 font-medium text-sm inline-flex items-center justify-center gap-2 transition-colors"
                >
                    <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-base text-gold-200" />
                    <span>Message on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
</template>
