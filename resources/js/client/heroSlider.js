export function heroSlider() {
    // Hero Slider
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = slides.length;

    function showSlide(n) {
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        currentSlide = (n + totalSlides) % totalSlides;

        slides[currentSlide]?.classList.add('active');
        dots[currentSlide]?.classList.add('active');
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    // Auto slide every 5 seconds
    let autoSlide = setInterval(nextSlide, 5000);

    // Navigation buttons
    document.querySelector('.next-btn')?.addEventListener('click', () => {
        nextSlide();
        clearInterval(autoSlide);
        autoSlide = setInterval(nextSlide, 5000);
    });

    document.querySelector('.prev-btn')?.addEventListener('click', () => {
        prevSlide();
        clearInterval(autoSlide);
        autoSlide = setInterval(nextSlide, 5000);
    });

    // Dots navigation
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            clearInterval(autoSlide);
            autoSlide = setInterval(nextSlide, 5000);
        });
    });

    // Pause on hover
    document.querySelector('.hero-slider')?.addEventListener('mouseenter', () => {
        clearInterval(autoSlide);
    });

    document.querySelector('.hero-slider')?.addEventListener('mouseleave', () => {
        autoSlide = setInterval(nextSlide, 5000);
    });

    // Product Slider
    const slideWrappers = document.querySelectorAll('.product-slider-wrapper');
    
    slideWrappers.forEach(wrapper => {
        const sliderCount = wrapper.dataset.sliderCount;
        const slideWidth = parseInt(wrapper.dataset.sliderWidth);
        
        let currentProductIndex = 0;
        const productCardWidth = slideWidth + 25; // 320px + 25px gap
        console.log(productCardWidth);
        
        const productTrack = wrapper.querySelector('#productTrack');
        const prevProductBtn = wrapper.querySelector('#prevProduct');
        const nextProductBtn = wrapper.querySelector('#nextProduct');
        nextProductBtn?.addEventListener('click', () => {
            if(currentProductIndex < sliderCount){
                currentProductIndex++;
                updateProductSlider(productTrack,productCardWidth,currentProductIndex);
            }
            if(currentProductIndex >= sliderCount-1){
                currentProductIndex = 0;
                updateProductSlider(productTrack,productCardWidth,currentProductIndex);
            }
        });

        prevProductBtn?.addEventListener('click', () => {
            if(currentProductIndex <= sliderCount && currentProductIndex>0){
                currentProductIndex--;
                updateProductSlider(productTrack,productCardWidth,currentProductIndex);
            }
            
        });

        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn')?.addEventListener('click', function () {
            document.querySelector('.main-nav').classList.toggle('active');
            console.log(document.querySelector('.main-nav'));
            
        });

    })

    function updateProductSlider(productTrack,productCardWidth,currentProductIndex) {
        const maxScroll = productTrack.children.length - Math.floor(productTrack.parentElement.offsetWidth / productCardWidth);

        if (currentProductIndex < 0) currentProductIndex = 0;
        if (currentProductIndex > maxScroll) currentProductIndex = maxScroll;

        const translateX = -(currentProductIndex * productCardWidth);
        productTrack.style.transform = `translateX(${translateX}px)`;
    }

}