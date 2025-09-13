function locomotiveAnimation() {
    gsap.registerPlugin(ScrollTrigger);
  
    // Using Locomotive Scroll from Locomotive https://github.com/locomotivemtl/locomotive-scroll
  
    const locoScroll = new LocomotiveScroll({
      el: document.querySelector("#main"),
      smooth: true,
    });
    // each time Locomotive Scroll updates, tell ScrollTrigger to update too (sync positioning)
    locoScroll.on("scroll", ScrollTrigger.update);
  
    // tell ScrollTrigger to use these proxy methods for the "#main" element since Locomotive Scroll is hijacking things
    ScrollTrigger.scrollerProxy("#main", {
      scrollTop(value) {
        return arguments.length
          ? locoScroll.scrollTo(value, 0, 0)
          : locoScroll.scroll.instance.scroll.y;
      }, // we don't have to define a scrollLeft because we're only scrolling vertically.
      getBoundingClientRect() {
        return {
          top: 0,
          left: 0,
          width: window.innerWidth,
          height: window.innerHeight,
        };
      },
      // LocomotiveScroll handles things completely differently on mobile devices - it doesn't even transform the container at all! So to get the correct behavior and avoid jitters, we should pin things with position: fixed on mobile. We sense it by checking to see if there's a transform applied to the container (the LocomotiveScroll-controlled element).
      pinType: document.querySelector("#main").style.transform
        ? "transform"
        : "fixed",
    });
  
    // each time the window updates, we should refresh ScrollTrigger and then update LocomotiveScroll.
    ScrollTrigger.addEventListener("refresh", () => locoScroll.update());
  
    // after everything is set up, refresh() ScrollTrigger and update LocomotiveScroll because padding may have been added for pinning, etc.
    ScrollTrigger.refresh();
  }
  locomotiveAnimation();
  
  function navbarAnimation() {
    gsap.to("#nav-part1 svg", {
      transform: "translateY(-100%)",
      scrollTrigger: {
        trigger: "#page1",
        scroller: "#main",
        start: "top 0",
        end: "top -5%",
        scrub: true,
      },
    });
    gsap.to("#nav-part2 #links", {
      transform: "translateY(-100%)",
      opacity: 0,
      scrollTrigger: {
        trigger: "#page1",
        scroller: "#main",
        start: "top 0",
        end: "top -5%",
        scrub: true,
      },
    });
  }
  navbarAnimation()
  
  function videoconAnimation() {
    var videocon = document.querySelector("#video-container");
    var playbtn = document.querySelector("#play");
    videocon.addEventListener("mouseenter", function () {
      gsap.to(playbtn, {
        scale: 1,
        opacity: 1,
      });
    });
    videocon.addEventListener("mouseleave", function () {
      gsap.to(playbtn, {
        scale: 0,
        opacity: 0,
      });
    });
    document.addEventListener("mousemove", function (dets) {
      gsap.to(playbtn, {
        left: dets.x - 70,
        top: dets.y - 80,
      });
    });
  }
  videoconAnimation();
  
  function loadinganimation() {
    gsap.from("#page1 h1", {
      y: 100,
      opacity: 0,
      delay: 0.5,
      duration: 0.9,
      stagger: 0.3,
    });
    gsap.from("#page1 #video-container", {
      scale: 0.9,
      opacity: 0,
      delay: 1.3,
      duration: 0.5,
    });
  }
  loadinganimation();
  
  function cursorAnimation() {
    document.addEventListener("mousemove", function (dets) {
      gsap.to("#cursor", {
        left: dets.x,
        top: dets.y,
      });
    });
    // document.querySelector("#child1").addEventListener("mouseenter",function(){
  
    // })
  
    // document.querySelector("#child1").addEventListener("mouseleave",function(){
    //   gsap.to("#cursor",{
    //     transform: 'translate(-50%,-50%) scale(0)'
    //   })
    // })
    document.querySelectorAll(".child").forEach(function (elem) {
      elem.addEventListener("mouseenter", function () {
        gsap.to("#cursor", {
          transform: "translate(-50%,-50%) scale(1)",
        });
      });
      elem.addEventListener("mouseleave", function () {
        gsap.to("#cursor", {
          transform: "translate(-50%,-50%) scale(0)",
        });
      });
    });
  }
  cursorAnimation();

  // jab menu icon pe click hoga to menu.html par redirect karega
