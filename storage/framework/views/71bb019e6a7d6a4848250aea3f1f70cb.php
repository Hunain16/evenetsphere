

<?php $__env->startSection('title', 'Events - eventsphere'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .events-hero {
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

    .events-hero h1 {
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

    .events-hero p {
        font-size: clamp(1rem, 1.5vw, 1.8rem);
        text-align: center;
        max-width: 65%;
        line-height: 1.7;
        color: #555;
        font-family: 'Gilroy', sans-serif;
        font-weight: 400;
        margin-bottom: 4vw;
    }

    .events-content {
        padding: 8vw 5vw;
        background-color: #F7EFE9;
    }

    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 3rem;
        margin-top: 4rem;
    }

    .event-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }

    .event-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .event-image {
        width: 100%;
        height: 250px;
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .event-date {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(0,0,0,0.8);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-family: 'Futura', sans-serif;
        font-size: 0.9rem;
    }

    .event-content {
        padding: 2rem;
    }

    .event-title {
        font-family: 'Futura', sans-serif;
        font-size: 1.5rem;
        margin-bottom: 1rem;
        color: #1a1a1a;
    }

    .event-description {
        font-family: 'Gilroy', sans-serif;
        color: #666;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .event-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .event-time, .event-location {
        font-family: 'Gilroy', sans-serif;
        font-size: 0.9rem;
        color: #888;
    }

    .event-btn {
        background: #1a1a1a;
        color: white;
        padding: 0.8rem 2rem;
        border: none;
        border-radius: 25px;
        font-family: 'Futura', sans-serif;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
        width: 100%;
    }

    .event-btn:hover {
        background: #333;
    }

    .section-title {
        font-family: 'Futura', sans-serif;
        font-size: clamp(2rem, 4vw, 3rem);
        text-align: center;
        margin-bottom: 2rem;
        color: #1a1a1a;
    }

    @media (max-width: 768px) {
        .events-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .event-details {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="events-hero">
    <h1>Events</h1>
    <p>
        Join our community events, workshops, and gatherings. 
        Together we create positive change through food and connection.
    </p>
</div>

<div class="events-content">
    <h2 class="section-title">Upcoming Community Events</h2>
    
    <div class="events-grid">
        <div class="event-card">
            <div class="event-image" style="background-image: url('<?php echo e(asset('images/c1.jpg')); ?>');">
                <div class="event-date">Dec 15</div>
            </div>
            <div class="event-content">
                <h3 class="event-title">Community Cooking Workshop</h3>
                <p class="event-description">
                    Learn to cook nutritious meals with fresh, local ingredients. 
                    Perfect for beginners and experienced cooks alike.
                </p>
                <div class="event-details">
                    <span class="event-time">2:00 PM - 5:00 PM</span>
                    <span class="event-location">Community Kitchen</span>
                </div>
                <a href="<?php echo e(auth()->check() ? route('events.index') : route('login')); ?>" class="event-btn">Register Now</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image" style="background-image: url('<?php echo e(asset('images/c2.jpg')); ?>');">
                <div class="event-date">Dec 18</div>
            </div>
            <div class="event-content">
                <h3 class="event-title">Sustainable Living Talk</h3>
                <p class="event-description">
                    Discover practical ways to reduce waste and live more sustainably. 
                    Join our expert panel discussion.
                </p>
                <div class="event-details">
                    <span class="event-time">6:00 PM - 8:00 PM</span>
                    <span class="event-location">Main Hall</span>
                </div>
                <a href="<?php echo e(auth()->check() ? route('events.index') : route('login')); ?>" class="event-btn">Register Now</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image" style="background-image: url('<?php echo e(asset('images/c3.jpg')); ?>');">
                <div class="event-date">Dec 22</div>
            </div>
            <div class="event-content">
                <h3 class="event-title">Holiday Community Feast</h3>
                <p class="event-description">
                    Celebrate the season with our community. Share food, stories,
                    and create lasting memories together.
                </p>
                <div class="event-details">
                    <span class="event-time">12:00 PM - 4:00 PM</span>
                    <span class="event-location">Community Garden</span>
                </div>
                <a href="<?php echo e(auth()->check() ? route('events.index') : route('login')); ?>" class="event-btn">Register Now</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image" style="background-image: url('<?php echo e(asset('images/c4.jpg')); ?>');">
                <div class="event-date">Dec 28</div>
            </div>
            <div class="event-content">
                <h3 class="event-title">New Year Volunteer Drive</h3>
                <p class="event-description">
                    Start the new year by giving back. Join our volunteer team 
                    and make a difference in the community.
                </p>
                <div class="event-details">
                    <span class="event-time">9:00 AM - 3:00 PM</span>
                    <span class="event-location">Various Locations</span>
                </div>
                <a href="<?php echo e(auth()->check() ? route('events.index') : route('login')); ?>" class="event-btn">Register Now</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image" style="background-image: url('<?php echo e(asset('images/c5.jpg')); ?>');">
                <div class="event-date">Jan 5</div>
            </div>
            <div class="event-content">
                <h3 class="event-title">Garden to Table Workshop</h3>
                <p class="event-description">
                    Learn about growing your own food and preparing fresh,
                    healthy meals from garden to table.
                </p>
                <div class="event-details">
                    <span class="event-time">10:00 AM - 2:00 PM</span>
                    <span class="event-location">Community Garden</span>
                </div>
                <a href="<?php echo e(auth()->check() ? route('events.index') : route('login')); ?>" class="event-btn">Register Now</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image" style="background-image: url('<?php echo e(asset('images/c6.jpg')); ?>');">
                <div class="event-date">Jan 12</div>
            </div>
            <div class="event-content">
                <h3 class="event-title">Community Art & Food Festival</h3>
                <p class="event-description">
                    Celebrate creativity and community with local artists,
                    food vendors, and live entertainment.
                </p>
                <div class="event-details">
                    <span class="event-time">11:00 AM - 6:00 PM</span>
                    <span class="event-location">Central Park</span>
                </div>
                <a href="<?php echo e(auth()->check() ? route('events.index') : route('login')); ?>" class="event-btn">Register Now</a>
            </div>
        </div>
    </div>
</div>

<!-- DIRECT FOOTER FOR EVENTS PAGE -->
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

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/public/events.blade.php ENDPATH**/ ?>