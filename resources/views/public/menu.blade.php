<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Two Good Co</title>
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body>
    <div id="circle">click</div>

    <div id="page2" data-scroll data-scroll-speed="1">
        <div class="overlay"></div>

        <div class="right" id="menuBtn">
            <div class="cross"></div>
            <div class="cross"></div>
            <div class="cross"></div>
        </div>

        <div class="elem" data-img="https://works.studio/assets/imager/images/mineral-health/38349/MIN-1_240208_000417_1a58980f77ae6d8c6a1e26c40e92a05d.jpg">
            <a href="{{ route('home') }}">HOME</a>
            <div class="moving">
                <div class="blur"></div>
                <div class="moving-in">
                    <h5>COMMUNITY</h5>
                    <h5>KITCHEN</h5>
                    <h5>SOCIAL IMPACT</h5>
                    <h5>SUSTAINABILITY</h5>
                    <h5>GOOD FOOD</h5>
                </div>
                <div class="moving-in">
                    <h5>COMMUNITY</h5>
                    <h5>KITCHEN</h5>
                    <h5>SOCIAL IMPACT</h5>
                    <h5>SUSTAINABILITY</h5>
                    <h5>GOOD FOOD</h5>
                </div>
                <div class="moving-in">
                    <h5>COMMUNITY</h5>
                    <h5>KITCHEN</h5>
                    <h5>SOCIAL IMPACT</h5>
                    <h5>SUSTAINABILITY</h5>
                    <h5>GOOD FOOD</h5>
                </div>
                <div class="moving-in">
                    <h5>COMMUNITY</h5>
                    <h5>KITCHEN</h5>
                    <h5>SOCIAL IMPACT</h5>
                    <h5>SUSTAINABILITY</h5>
                    <h5>GOOD FOOD</h5>
                </div>
            </div>
        </div>

        <div class="elem" data-img="https://works.studio/assets/imager/images/converse-global-fa23/37951/converse-21_1a58980f77ae6d8c6a1e26c40e92a05d.jpg">
            <a href="{{ route('public.gallery') }}">GALLERY</a>
            <div class="moving">
                <div class="blur"></div>
                <div class="moving-in">
                    <h5>PHOTOS</h5>
                    <h5>MEMORIES</h5>
                    <h5>COMMUNITY</h5>
                    <h5>MOMENTS</h5>
                    <h5>STORIES</h5>
                </div>
                <div class="moving-in">
                    <h5>PHOTOS</h5>
                    <h5>MEMORIES</h5>
                    <h5>COMMUNITY</h5>
                    <h5>MOMENTS</h5>
                    <h5>STORIES</h5>
                </div>
                <div class="moving-in">
                    <h5>PHOTOS</h5>
                    <h5>MEMORIES</h5>
                    <h5>COMMUNITY</h5>
                    <h5>MOMENTS</h5>
                    <h5>STORIES</h5>
                </div>
                <div class="moving-in">
                    <h5>PHOTOS</h5>
                    <h5>MEMORIES</h5>
                    <h5>COMMUNITY</h5>
                    <h5>MOMENTS</h5>
                    <h5>STORIES</h5>
                </div>
            </div>
        </div>

        <div class="elem" data-img="https://works.studio/assets/imager/images/converse-global-fa23/37951/converse-21_1a58980f77ae6d8c6a1e26c40e92a05d.jpg">
            <a href="{{ route('public.events') }}">EVENTS</a>
            <div class="moving">
                <div class="blur"></div>
                <div class="moving-in">
                    <h5>WORKSHOPS</h5>
                    <h5>COMMUNITY</h5>
                    <h5>COOKING</h5>
                    <h5>LEARNING</h5>
                    <h5>SHARING</h5>
                </div>
                <div class="moving-in">
                    <h5>WORKSHOPS</h5>
                    <h5>COMMUNITY</h5>
                    <h5>COOKING</h5>
                    <h5>LEARNING</h5>
                    <h5>SHARING</h5>
                </div>
                <div class="moving-in">
                    <h5>WORKSHOPS</h5>
                    <h5>COMMUNITY</h5>
                    <h5>COOKING</h5>
                    <h5>LEARNING</h5>
                    <h5>SHARING</h5>
                </div>
                <div class="moving-in">
                    <h5>WORKSHOPS</h5>
                    <h5>COMMUNITY</h5>
                    <h5>COOKING</h5>
                    <h5>LEARNING</h5>
                    <h5>SHARING</h5>
                </div>
            </div>
        </div>

        <div class="elem" data-img="https://works.studio/assets/imager/images/skky-partners/37986/skky-25_1a58980f77ae6d8c6a1e26c40e92a05d.jpg">
            <a href="{{ route('public.about') }}">ABOUT</a>
            <div class="moving">
                <div class="blur"></div>
                <div class="moving-in">
                    <h5>MISSION</h5>
                    <h5>VALUES</h5>
                    <h5>STORY</h5>
                    <h5>TEAM</h5>
                    <h5>PURPOSE</h5>
                </div>
                <div class="moving-in">
                    <h5>MISSION</h5>
                    <h5>VALUES</h5>
                    <h5>STORY</h5>
                    <h5>TEAM</h5>
                    <h5>PURPOSE</h5>
                </div>
                <div class="moving-in">
                    <h5>MISSION</h5>
                    <h5>VALUES</h5>
                    <h5>STORY</h5>
                    <h5>TEAM</h5>
                    <h5>PURPOSE</h5>
                </div>
                <div class="moving-in">
                    <h5>MISSION</h5>
                    <h5>VALUES</h5>
                    <h5>STORY</h5>
                    <h5>TEAM</h5>
                    <h5>PURPOSE</h5>
                </div>
            </div>
        </div>

        <div class="elem" data-img="https://works.studio/assets/imager/images/boldly/37287/BOLDLY-1_1a58980f77ae6d8c6a1e26c40e92a05d.jpg">
            <a href="{{ route('public.contact') }}">CONTACT</a>
            <div class="moving">
                <div class="blur"></div>
                <div class="moving-in">
                    <h5>GET IN TOUCH</h5>
                    <h5>CONNECT</h5>
                    <h5>REACH OUT</h5>
                    <h5>COLLABORATE</h5>
                    <h5>JOIN US</h5>
                </div>
                <div class="moving-in">
                    <h5>GET IN TOUCH</h5>
                    <h5>CONNECT</h5>
                    <h5>REACH OUT</h5>
                    <h5>COLLABORATE</h5>
                    <h5>JOIN US</h5>
                </div>
                <div class="moving-in">
                    <h5>GET IN TOUCH</h5>
                    <h5>CONNECT</h5>
                    <h5>REACH OUT</h5>
                    <h5>COLLABORATE</h5>
                    <h5>JOIN US</h5>
                </div>
                <div class="moving-in">
                    <h5>GET IN TOUCH</h5>
                    <h5>CONNECT</h5>
                    <h5>REACH OUT</h5>
                    <h5>COLLABORATE</h5>
                    <h5>JOIN US</h5>
                </div>
            </div>
        </div>
    </div>

    <script>
        // PAGE LOAD FUNCTION
        function pageLoad() {
            window.addEventListener("load", () => {
                gsap.fromTo(".overlay",
                    { left: 0 },
                    { left: "100%", duration: 1, ease: "power4.inOut" }
                );
            });
        }
        pageLoad();

        // CROSS CLICK → HOME REDIRECT WITH ANIMATION
        const menuBtn = document.getElementById("menuBtn");

        menuBtn.addEventListener("click", () => {
            gsap.fromTo(".overlay",
                { left: "100%" },
                {
                    left: 0,
                    duration: 1,
                    ease: "power4.inOut",
                    onComplete: () => {
                        window.location.href = "{{ route('home') }}";
                    }
                }
            );
        });

        // CURSOR ANIMATION
        const cursor = document.getElementById("circle");
        let mouseX = 0, mouseY = 0;
        let posX = 0, posY = 0;
        const speed = 0.15;

        window.addEventListener("mousemove", (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        function animate() {
            posX += (mouseX - posX) * speed;
            posY += (mouseY - posY) * speed;
            cursor.style.left = posX + "px";
            cursor.style.top = posY + "px";
            requestAnimationFrame(animate);
        }
        animate();

        // Click effect
        window.addEventListener("mousedown", () => {
            cursor.style.transform = "translate(-50%, -50%) scale(0.7)";
        });
        window.addEventListener("mouseup", () => {
            cursor.style.transform = "translate(-50%, -50%) scale(1)";
        });
    </script>
</body>
</html>
