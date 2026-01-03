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

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    handleBackDropClose();
    heroSlider();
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

