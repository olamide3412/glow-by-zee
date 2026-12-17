<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import FlashMessages from '@/Components/FlashMessages.vue';
import Logo from '../../images/logo.png';

const siteLogo = computed(() => usePage().props.site?.logo_url || Logo);

const isSidebarOpen = ref(false);
const isMobile = ref(false);

const checkScreenSize = () => {
    if (typeof window !== 'undefined') {
        const mobile = window.innerWidth < 1024;
        isMobile.value = mobile;
        if (!mobile) {
            isSidebarOpen.value = true;
        }
    }
};

onMounted(() => {
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
});

onUnmounted(() => {
    window.removeEventListener('resize', checkScreenSize);
});

router.on('navigate', () => {
    if (isMobile.value) {
        isSidebarOpen.value = false;
    }
});

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};
</script>

<template>
    <div class="flex h-screen bg-[#FAF6F0] font-sans overflow-hidden">
        <FlashMessages />

        <!-- Mobile Backdrop -->
        <transition
            enter-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="isSidebarOpen"
                @click="isSidebarOpen = false"
                class="fixed inset-0 bg-burgundy-950/50 backdrop-blur-xs z-40 lg:hidden"
                aria-hidden="true"
            />
        </transition>

        <!-- Sidebar -->
        <aside
            :class="[
                'bg-white text-burgundy-950 shadow-lg border-r border-gold-200/70 transition-all duration-300 ease-in-out flex flex-col',
                isMobile
                    ? ['fixed inset-y-0 left-0 w-64 z-50', isSidebarOpen ? 'translate-x-0' : '-translate-x-full']
                    : ['relative z-20', isSidebarOpen ? 'w-64' : 'w-20']
            ]"
        >
            <div class="flex items-center justify-between h-16 border-b border-gold-200/60 px-4">
                <Link href="/dashboard" class="flex items-center gap-2.5" v-if="isSidebarOpen || isMobile">
                    <img :src="siteLogo" alt="GlowByZee Aesthetics Clinic" class="h-9 w-auto object-contain" />
                </Link>
                <Link v-else href="/dashboard" class="mx-auto">
                    <img :src="siteLogo" alt="GlowByZee" class="w-8 h-8 object-contain" />
                </Link>

                <button
                    type="button"
                    @click="isSidebarOpen = false"
                    class="lg:hidden flex items-center justify-center w-8 h-8 rounded-lg text-burgundy-800 bg-burgundy-50 hover:bg-burgundy-100"
                    aria-label="Close sidebar"
                >
                    <font-awesome-icon :icon="['fas', 'xmark']" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
                <Link
                    :href="route('dashboard')"
                    class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors"
                    :class="$page.url === '/dashboard' ? 'bg-burgundy-700 text-white' : 'text-burgundy-950/80 hover:bg-burgundy-50'"
                >
                    <font-awesome-icon :icon="['fas', 'gauge-high']" class="w-5 shrink-0" />
                    <span class="ml-3" v-show="isSidebarOpen || isMobile">Dashboard</span>
                </Link>

                <Link
                    :href="route('admin.blog.index')"
                    class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors"
                    :class="$page.url.startsWith('/admin/blog') ? 'bg-burgundy-700 text-white' : 'text-burgundy-950/80 hover:bg-burgundy-50'"
                >
                    <font-awesome-icon :icon="['fas', 'book-open']" class="w-5 shrink-0" />
                    <span class="ml-3" v-show="isSidebarOpen || isMobile">Journal / Blog</span>
                </Link>

                <Link
                    :href="route('admin.testimonials.index')"
                    class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors"
                    :class="$page.url.startsWith('/admin/testimonials') ? 'bg-burgundy-700 text-white' : 'text-burgundy-950/80 hover:bg-burgundy-50'"
                >
                    <font-awesome-icon :icon="['fas', 'star']" class="w-5 shrink-0" />
                    <span class="ml-3" v-show="isSidebarOpen || isMobile">Testimonials</span>
                </Link>

                <Link
                    :href="route('admin.settings.index')"
                    class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors"
                    :class="$page.url.startsWith('/admin/settings') ? 'bg-burgundy-700 text-white' : 'text-burgundy-950/80 hover:bg-burgundy-50'"
                >
                    <font-awesome-icon :icon="['fas', 'globe']" class="w-5 shrink-0" />
                    <span class="ml-3" v-show="isSidebarOpen || isMobile">Site Settings</span>
                </Link>

                <Link
                    :href="route('admin.profile.edit')"
                    class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors"
                    :class="$page.url.startsWith('/admin/profile') ? 'bg-burgundy-700 text-white' : 'text-burgundy-950/80 hover:bg-burgundy-50'"
                >
                    <font-awesome-icon :icon="['fas', 'user']" class="w-5 shrink-0" />
                    <span class="ml-3" v-show="isSidebarOpen || isMobile">Profile</span>
                </Link>

                <div class="pt-4 mt-4 border-t border-gold-200/70">
                    <Link
                        href="/"
                        class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium text-burgundy-700 hover:bg-burgundy-50 transition-colors"
                    >
                        <font-awesome-icon :icon="['fas', 'arrow-left']" class="w-5 shrink-0" />
                        <span class="ml-3" v-show="isSidebarOpen || isMobile">View Public Site</span>
                    </Link>
                </div>
            </nav>

            <div class="p-3 border-t border-gold-200/60">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-sm font-medium text-burgundy-800 hover:bg-burgundy-50 transition-colors"
                >
                    <font-awesome-icon :icon="['fas', 'lock']" />
                    <span v-show="isSidebarOpen || isMobile">Log Out</span>
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <header class="h-16 bg-white border-b border-gold-200/70 px-4 sm:px-6 flex items-center justify-between shrink-0">
                <button
                    type="button"
                    @click="toggleSidebar"
                    class="w-10 h-10 rounded-xl flex items-center justify-center text-burgundy-800 hover:bg-burgundy-50 transition-colors"
                    aria-label="Toggle sidebar"
                >
                    <font-awesome-icon :icon="['fas', 'bars']" />
                </button>
                <div class="text-sm text-burgundy-950/80 font-medium">
                    {{ $page.props.auth?.user?.name || 'Admin' }}
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
