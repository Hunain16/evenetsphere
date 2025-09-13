@extends('layouts.app')

@section('title', 'Privacy Policy - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 40px;">
                <h1 class="h2 mb-4" style="color: #333; font-family: 'Futura', sans-serif;">
                    <i class="fas fa-shield-alt" style="color: #007bff;"></i> Privacy Policy
                </h1>
                
                <p class="text-muted mb-4">Last updated: {{ date('F d, Y') }}</p>
                
                <div class="content">
                    <h3>Information We Collect</h3>
                    <p>We collect information you provide directly to us, such as when you create an account, register for events, or contact us for support.</p>
                    
                    <h4>Personal Information</h4>
                    <ul>
                        <li>Name and contact information</li>
                        <li>Email address and phone number</li>
                        <li>Educational institution details</li>
                        <li>Event registration preferences</li>
                    </ul>
                    
                    <h3>How We Use Your Information</h3>
                    <p>We use the information we collect to:</p>
                    <ul>
                        <li>Provide and maintain our services</li>
                        <li>Process event registrations</li>
                        <li>Send you important updates and notifications</li>
                        <li>Improve our platform and user experience</li>
                        <li>Comply with legal obligations</li>
                    </ul>
                    
                    <h3>Information Sharing</h3>
                    <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy.</p>
                    
                    <h4>We may share your information with:</h4>
                    <ul>
                        <li>Event organizers (for events you register for)</li>
                        <li>Service providers who assist in our operations</li>
                        <li>Legal authorities when required by law</li>
                    </ul>
                    
                    <h3>Data Security</h3>
                    <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                    
                    <h3>Your Rights</h3>
                    <p>You have the right to:</p>
                    <ul>
                        <li>Access your personal information</li>
                        <li>Correct inaccurate information</li>
                        <li>Delete your account and data</li>
                        <li>Opt-out of marketing communications</li>
                    </ul>
                    
                    <h3>Cookies and Tracking</h3>
                    <p>We use cookies and similar technologies to enhance your experience, analyze usage patterns, and provide personalized content.</p>
                    
                    <h3>Children's Privacy</h3>
                    <p>Our services are not intended for children under 13. We do not knowingly collect personal information from children under 13.</p>
                    
                    <h3>Changes to This Policy</h3>
                    <p>We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page.</p>
                    
                    <h3>Contact Us</h3>
                    <p>If you have any questions about this privacy policy, please contact us at:</p>
                    <ul>
                        <li>Email: privacy@eventsphere.edu</li>
                        <li>Phone: +1 (555) 123-4567</li>
                        <li>Address: 123 University Ave, Education City, EC 12345</li>
                    </ul>
                </div>
                
                <div class="mt-4 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ route('terms') }}" class="btn btn-outline-primary">
                                <i class="fas fa-file-contract"></i> Terms of Service
                            </a>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('public.contact') }}" class="btn btn-primary">
                                <i class="fas fa-envelope"></i> Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.content h3 {
    color: #333;
    font-family: 'Futura', sans-serif;
    margin-top: 30px;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.content h4 {
    color: #555;
    font-family: 'Futura', sans-serif;
    margin-top: 20px;
    margin-bottom: 10px;
    font-size: 1.1rem;
}

.content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}

.content ul {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}

.content li {
    margin-bottom: 5px;
}
</style>
@endsection