document.addEventListener("DOMContentLoaded", function () {
    const menuIcon = document.querySelector(".ri-menu-fill");

    if (menuIcon) {
        menuIcon.addEventListener("click", function () {
            window.location.href = "/menu"; // redirect to Laravel menu route
        });
    }
});
function page2Animation() {
    var rightElems = document.querySelectorAll(".right-elem")

    rightElems.forEach(function (elem) {
        elem.addEventListener("mouseenter", function () {




            gsap.to(elem.childNodes[3], {
                opacity: 1,
                scale: 1
            })
        })
        elem.addEventListener("mouseleave", function () {
            gsap.to(elem.childNodes[3], {
                opacity: 0,
                scale: 0
            })
        })
        elem.addEventListener("mousemove", function (dets) {

            gsap.to(elem.childNodes[3], {
                x: dets.x - elem.getBoundingClientRect().x - 90,
                y: dets.y - elem.getBoundingClientRect().y - 215
            })
        })
    })
}
page2Animation();




// Page6 animations
function page6Animation() {
  // Animate the h2 title
  gsap.to(".page6 h2", {
    opacity: 1,
    y: 0,
    duration: 1,
    ease: "power3.out",
    scrollTrigger: {
      trigger: ".page6",
      scroller: "#main",
      start: "top 70%",
      end: "top 40%",
      toggleActions: "play none none reverse"
    }
  });

  // Animate each box with stagger
  gsap.to(".page6 .box", {
    opacity: 1,
    x: 0,
    duration: 0.8,
    ease: "power3.out",
    stagger: 0.2,
    scrollTrigger: {
      trigger: ".page6",
      scroller: "#main",
      start: "top 60%",
      end: "top 30%",
      toggleActions: "play none none reverse"
    }
  });
}
page6Animation();

// Page6 cursor functionality
function page6CursorAnimation() {
var cursor = document.querySelector("#cursor");
var boxes = document.querySelectorAll(".page6 .box");

console.log("Page6 cursor setup - Cursor found:", !!cursor);
console.log("Page6 cursor setup - Boxes found:", boxes.length);

boxes.forEach(function(elem){
    elem.addEventListener("mouseenter",function(){
        var att = elem.getAttribute("data-image");
        console.log("Box hovered, image URL:", att);

        if(cursor && att) {
            // Use GSAP for smooth animation
            gsap.to(cursor, {
                width: "470px",
                height: "370px",
                borderRadius: "0px",
                backgroundColor: "transparent",
                backgroundImage: `url(${att})`,
                backgroundSize: "cover",
                backgroundPosition: "center",
                backgroundRepeat: "no-repeat",
                scale: 1,
                duration: 0.3,
                ease: "power2.out"
            });
        }
        // Add hover effect to box
        elem.style.backgroundColor = "rgba(255, 255, 255, 0.05)";
    });

    elem.addEventListener("mouseleave",function(){
        if(cursor) {
            // Use GSAP to return to normal state
            gsap.to(cursor, {
                width: "180px",
                height: "180px",
                borderRadius: "50%",
                backgroundColor: "rgba(224, 139, 189, 0.814)",
                backgroundImage: "none",
                scale: 0,
                duration: 0.3,
                ease: "power2.out"
            });
        }
        // Remove hover effect
        elem.style.backgroundColor = "transparent";
    });
});
}
page6CursorAnimation();

// Page7 floating images animation
function page7Animation() {
  // Initial setup - image containers are hidden by CSS
  gsap.set(".page7 .floating-images .img-container", {
    opacity: 0,
    scale: 0.8,
  });

  // Animate image containers when page7 comes into view
  gsap.to(".page7 .floating-images .img-container", {
    opacity: 1,
    scale: 1,
    duration: 1.5,
    ease: "power3.out",
    stagger: 0.1,
    scrollTrigger: {
      trigger: ".page7",
      scroller: "#main",
      start: "top 70%",
      end: "top 30%",
      toggleActions: "play none none reverse"
    }
  });

  // Mouse interaction for floating effect
  document.querySelectorAll('.page7 .floating-images .img-container').forEach((container) => {
    container.addEventListener('mousemove', (e) => {
      const rect = container.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      const centerX = rect.width / 4;
      const centerY = rect.height / 4;
      const offsetX = (x - centerX) / centerX; // -1 to 1
      const offsetY = (y - centerY) / centerY;

      // Move max 20px in each direction for subtle effect
      gsap.to(container, {
        x: offsetX * 20,
        y: offsetY * 20,
        duration: 0.3,
        ease: "power2.out"
      });
    });

    container.addEventListener('mouseleave', () => {
      gsap.to(container, {
        x: 0,
        y: 0,
        duration: 0.5,
        ease: "power2.out"
      });
    });
  });
}
page7Animation();
