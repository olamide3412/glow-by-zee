<script setup>
import { ref } from 'vue';
import Layout from '@/Layouts/Layout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import PageHeroBanner from '@/Components/Common/PageHeroBanner.vue';
import { Link, useForm } from '@inertiajs/vue3';

defineOptions({ layout: Layout });

defineProps({
    testimonials: {
        type: Object,
        default: () => ({ data: [], links: [] }),
    },
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const submitted = ref(false);

const form = useForm({
    name: '',
    occupation: '',
    rating: 5,
    message: '',
    b_field: '',
});

const submit = () => {
    submitted.value = false;
    form.post('/testimonials', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            submitted.value = true;
        },
    });
};

const breadcrumbs = [
    { label: 'Home', href: '/' },
    { label: 'Client Reviews' },
];
</script>

<template>
    <SeoHead :seo="seo" />

    <div>
        <PageHeroBanner
            title="Client Reviews"
            badge="Testimonials"
            subtitle="Read approved client experiences or share your own feedback with GlowByZee Aesthetics Clinic."
            :breadcrumbs="breadcrumbs"
        />

        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
                <!-- Approved Reviews Grid -->
                <div v-if="testimonials.data && testimonials.data.length" class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <article
                            v-for="item in testimonials.data"
                            :key="item.id"
                            class="rounded-2xl bg-[#FBF5F5] border border-gold-200/80 p-6 flex flex-col justify-between shadow-2xs"
                        >
                            <div>
                                <div class="flex items-center gap-1 text-gold-500 text-xs mb-3" :aria-label="`${item.rating || 5} out of 5 stars`">
                                    <font-awesome-icon v-for="n in (item.rating || 5)" :key="n" :icon="['fas', 'star']" />
                                </div>
                                <p class="text-sm sm:text-base text-burgundy-950/85 leading-relaxed italic">"{{ item.message }}"</p>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gold-200/70">
                                <p class="text-sm font-semibold text-burgundy-800">{{ item.name }}</p>
                                <p v-if="item.occupation" class="text-xs text-burgundy-950/60">{{ item.occupation }}</p>
                            </div>
                        </article>
                    </div>

                    <!-- Pagination -->
                    <div v-if="testimonials.links && testimonials.links.length > 3" class="flex items-center justify-center flex-wrap gap-2">
                        <template v-for="link in testimonials.links" :key="link.label">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors"
                                :class="link.active ? 'bg-burgundy-700 text-white border-burgundy-700' : 'bg-white text-burgundy-800 border-gold-200 hover:bg-burgundy-50'"
                                v-html="link.label"
                            />
                            <span
                                v-else
                                class="px-3.5 py-2 rounded-full text-xs text-stone-400 border border-stone-200"
                                v-html="link.label"
                            />
                        </template>
                    </div>
                </div>

                <!-- Empty State (no fake reviews) -->
                <div v-else class="text-center max-w-xl mx-auto py-4">
                    <p class="text-sm sm:text-base text-burgundy-950/70">
                        No reviews have been published yet. Visited us recently? We would love to hear about your experience below.
                    </p>
                </div>

                <!-- Submit Review Form (moderated before publishing) -->
                <form @submit.prevent="submit" class="rounded-3xl bg-[#FAF6F0] border border-gold-200/90 p-7 sm:p-9 space-y-5 max-w-2xl mx-auto">
                    <input v-model="form.b_field" type="text" name="b_field" class="hidden" tabindex="-1" autocomplete="off" />

                    <div v-if="submitted" class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 flex items-start gap-2.5">
                        <font-awesome-icon :icon="['fas', 'circle-check']" class="mt-0.5 shrink-0" />
                        <span>Thank you! Your review has been submitted and is awaiting approval.</span>
                    </div>

                    <div>
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-burgundy-800">Share Your Experience</h2>
                        <p class="text-sm text-burgundy-950/70 mt-1">Submitted reviews are checked and approved by our team before being published.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="rev-name">Your Name *</label>
                            <input id="rev-name" v-model="form.name" type="text" required placeholder="e.g. Sarah M." class="mt-1.5" />
                            <p v-if="form.errors.name" class="error">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label for="rev-rating">Rating *</label>
                            <select id="rev-rating" v-model="form.rating" class="mt-1.5">
                                <option :value="5">5 Stars</option>
                                <option :value="4">4 Stars</option>
                                <option :value="3">3 Stars</option>
                                <option :value="2">2 Stars</option>
                                <option :value="1">1 Star</option>
                            </select>
                            <p v-if="form.errors.rating" class="error">{{ form.errors.rating }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="rev-occupation">Treatment Visited For (Optional)</label>
                            <input id="rev-occupation" v-model="form.occupation" type="text" placeholder="e.g. Facial Therapy, Wood Therapy" class="mt-1.5" />
                            <p v-if="form.errors.occupation" class="error">{{ form.errors.occupation }}</p>
                        </div>
                    </div>

                    <div>
                        <label for="rev-message">Your Review *</label>
                        <textarea
                            id="rev-message"
                            v-model="form.message"
                            rows="4"
                            required
                            minlength="20"
                            placeholder="Tell us about your visit (at least 20 characters)..."
                            class="mt-1.5"
                        ></textarea>
                        <p v-if="form.errors.message" class="error">{{ form.errors.message }}</p>
                    </div>

                    <button type="submit" :disabled="form.processing" class="btn-primary text-sm px-8 py-3">
                        {{ form.processing ? 'Submitting...' : 'Submit Review' }}
                    </button>
                </form>
            </div>
        </section>
    </div>
</template>
