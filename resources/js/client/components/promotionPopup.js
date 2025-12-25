export function handlePromotionPopup(){
    const proCard = document.querySelectorAll('.coupon-card');
    proCard.forEach(function(){
        console.log(this);   
        const detailBtn = this.getElementByClassName('.coupon-condition');
        detailBtn.addEventListener('click',function(){
            console.log(this);
        });
    })
}