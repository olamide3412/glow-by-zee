<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ImageUpload from '@/Components/ImageUpload.vue';

const props = defineProps({
    settings: Object,
});

const form = useForm({
    site_logo_url: props.settings?.site_logo_url ?? '',
    company_name: props.settings?.company_name ?? 'GlowByZee Aesthetics Clinic',
    website_url: props.settings?.website_url ?? '',
    phone: props.settings?.phone ?? '',
    whatsapp: props.settings?.whatsapp ?? '',
    email: props.settings?.email ?? '',
    notification_email: props.settings?.notification_email ?? '',
    address: props.settings?.address ?? 'United Kingdom',
    hours: props.settings?.hours ?? '',
    // Social links (blank = hidden on public site)
    instagram_url: props.settings?.instagram_url ?? '',
    facebook_url: props.settings?.facebook_url ?? '',
    tiktok_url: props.settings?.tiktok_url ?? '',
    twitter_url: props.settings?.twitter_url ?? '',
    youtube_url: props.settings?.youtube_url ?? '',
    linkedin_url: props.settings?.linkedin_url ?? '',
    // Legal & Clinical
    legal_entity_name: props.settings?.legal_entity_name ?? '',
    company_number: props.settings?.company_number ?? '',
    vat_number: props.settings?.vat_number ?? '',
    practitioner_note: props.settings?.practitioner_note ?? '',
    // Founder (optional)
    about_founder_name: props.settings?.about_founder_name ?? '',
    about_founder_title: props.settings?.about_founder_title ?? '',
    about_founder_bio: props.settings?.about_founder_bio ?? '',
    about_founder_image: props.settings?.about_founder_image ?? '',
    // Media & Brochure
    hero_slides: (props.settings?.hero_slides ?? []).map((slide, idx) => ({
        id: slide.id ?? `slide-${Date.now()}-${idx}-${Math.random()}`,
        type: slide.type || 'link',
        value: slide.value || '',
    })),
    blog_banner_url: props.settings?.blog_banner_url ?? '',
    enable_company_profile_download: props.settings?.enable_company_profile_download ?? true,
    company_profile_url: props.settings?.company_profile_url ?? '/docs/glowbyzee-company-profile.pdf',
    company_profile_file: null,
});

const addSlide = () => {
    form.hero_slides.push({
        id: `slide-${Date.now()}-${Math.random()}`,
        type: 'upload',
        value: '',
    });
};

const removeSlide = (index) => {
    form.hero_slides.splice(index, 1);
};

const onPdfFileSelected = (e) => {
    form.company_profile_file = e.target.files[0] || null;
};

