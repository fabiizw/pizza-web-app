let cart;
let cart_price;
let price = 0;
let orderButton;
let addressInput;

document.addEventListener("DOMContentLoaded", function () {
    cart = document.getElementById("cart");
    cart_price = document.getElementById("cartPrice");
    orderButton = document.getElementById("orderButton");
    addressInput = document.getElementById("addressInput");
    const cartIcon = document.getElementById("cartIcon");
    const cartContent = document.getElementById("cartContent");

    addressInput.addEventListener("input", validateForm);
    cart.addEventListener("change", validateForm);

    cartIcon.addEventListener('click', () => {
        cartContent.style.display = (cartContent.style.display === 'block') ? 'none' : 'block';
    });
});


function addProductToCart(product) {
    "use strict";
    var opt = document.createElement("option");
    opt.setAttribute("value", product.dataset.articleid);
    opt.setAttribute("data-price", product.dataset.price);
    opt.text = product.dataset.pizza;

    cart.appendChild(opt);
    price = parseFloat(price) + parseFloat(product.dataset.price);
   
    displayPriceOfCart();
    validateForm();
}

function removeProductFromCart() {
    "use strict";
    let cartItems = document.getElementById('cart').getElementsByTagName('option');
    Array.from(cartItems).forEach(element => {
        if (element.selected) {
            console.log("Removing " + element.text);
            document.getElementById('cart').removeChild(element);
            price -= element.dataset.price;
        }
    });

    displayPriceOfCart();
    validateForm();
}

function removeAllProductsFromCart() {
    "use strict";
    let cartItems = document.getElementById('cart').getElementsByTagName('option');
    Array.from(cartItems).forEach(element => {
        document.getElementById('cart').removeChild(element);
    });
   
    price = 0;
    displayPriceOfCart();
    validateForm();
}

function displayPriceOfCart() {
    "use strict";
    cart_price.innerText = price.toFixed(2) + '€';
}

function selectAllCartItems() {
    "use strict";
    let cartItems = document.getElementById('cart').getElementsByTagName('option');
    Array.from(cartItems).forEach(element => {
        element.selected = true;
    });
}

function validateForm() {
    "use strict";
    const address = addressInput.value.trim();
    const cartItems = cart.getElementsByTagName('option');
    const hasItems = cartItems.length > 0;

    orderButton.disabled = !(address && hasItems);
    
}
