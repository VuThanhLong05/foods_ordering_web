export function adminLayout() {
     const flashMessage = document.getElementById("flash-message");
    if (flashMessage) {
        setTimeout(function () {
            flashMessage.classList.remove("show");
            setTimeout(function () {
                flashMessage.remove();
            }, 150);
        }, 5000);
    }F
}