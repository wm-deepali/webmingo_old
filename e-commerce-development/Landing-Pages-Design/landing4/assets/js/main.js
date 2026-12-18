/**
 * Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // Initialize AOS Animation Library
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        offset: 50
    });

    // Sticky Header Change on Scroll
    const header = document.getElementById('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.add('scrolled'); // Always keep slight shadow
        }
    });

    // Initialize Text Swiper (Left Side)
    const textSwiper = new Swiper('.text-swiper', {
        direction: 'vertical',
        effect: 'slide',
        loop: true,
        speed: 1000,
        allowTouchMove: false,
    });

    // Initialize Hero Swiper (Right Side)
    const heroSwiper = new Swiper('.hero-swiper', {
        direction: 'vertical',
        effect: 'slide',
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        speed: 1000,
        autoHeight: true,
        allowTouchMove: false, // Prevent user drag to keep it as a pure animation display
    });

    // Synchronize both swipers so text moves with the image
    if (heroSwiper.controller && textSwiper.controller) {
        heroSwiper.controller.control = textSwiper;
        textSwiper.controller.control = heroSwiper;
    }

    // Initialize ERP Features Swiper
    const erpSwiper = new Swiper('.erp-swiper', {
        slidesPerView: 1,
        loop: true,
        autoplay: {
            delay: 4500,
            disableOnInteraction: false,
        },
        speed: 1000,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        pagination: {
            el: '.erp-pagination',
            clickable: true,
        },
    });

    // Initialize Testimonials Swiper
    const testimonialsSwiper = new Swiper('.testimonials-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            },
        }
    });

    // Counter Animation function
    const counters = document.querySelectorAll('.counter-value');
    const speed = 200; // Lower is faster

    const startCounters = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 15);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    };

    // Trigger counters when scrolled into view
    let counterStarted = false;
    const counterSection = document.querySelector('.animated-counter');
    
    if (counterSection) {
        window.addEventListener('scroll', () => {
            const sectionPos = counterSection.getBoundingClientRect().top;
            const screenPos = window.innerHeight;
            if (sectionPos < screenPos && !counterStarted) {
                startCounters();
                counterStarted = true;
            }
        });
    }

    // Lead Form Submission Mock
    const leadForm = document.getElementById('leadForm');
    if (leadForm) {
        leadForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = leadForm.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            btn.disabled = true;

            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Request Received!';
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-success');
                leadForm.reset();

                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-primary');
                    btn.disabled = false;
                }, 3000);
            }, 1500);
        });
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if(href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    // Adjust offset for sticky header
                    const headerOffset = header.offsetHeight;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth"
                    });
                }
            }
        });
    });

});
