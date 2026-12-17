<script setup>
import { values } from '@/lib/glowContent';
</script>

<template>
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto" data-aos="fade-up">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">
                    Why GlowByZee
                </span>
                <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800">
                    Our Values &amp; Commitment to Care
                </h2>
                <div class="mx-auto my-5 h-px w-16 bg-gold-500/70"></div>
                <p class="text-sm sm:text-base text-burgundy-950/75">
                    Every visit is built on respect, clear communication and personalised attention.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                <div
                    v-for="(value, idx) in values"
                    :key="value.title"
                    data-aos="fade-up"
                    :data-aos-delay="idx * 70"
                    class="rounded-2xl bg-[#FBF5F5] border border-gold-200/70 p-6 text-center hover:shadow-md transition-shadow"
                >
                    <div class="mx-auto w-11 h-11 rounded-full bg-white border border-gold-200 flex items-center justify-center text-burgundy-700">
                        <font-awesome-icon :icon="['fas', value.icon]" />
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-burgundy-800">
                        {{ value.title }}
                    </h3>
                    <p class="mt-2 text-sm text-burgundy-950/75 leading-relaxed">
                        {{ value.description }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
