export function handleBackDropClose(){
    const backDrop = document.querySelector('.back-drop');
    const reviewPopup = document.querySelector('.review-popup');
    const promotionInf = document.querySelector('.promo-popup-contain');
    const editProfileForm = document.getElementById('editProfileForm');

    backDrop.addEventListener('click', () => {
        reviewPopup ? reviewPopup.hidden = true : '';
         editProfileForm ? editProfileForm.hidden = true : '';
        promotionInf ? promotionInf.hidden = true : '';
        backDrop.style.display = 'none';
    });

}