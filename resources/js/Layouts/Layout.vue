<script setup>
import { onMounted, nextTick } from 'vue';
import { router } from '@inertiajs/vue3';
import AOS from 'aos';
import Navbar from '@/Components/Navigations/Navbar.vue';
import WhatsAppButton from '@/Components/WhatsAppButton.vue';
import Footer from '@/Components/Footer.vue';
import FlashMessages from '../Components/FlashMessages.vue';
import RouteLoader from '@/Components/Common/RouteLoader.vue';
import MobileStickyBar from '@/Components/MobileStickyBar.vue';

onMounted(() => {
    AOS.refresh();
    router.on('navigate', () => {
        nextTick(() => {
            setTimeout(() => {
                AOS.refreshHard();
            }, 50);
        });
    });
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-white font-sans text-[#2B2226] antialiased selection:bg-blush selection:text-burgundy-900">
        <RouteLoader />
        <Navbar />

        <main class="flex-1 pt-[72px] sm:pt-[80px]">
            <slot />
            <WhatsAppButton />
            <MobileStickyBar />
        </main>

        <Footer />
        <FlashMessages />
    </div>
</template>
