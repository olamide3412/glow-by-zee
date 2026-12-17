<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
});
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Dashboard" />

        <div class="space-y-6">
            <div>
                <h1 class="font-serif text-3xl font-semibold text-burgundy-800">GlowByZee Dashboard</h1>
                <p class="text-sm text-burgundy-950/70 mt-1">Manage your clinic settings, journal posts and client testimonials.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="rounded-2xl bg-white border border-gold-200/80 p-6 shadow-2xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Pending Bookings</p>
                    <p class="mt-2 font-serif text-4xl font-semibold text-burgundy-900">{{ stats.pending_bookings ?? 0 }}</p>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-6 shadow-2xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Contact Enquiries</p>
                    <p class="mt-2 font-serif text-4xl font-semibold text-burgundy-900">{{ stats.contact_messages ?? 0 }}</p>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-6 shadow-2xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Published Treatments</p>
                    <p class="mt-2 font-serif text-4xl font-semibold text-burgundy-900">{{ stats.published_services ?? 0 }}</p>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-6 shadow-2xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Journal Posts</p>
                    <p class="mt-2 font-serif text-4xl font-semibold text-burgundy-900">{{ stats.blog_posts ?? 0 }}</p>
                    <Link :href="route('admin.blog.index')" class="mt-3 inline-block text-xs font-semibold text-burgundy-700 hover:underline">Manage posts →</Link>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-6 shadow-2xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Testimonials</p>
                    <p class="mt-2 font-serif text-4xl font-semibold text-burgundy-900">{{ stats.testimonials ?? 0 }}</p>
                    <Link :href="route('admin.testimonials.index')" class="mt-3 inline-block text-xs font-semibold text-burgundy-700 hover:underline">Review submissions →</Link>
                </div>

                <div class="rounded-2xl bg-white border border-gold-200/80 p-6 shadow-2xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Site Settings</p>
                    <p class="mt-2 text-sm text-burgundy-950/75">Update contact details, logo and social links.</p>
                    <Link :href="route('admin.settings.index')" class="mt-3 inline-block text-xs font-semibold text-burgundy-700 hover:underline">Open settings →</Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
