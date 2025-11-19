// Function to get cart from localStorage
function getCart() {
    const cartData = localStorage.getItem('lotmCart');
    if (cartData) {
        return JSON.parse(cartData);
    }
    return [];
}

// Function to save cart to localStorage
function saveCart(cart) {
    localStorage.setItem('lotmCart', JSON.stringify(cart));
    updateCartCount();
}

// Function to update cart count in navigation
function updateCartCount() {
    const cart = getCart();
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) {
        cartCountElement.textContent = cart.length;
    }
}

// Function to add item to cart
function addToCart(cardId, cardName, cardPrice, cardImage) {
    const cart = getCart();
    
    // Check if item already exists in cart
    const existingItem = cart.find(function(item) {
        return item.id === cardId;
    });
    
    if (existingItem) {
        // Increase quantity if item already exists
        existingItem.quantity++;
    } else {
        // Add new item to cart
        const newItem = {
            id: cardId,
            name: cardName,
            price: cardPrice,
            image: cardImage,
            quantity: 1
        };
        cart.push(newItem);
    }
    
    saveCart(cart);
    
    // Show confirmation message
    alert(cardName + ' has been added to your cart!');
}

// Function to remove item from cart
function removeFromCart(cardId) {
    let cart = getCart();
    
    // Filter out the item with matching ID
    cart = cart.filter(function(item) {
        return item.id !== cardId;
    });
    
    saveCart(cart);
    
    // Reload page to update display
    window.location.reload();
}

// Function to update item quantity
function updateQuantity(cardId, newQuantity) {
    const cart = getCart();
    
    // Find the item and update quantity
    const item = cart.find(function(i) {
        return i.id === cardId;
    });
    
    if (item) {
        if (newQuantity <= 0) {
            removeFromCart(cardId);
        } else {
            item.quantity = newQuantity;
            saveCart(cart);
            // Reload page to update display
            window.location.reload();
        }
    }
}

// Function to calculate total price
function calculateTotal() {
    const cart = getCart();
    let total = 0;
    
    cart.forEach(function(item) {
        total += parseFloat(item.price) * item.quantity;
    });
    
    return total.toFixed(2);
}

// Update cart count when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});