// Hero Slider
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const totalSlides = slides.length;

function showSlide(n) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    currentSlide = (n + totalSlides) % totalSlides;

    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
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
const productTrack = document.getElementById('productTrack');
const prevProductBtn = document.getElementById('prevProduct');
const nextProductBtn = document.getElementById('nextProduct');
let currentProductIndex = 0;
const productCardWidth = 345; // 320px + 25px gap

function updateProductSlider() {
    const maxScroll = productTrack.children.length - Math.floor(productTrack.parentElement.offsetWidth / productCardWidth);

    if (currentProductIndex < 0) currentProductIndex = 0;
    if (currentProductIndex > maxScroll) currentProductIndex = maxScroll;

    const translateX = -(currentProductIndex * productCardWidth);
    productTrack.style.transform = `translateX(${translateX}px)`;
}

nextProductBtn?.addEventListener('click', () => {
    currentProductIndex++;
    updateProductSlider();
});

prevProductBtn?.addEventListener('click', () => {
    currentProductIndex--;
    updateProductSlider();
});

// Mobile menu toggle
document.querySelector('.mobile-menu-btn')?.addEventListener('click', function () {
    document.querySelector('.main-nav').classList.toggle('active');
});

// Search functionality
document.querySelector('.search-bar button')?.addEventListener('click', function () {
    const query = document.querySelector('.search-bar input').value;
    if (query) {
        console.log('Searching for:', query);
        // Handle search here
    }
});

// Add to cart functionality
// document.querySelectorAll('.btn-add-cart').forEach(btn => {
//     btn.addEventListener('click', function(e) {
//         e.preventDefault();
//         const productCard = this.closest('.product-card');
//         const productName = productCard.querySelector('.product-name').textContent;

//         // Animation
//         this.innerHTML = '<i class="fas fa-check"></i> Đã thêm';
//         this.style.background = 'var(--success)';
//         this.style.color = 'white';
//         this.style.borderColor = 'var(--success)';

//         setTimeout(() => {
//             this.innerHTML = 'Thêm';
//             this.style.background = '';
//             this.style.color = '';
//             this.style.borderColor = '';
//         }, 2000);

//         console.log('Added to cart:', productName);
//     });
// });


document.addEventListener("DOMContentLoaded", function () {
    const addButtons = document.querySelectorAll("#btn-add");
    const badgeCartCount = document.getElementById("cart-badge-count");
    addButtons.forEach(async function (button) {
        button.addEventListener("click", async function (event) {
            const foodData = {
                food_item_id: this.parentElement.querySelector('input[name="food_item_id"]').value,
                quantity: this.parentElement.querySelector('input[name="quantity"]').value
            };
            console.log(foodData);
            event.preventDefault();
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'content-type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(foodData)
            });
            const data = await res.json();
            if (data.success) {
                alert('Thêm vào giỏ hàng thành công!');
                badgeCartCount.textContent = data.cart_item_total_count;
            } else {
                alert('Thêm vào giỏ hàng thất bại!');
            }
            // badgeCartCount.textContent = data.cart_item_total_count;
            console.log(data);
        });
    });

});
