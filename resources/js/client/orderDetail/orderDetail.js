export function reviewHandle(){
    const reviewBtn = document.querySelectorAll('.review-popup-btn');
    const backDrop = document.querySelector('.back-drop');
    const reviewPopup = document.querySelector('.review-popup');
    const reviewClsBtn = document.querySelector('.rating-cls-btn');
    const reviewConfirmBtn = document.querySelector('.rating-confirm-btn');
    reviewBtn.forEach((btn) => {
        btn.addEventListener('click', () => {
            backDrop.style.display = 'block';
            reviewPopup.style.display = 'block';
        });
    });
    reviewClsBtn?.addEventListener('click', () => {
        reviewPopup.style.display = 'none';
        backDrop.style.display = 'none';
    });
    reviewConfirmBtn?.addEventListener('click', () => {
        
        
    });

}