const saveSettings = () => {
    form.post(route('admin.settings.update'), {
        preserveScroll: true,
        onSuccess: (page) => {
            if (page.props.settings?.company_profile_url !== undefined) {
                form.company_profile_url = page.props.settings.company_profile_url;
            }
            form.company_profile_file = null;
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Site Settings" />

        <div class="max-w-4xl space-y-6 pb-12">
            <div>
                <h1 class="font-serif text-3xl font-semibold text-burgundy-800">Site Settings</h1>
                <p class="text-sm text-burgundy-950/70 mt-1">
                    Configure clinic contact details, address, opening hours, social media links, legal info, founder profile, and photos. Any optional field left blank stays hidden on the public website.
                </p>
            </div>

            <form @submit.prevent="saveSettings" class="space-y-6">
                <!-- 1. Brand & Logo -->
                <div class="bg-white rounded-2xl shadow-2xs border border-gold-200/80 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gold-200/60 bg-[#FAF6F0]">
                        <h2 class="font-serif text-xl font-semibold text-burgundy-800">Brand &amp; Logo</h2>
                        <p class="text-xs text-burgundy-950/65">Upload a custom transparent PNG/SVG logo or leave blank to use the default GlowByZee logo.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div class="max-w-md">
                            <ImageUpload v-model="form.site_logo_url" label="Clinic Logo (PNG, SVG, or JPG)" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="company_name">Clinic / Brand Name</label>
                                <input id="company_name" v-model="form.company_name" type="text" placeholder="GlowByZee Aesthetics Clinic" class="mt-1" />
                            </div>
                            <div>
                                <label for="website_url">Website Domain (Optional)</label>
                                <input id="website_url" v-model="form.website_url" type="url" placeholder="https://glowbyzee.co.uk" class="mt-1" />
                                <p v-if="form.errors.website_url" class="error">{{ form.errors.website_url }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Contact, Address, Hours & Form Notifications -->
                <div class="bg-white rounded-2xl shadow-2xs border border-gold-200/80 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gold-200/60 bg-[#FAF6F0]">
                        <h2 class="font-serif text-xl font-semibold text-burgundy-800">Contact, Location &amp; Opening Hours</h2>
                        <p class="text-xs text-burgundy-950/65">Shown across the header, footer, contact page, booking flow, and mobile sticky bar.</p>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone">Phone Number</label>
                            <input id="phone" v-model="form.phone" type="text" placeholder="07450031259" class="mt-1" />
                        </div>
                        <div>
                            <label for="whatsapp">WhatsApp Number (with country code)</label>
                            <input id="whatsapp" v-model="form.whatsapp" type="text" placeholder="+447450031259" class="mt-1" />
                        </div>
                        <div>
                            <label for="email">Public Contact Email</label>
                            <input id="email" v-model="form.email" type="email" placeholder="glowbyzeeglitz@gmail.com" class="mt-1" />
                            <p v-if="form.errors.email" class="error">{{ form.errors.email }}</p>
                        </div>
                        <div>
                            <label for="notification_email">Form Notification Recipient Email</label>
                            <input id="notification_email" v-model="form.notification_email" type="email" placeholder="glowbyzeeglitz@gmail.com" class="mt-1" />
                            <p class="text-xs text-burgundy-950/55 mt-1">Receives contact enquiries and consultation booking alerts.</p>
                            <p v-if="form.errors.notification_email" class="error">{{ form.errors.notification_email }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address">Business Address / City / Postcode</label>
                            <input id="address" v-model="form.address" type="text" placeholder="e.g. United Kingdom (or full street address & postcode)" class="mt-1" />
                        </div>
                        <div class="sm:col-span-2">
                            <label for="hours">Opening Hours (Optional — hidden when blank)</label>
                            <input id="hours" v-model="form.hours" type="text" placeholder="e.g. Tue – Sat: 9:00 AM – 6:00 PM (By Appointment)" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- 3. Social Media Links (Dynamic — Zero Hardcoding) -->
                <div class="bg-white rounded-2xl shadow-2xs border border-gold-200/80 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gold-200/60 bg-[#FAF6F0]">
                        <h2 class="font-serif text-xl font-semibold text-burgundy-800">Social Media Links</h2>
                        <p class="text-xs text-burgundy-950/65">Enter full URLs. Any platform left blank is automatically hidden from the website.</p>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="instagram_url">Instagram URL</label>
                            <input id="instagram_url" v-model="form.instagram_url" type="url" placeholder="https://www.instagram.com/glowbyzeeaestheticsclinic" class="mt-1" />
                            <p v-if="form.errors.instagram_url" class="error">{{ form.errors.instagram_url }}</p>
                        </div>
                        <div>
                            <label for="facebook_url">Facebook URL</label>
                            <input id="facebook_url" v-model="form.facebook_url" type="url" placeholder="https://www.facebook.com/..." class="mt-1" />
                            <p v-if="form.errors.facebook_url" class="error">{{ form.errors.facebook_url }}</p>
                        </div>
                        <div>
                            <label for="tiktok_url">TikTok URL</label>
                            <input id="tiktok_url" v-model="form.tiktok_url" type="url" placeholder="https://www.tiktok.com/@..." class="mt-1" />
                            <p v-if="form.errors.tiktok_url" class="error">{{ form.errors.tiktok_url }}</p>
                        </div>
                        <div>
                            <label for="twitter_url">X (Twitter) URL</label>
                            <input id="twitter_url" v-model="form.twitter_url" type="url" placeholder="https://x.com/..." class="mt-1" />
                            <p v-if="form.errors.twitter_url" class="error">{{ form.errors.twitter_url }}</p>
                        </div>
                        <div>
                            <label for="youtube_url">YouTube URL</label>
                            <input id="youtube_url" v-model="form.youtube_url" type="url" placeholder="https://www.youtube.com/@..." class="mt-1" />
                            <p v-if="form.errors.youtube_url" class="error">{{ form.errors.youtube_url }}</p>
                        </div>
                        <div>
                            <label for="linkedin_url">LinkedIn URL</label>
                            <input id="linkedin_url" v-model="form.linkedin_url" type="url" placeholder="https://www.linkedin.com/company/..." class="mt-1" />
                            <p v-if="form.errors.linkedin_url" class="error">{{ form.errors.linkedin_url }}</p>
                        </div>
                    </div>
                </div>

                <!-- 4. Legal Entity, Registration & Practitioner Note -->
                <div class="bg-white rounded-2xl shadow-2xs border border-gold-200/80 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gold-200/60 bg-[#FAF6F0]">
                        <h2 class="font-serif text-xl font-semibold text-burgundy-800">Legal Entity &amp; Practitioner Credentials</h2>
                        <p class="text-xs text-burgundy-950/65">Optional UK company/VAT details for the footer and an optional practitioner certification note for treatment pages.</p>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="legal_entity_name">Legal Entity Name</label>
                            <input id="legal_entity_name" v-model="form.legal_entity_name" type="text" placeholder="e.g. GlowByZee Ltd" class="mt-1" />
                        </div>
                        <div>
                            <label for="company_number">Company Registration No.</label>
                            <input id="company_number" v-model="form.company_number" type="text" placeholder="e.g. 12345678" class="mt-1" />
                        </div>
                        <div>
                            <label for="vat_number">VAT Number (if registered)</label>
                            <input id="vat_number" v-model="form.vat_number" type="text" placeholder="e.g. GB123456789" class="mt-1" />
                        </div>
                        <div class="sm:col-span-3">
                            <label for="practitioner_note">Practitioner Certification / Qualifications Note (Optional)</label>
                            <textarea
                                id="practitioner_note"
                                v-model="form.practitioner_note"
                                rows="3"
                                placeholder="e.g. All aesthetic treatments are carried out by our certified practitioner following a private consultation."
                                class="mt-1"
                            ></textarea>
                            <p class="text-xs text-burgundy-950/55 mt-1">If filled in, shown on treatment pages alongside the consultation notice.</p>
                        </div>
                    </div>
                </div>

                <!-- 5. Founder / About Profile (Optional) -->
                <div class="bg-white rounded-2xl shadow-2xs border border-gold-200/80 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gold-200/60 bg-[#FAF6F0]">
                        <h2 class="font-serif text-xl font-semibold text-burgundy-800">Founder / Team Section (Optional)</h2>
                        <p class="text-xs text-burgundy-950/65">Fill in to display a "Meet the Founder" section on the About page. Leave blank to keep it hidden.</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="max-w-md">
                            <ImageUpload v-model="form.about_founder_image" label="Founder Photo" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="about_founder_name">Founder Name</label>
                                <input id="about_founder_name" v-model="form.about_founder_name" type="text" placeholder="e.g. Zee" class="mt-1" />
                            </div>
                            <div>
                                <label for="about_founder_title">Title / Role</label>
                                <input id="about_founder_title" v-model="form.about_founder_title" type="text" placeholder="e.g. Founder & Aesthetics Practitioner" class="mt-1" />
                            </div>
                            <div class="sm:col-span-2">
                                <label for="about_founder_bio">Short Bio</label>
                                <textarea id="about_founder_bio" v-model="form.about_founder_bio" rows="4" placeholder="Share your story and approach to personalised care..." class="mt-1"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6. Clinic Photography & Brochure -->
                <div class="bg-white rounded-2xl shadow-2xs border border-gold-200/80 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gold-200/60 bg-[#FAF6F0] flex items-center justify-between">
                        <div>
                            <h2 class="font-serif text-xl font-semibold text-burgundy-800">Clinic Photography &amp; Brochure PDF</h2>
                            <p class="text-xs text-burgundy-950/65">Optional hero photos (shown on Home when added), Journal banner, and downloadable PDF profile.</p>
                        </div>
                        <button type="button" @click="addSlide" class="btn-secondary text-xs py-1.5 px-3">
                            + Add Hero Photo
                        </button>
                    </div>
                    <div class="p-6 space-y-5">
                        <div v-if="form.hero_slides.length" class="space-y-4">
                            <div
                                v-for="(slide, idx) in form.hero_slides"
                                :key="slide.id"
                                class="p-4 rounded-xl bg-[#FBF5F5] border border-gold-200/70 space-y-3"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-burgundy-700">Hero Photo #{{ idx + 1 }}</span>
                                    <button type="button" @click="removeSlide(idx)" class="text-xs text-red-600 hover:underline">Remove</button>
                                </div>
                                <ImageUpload v-model="slide.value" label="Upload Clinic / Treatment Photo" />
                            </div>
                        </div>
                        <p v-else class="text-xs text-burgundy-950/60">
                            No hero photos uploaded yet — Home currently displays the clean branded GlowByZee showcase card.
                        </p>

                        <div class="pt-4 border-t border-gold-200/60 max-w-md">
                            <ImageUpload v-model="form.blog_banner_url" label="Journal / Blog Banner Image (Optional)" />
                        </div>

                        <div class="pt-4 border-t border-gold-200/60 space-y-3">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                <input v-model="form.enable_company_profile_download" type="checkbox" class="h-4 w-4 rounded border-gold-300 text-burgundy-700 focus:ring-burgundy-700" />
                                <span class="text-sm font-medium text-burgundy-950">Show Company Profile PDF download link in footer</span>
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="company_profile_url">Current PDF Path / URL</label>
                                    <input id="company_profile_url" v-model="form.company_profile_url" type="text" placeholder="/docs/glowbyzee-company-profile.pdf" class="mt-1" />
                                </div>
                                <div>
                                    <label for="company_profile_file">Upload Replacement PDF (Optional)</label>
                                    <input id="company_profile_file" type="file" accept="application/pdf" @change="onPdfFileSelected" class="mt-1 text-sm" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="flex items-center justify-end gap-3">
                    <button type="submit" :disabled="form.processing" class="btn-primary px-8 py-3 text-sm">
                        {{ form.processing ? 'Saving Settings...' : 'Save All Settings' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
