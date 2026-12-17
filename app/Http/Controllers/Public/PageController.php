<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\Setting;
use App\Rules\Turnstile;
use App\Services\Seo\JsonLdBuilder;
use App\Services\Seo\SeoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function about(): Response
    {
        $baseUrl = JsonLdBuilder::getBaseUrl();
        $breadcrumbs = [
            'Home' => $baseUrl . '/',
            'About Us' => $baseUrl . '/about',
        ];
        $rawFounderImg = trim((string) Setting::get('about_founder_image', '/images/clinic/founder-clinic.jpg'));
        $founderImgUrl = $rawFounderImg !== ''
            ? (str_starts_with($rawFounderImg, 'http') ? $rawFounderImg : $baseUrl . '/' . ltrim($rawFounderImg, '/'))
            : $baseUrl . '/images/og-default.jpg';

        $desc = 'Learn about GlowByZee Aesthetics Clinic in the UK — our mission, vision, values and commitment to safe, personalised beauty, skin and wellness care.';
        $aboutSchema = JsonLdBuilder::webPage('AboutPage', 'About GlowByZee Aesthetics Clinic', $desc, $baseUrl . '/about');
        $aboutSchema['mainEntity'] = ['@id' => $baseUrl . '/#organization'];
        $aboutSchema['primaryImageOfPage'] = [
            '@type' => 'ImageObject',
            'url' => $founderImgUrl,
        ];

        $seo = (new SeoData(
            title: 'About Us',
            description: $desc,
            canonical: $baseUrl . '/about',
            ogImage: $baseUrl . '/images/og-default.jpg',
            keywords: 'about GlowByZee, aesthetics clinic values, UK beauty wellness clinic, safety-first aesthetics, GlowByZee founder',
            jsonLd: [
                $aboutSchema,
                JsonLdBuilder::organization(),
                JsonLdBuilder::breadcrumbs($breadcrumbs),
            ],
            breadcrumbs: $breadcrumbs
        ))->toArray();

        return Inertia::render('About', [
            'seo' => $seo,
        ])->withViewData(['meta' => $seo]);
    }

    public function contact(): Response
    {
        $services = Service::published()
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);

        $breadcrumbs = [
            'Home' => url('/'),
            'Contact Us' => url('/contact'),
        ];
        $desc = 'Contact GlowByZee Aesthetics Clinic by phone, WhatsApp, email or online enquiry form to discuss personalised treatments in the United Kingdom.';
        $seo = (new SeoData(
            title: 'Contact Us',
            description: $desc,
            keywords: 'contact GlowByZee, book aesthetics consultation UK, WhatsApp beauty clinic',
            jsonLd: [
                JsonLdBuilder::webPage('ContactPage', 'Contact GlowByZee Aesthetics Clinic', $desc, url('/contact')),
                JsonLdBuilder::breadcrumbs($breadcrumbs),
            ],
            breadcrumbs: $breadcrumbs
        ))->toArray();

        return Inertia::render('Contact', [
            'services' => $services,
            'seo' => $seo,
        ])->withViewData(['meta' => $seo]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        // Honeypot spam trap
        if ($request->filled('b_field') || $request->filled('website')) {
            return redirect()->back()->with('success', 'Thank you! Your enquiry has been received.');
        }

        $rules = [
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:120',
            'service_interest' => 'nullable|string|max:150',
            'message' => 'required|string|max:3000',
        ];

        if (config('services.turnstile.secret_key') && $request->has('cf_turnstile_response')) {
            $rules['cf_turnstile_response'] = ['required', new Turnstile];
        }

        $validated = $request->validate($rules);

        $subject = !empty($validated['service_interest'])
            ? '[' . $validated['service_interest'] . '] Website Enquiry'
            : 'Website Enquiry';

        $phone = function_exists('normalize_uk_phone')
            ? normalize_uk_phone($validated['phone'])
            : $validated['phone'];

        $contactMessage = ContactMessage::create([
            'name' => $validated['name'],
            'phone' => $phone,
            'email' => $validated['email'],
            'subject' => substr($subject, 0, 150),
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        $notifyTo = trim((string) Setting::get('notification_email', Setting::get('email', '')));
        if ($notifyTo !== '') {
            try {
                $body = "New website enquiry received:\n\n"
                    . "Name: {$contactMessage->name}\n"
                    . "Email: {$contactMessage->email}\n"
                    . "Phone: {$contactMessage->phone}\n"
                    . "Subject: {$contactMessage->subject}\n\n"
                    . "Message:\n{$contactMessage->message}\n";

                Mail::raw($body, function ($mail) use ($notifyTo, $contactMessage) {
                    $mail->to($notifyTo)
                        ->replyTo($contactMessage->email, $contactMessage->name)
                        ->subject('New Website Enquiry: ' . $contactMessage->subject);
                });
            } catch (\Throwable $e) {
                Log::warning('Contact notification email failed: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', "Thank you for getting in touch. We'll respond to your enquiry as soon as possible.");
    }

    public function faq(): Response
    {
        $faqItems = [
            [
                'question' => 'Who are your services for?',
                'answer' => 'Our services are intended for adults interested in beauty, skin, body-care and wellness treatments who value personal attention, clear information and a welcoming environment.',
            ],
            [
                'question' => 'How do I know which treatment is suitable for me?',
                'answer' => 'Treatment availability and suitability are confirmed through consultation and assessment. We listen carefully, explain your options clearly, and offer treatments only where relevant suitability and professional requirements are met.',
            ],
            [
                'question' => 'How do I book a consultation or appointment?',
                'answer' => 'You can request a consultation through our online booking form, call or message us on WhatsApp, or email us. We will contact you to confirm your appointment.',
            ],
            [
                'question' => 'Should I include medical details in the online enquiry form?',
                'answer' => 'Please do not include medical or health details in our website forms. Suitability and any relevant health considerations are discussed privately during your consultation.',
            ],
        ];

        $breadcrumbs = [
            'Home' => url('/'),
            'FAQs' => url('/faq'),
        ];
        $seo = (new SeoData(
            title: 'Frequently Asked Questions',
            description: 'Answers to common questions about consultations, suitability assessments and booking appointments at GlowByZee Aesthetics Clinic.',
            keywords: 'aesthetics clinic FAQ, beauty consultation questions, suitability assessment UK',
            jsonLd: [
                JsonLdBuilder::faqPage($faqItems),
                JsonLdBuilder::breadcrumbs($breadcrumbs),
            ],
            breadcrumbs: $breadcrumbs
        ))->toArray();

        return Inertia::render('FAQ', [
            'seo' => $seo,
        ])->withViewData(['meta' => $seo]);
    }

    public function legal(string $slug): Response
    {
        $pages = [
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'description' => 'How GlowByZee Aesthetics Clinic handles personal data in accordance with UK GDPR and the Data Protection Act 2018.',
            ],
            'terms' => [
                'title' => 'Terms of Service',
                'description' => 'Terms of service for using the GlowByZee Aesthetics Clinic website and requesting consultations.',
            ],
        ];

        $page = $pages[$slug] ?? abort(404);

        $breadcrumbs = [
            'Home' => url('/'),
            $page['title'] => url("/{$slug}"),
        ];
        $seo = (new SeoData(
            title: $page['title'],
            description: $page['description'],
            jsonLd: [
                JsonLdBuilder::webPage('WebPage', $page['title'], $page['description'], url("/{$slug}")),
                JsonLdBuilder::breadcrumbs($breadcrumbs),
            ],
            breadcrumbs: $breadcrumbs
        ))->toArray();

        return Inertia::render('Legal/Show', [
            'pageSlug' => $slug,
            'pageTitle' => $page['title'],
            'seo' => $seo,
        ])->withViewData(['meta' => $seo]);
    }
}
