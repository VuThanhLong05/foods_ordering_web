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

