@extends('layouts.app')

@section('title', 'Help & Support - EventSphere')

@push('styles')
<style>
    body {
        background: #F8F0EB !important;
        color: #000000 !important;
        font-family: 'Gilroy', sans-serif;
    }
    
    .help-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        padding: 30px;
        margin-bottom: 20px;
        height: 100%;
    }
    
    .help-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .help-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        color: #007bff;
    }
    
    .help-title {
        font-family: 'Futura', sans-serif;
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
    }
    
    .help-description {
        color: #666;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    
    .faq-item {
        background: #fff;
        border-radius: 10px;
        margin-bottom: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .faq-question {
        padding: 20px;
        cursor: pointer;
        border-bottom: 1px solid #eee;
        font-weight: bold;
        color: #333;
    }
    
    .faq-answer {
        padding: 20px;
        color: #666;
        line-height: 1.6;
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="h2 mb-0" style="color: #333; font-family: 'Futura', sans-serif;">
                    <i class="fas fa-question-circle" style="color: #007bff;"></i> Help & Support
                </h1>
                <p class="mb-0" style="color: #666;">Find answers to your questions and get the help you need</p>
            </div>
        </div>
    </div>

    <!-- Help Categories -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="help-card text-center">
                <i class="fas fa-book help-icon"></i>
                <h3 class="help-title">Getting Started</h3>
                <p class="help-description">Learn the basics of using EventSphere, from creating your account to registering for events.</p>
                <a href="#getting-started" class="btn btn-primary">Learn More</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="help-card text-center">
                <i class="fas fa-calendar help-icon"></i>
                <h3 class="help-title">Event Management</h3>
                <p class="help-description">Discover how to create, manage, and organize events effectively on our platform.</p>
                <a href="#event-management" class="btn btn-primary">Learn More</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="help-card text-center">
                <i class="fas fa-headset help-icon"></i>
                <h3 class="help-title">Contact Support</h3>
                <p class="help-description">Need personalized help? Our support team is here to assist you with any questions.</p>
                <a href="{{ route('help.contact') }}" class="btn btn-primary">Contact Us</a>
            </div>
        </div>
    </div>

    <!-- Frequently Asked Questions -->
    <div class="row">
        <div class="col-12">
            <div class="help-card">
                <h2 class="help-title text-center mb-4">
                    <i class="fas fa-question-circle" style="color: #007bff;"></i> Frequently Asked Questions
                </h2>
                
                <div id="getting-started" class="mb-4">
                    <h4 style="color: #333; margin-bottom: 20px;">Getting Started</h4>
                    
                    <div class="faq-item">
                        <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq1">
                            <i class="fas fa-plus me-2"></i> How do I create an account?
                        </div>
                        <div id="faq1" class="collapse">
                            <div class="faq-answer">
                                To create an account, click the "Register" button on the homepage and fill out the registration form with your details. You'll receive a confirmation email to verify your account.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq2">
                            <i class="fas fa-plus me-2"></i> How do I register for an event?
                        </div>
                        <div id="faq2" class="collapse">
                            <div class="faq-answer">
                                Browse events on the Events page, click on an event you're interested in, and click the "Register" button. Follow the prompts to complete your registration.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq3">
                            <i class="fas fa-plus me-2"></i> How do I access my certificates?
                        </div>
                        <div id="faq3" class="collapse">
                            <div class="faq-answer">
                                After completing an event, your certificate will be available in the "My Certificates" section of your dashboard. You can view and download your certificates from there.
                            </div>
                        </div>
                    </div>
                </div>

                <div id="event-management" class="mb-4">
                    <h4 style="color: #333; margin-bottom: 20px;">Event Management</h4>
                    
                    <div class="faq-item">
                        <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq4">
                            <i class="fas fa-plus me-2"></i> How do I create an event?
                        </div>
                        <div id="faq4" class="collapse">
                            <div class="faq-answer">
                                If you have organizer privileges, go to your organizer dashboard and click "Create Event". Fill out the event details form and submit for approval.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq5">
                            <i class="fas fa-plus me-2"></i> How do I manage event registrations?
                        </div>
                        <div id="faq5" class="collapse">
                            <div class="faq-answer">
                                In your organizer dashboard, go to "Manage Events" and select the event you want to manage. You can view registrations, check attendance, and manage participants from there.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq6">
                            <i class="fas fa-plus me-2"></i> How do I upload media to the gallery?
                        </div>
                        <div id="faq6" class="collapse">
                            <div class="faq-answer">
                                Organizers can upload photos and videos through the "Media Upload" section in their dashboard. All uploads are subject to moderation before appearing in the public gallery.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p style="color: #666;">Can't find what you're looking for?</p>
                    <a href="{{ route('help.contact') }}" class="btn btn-outline-primary">Contact Support</a>
                    <a href="{{ route('help.faq') }}" class="btn btn-outline-secondary ms-2">View All FAQs</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle FAQ icons
document.querySelectorAll('.faq-question').forEach(function(question) {
    question.addEventListener('click', function() {
        const icon = this.querySelector('i');
        const target = document.querySelector(this.getAttribute('data-bs-target'));
        
        if (target.classList.contains('show')) {
            icon.classList.remove('fa-minus');
            icon.classList.add('fa-plus');
        } else {
            icon.classList.remove('fa-plus');
            icon.classList.add('fa-minus');
        }
    });
});
</script>
@endsection
