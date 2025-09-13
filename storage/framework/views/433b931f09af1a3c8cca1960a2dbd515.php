<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'EventSphere '); ?></title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="https://pbs.twimg.com/profile_images/1499265096006000640/ZhEnSTch_400x400.jpg" type="image/x-icon">

    <!-- Locomotive Scroll -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/locomotive-scroll@3.5.4/dist/locomotive-scroll.css">

    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Two Good Co Styles -->
    <link rel="stylesheet" href="<?php echo e(asset('css/twogood.css')); ?>">

    <!-- Additional styles for specific pages -->
    <?php echo $__env->yieldPushContent('styles'); ?>

</head>

<body>
    <!-- Navigation will be injected by navigation.js -->

    <!-- Main content wrapper -->
    <div id="main">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- EventSphere Footer - Guaranteed to Show -->
    <footer class="eventsphere-footer" style="display: block !important; visibility: visible !important; position: relative !important; z-index: 999 !important;">
        <div class="footer-content">
            <div class="footer-section">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="EventSphere Logo" class="footer-logo">
                <h4>EventSphere</h4>
                <p>Connecting students through meaningful events, workshops, and experiences. Join our vibrant community and discover opportunities to learn, grow, and make lasting memories.</p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Event Categories</h4>
                <ul>
                    <li><a href="<?php echo e(route('public.events')); ?>?category=cultural">🎭 Cultural Events</a></li>
                    <li><a href="<?php echo e(route('public.events')); ?>?category=technical">💻 Technical Fests</a></li>
                    <li><a href="<?php echo e(route('public.events')); ?>?category=sports">🏃 Sports Meets</a></li>
                    <li><a href="<?php echo e(route('public.events')); ?>?category=annual">🎉 Annual Functions</a></li>
                    <li><a href="<?php echo e(route('public.events')); ?>?category=workshop">📚 Workshops</a></li>
                    <li><a href="<?php echo e(route('public.events')); ?>?category=competition">🏆 Competitions</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?php echo e(route('home')); ?>">🏠 Home</a></li>
                    <li><a href="<?php echo e(route('public.about')); ?>">ℹ️ About Us</a></li>
                    <li><a href="<?php echo e(route('public.events')); ?>">📅 Events</a></li>
                    <li><a href="<?php echo e(route('public.gallery')); ?>">🖼️ Gallery</a></li>
                    <li><a href="<?php echo e(route('public.contact')); ?>">📞 Contact</a></li>
                    <?php if(auth()->guard()->check()): ?>
                    <li><a href="<?php echo e(route('dashboard')); ?>">🎯 Dashboard</a></li>
                    <?php else: ?>
                    <li><a href="<?php echo e(route('login')); ?>">🔐 Login</a></li>
                    <li><a href="<?php echo e(route('register')); ?>">📝 Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Resources</h4>
                <ul>
                    <li><a href="<?php echo e(route('media.gallery')); ?>">📸 Media Gallery</a></li>
                    <li><a href="#" onclick="downloadApp()">📱 Mobile App</a></li>
                    <li><a href="#" onclick="showNewsletter()">📧 Newsletter</a></li>
                    <li><a href="#" onclick="showHelp()">❓ Help Center</a></li>
                    <li><a href="#" onclick="showPrivacy()">🔒 Privacy Policy</a></li>
                    <li><a href="#" onclick="showTerms()">📋 Terms of Service</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Get Involved</h4>
                <ul>
                    <li><a href="#" onclick="showVolunteer()">🤝 Volunteer</a></li>
                    <li><a href="#" onclick="showPartnership()">🤝 Partnerships</a></li>
                    <li><a href="#" onclick="showDonate()">💝 Donate</a></li>
                    <li><a href="#" onclick="showSponsorship()">🎯 Sponsorship</a></li>
                    <li><a href="#" onclick="showCommunity()">👥 Community</a></li>
                    <li><a href="#" onclick="showFeedback()">💬 Feedback</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contact Info</h4>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> Student Center, Campus<br>University District</p>
                    <p><i class="fas fa-phone"></i> +1 (555) 123-EVENT</p>
                    <p><i class="fas fa-envelope"></i> hello@eventsphere.edu</p>
                    <p><i class="fas fa-clock"></i> Mon-Fri: 8AM-8PM<br>Sat-Sun: 10AM-6PM</p>
                </div>
                <div class="newsletter-signup">
                    <h5>Stay Updated</h5>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email address" class="newsletter-input">
                        <button type="submit" class="newsletter-btn">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p>&copy; <?php echo e(date('Y')); ?> EventSphere. All rights reserved. | Made with ❤️ by Developer Force Team</p>
                <div class="footer-links">
                    <a href="#" onclick="showPrivacy()">Privacy</a>
                    <a href="#" onclick="showTerms()">Terms</a>
                    <a href="#" onclick="showCookies()">Cookies</a>
                    <a href="#" onclick="showAccessibility()">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        /* EVENTSPHERE FOOTER STYLES */
        .eventsphere-footer {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%) !important;
            color: #fff !important;
            padding: 4rem 2rem 2rem !important;
            margin-top: 2rem !important;
            position: relative !important;
            overflow: visible !important;
            flex-shrink: 0 !important;
            display: block !important;
            visibility: visible !important;
            z-index: 1000 !important;
            width: 100% !important;
            clear: both !important;
            min-height: 400px !important;
            box-sizing: border-box !important;
        }

        .eventsphere-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #F7EFE9, #d4af37, #F7EFE9);
        }

        .eventsphere-footer .footer-content {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)) !important;
            gap: 3rem !important;
            max-width: 1400px !important;
            margin: 0 auto !important;
        }

        .eventsphere-footer .footer-section {
            display: block !important;
            visibility: visible !important;
        }

        .eventsphere-footer .footer-section h4 {
            font-family: 'Futura', sans-serif !important;
            margin-bottom: 1rem !important;
            color: #F7EFE9 !important;
            font-size: 1.2rem !important;
            position: relative !important;
        }

        .eventsphere-footer .footer-section h4::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 30px;
            height: 2px;
            background: linear-gradient(90deg, #F7EFE9, #d4af37);
        }

        .eventsphere-footer .footer-section p {
            font-family: 'Gilroy', sans-serif !important;
            line-height: 1.6 !important;
            color: #ccc !important;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
            color: #ccc;
            text-decoration: none;
            font-family: 'Gilroy', sans-serif;
            transition: color 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: #F7EFE9;
        }

        .footer-logo {
            width: 80px;
            height: auto;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }

        .footer-logo:hover {
            transform: scale(1.05);
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            color: #ccc;
            text-decoration: none;
            font-family: 'Gilroy', sans-serif;
            transition: color 0.3s ease;
        }

        .social-link:hover {
            color: #F7EFE9;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #333;
        }

        .footer-bottom p {
            font-family: 'Gilroy', sans-serif;
            color: #888;
            margin: 0;
        }

        .footer-bottom-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-links {
            display: flex;
            gap: 1.5rem;
        }

        .footer-links a {
            color: #888;
            text-decoration: none;
            font-family: 'Gilroy', sans-serif;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #F7EFE9;
        }

        .eventsphere-footer .contact-info {
            margin-bottom: 1.5rem;
        }

        .eventsphere-footer .contact-info p {
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .eventsphere-footer .contact-info i {
            color: #F7EFE9;
            width: 16px;
        }

        .eventsphere-footer .newsletter-signup {
            margin-top: 1.5rem;
        }

        .eventsphere-footer .newsletter-signup h5 {
            font-family: 'Futura', sans-serif;
            color: #F7EFE9;
            margin-bottom: 0.8rem;
            font-size: 1rem;
        }

        .eventsphere-footer .newsletter-form {
            display: flex;
            gap: 0.5rem;
            flex-direction: column;
        }

        .eventsphere-footer .newsletter-input {
            padding: 0.8rem;
            border: 1px solid #444;
            background: #2a2a2a;
            color: #fff;
            border-radius: 4px;
            font-family: 'Gilroy', sans-serif;
            font-size: 0.9rem;
        }

        .eventsphere-footer .newsletter-input::placeholder {
            color: #888;
        }

        .newsletter-btn {
            padding: 0.8rem 1.2rem;
            background: #F7EFE9;
            color: #1a1a1a;
            border: none;
            border-radius: 4px;
            font-family: 'Futura', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .newsletter-btn:hover {
            background: #fff;
            transform: translateY(-2px);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #2a2a2a;
            color: #ccc;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: #F7EFE9;
            color: #1a1a1a;
            transform: translateY(-3px);
        }

        .eventsphere-footer .newsletter-btn {
            padding: 0.8rem 1.2rem;
            background: linear-gradient(135deg, #F7EFE9, #d4af37);
            color: #1a1a1a;
            border: none;
            border-radius: 4px;
            font-family: 'Futura', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(247, 239, 233, 0.2);
        }

        .eventsphere-footer .newsletter-btn:hover {
            background: linear-gradient(135deg, #fff, #F7EFE9);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(247, 239, 233, 0.4);
        }

        @media (max-width: 768px) {
            .eventsphere-footer {
                padding: 3rem 1rem 1.5rem;
            }

            .eventsphere-footer .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
            }

            .eventsphere-footer .social-links {
                justify-content: center;
            }

            .eventsphere-footer .footer-bottom-content {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .eventsphere-footer .footer-links {
                justify-content: center;
            }

            .eventsphere-footer .newsletter-form {
                max-width: 300px;
                margin: 0 auto;
            }
        }
    </style>

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- Locomotive Scroll -->
    <script src="https://cdn.jsdelivr.net/npm/locomotive-scroll@3.5.4/dist/locomotive-scroll.min.js"></script>

    <!-- Two Good Co Scripts -->
    <script src="<?php echo e(asset('js/navigation.js')); ?>"></script>
    <script src="<?php echo e(asset('js/twogood.js')); ?>"></script>

    <!-- Additional scripts for specific pages -->
    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script>
    // Footer link functions
    function downloadApp() {
        alert('Mobile app coming soon! Stay tuned for updates.');
    }

    function showNewsletter() {
        alert('Newsletter signup feature coming soon!');
    }

    function showHelp() {
        alert('Help center is under development. For immediate assistance, please contact us directly.');
    }

    function showPrivacy() {
        alert('Privacy Policy: We respect your privacy and protect your personal information. Full policy coming soon.');
    }

    function showTerms() {
        alert('Terms of Service: By using our platform, you agree to our terms. Full terms coming soon.');
    }

    function showCookies() {
        alert('Cookie Policy: We use cookies to enhance your experience. Full policy coming soon.');
    }

    function showAccessibility() {
        alert('Accessibility: We are committed to making our platform accessible to everyone.');
    }

    function showVolunteer() {
        alert('Volunteer opportunities available! Contact us to learn more about how you can help.');
    }

    function showPartnership() {
        alert('Partnership opportunities: We welcome collaborations with organizations that share our values.');
    }

    function showDonate() {
        alert('Donation platform coming soon! Thank you for your interest in supporting our cause.');
    }

    function showSponsorship() {
        alert('Sponsorship opportunities available for events and programs. Contact us for details.');
    }

    function showCommunity() {
        alert('Join our community! Connect with like-minded individuals working for positive change.');
    }

    function showFeedback() {
        alert('We value your feedback! Please contact us with your suggestions and comments.');
    }

    // Newsletter form submission
    document.addEventListener('DOMContentLoaded', function() {
        const newsletterForm = document.querySelector('.newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = this.querySelector('.newsletter-input').value;
                if (email) {
                    alert('Thank you for subscribing! Newsletter feature coming soon.');
                    this.querySelector('.newsletter-input').value = '';
                } else {
                    alert('Please enter a valid email address.');
                }
            });
        }
    });
    </script>
</body>
</html>

<?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/layouts/public.blade.php ENDPATH**/ ?>