<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const mobileOpen = ref(false);
const treatmentsDropdownOpen = ref(false);
const mobileTreatmentsOpen = ref(false);

const site = computed(() => page.props.site || {});
const serviceCategories = computed(() => page.props.nav?.service_categories || []);
const hasBlogPosts = computed(() => Boolean(page.props.nav?.has_blog_posts));
const socials = computed(() => site.value.socials || []);
const logoUrl = computed(() => site.value.logo_url || '/images/logo.png');
const phone = computed(() => site.value.phone || '');
const telHref = computed(() => site.value.phone_international ? `tel:${site.value.phone_international}` : '');

const isCurrent = (path) => {
    if (path === '/') return page.url === '/';
    return page.url.startsWith(path);
};

const closeMobile = () => {
    mobileOpen.value = false;
    mobileTreatmentsOpen.value = false;
};
</script>

<template>
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-gold-200/80 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px] sm:h-[80px]">
                <!-- Brand Logo (always on white background) -->
                <Link href="/" class="flex items-center gap-3 shrink-0 py-1" @click="closeMobile">
                    <img
                        :src="logoUrl"
                        alt="GlowByZee Aesthetics Clinic"
                        class="h-12 sm:h-14 w-auto object-contain"
                    />
                </Link>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-7" aria-label="Main navigation">
                    <Link
                        href="/"
                        class="text-sm font-medium transition-colors py-2"
                        :class="isCurrent('/') ? 'text-burgundy-700 font-semibold' : 'text-burgundy-950/80 hover:text-burgundy-700'"
                    >
                        Home
                    </Link>

                    <Link
                        href="/about"
                        class="text-sm font-medium transition-colors py-2"
                        :class="isCurrent('/about') ? 'text-burgundy-700 font-semibold' : 'text-burgundy-950/80 hover:text-burgundy-700'"
                    >
                        About
                    </Link>

                    <!-- Treatments Dropdown -->
                    <div
                        class="relative"
                        @mouseenter="treatmentsDropdownOpen = true"
                        @mouseleave="treatmentsDropdownOpen = false"
                    >
                        <Link
                            href="/services"
                            class="inline-flex items-center gap-1.5 text-sm font-medium transition-colors py-2"
                            :class="isCurrent('/services') ? 'text-burgundy-700 font-semibold' : 'text-burgundy-950/80 hover:text-burgundy-700'"
                        >
                            <span>Treatments</span>
                            <font-awesome-icon
                                :icon="['fas', 'chevron-down']"
                                class="text-[10px] transition-transform duration-200"
                                :class="treatmentsDropdownOpen ? 'rotate-180' : ''"
                            />
                        </Link>

                        <transition
                            enter-active-class="transition ease-out duration-150"
                            enter-from-class="opacity-0 translate-y-1"
                            enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition ease-in duration-100"
                            leave-from-class="opacity-100 translate-y-0"
                            leave-to-class="opacity-0 translate-y-1"
                        >
                            <div
                                v-if="treatmentsDropdownOpen && serviceCategories.length"
                                class="absolute left-1/2 -translate-x-1/2 top-full pt-2 w-[620px] max-w-[90vw]"
                            >
                                <div class="bg-white rounded-2xl shadow-xl border border-gold-200/90 p-5 grid grid-cols-2 gap-5">
                                    <div v-for="category in serviceCategories" :key="category.id" class="space-y-1.5">
                                        <Link
                                            :href="`/services#${category.slug}`"
                                            class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-burgundy-700 hover:text-burgundy-800"
                                            @click="treatmentsDropdownOpen = false"
                                        >
                                            <font-awesome-icon v-if="category.icon" :icon="['fas', category.icon]" class="text-rose-accent" />
                                            <span>{{ category.name }}</span>
                                        </Link>
                                        <ul class="space-y-1 pl-1">
                                            <li v-for="svc in category.services" :key="svc.id">
                                                <Link
                                                    :href="`/services/${svc.slug}`"
                                                    class="block text-sm text-burgundy-950/80 hover:text-burgundy-700 py-0.5 transition-colors"
                                                    @click="treatmentsDropdownOpen = false"
                                                >
                                                    {{ svc.name }}
                                                </Link>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-span-2 pt-3 border-t border-gold-200/70 flex items-center justify-between">
                                        <Link
                                            href="/services"
                                            class="text-sm font-semibold text-burgundy-700 hover:text-burgundy-800 inline-flex items-center gap-1.5"
                                            @click="treatmentsDropdownOpen = false"
                                        >
                                            <span>View all treatments</span>
                                            <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs" />
                                        </Link>
                                        <span class="text-xs text-burgundy-950/60">Adults only · Consultation required</span>
                                    </div>
                                </div>
                            </div>
                        </transition>
                    </div>

                    <Link
                        v-if="hasBlogPosts"
                        href="/blog"
                        class="text-sm font-medium transition-colors py-2"
                        :class="isCurrent('/blog') ? 'text-burgundy-700 font-semibold' : 'text-burgundy-950/80 hover:text-burgundy-700'"
                    >
                        Journal
                    </Link>

                    <Link
                        href="/book"
                        class="text-sm font-medium transition-colors py-2"
                        :class="isCurrent('/book') ? 'text-burgundy-700 font-semibold' : 'text-burgundy-950/80 hover:text-burgundy-700'"
                    >
                        Book
                    </Link>

                    <Link
                        href="/contact"
                        class="text-sm font-medium transition-colors py-2"
                        :class="isCurrent('/contact') ? 'text-burgundy-700 font-semibold' : 'text-burgundy-950/80 hover:text-burgundy-700'"
                    >
                        Contact
                    </Link>
                </nav>

                <!-- Desktop Right Actions -->
                <div class="hidden lg:flex items-center gap-2">
                    <a
                        v-for="item in socials.slice(0, 3)"
                        :key="item.key"
                        :href="item.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-9 h-9 rounded-full flex items-center justify-center text-burgundy-700 hover:bg-burgundy-50 transition-colors"
                        :aria-label="`Follow GlowByZee on ${item.label}`"
                        :title="item.label"
                    >
                        <font-awesome-icon :icon="['fab', item.icon]" class="text-base" />
                    </a>

                    <Link
                        href="/book"
                        class="btn-primary text-sm inline-flex items-center gap-2 ml-1"
                    >
                        <span>Book a Consultation</span>
                    </Link>
                </div>

                <!-- Mobile Menu Toggle -->
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-full text-burgundy-800 hover:bg-burgundy-50 transition-colors"
                    :aria-expanded="mobileOpen"
                    aria-label="Toggle navigation menu"
                >
                    <font-awesome-icon :icon="['fas', mobileOpen ? 'xmark' : 'bars']" class="text-xl" />
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div v-if="mobileOpen" class="lg:hidden bg-white border-t border-gold-200/80 shadow-xl max-h-[82vh] overflow-y-auto">
                <div class="px-4 py-5 space-y-1">
                    <Link
                        href="/"
                        @click="closeMobile"
                        class="block px-4 py-3 rounded-xl text-base font-medium"
                        :class="isCurrent('/') ? 'bg-burgundy-50 text-burgundy-700 font-semibold' : 'text-burgundy-950 hover:bg-burgundy-50/60'"
                    >
                        Home
                    </Link>

                    <Link
                        href="/about"
                        @click="closeMobile"
                        class="block px-4 py-3 rounded-xl text-base font-medium"
                        :class="isCurrent('/about') ? 'bg-burgundy-50 text-burgundy-700 font-semibold' : 'text-burgundy-950 hover:bg-burgundy-50/60'"
                    >
                        About
                    </Link>

                    <div>
                        <div class="flex items-center justify-between">
                            <Link
                                href="/services"
                                @click="closeMobile"
                                class="flex-1 px-4 py-3 rounded-xl text-base font-medium"
                                :class="isCurrent('/services') ? 'bg-burgundy-50 text-burgundy-700 font-semibold' : 'text-burgundy-950 hover:bg-burgundy-50/60'"
                            >
                                Treatments
                            </Link>
                            <button
                                v-if="serviceCategories.length"
                                type="button"
                                @click="mobileTreatmentsOpen = !mobileTreatmentsOpen"
                                class="w-11 h-11 flex items-center justify-center text-burgundy-700 rounded-xl hover:bg-burgundy-50"
                                aria-label="Expand treatments menu"
                            >
                                <font-awesome-icon
                                    :icon="['fas', 'chevron-down']"
                                    class="text-xs transition-transform"
                                    :class="mobileTreatmentsOpen ? 'rotate-180' : ''"
                                />
                            </button>
                        </div>

                        <div v-if="mobileTreatmentsOpen" class="pl-5 pr-3 pb-2 space-y-3">
                            <div v-for="category in serviceCategories" :key="category.id" class="pt-2">
                                <p class="text-xs font-semibold uppercase tracking-wider text-burgundy-700 mb-1">
                                    {{ category.name }}
                                </p>
                                <div class="space-y-1">
                                    <Link
                                        v-for="svc in category.services"
                                        :key="svc.id"
                                        :href="`/services/${svc.slug}`"
                                        @click="closeMobile"
                                        class="block py-1.5 text-sm text-burgundy-950/80 hover:text-burgundy-700"
                                    >
                                        {{ svc.name }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <Link
                        v-if="hasBlogPosts"
                        href="/blog"
                        @click="closeMobile"
                        class="block px-4 py-3 rounded-xl text-base font-medium text-burgundy-950 hover:bg-burgundy-50/60"
                    >
                        Journal
                    </Link>

                    <Link
                        href="/book"
                        @click="closeMobile"
                        class="block px-4 py-3 rounded-xl text-base font-medium"
                        :class="isCurrent('/book') ? 'bg-burgundy-50 text-burgundy-700 font-semibold' : 'text-burgundy-950 hover:bg-burgundy-50/60'"
                    >
                        Book
                    </Link>

                    <Link
                        href="/contact"
                        @click="closeMobile"
                        class="block px-4 py-3 rounded-xl text-base font-medium"
                        :class="isCurrent('/contact') ? 'bg-burgundy-50 text-burgundy-700 font-semibold' : 'text-burgundy-950 hover:bg-burgundy-50/60'"
                    >
                        Contact
                    </Link>

                    <div class="pt-4 mt-3 border-t border-gold-200/80 space-y-3">
                        <Link
                            href="/book"
                            @click="closeMobile"
                            class="btn-primary w-full text-center block text-sm"
                        >
                            Book a Consultation
                        </Link>
                        <div class="flex items-center justify-center flex-wrap gap-4 text-sm text-burgundy-800">
                            <a v-if="phone && telHref" :href="telHref" class="inline-flex items-center gap-1.5 py-1">
                                <font-awesome-icon :icon="['fas', 'phone']" class="text-xs" />
                                <span>{{ phone }}</span>
                            </a>
                            <a
                                v-for="item in socials"
                                :key="item.key"
                                :href="item.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 py-1"
                            >
                                <font-awesome-icon :icon="['fab', item.icon]" />
                                <span>{{ item.label }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </transition>
    </header>
</template>
