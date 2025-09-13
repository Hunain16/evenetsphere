@extends('layouts.app')

@section('title', 'Terms of Service - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 40px;">
                <h1 class="h2 mb-4" style="color: #333; font-family: 'Futura', sans-serif;">
                    <i class="fas fa-file-contract" style="color: #007bff;"></i> Terms of Service
                </h1>
                
                <p class="text-muted mb-4">Last updated: {{ date('F d, Y') }}</p>
                
                <div class="content">
                    <h3>Acceptance of Terms</h3>
                    <p>By accessing and using EventSphere, you accept and agree to be bound by the terms and provision of this agreement.</p>
                    
                    <h3>Use License</h3>
                    <p>Permission is granted to temporarily access EventSphere for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not:</p>
                    <ul>
                        <li>Modify or copy the materials</li>
                        <li>Use the materials for any commercial purpose or for any public display</li>
                        <li>Attempt to reverse engineer any software contained on the platform</li>
                        <li>Remove any copyright or other proprietary notations from the materials</li>
                    </ul>
                    
                    <h3>User Accounts</h3>
                    <p>When you create an account with us, you must provide information that is accurate, complete, and current at all times. You are responsible for safeguarding the password and for all activities that occur under your account.</p>
                    
                    <h3>Event Registration</h3>
                    <p>By registering for events through EventSphere:</p>
                    <ul>
                        <li>You agree to attend the events you register for</li>
                        <li>You understand that some events may have limited capacity</li>
                        <li>You agree to follow event guidelines and codes of conduct</li>
                        <li>You may be required to show identification at events</li>
                    </ul>
                    
                    <h3>Content Guidelines</h3>
                    <p>Users may submit content such as feedback, comments, and media. By submitting content, you agree that:</p>
                    <ul>
                        <li>Content must be appropriate and respectful</li>
                        <li>You own or have rights to the content you submit</li>
                        <li>Content will not violate any laws or regulations</li>
                        <li>We may moderate and remove inappropriate content</li>
                    </ul>
                    
                    <h3>Privacy</h3>
                    <p>Your privacy is important to us. Please review our Privacy Policy, which also governs your use of the platform, to understand our practices.</p>
                    
                    <h3>Prohibited Uses</h3>
                    <p>You may not use EventSphere:</p>
                    <ul>
                        <li>For any unlawful purpose or to solicit others to unlawful acts</li>
                        <li>To violate any international, federal, provincial, or state regulations or laws</li>
                        <li>To transmit or procure the sending of any advertising or promotional material</li>
                        <li>To impersonate or attempt to impersonate the company, employees, or other users</li>
                        <li>To harass, abuse, insult, harm, defame, slander, disparage, intimidate, or discriminate</li>
                    </ul>
                    
                    <h3>Disclaimer</h3>
                    <p>The information on EventSphere is provided on an 'as is' basis. To the fullest extent permitted by law, we exclude all representations, warranties, and conditions relating to our platform and the use of this platform.</p>
                    
                    <h3>Limitations</h3>
                    <p>In no event shall EventSphere or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use EventSphere.</p>
                    
                    <h3>Accuracy of Materials</h3>
                    <p>The materials appearing on EventSphere could include technical, typographical, or photographic errors. We do not warrant that any of the materials on the platform are accurate, complete, or current.</p>
                    
                    <h3>Links</h3>
                    <p>We have not reviewed all of the sites linked to our platform and are not responsible for the contents of any such linked site. The inclusion of any link does not imply endorsement by us of the site.</p>
                    
                    <h3>Modifications</h3>
                    <p>We may revise these terms of service at any time without notice. By using EventSphere, you are agreeing to be bound by the then current version of these terms of service.</p>
                    
                    <h3>Governing Law</h3>
                    <p>These terms and conditions are governed by and construed in accordance with the laws of the jurisdiction in which our educational institution operates.</p>
                    
                    <h3>Contact Information</h3>
                    <p>If you have any questions about these Terms of Service, please contact us at:</p>
                    <ul>
                        <li>Email: legal@eventsphere.edu</li>
                        <li>Phone: +1 (555) 123-4567</li>
                        <li>Address: 123 University Ave, Education City, EC 12345</li>
                    </ul>
                </div>
                
                <div class="mt-4 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ route('privacy') }}" class="btn btn-outline-primary">
                                <i class="fas fa-shield-alt"></i> Privacy Policy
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
