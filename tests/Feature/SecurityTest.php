<?php

use App\Models\User;

test('security headers are present in response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
});

test('directory traversal attacks on storage route are rejected with 404', function () {
    $this->get('/storage/..%2F..%2F.env')->assertNotFound();
    $this->get('/storage/../../.env')->assertNotFound();
    $this->get('/storage/..%2F..%2Fstorage%2Flogs%2Flaravel.log')->assertNotFound();
});

test('unauthenticated users are redirected from admin routes', function () {
    $this->get('/admin/dashboard')->assertRedirect(route('login'));
    $this->get('/admin/products')->assertRedirect(route('login'));
    $this->get('/admin/categories')->assertRedirect(route('login'));
    $this->get('/admin/settings')->assertRedirect(route('login'));
    $this->get('/admin/banners/home')->assertRedirect(route('login'));
    $this->get('/admin/portada')->assertRedirect(route('login'));
});

test('non-admin authenticated users receive 403 on admin routes', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    $this->actingAs($user)->get('/admin/products')->assertForbidden();
    $this->actingAs($user)->get('/admin/categories')->assertForbidden();
    $this->actingAs($user)->get('/admin/settings')->assertForbidden();
});

test('admin users can access admin routes', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    $this->actingAs($admin)->get('/admin/products')->assertOk();
    $this->actingAs($admin)->get('/admin/categories')->assertOk();
});

test('public registration is disabled', function () {
    $this->get('/register')->assertNotFound();
});
