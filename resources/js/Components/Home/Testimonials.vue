<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    items: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <!-- Full Testimonials Grid (when approved reviews exist) -->
    <section v-if="items && items.length > 0" class="py-16 sm:py-20 bg-white border-t border-gold-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto" data-aos="fade-up">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">
                    Client Experiences
                </span>
                <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800">
                    What Our Clients Say
                </h2>
                <div class="mx-auto my-5 h-px w-16 bg-gold-500/70"></div>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <article
                    v-for="item in items"
                    :key="item.id"
                    class="rounded-2xl bg-[#FBF5F5] border border-gold-200/80 p-6 flex flex-col justify-between"
                >
                    <div>
                        <div class="flex items-center gap-1 text-gold-500 text-xs mb-3">
                            <font-awesome-icon
                                v-for="n in (item.rating || 5)"
                                :key="n"
                                :icon="['fas', 'star']"
                            />
                        </div>
                        <p class="text-sm text-burgundy-950/85 leading-relaxed italic">
                            "{{ item.message }}"
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-gold-200/70">
                        <p class="text-sm font-semibold text-burgundy-800">{{ item.name }}</p>
                        <p v-if="item.occupation" class="text-xs text-burgundy-950/60">{{ item.occupation }}</p>
                    </div>
                </article>
            </div>

            <div class="mt-8 text-center">
                <Link href="/testimonials" class="btn-secondary inline-flex items-center gap-2 text-sm">
                    <span>Read More or Leave a Review</span>
                    <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs" />
                </Link>
            </div>
        </div>
    </section>

    <!-- Subtle Review Invitation Card (when 0 approved reviews exist yet) -->
    <section v-else class="py-12 bg-white border-t border-gold-200/60">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-[#FAF6F0] border border-gold-200/80 p-7 sm:p-9 flex flex-col md:flex-row items-center justify-between gap-6" data-aos="fade-up">
                <div class="text-center md:text-left">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-burgundy-700">
                        <font-awesome-icon :icon="['fas', 'star']" class="text-gold-500" />
                        <span>Client Feedback</span>
                    </span>
                    <h2 class="mt-2 font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">
                        Visited GlowByZee Recently?
                    </h2>
                    <p class="mt-1.5 text-sm sm:text-base text-burgundy-950/75 max-w-xl">
                        We'd love to hear about your experience. Your feedback helps us continue offering thoughtful, personalised care.
                    </p>
                </div>
                <Link
                    href="/testimonials"
                    class="btn-secondary inline-flex items-center gap-2 text-sm shrink-0"
                >
                    <span>Leave a Review</span>
                    <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-xs" />
                </Link>
            </div>
        </div>
    </section>
</template>
