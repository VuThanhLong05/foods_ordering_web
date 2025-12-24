import '../bootstrap';
import { layoutClient } from './layout';
import {createFoodItem, editFoodItem} from './adminMenu/adminMenu';
import { orderItemChange } from './Order/orderItemChange';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    layoutClient();
    createFoodItem();
    editFoodItem();
    orderItemChange();
});