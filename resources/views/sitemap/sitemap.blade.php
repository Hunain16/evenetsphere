@extends('layouts.app')

@section('title', 'Sitemap - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="h2 mb-3" style="color: #333; font-family: 'Futura', sans-serif;">
                    <i class="fas fa-sitemap" style="color: #007bff;"></i> EventSphere Sitemap
                </h1>
                <p class="lead" style="color: #666;">Navigate through all pages and features of EventSphere</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Pages -->
        <div class="col-lg-6 mb-4">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 30px;">
                <h3 style="font-family: 'Futura', sans-serif; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
                    <i class="fas fa-home"></i> Main Pages
                </h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="{{ route('dashboard') }}" style="color: #333; text-decoration: none;">→ Dashboard</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('events.index') }}" style="color: #333; text-decoration: none;">→ Browse Events</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('gallery.index') }}" style="color: #333; text-decoration: none;">→ Media Gallery</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('help.index') }}" style="color: #333; text-decoration: none;">→ Help & Support</a></li>
                </ul>
            </div>
        </div>

        <!-- User Account -->
        <div class="col-lg-6 mb-4">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 30px;">
                <h3 style="font-family: 'Futura', sans-serif; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
                    <i class="fas fa-user"></i> User Account
                </h3>
                <ul style="list-style: none; padding: 0;">
                    @auth
                        <li style="margin-bottom: 10px;"><a href="{{ route('profile.show') }}" style="color: #333; text-decoration: none;">→ My Profile</a></li>
                        <li style="margin-bottom: 10px;"><a href="{{ route('participant.registrations') }}" style="color: #333; text-decoration: none;">→ My Registrations</a></li>
                        <li style="margin-bottom: 10px;"><a href="{{ route('participant.certificates') }}" style="color: #333; text-decoration: none;">→ My Certificates</a></li>
                        <li style="margin-bottom: 10px;"><a href="{{ route('media.saved') }}" style="color: #333; text-decoration: none;">→ Saved Media</a></li>
                        <li style="margin-bottom: 10px;"><a href="{{ route('participant.feedback') }}" style="color: #333; text-decoration: none;">→ My Feedback</a></li>
                        <li style="margin-bottom: 10px;"><a href="{{ route('wishlist.index') }}" style="color: #333; text-decoration: none;">→ My Wishlist</a></li>
                    @else
                        <li style="margin-bottom: 10px;"><a href="{{ route('login') }}" style="color: #333; text-decoration: none;">→ Login</a></li>
                        <li style="margin-bottom: 10px;"><a href="{{ route('register') }}" style="color: #333; text-decoration: none;">→ Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <!-- Features & Tools -->
        <div class="col-lg-6 mb-4">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 30px;">
                <h3 style="font-family: 'Futura', sans-serif; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
                    <i class="fas fa-tools"></i> Features & Tools
                </h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="{{ route('events.search') }}" style="color: #333; text-decoration: none;">→ Advanced Event Search</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('events.calendar') }}" style="color: #333; text-decoration: none;">→ Event Calendar</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('gallery.index') }}" style="color: #333; text-decoration: none;">→ Gallery Cards View</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('announcements.index') }}" style="color: #333; text-decoration: none;">→ Announcements</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('feedback.public') }}" style="color: #333; text-decoration: none;">→ Public Feedback</a></li>
                </ul>
            </div>
        </div>

        <!-- Support & Information -->
        <div class="col-lg-6 mb-4">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 30px;">
                <h3 style="font-family: 'Futura', sans-serif; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
                    <i class="fas fa-info-circle"></i> Support & Information
                </h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="{{ route('help.faq') }}" style="color: #333; text-decoration: none;">→ Frequently Asked Questions</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('help.contact') }}" style="color: #333; text-decoration: none;">→ Contact Support</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('public.about') }}" style="color: #333; text-decoration: none;">→ About EventSphere</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('privacy') }}" style="color: #333; text-decoration: none;">→ Privacy Policy</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('terms') }}" style="color: #333; text-decoration: none;">→ Terms of Service</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
