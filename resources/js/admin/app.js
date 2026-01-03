import '../bootstrap';
import { adminLayout } from './layout';
import {createFoodItem} from './foodItem/create';
import {editFoodItem} from './foodItem/edit';
import { orderItemChange } from './Order/orderItemChange';
import Alpine from 'alpinejs';

// Chat admin
import "./chat/chat";

// Admin realtime order
import("./order-realtime");


window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    adminLayout();
    createFoodItem();
    editFoodItem();
    orderItemChange();
});
