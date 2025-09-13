<?php $__env->startSection('title', 'EventSphere - Home'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Enhanced hover effects for home page images */
    .imge img, .right-elem img, .sec-right img {
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        border-radius: 10px;
    }

    .imge:hover img, .right-elem:hover img, .sec-right:hover img {
        transform: scale(1.05);
        filter: brightness(1.1) contrast(1.05);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    /* Box hover effects */
    .box {
        transition: all 0.3s ease;
        cursor: pointer;
        border-radius: 10px;
        overflow: hidden;
    }

    .box:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    /* Gallery floating images hover effects */
    .img-container {
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: pointer;
        border-radius: 15px;
        overflow: hidden;
    }

    .img-container:hover {
        transform: scale(1.08) rotate(2deg);
        box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        z-index: 10;
    }

    .img-container img {
        transition: all 0.4s ease;
    }

    .img-container:hover img {
        transform: scale(1.1);
        filter: brightness(1.1) contrast(1.1);
    }

    .img-name {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        color: white;
        padding: 1rem;
        font-family: 'Futura', sans-serif;
        font-weight: 600;
        text-align: center;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }

    .img-container:hover .img-name {
        transform: translateY(0);
    }

    /* Logo hover effect */
    #btm6-part1 img {
        transition: all 0.3s ease;
    }

    #btm6-part1:hover img {
        transform: scale(1.05);
        filter: brightness(1.1);
    }

    /* Play button hover effect */
    #play {
        transition: all 0.3s ease;
    }

    #play:hover {
        transform: scale(1.1);
        background-color: rgba(255,255,255,0.9);
        color: #000;
    }
    #page1{
        line-height: -8;

    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div id="page1">
<h1>Ideas</h1>
<h1>Events Memories</h1>
<h1></h1>


    <div id="video-container">
        <div id="play">PLAY</div>
        <video autoplay loop muted src="<?php echo e(asset('video.mp4')); ?>"></video>
    </div>
</div>

<div id="page2">
    <div id="scroller">
        <div id="scroller-in">
            <h4>TOPTRACER RANGE</h4>
            <h4>GOLF LESSONS</h4>
            <h4>ADVENTURE GOLF</h4>
            <h4>COFFEE SHOP</h4>
            <h4>LEAGUES</h4>
        </div>
        <div id="scroller-in">
            <h4>TOPTRACER RANGE</h4>
            <h4>GOLF LESSONS</h4>
            <h4>ADVENTURE GOLF</h4>
            <h4>COFFEE SHOP</h4>
            <h4>LEAGUES</h4>
        </div>
    </div>
    <div id="scroller" class="two">
        <div id="scroller-in">
            <h4>TOPTRACER RANGE</h4>
            <h4>GOLF LESSONS</h4>
            <h4>ADVENTURE GOLF</h4>
            <h4>COFFEE SHOP</h4>
            <h4>LEAGUES</h4>
        </div>
        <div id="scroller-in">
            <h4>TOPTRACER RANGE</h4>
            <h4>GOLF LESSONS</h4>
            <h4>ADVENTURE GOLF</h4>
            <h4>COFFEE SHOP</h4>
            <h4>LEAGUES</h4>
        </div>
    </div>
    <div id="scroller">
        <div id="scroller-in">
            <h4>TOPTRACER RANGE</h4>
            <h4>GOLF LESSONS</h4>
            <h4>ADVENTURE GOLF</h4>
            <h4>COFFEE SHOP</h4>
            <h4>LEAGUES</h4>
        </div>
        <div id="scroller-in">
            <h4>TOPTRACER RANGE</h4>
            <h4>GOLF LESSONS</h4>
            <h4>ADVENTURE GOLF</h4>
            <h4>COFFEE SHOP</h4>
            <h4>LEAGUES</h4>
        </div>
    </div>
</div>
<div id="page3">
    <div id="center-page3">
        <div id="left-page3">
            <img src="<?php echo e(asset('images/c7.jpg')); ?>" 
                 alt="EventSphere Community" 
                 style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
        </div>
       <div id="right-page3">
    <h2>EventSphere</h2>
    <p>
        At EventSphere, we believe every student deserves the chance to grow, connect, and shine.  
        Our platform brings the college community together through inspiring workshops, interactive seminars, 
        exciting cultural events, and transformative learning opportunities — all designed to shape your journey 
        and future success.  
    </p>
    <button>EXPLORE EVENTS</button>
</div>

    </div>
</div>



<div id="page4">
    <div id="page4-left">
        <p>TOPTRACER RANGE</p>
        <h5>
            Experience golf like never before! Our Toptracer Range technology brings innovation to a 
            traditional driving range — making practice sessions more interactive, fun, and competitive. 
            Perfect for both beginners and pros.
        </h5>
        <div class="imge">
            <img src="<?php echo e(asset('images/c1.jpg')); ?>" alt="Toptracer Range" style="width:100%; height:auto; border-radius:12px;">
        </div>
    </div>

    <div id="page4-right">
        <div class="right-elem">
            <h2>COMMUNITY KITCHEN</h2>
            <p>
                A warm space where food and friendship come together. Our community kitchen 
                serves fresh meals and spreads the joy of togetherness.  
            </p>
            <img src="<?php echo e(asset('images/c2.jpg')); ?>" alt="Fresh Ingredients" style="width:100%; height:auto; border-radius:12px;">
        </div>

        <div class="right-elem">
            <h2>COOKING CLASSES</h2>
            <p>
                Learn, cook, and share! From basic skills to delicious recipes, our cooking 
                classes are designed to inspire creativity and confidence in the kitchen.  
            </p>
            <img src="<?php echo e(asset('images/c3.jpg')); ?>" alt="Cooking Together" style="width:100%; height:auto; border-radius:12px;">
        </div>

        <div class="right-elem">
            <h2>COMMUNITY EVENTS</h2>
            <p>
                Celebrate unity and culture with events that bring everyone together. From 
                food festivals to family gatherings, we create memories that last.  
            </p>
            <img src="<?php echo e(asset('images/c4.jpg')); ?>" alt="Community Feast" style="width:100%; height:auto; border-radius:12px;">
        </div>
    </div>
