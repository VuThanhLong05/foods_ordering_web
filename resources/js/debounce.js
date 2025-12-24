export function debounce(func, wait){
    let timer;
    return function(...arg){
        clearTimeout(timer);
        timer = setTimeout(() =>{
            func.apply(this, arg);
        }, wait);
    }
}