@extends('layouts.public')

@section('title', 'About - EventSphere')

@push('styles')
<style>
    .about-hero {
        min-height: 100vh;
        position: relative;
        width: 100%;
        padding: 0 2vw;
        padding-top: 18vh;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: linear-gradient(135deg, #fefefe 0%, #f9f7f4 100%);
    }

    .about-hero h1 {
        font-size: clamp(4rem, 12vw, 14rem);
        text-transform: uppercase;
        font-family: 'Futura', sans-serif;
        font-weight: 700;
        line-height: 0.85;
        letter-spacing: -0.02em;
        text-align: center;
        margin-bottom: 3vw;
        color: #1a1a1a;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .about-hero p {
        font-size: clamp(1rem, 1.5vw, 1.8rem);
        text-align: center;
        max-width: 65%;
        line-height: 1.7;
        color: #555;
        font-family: 'Gilroy', sans-serif;
        font-weight: 400;
        margin-bottom: 4vw;
    }

    .about-content {
        padding: 8vw 5vw;
        background-color: #F7EFE9;
    }

    .about-section {
        margin-bottom: 8vw;
    }

    .about-section h2 {
        font-size: clamp(2.5rem, 6vw, 8rem);
        font-family: 'Futura', sans-serif;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 2vw;
        color: #1a1a1a;
    }

    .about-section p {
        font-size: clamp(1rem, 1.2vw, 1.5rem);
        line-height: 1.8;
        color: #444;
        font-family: 'Gilroy', sans-serif;
        margin-bottom: 2vw;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 3vw;
        margin-top: 4vw;
    }

    .value-card {
        background: #fff;
        padding: 3vw;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .value-card:hover {
        transform: translateY(-10px);
    }

    .value-card h3 {
        font-size: 1.8rem;
        font-family: 'Futura', sans-serif;
        margin-bottom: 1rem;
        color: #1a1a1a;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2vw;
        margin-top: 4vw;
    }

    .team-member {
        text-align: center;
        background: #fff;
        padding: 2vw;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .team-member img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 1rem;
    }

    .team-member h4 {
        font-family: 'Futura', sans-serif;
        margin-bottom: 0.5rem;
        color: #1a1a1a;
    }

    .team-member p {
        color: #666;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
<div class="about-hero">
    <h1>About Us</h1>
    <p>
        We believe everyone deserves access to good food. That's why we work with communities 
        to grow, cook and share nourishing food that changes lives.
    </p>
</div>

<div class="about-content">
    <div class="about-section">
        <h2>Our Story</h2>
        <p>
            Two Good Co was born from a simple belief: that everyone deserves access to good food. 
            What started as a small initiative has grown into a movement that brings communities 
            together through the power of nourishing meals.
        </p>
        <p>
            We work directly with local communities, supporting them to grow, cook, and share 
            food that not only feeds the body but also feeds the soul. Every meal we create 
            tells a story of hope, resilience, and positive change.
        </p>
    </div>

    <div class="about-section">
        <h2>Our Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <h3> Nourish</h3>
                <p>We believe in the power of good food to nourish both body and community, creating positive change one meal at a time.</p>
            </div>
            <div class="value-card">
                <h3> Empower</h3>
                <p>We empower communities by providing opportunities, skills, and resources to create sustainable change.</p>
            </div>
            <div class="value-card">
                <h3> Employ</h3>
                <p>We create meaningful employment opportunities that help people build better futures for themselves and their families.</p>
            </div>
            <div class="value-card">
                <h3> Impact</h3>
                <p>Every action we take is designed to create lasting, positive impact in the communities we serve.</p>
            </div>
        </div>
    </div>

<div class="about-section">
    <h2>Platform Features</h2>
    <p>
        EventSphere is designed to simplify event management for students, organizers, and administrators. 
        Below are some of the key features that make the platform effective and easy to use.
    </p>
    <div class="team-grid">
        <div class="team-member">
            <h4> Easy Event Scheduling</h4>
            <p>Create, manage, and update events quickly with an intuitive interface.</p>
        </div>
        <div class="team-member">
            <h4> Student Registration</h4>
            <p>Seamless process for students to register and track their event participation.</p>
        </div>
        <div class="team-member">
            <h4> Achievements & Certificates</h4>
            <p>Reward participants with digital certificates and maintain achievement records.</p>
        </div>
        <div class="team-member">
            <h4> Live Notifications</h4>
            <p>Stay updated with instant alerts for event updates, deadlines, and announcements.</p>
        </div>
    </div>
</div>

</div>

<!-- DIRECT FOOTER FOR ABOUT PAGE -->
<footer style="background: #1a1a1a; color: white; padding: 40px 20px; margin-top: 50px; width: 100%; display: block;">
    <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
        <h3 style="color: #F7EFE9; margin-bottom: 20px;">EventSphere</h3>
        <p style="margin-bottom: 30px;">Connecting students through meaningful events, workshops, and experiences.</p>

        <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; margin-bottom: 30px;">
            <div>
                <h4 style="color: #F7EFE9; margin-bottom: 15px;">Quick Links</h4>
                <a href="{{ route('home') }}" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">🏠 Home</a>
                <a href="{{ route('public.about') }}" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">ℹ️ About</a>
                <a href="{{ route('public.events') }}" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">📅 Events</a>
                <a href="{{ route('public.gallery') }}" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">🖼️ Gallery</a>
                <a href="{{ route('public.contact') }}" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">📞 Contact</a>
            </div>

            <div>
                <h4 style="color: #F7EFE9; margin-bottom: 15px;">Contact Info</h4>
                <p style="color: #ccc; margin-bottom: 8px;">📍 Student Center, Campus</p>
                <p style="color: #ccc; margin-bottom: 8px;">📞 +1 (555) 123-EVENT</p>
                <p style="color: #ccc; margin-bottom: 8px;">📧 hello@eventsphere.edu</p>
                <p style="color: #ccc; margin-bottom: 8px;">🕒 Mon-Fri: 8AM-8PM</p>
            </div>
        </div>

        <div style="border-top: 1px solid #333; padding-top: 20px;">
            <p style="color: #888; margin: 0;">&copy; {{ date('Y') }} EventSphere. All rights reserved. | Made with ❤️ by Developer Force Team</p>
        </div>
    </div>
</footer>
@endsection
