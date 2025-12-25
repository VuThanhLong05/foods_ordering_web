import '../bootstrap';
import { adminLayout } from './layout';
import {createFoodItem} from './foodItem/create';
import {editFoodItem} from './foodItem/edit';
import { orderItemChange } from './Order/orderItemChange';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    adminLayout();
    createFoodItem();
    editFoodItem();
    orderItemChange();
});