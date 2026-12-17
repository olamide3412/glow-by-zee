<script setup>
import { usePage } from '@inertiajs/vue3';
import { generateWhatappLink } from '@/Utils/whatsappLinkGen';
import { computed } from 'vue';
import { company } from '@/lib/glowContent';

const page = usePage();

const whatsappLink = computed(() => {
    const raw = page.props.site?.whatsapp || company.whatsappNumber;
    const cleanPhone = String(raw).replace(/[^0-9]/g, '');
    return generateWhatappLink(cleanPhone, "Hello GlowByZee, I'd like to book a consultation.");
});
</script>

<template>
    <a
        :href="whatsappLink"
        target="_blank"
        rel="noopener noreferrer"
        class="hidden md:flex fixed right-6 bottom-6 z-50 items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-3 rounded-full shadow-lg transition-all duration-300 hover:scale-105 group"
        aria-label="Chat with GlowByZee on WhatsApp"
    >
        <font-awesome-icon :icon="['fab', 'whatsapp']" class="text-xl" />
        <span class="max-w-0 overflow-hidden group-hover:max-w-xs transition-all duration-300 whitespace-nowrap font-medium text-sm">
            WhatsApp Us
        </span>
    </a>
</template>
