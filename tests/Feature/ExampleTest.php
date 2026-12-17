<?php

use Database\Seeders\CatalogSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('core public pages return successful responses with zero testimonials or slides', function () {
    $this->seed([CatalogSeeder::class, SettingsSeeder::class]);

    $this->get('/')->assertStatus(200);
    $this->get('/about')->assertStatus(200);
    $this->get('/services')->assertStatus(200);
    $this->get('/services/facial-therapy')->assertStatus(200);
    $this->get('/services/wood-therapy')->assertStatus(200);
    $this->get('/services/botox')->assertStatus(200);
    $this->get('/book')->assertStatus(200);
    $this->get('/contact')->assertStatus(200);
    $this->get('/faq')->assertStatus(200);
    $this->get('/privacy-policy')->assertStatus(200);
    $this->get('/terms')->assertStatus(200);
});

test('legacy booking and quote URLs permanently redirect to /book', function () {
    $this->get('/book-installation')->assertRedirect('/book')->assertStatus(301);
    $this->get('/appointments')->assertRedirect('/book')->assertStatus(301);
    $this->get('/request-quote')->assertRedirect('/book')->assertStatus(301);
});

test('contact form stores enquiry and returns success message', function () {
    $response = $this->post('/contact', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '07450031259',
        'service_interest' => 'Facial Therapy',
        'message' => 'I would like to know more about booking a facial consultation.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');
    $this->assertDatabaseHas('contact_messages', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
    ]);
});

test('booking form stores consultation request and generates whatsapp link', function () {
    $this->seed([CatalogSeeder::class, SettingsSeeder::class]);

    $response = $this->post('/book', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '07450031259',
        'service_type' => 'wood-therapy',
        'preferred_date' => now()->addDays(3)->toDateString(),
        'preferred_slot' => 'morning',
        'notes' => 'Morning works best for me.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');
    $response->assertSessionHas('booking_reference');
    $response->assertSessionHas('whatsapp_link');

    $this->assertDatabaseHas('bookings', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'service_type' => 'Wood Therapy (Maderotherapy)',
    ]);
});

test('public testimonial submission defaults to pending for admin approval', function () {
    $response = $this->post('/testimonials', [
        'name' => 'Sarah M.',
        'rating' => 5,
        'message' => 'Wonderful, calm and welcoming consultation experience from start to finish.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('testimonials', [
        'name' => 'Sarah M.',
        'status' => 'pending',
    ]);
});

test('admin can approve, reject, and delete testimonials while guests cannot', function () {
    $t = \App\Models\Testimony::create([
        'name' => 'Amara K.',
        'occupation' => 'Facial Therapy',
        'rating' => 5,
        'message' => 'Such a calming, personalised facial experience from start to finish.',
        'status' => 'pending',
    ]);

    // Guest blocked
    $this->patch("/admin/testimonials/{$t->id}/approve")->assertRedirect('/login');

    $admin = \App\Models\User::factory()->create();

    // Approve -> visible on public page
    $this->actingAs($admin)->patch("/admin/testimonials/{$t->id}/approve")->assertRedirect();
    expect($t->fresh()->status)->toBe('approved');

    // Reject -> hidden again
    $this->actingAs($admin)->patch("/admin/testimonials/{$t->id}/reject")->assertRedirect();
    expect($t->fresh()->status)->toBe('rejected');

    // Delete
    $this->actingAs($admin)->delete("/admin/testimonials/{$t->id}")->assertRedirect();
    $this->assertDatabaseMissing('testimonials', ['id' => $t->id]);
});

test('authenticated admin can access all admin pages and update site settings', function () {
    $this->seed([CatalogSeeder::class, SettingsSeeder::class]);
    $admin = \App\Models\User::factory()->create();

    $this->actingAs($admin)->get('/dashboard')->assertStatus(200);
    $this->actingAs($admin)->get('/admin/blog')->assertStatus(200);
    $this->actingAs($admin)->get('/admin/blog/create')->assertStatus(200);
    $this->actingAs($admin)->get('/admin/testimonials')->assertStatus(200);
    $this->actingAs($admin)->get('/admin/settings')->assertStatus(200);
    $this->actingAs($admin)->get('/admin/profile')->assertStatus(200);

    $response = $this->actingAs($admin)->post('/admin/settings', [
        'enable_company_profile_download' => true,
        'company_name' => 'GlowByZee Aesthetics Clinic',
        'phone' => '07450031259',
        'whatsapp' => '+447450031259',
        'email' => 'glowbyzeeglitz@gmail.com',
        'notification_email' => 'alerts@glowbyzee.example',
        'address' => 'London, United Kingdom',
        'hours' => 'Tue – Sat: 9:00 AM – 6:00 PM',
        'instagram_url' => 'https://www.instagram.com/glowbyzeeaestheticsclinic',
        'facebook_url' => 'https://www.facebook.com/glowbyzeeaesthetics',
        'tiktok_url' => 'https://www.tiktok.com/@glowbyzee',
        'legal_entity_name' => 'GlowByZee Ltd',
        'company_number' => '12345678',
        'vat_number' => 'GB123456789',
        'practitioner_note' => 'Performed by our certified practitioner.',
        'about_founder_name' => 'Zee',
        'about_founder_title' => 'Founder & Aesthetics Practitioner',
        'about_founder_bio' => 'Dedicated to personalised care.',
    ]);

    $response->assertRedirect();
    expect(\App\Models\Setting::get('hours'))->toBe('Tue – Sat: 9:00 AM – 6:00 PM');
    expect(\App\Models\Setting::get('notification_email'))->toBe('alerts@glowbyzee.example');
    expect(\App\Models\Setting::get('tiktok_url'))->toBe('https://www.tiktok.com/@glowbyzee');
    expect(\App\Models\Setting::get('legal_entity_name'))->toBe('GlowByZee Ltd');
});
