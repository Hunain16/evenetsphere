

<?php $__env->startSection('title', 'Contact - Two Good Co'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .contact-hero {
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

    .contact-hero h1 {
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

    .contact-hero p {
        font-size: clamp(1rem, 1.5vw, 1.8rem);
        text-align: center;
        max-width: 65%;
        line-height: 1.7;
        color: #555;
        font-family: 'Gilroy', sans-serif;
        font-weight: 400;
        margin-bottom: 4vw;
    }

    .contact-content {
        padding: 8vw 5vw;
        background-color: #F7EFE9;
    }

    .contact-form {
        background: #fff;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 4rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .contact-form h2 {
        font-family: 'Futura', sans-serif;
        font-size: 2rem;
        margin-bottom: 2rem;
        color: #1a1a1a;
        text-align: center;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        font-family: 'Futura', sans-serif;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #eee;
        border-radius: 10px;
        font-family: 'Gilroy', sans-serif;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #1a1a1a;
    }

    .submit-btn {
        background: #1a1a1a;
        color: #fff;
        padding: 1rem 2rem;
        border: none;
        border-radius: 25px;
        font-family: 'Futura', sans-serif;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
        width: 100%;
    }

    .submit-btn:hover {
        background: #333;
    }

    .contact-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 4rem;
    }

    .info-card {
        background: #fff;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    .info-card i {
        font-size: 2rem;
        color: #1a1a1a;
        margin-bottom: 1rem;
    }

    .info-card h3 {
        font-family: 'Futura', sans-serif;
        margin-bottom: 1rem;
        color: #1a1a1a;
    }

    .info-card p {
        color: #666;
        margin: 0;
        font-family: 'Gilroy', sans-serif;
    }

    .row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .col-md-6 {
        flex: 1;
    }

    @media (max-width: 768px) {
        .row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="contact-hero">
    <h1>Contact</h1>
    <p>
        Get in touch with us. We'd love to hear from you and answer any questions
        about our community programs.
    </p>
</div>

<div class="contact-content">
    <div class="contact-form">
        <h2>Send us a Message</h2>
        <form id="contactForm">
            <?php echo csrf_field(); ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="first_name" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="last_name" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="subject">Subject *</label>
                <input type="text" id="subject" name="subject" required>
            </div>

            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" rows="5" required placeholder="Tell us how we can help you..."></textarea>
            </div>

            <button type="submit" class="submit-btn">
                Send Message
            </button>
        </form>
    </div>

    <div class="contact-info">
        <div class="info-card">
            <i class="fas fa-map-marker-alt"></i>
            <h3>Visit Us</h3>
            <p>123 Community Street<br>Melbourne, VIC 3000<br>Australia</p>
        </div>

        <div class="info-card">
            <i class="fas fa-phone"></i>
            <h3>Call Us</h3>
            <p>+61 3 1234 5678<br>Mon - Fri: 9AM - 5PM</p>
        </div>

        <div class="info-card">
            <i class="fas fa-envelope"></i>
            <h3>Email Us</h3>
            <p>hello@twogood.com.au<br>info@twogood.com.au</p>
        </div>
    </div>
</div>

<!-- DIRECT FOOTER FOR CONTACT PAGE -->
<footer style="background: #1a1a1a; color: white; padding: 40px 20px; margin-top: 50px; width: 100%; display: block;">
    <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
        <h3 style="color: #F7EFE9; margin-bottom: 20px;">EventSphere</h3>
        <p style="margin-bottom: 30px;">Connecting students through meaningful events, workshops, and experiences.</p>

        <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; margin-bottom: 30px;">
            <div>
                <h4 style="color: #F7EFE9; margin-bottom: 15px;">Quick Links</h4>
                <a href="<?php echo e(route('home')); ?>" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">🏠 Home</a>
                <a href="<?php echo e(route('public.about')); ?>" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">ℹ️ About</a>
                <a href="<?php echo e(route('public.events')); ?>" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">📅 Events</a>
                <a href="<?php echo e(route('public.gallery')); ?>" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">🖼️ Gallery</a>
                <a href="<?php echo e(route('public.contact')); ?>" style="color: #ccc; text-decoration: none; display: block; margin-bottom: 8px;">📞 Contact</a>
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
            <p style="color: #888; margin: 0;">&copy; <?php echo e(date('Y')); ?> EventSphere. All rights reserved. | Made with ❤️ by Developer Force Team</p>
        </div>
    </div>
</footer>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/public/contact.blade.php ENDPATH**/ ?>