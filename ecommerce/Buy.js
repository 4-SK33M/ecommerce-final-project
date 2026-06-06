/*const { event } = require("jquery");*/

/*const { ready } = require("jquery");*/


/*CART BUTTON*/
myButton = document.getElementById('btnCart')
window.onscroll = function () { scrollFunction() };

document.getElementById('btnCart').addEventListener('click', GoToCart);

function scrollFunction() {
    if (document.body.scrollTop > 10 || document.documentElement.scrollTop > 10) {
        myButton.style.display = "block";
    } else {
        myButton.style.dis = "none";
    }
}

function GoToCart() {
    window.scrollTo(0, document.body.scrollHeight);
    return false;
}
/*CART BUTTON*/



if (document.readyState == 'loading') {
    document.addEventListener('DOMContentLoaded', ready);
} else {
    ready()
}

function ready() {
    var RemoveCartItem = document.getElementsByClassName('btn-danger');
    console.log(RemoveCartItem);

    for (var i = 0; i < RemoveCartItem.length; i++) {
        var button = RemoveCartItem[i];
        button.addEventListener('click', RemoveF)
    }

    var quantityIn = document.getElementsByClassName('cart-quantity-input'); 
    for (var i = 0; i < quantityIn.length; i++) {

        var input = quantityIn[i];
        input.addEventListener('change', quantityChanged);
    }

    var AddToCartbtn = document.getElementsByClassName('O');
    for (var i = 0; i < AddToCartbtn.length; i++) {
        var button = AddToCartbtn[i];
        button.addEventListener('click', CartClicked);
    }

    
    document.getElementsByClassName('btn-purchase')[0].addEventListener('click', CheckOut);
    
    /*document.getElementsByClassName('Order_now').addEventListener('click', Redirect);*/

    /*document.getElementsByClassName('Action')[0].addEventListener('click', Clear);*/
}


/*function Clear() {
    var PurchasedGoods = document.getElementsByClassName('x')[0];
    while (PurchasedGoods.hasChildNodes()) {
        PurchasedGoods.removeChild(PurchasedGoods.firstChild);
    }
    UpdatePrice();
}*/


/* function Redirect() {
    var cartItems = document.getElementsByClassName('cart-items')[0];
    if (cartItems.children.length === 0) {
        alert("Your cart is empty. Add items to the cart before proceeding to purchase.");
    } else {
        window.location.href = "paymentconfirmation.php";
        return false;
    }
} */

function CheckOut() {
    console.log('CheckOut function called');
    var cartItems = document.getElementsByClassName('cart-items')[0];
    if (cartItems.children.length === 0) {
        alert("Your cart is empty. Add items to the cart before proceeding to purchase.");
        return false;   
    }
    else { 
        var PurchasedGoods = document.getElementsByClassName('cart-items')[0];
        while (PurchasedGoods.hasChildNodes()) {
            PurchasedGoods.removeChild(PurchasedGoods.firstChild);
        }
        UpdatePrice();
        window.location.href = "paymentconfirmation.php"
    }
    
}

function RemoveF(event) {
    /*console.log('clicked');*/
    var btnClicked = event.target;
    btnClicked.parentElement.parentElement.remove();
    UpdatePrice();
}

function quantityChanged(event) {
    var input = event.target;
    if (isNaN(input.value) || input.value <= 0) {
        input.value = 1;
    }
    UpdatePrice();
}

function CartClicked(event) {
    var button = event.target;
    var ShopItem = button.parentElement.parentElement;
    var ItemPic = ShopItem.getElementsByClassName('img-fluid tm-gallery-img')[0].src;
    var title = ShopItem.getElementsByClassName('tm-gallery-title')[0].innerText;
    var price = ShopItem.getElementsByClassName('tm-gallery-description')[0].innerText;
    /*var typ = ShopItem.getElementsByClassName('rbtn')[0].selectedindex;*/
    window.scrollTo(0, document.body.scrollHeight);
    /*var type = ShopItem.getElementsByClassName('rbtn')[0].value;*/
    console.log(title, price, ItemPic);
    AddToCart(title, price, ItemPic)
    UpdatePrice();
}

function AddToCart(title, price, ItemPic) {
    var cartRow = document.createElement('div');
    cartRow.classList.add('cart-row');
    var cartItems = document.getElementsByClassName('cart-items')[0];
    var cartItemName = cartItems.getElementsByClassName('cart-item-title');
    for (var i = 0; i < cartItemName.length; i++) {
        if (cartItemName[i].innerText == title) {
            alert(title + " is already added to the cart");
            return
        }
    }
    var cartRowContent = `
        <div class="cart-item cart-column">
            <img class="cart-item-image" src="${ItemPic}" width="100" height="100">
            <span class="cart-item-title">${title}</span>
        </div>
        <span class="cart-price cart-column">${price}</span>
        <div class="cart-quantity cart-column">
            <input class="cart-quantity-input" type="number" value="1">
            <button class="btn btn-danger" type="button">REMOVE</button>
        </div>`
    cartRow.innerHTML = cartRowContent;
    cartItems.append(cartRow);
    cartRow.getElementsByClassName('btn-danger')[0].addEventListener('click', RemoveF);
    cartRow.getElementsByClassName('cart-quantity-input')[0].addEventListener('change', quantityChanged);

}

function UpdatePrice() {
    var ItemContainer = document.getElementsByClassName('cart-items')[0];
    var Items = ItemContainer.getElementsByClassName('cart-row');
    var total = 0;
    for (var i = 0; i < Items.length; i++) {
        var ItemRow = Items[i];
        var priceElement = ItemRow.getElementsByClassName('cart-price')[0];
        var quantityElement = ItemRow.getElementsByClassName('cart-quantity-input')[0];

        var price = parseFloat(priceElement.innerText.replace('$', ''));
        var quantity = quantityElement.value;
        /*total += (price * quantity);*/
        total = total + (price * quantity);

    }
    total = Math.round(total * 100) / 100;
    document.getElementsByClassName('cart-total-price')[0].innerText = '$' + total;
}

