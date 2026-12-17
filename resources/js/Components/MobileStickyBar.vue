<script setup>
import { computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import { company } from '@/lib/glowContent';
import { generateWhatappLink } from '@/Utils/whatsappLinkGen';

const page = usePage();

const telHref = computed(() => {
    const raw = page.props.site?.phone_international || company.phoneInternational;
    return `tel:${raw}`;
});

const whatsappHref = computed(() => {
    const raw = page.props.site?.whatsapp || company.whatsappNumber;
    return generateWhatappLink(raw, "Hello GlowByZee, I'd like to book a consultation.");
});
</script>

<template>
    <div class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-gold-200 px-3 py-2 shadow-xl flex items-center justify-between gap-2">
        <a
            :href="telHref"
            class="flex-1 min-h-[44px] flex flex-col items-center justify-center py-1.5 px-2 rounded-xl bg-burgundy-50 hover:bg-burgundy-100 text-burgundy-800 text-xs font-medium transition"
            aria-label="Call GlowByZee Aesthetics Clinic"
        >
            <font-awesome-icon :icon="['fas', 'phone']" class="text-sm mb-0.5" />
            <span>Call</span>
        </a>

        <a
            :href="whatsappHref"
            target="_blank"
            rel="noopener noreferrer"
            class="flex-1 min-h-[44px] flex flex-col items-center justify-center py-1.5 px-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-medium transition"
            aria-label="Message GlowByZee on WhatsApp"
        >
            <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-base mb-0.5" />
            <span>WhatsApp</span>
        </a>

        <Link
            href="/book"
            class="flex-1 min-h-[44px] flex flex-col items-center justify-center py-1.5 px-2 rounded-xl bg-burgundy-700 hover:bg-burgundy-800 text-white text-xs font-semibold transition shadow-xs"
        >
            <font-awesome-icon :icon="['fas', 'calendar-check']" class="text-sm mb-0.5" />
            <span>Book</span>
        </Link>
    </div>
</template>
