let cartCount = 0;
let favCount = 0;

function addCart() {
    cartCount++;
    document.getElementById("cart-count").textContent = cartCount;
}

function addFav() {
    favCount++;
    document.getElementById("fav-count").textContent = favCount;
}
