// open or close the shopping cart list
let openShopping = document.querySelector(".shoppingIcon");
let closeShopping = document.querySelector(".closeShopping");
let body = document.querySelector('body');

// Add event listeners
openShopping.addEventListener('click', () => {
    body.classList.add('active');
});
closeShopping.addEventListener('click', () => {
    body.classList.remove('active');
});