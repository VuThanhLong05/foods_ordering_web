export function handlePromotionPopup() {
    const proCard = document.querySelectorAll('.promotion-card');
    const closeBtn = document.querySelector('.promotion-popup-close');
    const copyBtn = document.querySelector('.promotion-popup-copy');
    const promotionInf = document.querySelector('.promo-popup-contain');
    const promotionCodeInf = promotionInf?.querySelector('.promotion-code-inf');
    const promotionDescInf = promotionInf?.querySelector('.promotion-desc-inf');
    const promotionDateInf = promotionInf?.querySelector('.promotion-start-date');
    const promotionDateEndInf = promotionInf?.querySelector('.promotion-end-date');
    const promotionValInf = promotionInf?.querySelector('.promotion-val-inf');

    const backDrop = document.querySelector('.back-drop');
    proCard.forEach(function (card) {
        const detailBtn = card.querySelector('.promotion-condition');
        const copyPromotionBtn = card.querySelector('.btn-promotion-active');
        const proCode = card.querySelector('.promotion-left').textContent.trim();
        detailBtn.addEventListener('click', function () {
           
            const backDrop = document.querySelector('.back-drop');
            const popup = document.querySelector('.promo-popup-contain');
            const promotionCode = card.querySelector('.promotion-left').textContent;
            const promotionDesc = card.querySelector('.promotion-desc').textContent;
            const dateStart = card.querySelector('.promotion-date-start').textContent;
            const dateEnd = card.querySelector('.promotion-date-end').textContent;
            const promotionVal = card.querySelector('.promotion-value')
                ? new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(Number(card.querySelector('.promotion-value').textContent))
                : (Number(card.querySelector('.promotion-value-percent').textContent) + '%');
            backDrop.style.display = 'block';
            popup.hidden = false;
            promotionCodeInf.textContent = promotionCode;
            promotionDescInf.textContent = promotionDesc;
            promotionDateInf.textContent = dateStart;
            promotionDateEndInf.textContent = dateEnd;
            promotionValInf.textContent = promotionVal;

        });
        copyPromotionBtn.addEventListener('click', function () {
            navigator.clipboard.writeText(proCode);
            copyPromotionBtn.textContent = 'Đã sao chép';
            setTimeout(() => {
                copyPromotionBtn.textContent = 'Sao chép';
            }, 3000);

        })
    })

    closeBtn?.addEventListener('click', function () {
        promotionInf.hidden = true;
        backDrop.style.display = 'none';
    })
    copyBtn?.addEventListener('click', function () {
        navigator.clipboard.writeText(promotionCodeInf.textContent.trim());
        copyBtn.textContent = 'Đã sao chép';
        setTimeout(() => {
            copyBtn.textContent = 'Sao chép';
        }, 3000);

    });
    // backDrop?.addEventListener('click', function () {
    //     promotionInf ? promotionInf.hidden = true : '';
    //     backDrop.style.display = 'none';
    // });

}
