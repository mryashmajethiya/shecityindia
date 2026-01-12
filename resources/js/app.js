import './bootstrap';

// Scroll to top functionality
document.addEventListener('DOMContentLoaded', function() {
    const scrollToTopBtn = document.getElementById('scroll-to-top');
    
    if (scrollToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('opacity-100', 'pointer-events-auto');
                scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
            } else {
                scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none');
                scrollToTopBtn.classList.remove('opacity-100', 'pointer-events-auto');
            }
        });

        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuLine1 = document.getElementById('menu-line-1');
    const menuLine2 = document.getElementById('menu-line-2');
    const menuLine3 = document.getElementById('menu-line-3');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            const isOpen = !mobileMenu.classList.contains('hidden');
            
            if (isOpen) {
                mobileMenu.classList.add('hidden');
                menuLine1.classList.remove('top-2', 'rotate-45');
                menuLine1.classList.add('top-0');
                menuLine2.classList.remove('opacity-0');
                menuLine2.classList.add('opacity-100');
                menuLine3.classList.remove('top-2', '-rotate-45');
                menuLine3.classList.add('top-4');
            } else {
                mobileMenu.classList.remove('hidden');
                menuLine1.classList.remove('top-0');
                menuLine1.classList.add('top-2', 'rotate-45');
                menuLine2.classList.remove('opacity-100');
                menuLine2.classList.add('opacity-0');
                menuLine3.classList.remove('top-4');
                menuLine3.classList.add('top-2', '-rotate-45');
            }
        });
        
        // Close menu when clicking on a link
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
                menuLine1.classList.remove('top-2', 'rotate-45');
                menuLine1.classList.add('top-0');
                menuLine2.classList.remove('opacity-0');
                menuLine2.classList.add('opacity-100');
                menuLine3.classList.remove('top-2', '-rotate-45');
                menuLine3.classList.add('top-4');
            });
        });
    }

    // Header scroll effect
    const header = document.getElementById('main-header');
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 10) {
                header.classList.add('bg-white', 'shadow-lg', 'border-b', 'border-gray-200');
                header.classList.remove('bg-white/95', 'backdrop-blur-md');
            } else {
                header.classList.add('bg-white/95', 'backdrop-blur-md');
                header.classList.remove('bg-white', 'shadow-lg', 'border-b', 'border-gray-200');
            }
        });
    }

    // Banner slider functionality
    const bannerSlider = document.getElementById('banner-slider');
    if (bannerSlider) {
        let currentSlide = 0;
        const slides = bannerSlider.querySelectorAll('.slide');
        const totalSlides = slides.length;
        let autoPlayInterval;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('opacity-0', i !== index);
                slide.classList.toggle('opacity-100', i === index);
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function startAutoPlay() {
            if (totalSlides > 1) {
                autoPlayInterval = setInterval(nextSlide, 6000);
            }
        }

        function stopAutoPlay() {
            if (autoPlayInterval) {
                clearInterval(autoPlayInterval);
            }
        }

        const prevBtn = bannerSlider.querySelector('.prev-btn');
        const nextBtn = bannerSlider.querySelector('.next-btn');
        const dots = bannerSlider.querySelectorAll('.dot');

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                stopAutoPlay();
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                showSlide(currentSlide);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                stopAutoPlay();
                nextSlide();
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                stopAutoPlay();
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        startAutoPlay();
    }
});

