// Display cart items when page loads
document.addEventListener('DOMContentLoaded', function() {
    displayCartItems();
    updateOrderSummary();
});

// Function to display all cart items
function displayCartItems() {
    const cart = getCart();
    const cartItemsContainer = document.getElementById('cartItems');
    const emptyCartMessage = document.getElementById('emptyCart');
    const cartContainer = document.querySelector('.cart-container');
    
    // Check if cart is empty
    if (cart.length === 0) {
        cartContainer.style.display = 'none';
        emptyCartMessage.style.display = 'block';
        return;
    }
    
    // Show cart container and hide empty message
    cartContainer.style.display = 'grid';
    emptyCartMessage.style.display = 'none';
    
    // Clear existing items
    cartItemsContainer.innerHTML = '';
    
    // Loop through each cart item and create HTML
    cart.forEach(function(item) {
        const itemElement = document.createElement('div');
        itemElement.className = 'cart-item';
        
        // Calculate item total price
        const itemTotal = (parseFloat(item.price) * item.quantity).toFixed(2);
        
        // Create HTML structure for cart item
        itemElement.innerHTML = `
            <img src="${item.image}" alt="${item.name}" class="cart-item-image">
            <div class="cart-item-details">
                <h3>${item.name}</h3>
                <p class="cart-item-price">$${item.price} each</p>
                <div class="quantity-control">
                    <button class="quantity-btn" onclick="updateQuantity('${item.id}', ${item.quantity - 1})">-</button>
                    <span class="quantity-value">${item.quantity}</span>
                    <button class="quantity-btn" onclick="updateQuantity('${item.id}', ${item.quantity + 1})">+</button>
                </div>
            </div>
            <div class="cart-item-actions">
                <p class="item-total">$${itemTotal}</p>
                <button class="remove-btn" onclick="removeFromCart('${item.id}')">Remove</button>
            </div>
        `;
        
        // Add item to container
        cartItemsContainer.appendChild(itemElement);
    });
}

// Function to update order summary
function updateOrderSummary() {
    const cart = getCart();
    
    // Calculate subtotal
    let subtotal = 0;
    cart.forEach(function(item) {
        subtotal += parseFloat(item.price) * item.quantity;
    });
    
    // Calculate tax (10%)
    const tax = subtotal * 0.10;
    
    // Shipping cost
    const shipping = cart.length > 0 ? 5.00 : 0;
    
    // Calculate total
    const total = subtotal + tax + shipping;
    
    // Update display
    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = '$' + tax.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);
}

// Function to handle checkout
function checkout() {
    const cart = getCart();
    
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    // Calculate total
    const total = document.getElementById('total').textContent;
    
    // Show confirmation
    const confirmed = confirm('Complete purchase for ' + total + '?\n\nThis is a demo. No actual payment will be processed.');
    
    if (confirmed) {
        // Clear the cart
        localStorage.removeItem('lotmCart');
        
        // Show success message
        alert('Thank you for your purchase! Your order has been placed successfully.');
        
        // Redirect to home page
        window.location.href = 'index.html';
    }
}