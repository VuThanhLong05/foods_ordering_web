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
import Alpine from 'alpinejs';

// Chat client
import "./chat/chat-ui";
import "./chat/chat";

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    heroSlider();
    navActive();
    addToCartHandler();
    cartUxHandler();
    menuUxHandler();
    searchBarHandler();
    profileDetail();
    promotionChecker();
    handlePromotionPopup();
});

