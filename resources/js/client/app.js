import '../bootstrap';
import { navActive } from './headers/nav';
import { heroSlider } from './heroSlider';
import { cartUxHandler } from './cart/cart';
import { menuUxHandler } from './menu/menu';
import { searchBarHandler } from './headers/searchBar';
import { promotionChecker } from './checkout/checkout';
import { addToCartHandler } from './addToCart';
import {profileDetail} from './profile/profile'
import { handlePromotionPopup } from './components/promotionPopup';
import { reviewHandle } from './orderDetail/orderDetail';
import { handleBackDropClose } from './utilities/backDropClose';
import { loadNotificationBadge, loadNotifications } from "./notification";

import Alpine from 'alpinejs';

// Chat client
import "./chat/chat-ui";
import "./chat/chat";

// Client realtime (index + show)
if (document.body.dataset.page === "order-index") {
    import("./orderRealtime/order-index-realtime");
}

if (document.body.dataset.page === "order-show") {
    import("./orderRealtime/order-show-realtime");
}

import("./orderRealtime/order-realtime-core");

document.addEventListener("DOMContentLoaded", () => {
    loadNotificationBadge();
    loadNotifications();
});

window.Alpine = Alpine;

// Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    window.showMessage = function (message, type) {
        const flashMessage = document.getElementById("flash-message-container");
        flashMessage.textContent = message;
        flashMessage.style.display = 'block';
        flashMessage.classList.remove("show");
        console.log(type);
        setTimeout(() => {
            flashMessage.classList.add("show");
        }, 10);
        if (type == 'success') {
            flashMessage.style.backgroundColor = 'var(--primary)';
        } else {
            flashMessage.style.backgroundColor = 'var(--danger)';
        }
        setTimeout(() => {
            flashMessage.classList.remove("show");
        }, 3000);
        setTimeout(() => {
            flashMessage.style.display = 'none';
        }, 3500);

    }
    heroSlider();
    handleBackDropClose();
    navActive();
    addToCartHandler();
    cartUxHandler();
    menuUxHandler();
    searchBarHandler();
    profileDetail();
    promotionChecker();
    handlePromotionPopup();
    reviewHandle();

});

