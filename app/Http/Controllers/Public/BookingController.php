<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Setting;
use App\Services\Seo\JsonLdBuilder;
use App\Services\Seo\SeoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function create(Request $request): Response
    {
        $services = Service::published()
            ->with('category:id,name')
            ->orderBy('sort_order')
            ->get(['id', 'category_id', 'name', 'slug']);

        $breadcrumbs = [
            'Home' => url('/'),
            'Book a Consultation' => url('/book'),
        ];
        $desc = 'Book a personalised beauty, skin, aesthetics or wellness consultation at GlowByZee Aesthetics Clinic in the United Kingdom.';
        $seo = (new SeoData(
            title: 'Book a Consultation',
            description: $desc,
            keywords: 'book aesthetics consultation, beauty clinic appointment UK, book facial therapy, book wood therapy',
            jsonLd: [
                JsonLdBuilder::webPage('WebPage', 'Book a Consultation', $desc, url('/book')),
                JsonLdBuilder::breadcrumbs($breadcrumbs),
            ],
            breadcrumbs: $breadcrumbs
        ))->toArray();

        return Inertia::render('Booking/Create', [
            'services' => $services,
            'preselectedTreatment' => $request->query('treatment', ''),
            'seo' => $seo,
        ])->withViewData(['meta' => $seo]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:25',
            'email' => 'required|email|max:120',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_slot' => 'required|string|in:morning,afternoon,evening',
            'service_type' => 'required|string|max:150',
            'notes' => 'nullable|string|max:1000',
        ]);

        $reference = 'GBZ-' . strtoupper(Str::random(6));
        $matchedService = Service::where('slug', $validated['service_type'])
            ->orWhere('name', $validated['service_type'])
            ->first();

        $booking = Booking::create([
            'reference' => $reference,
            'user_id' => auth()->id(),
            'service_id' => $matchedService?->id,
            'name' => $validated['name'],
            'phone' => normalize_uk_phone($validated['phone']),
            'email' => $validated['email'],
            'address' => 'United Kingdom',
            'preferred_date' => $validated['preferred_date'],
            'preferred_slot' => $validated['preferred_slot'],
            'service_type' => $matchedService ? $matchedService->name : $validated['service_type'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        $serviceTitle = $booking->service_type;
        $dateFormatted = $booking->preferred_date
            ? $booking->preferred_date->format('d M Y')
            : $validated['preferred_date'];

        $whatsAppMsg = "Hello GlowByZee, I've requested a consultation for {$serviceTitle} on {$dateFormatted} ({$booking->preferred_slot}). My reference is {$reference}.";
        $whatsappNumber = Setting::get('whatsapp', '+447450031259');
        $whatsappLink = whatsapp_url($whatsappNumber, $whatsAppMsg);

        $notifyTo = trim((string) Setting::get('notification_email', Setting::get('email', '')));
        if ($notifyTo !== '') {
            try {
                $body = "New consultation booking request:\n\n"
                    . "Reference: {$reference}\n"
                    . "Treatment: {$serviceTitle}\n"
                    . "Preferred Date: {$dateFormatted} ({$booking->preferred_slot})\n"
                    . "Client Name: {$booking->name}\n"
                    . "Phone: {$booking->phone}\n"
                    . "Email: {$booking->email}\n"
                    . "Notes: " . ($booking->notes ?: 'None') . "\n";

                Mail::raw($body, function ($mail) use ($notifyTo, $booking, $reference, $serviceTitle) {
                    $mail->to($notifyTo)
                        ->replyTo($booking->email, $booking->name)
                        ->subject("New Consultation Request [{$reference}] - {$serviceTitle}");
                });
            } catch (\Throwable $e) {
                Log::warning('Booking notification email failed: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with([
            'success' => "Thanks. We'll contact you to confirm your appointment.",
            'booking_reference' => $reference,
            'whatsapp_link' => $whatsappLink,
        ]);
    }
}
