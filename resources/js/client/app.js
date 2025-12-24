import '../bootstrap';
import { layoutClient } from './layout';
import { navActive } from './headers/nav';
import { heroSlider } from './heroSlider';
import { cartUxHandler } from './cart/cart';
import { menuUxHandler } from './menu/menu';
import { searchBarHandler } from './headers/searchBar';
import { promotionChecker } from './checkout/checkout';
import { addToCartHandler } from './addToCart';
import {profileDetail} from './profile/profile'
import Alpine from 'alpinejs';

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
    
});

