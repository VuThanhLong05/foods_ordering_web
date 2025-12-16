document.addEventListener('DOMContentLoaded', () => {
    const promotionCodeInput = document.getElementById('promotion_code');
    const applyPromotionBtn = document.getElementById('apply-promotion-btn');
    const promotionSuccessSpan = document.getElementById('promotion-success');
    const promotionErrorSpan = document.getElementById('promotion-error');
    const discountSpan = document.getElementById('discount');
    const totalSpan = document.getElementById('total');
    promotionCodeInput.addEventListener('input', () => {
        if (promotionCodeInput.value.trim() !== '') {
            applyPromotionBtn.hidden = false;
        } else {
            applyPromotionBtn.hidden = true;
        }
    });
    applyPromotionBtn.addEventListener('click', async () => {
        const code = promotionCodeInput.value.trim();
        if (code === '') return;
        // Simulate an AJAX request to validate the promotion code
        const res = await fetch('/checkout/promotion-code-check', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ promotion_code: code })
        })
        
        const data = await res.json();
        console.log(data);
        if (data.valid) {
            promotionErrorSpan.textContent = '';
            promotionSuccessSpan.hidden = false;
            promotionSuccessSpan.textContent = `Mã giảm giá hợp lệ!`;
            discountSpan.textContent = `- ${new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(data.promotion.discount)}`;
            totalSpan.textContent = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(data.promotion.total);
        } else {
            promotionSuccessSpan.textContent = '';
            promotionErrorSpan.hidden = false;
            promotionErrorSpan.textContent = data.message;
        }
    });
});