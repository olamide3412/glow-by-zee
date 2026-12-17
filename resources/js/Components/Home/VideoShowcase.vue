<script setup>
import { ref } from 'vue';

const props = defineProps({
    videos: {
        type: Array,
        default: () => [],
    },
});

const videoRefs = ref([]);
const activeIndex = ref(null);

const setVideoRef = (el, idx) => {
    if (el) {
        videoRefs.value[idx] = el;
    }
};

const playVideo = (idx) => {
    videoRefs.value.forEach((vid, i) => {
        if (vid && i !== idx && !vid.paused) {
            vid.pause();
        }
    });

    const target = videoRefs.value[idx];
    if (target) {
        activeIndex.value = idx;
        target.play().catch(() => {});
    }
};

const handlePlay = (idx) => {
    activeIndex.value = idx;
    videoRefs.value.forEach((vid, i) => {
        if (vid && i !== idx && !vid.paused) {
            vid.pause();
        }
    });
};

const handlePause = (idx) => {
    if (activeIndex.value === idx) {
        activeIndex.value = null;
    }
};
</script>

<template>
    <section v-if="videos && videos.length > 0" class="py-16 sm:py-20 bg-[#FBF5F5] border-t border-gold-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto" data-aos="fade-up">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-burgundy-700">
                    Clinic Moments
                </span>
                <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-burgundy-800">
                    Inside GlowByZee
                </h2>
                <div class="mx-auto my-5 h-px w-16 bg-gold-500/70"></div>
                <p class="text-sm sm:text-base text-burgundy-950/75">
                    Step inside our calm, welcoming space for a closer look at GlowByZee Aesthetics Clinic.
                </p>
            </div>

            <!-- Horizontal swipeable on mobile, clean 3-column grid on tablet/desktop -->
            <div class="mt-12 flex overflow-x-auto snap-x snap-mandatory gap-4 pb-3 scrollbar-hide sm:grid sm:grid-cols-2 lg:grid-cols-3 sm:gap-6 sm:overflow-visible sm:pb-0">
                <div
                    v-for="(video, idx) in videos"
                    :key="video.src"
                    class="relative w-[76vw] max-w-[300px] shrink-0 snap-center sm:w-auto sm:max-w-none group rounded-3xl overflow-hidden bg-burgundy-950 border border-gold-200/90 shadow-md hover:shadow-xl transition-all duration-300 aspect-[4/5]"
                >
                    <video
                        :ref="(el) => setVideoRef(el, idx)"
                        :src="`${video.src}#t=0.1`"
                        class="w-full h-full object-cover"
                        preload="metadata"
                        playsinline
                        :controls="activeIndex === idx"
                        @play="handlePlay(idx)"
                        @pause="handlePause(idx)"
                        @ended="handlePause(idx)"
                    ></video>

                    <!-- Subtle gradient + custom play button overlay when paused -->
                    <button
                        v-if="activeIndex !== idx"
                        type="button"
                        @click="playVideo(idx)"
                        class="absolute inset-0 flex flex-col items-center justify-center bg-gradient-to-t from-burgundy-950/55 via-burgundy-950/15 to-transparent transition-colors group-hover:from-burgundy-950/65 cursor-pointer"
                        :aria-label="`Play video ${idx + 1}`"
                    >
                        <span class="w-16 h-16 rounded-full bg-white/95 text-burgundy-700 border-2 border-gold-300 shadow-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110 group-hover:bg-burgundy-700 group-hover:text-white group-hover:border-gold-200">
                            <font-awesome-icon :icon="['fas', 'play']" class="text-lg ml-0.5" />
                        </span>
                    </button>
                </div>
            </div>

            <p class="mt-4 text-center text-xs text-burgundy-950/55 sm:hidden">
                Swipe to view more videos
            </p>
        </div>
    </section>
</template>
