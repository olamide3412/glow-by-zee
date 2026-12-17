<script setup>
import { processSteps } from '@/lib/glowContent';
</script>

<template>
    <section class="py-16 sm:py-20 bg-[#FAF6F0] border-t border-gold-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto" data-aos="fade-up">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">
                    Your Experience
                </span>
                <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800">
                    What to Expect
                </h2>
                <div class="mx-auto my-5 h-px w-16 bg-gold-500/70"></div>
                <p class="text-sm sm:text-base text-burgundy-950/75">
                    We want every visit to feel welcoming, respectful and tailored rather than one-size-fits-all.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div
                    v-for="(item, idx) in processSteps"
                    :key="item.step"
                    data-aos="fade-up"
                    :data-aos-delay="idx * 80"
                    class="rounded-2xl bg-white border border-gold-200/80 p-6 shadow-2xs"
                >
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-burgundy-50 border border-gold-200 font-serif text-lg font-semibold text-burgundy-700">
                        {{ item.step }}
                    </span>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-burgundy-800">
                        {{ item.title }}
                    </h3>
                    <p class="mt-2 text-sm text-burgundy-950/75 leading-relaxed">
                        {{ item.description }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