</div>


<div id="page5">
    <div class="section">
        <div class="sec-left">
            <h2>SIMULATOR</h2>
            <p>
                Upgrade your range session by taking your practice to the next level with our
                simulator experience.
            </p>
        </div>
        <div class="sec-right child">
            <img src="<?php echo e(asset('images/c9.jpg')); ?>" alt="Garden Harvest">
            <video autoplay loop muted src="<?php echo e(asset('video.mp4')); ?>"></video>
        </div>
    </div>
    <div class="section">
        <div class="sec-left">
            <h2>SUSTAINABLE LIVING</h2>
            <p>
                We promote sustainable practices and eco-friendly living, helping our
                community make positive environmental choices.
            </p>
        </div>
        <div class="sec-right child">
            <img src="<?php echo e(asset('images/c6.png')); ?>" alt="Volunteer Team">
            <video autoplay loop muted src="<?php echo e(asset('video.mp4')); ?>"></video>
        </div>
    </div>
</div>

<div class="page6">
    <h2>WHAT ARE YOU WAITING FOR?</h2>
    <div class="box" data-image="<?php echo e(asset('images/c7.jpg')); ?>">
        <h3>SEMINARS & WORKSHOPS</h3>
        <h4><a href="<?php echo e(url('/browse-events')); ?>" style="color:#333; text-decoration:none; font-weight:bold;">JOIN NOW</a></h4>
    </div>
    <div class="box" data-image="<?php echo e(asset('images/c8.webp')); ?>">
        <h3>GUEST LECTURES</h3>
        <h4><a href="<?php echo e(url('/browse-events')); ?>" style="color:#333; text-decoration:none; font-weight:bold;">LEARN MORE</a></h4>
    </div>
    <div class="box" data-image="<?php echo e(asset('images/c9.jpg')); ?>">
        <h3>CULTURAL EVENTS</h3>
        <h4><a href="<?php echo e(url('/browse-events')); ?>" style="color:#333; text-decoration:none; font-weight:bold;">VOLUNTEER</a></h4>
    </div>
    <div class="box" data-image="<?php echo e(asset('images/c10.png')); ?>">
        <h3>SPORTS & COMPETITIONS</h3>
        <h4><a href="<?php echo e(url('/browse-events')); ?>" style="color:#333; text-decoration:none; font-weight:bold;">GET INVOLVED</a></h4>
    </div>
    <div class="box" data-image="<?php echo e(asset('images/c11.webp')); ?>">
        <h3>COLLEGE FESTIVALS</h3>
        <h4><a href="<?php echo e(url('/browse-events')); ?>" style="color:#333; text-decoration:none; font-weight:bold;">REGISTER</a></h4>
    </div>
</div>






<div id="page6-bottom">
    <div id="btm6-part1" class="btm6-parts">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="EventSphere Logo">
        <p>We believe every student deserves access to enriching experiences. That's why we connect our college community through workshops, seminars, cultural events, and learning opportunities.</p>
    </div>
    <div id="btm6-part2" class="btm6-parts">
        <h5>WHAT WE DO</h5>
        <h4><span style="background-color: #F7EFE9;"></span> EDUCATE</h4>
        <h4><span style="background-color: #F7EFE9;"></span> INSPIRE</h4>
        <h4><span style="background-color: #F7EFE9;"></span> CONNECT</h4>
    </div>
    <div id="btm6-part3" class="btm6-parts">
        <h5>NAVIGATE</h5>
        <h4><a href="<?php echo e(route('home')); ?>" style="text-decoration: none; color: inherit;"><span style="background-color: #F7EFE9;"></span> HOME</a></h4>
        <h4><a href="<?php echo e(route('public.events')); ?>" style="text-decoration: none; color: inherit;"><span style="background-color: #F7EFE9;"></span> EVENTS</a></h4>
        <h4><a href="<?php echo e(route('public.gallery')); ?>" style="text-decoration: none; color: inherit;"><span style="background-color: #F7EFE9;"></span> GALLERY</a></h4>
    </div>
    <div id="btm6-part4" class="btm6-parts">
        <h5>DISCOVER</h5>
        <h4><a href="<?php echo e(route('public.about')); ?>" style="text-decoration: none; color: inherit;"><span style="background-color: #F7EFE9;"></span> ABOUT</a></h4>
        <h4><a href="<?php echo e(route('public.contact')); ?>" style="text-decoration: none; color: inherit;"><span style="background-color: #F7EFE9;"></span> CONTACT</a></h4>
        <h4><a href="<?php echo e(route('login')); ?>" style="text-decoration: none; color: inherit;"><span style="background-color: #F7EFE9;"></span> LOGIN</a></h4>
    </div>
    <div id="btm6-part5" class="btm6-parts">
        <h5>CONNECT</h5>
        <a href="#"><i class="ri-facebook-fill" style="color: #000000ff;"></i></a>
        <a href="#"><i class="ri-instagram-line" style="color: #000000ff;"></i></a>
        <a href="#"><i class="ri-twitter-fill" style="color: #000000ff;"></i></a>
        <a href="#"><i class="ri-linkedin-fill" style="color: #000000ff;"></i></a>
    </div>
</div>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/public/home.blade.php ENDPATH**/ ?>