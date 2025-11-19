// Current active card index
let currentCardIndex = 0;

// Get all cards from the slider
const cards = document.querySelectorAll('.card');
const totalCards = cards.length;

// Initialize the slider when page loads
window.addEventListener('DOMContentLoaded', function() {
    updateSlider();
});

// Function to update the slider positions
function updateSlider() {
    // Remove all position classes from cards
    cards.forEach(function(card) {
        card.classList.remove('active', 'prev', 'next');
    });
    
    // Set the active card (center position)
    cards[currentCardIndex].classList.add('active');
    
    // Calculate previous card index
    let prevIndex = currentCardIndex - 1;
    if (prevIndex < 0) {
        prevIndex = totalCards - 1; // Wrap around to last card
    }
    cards[prevIndex].classList.add('prev');
    
    // Calculate next card index
    let nextIndex = currentCardIndex + 1;
    if (nextIndex >= totalCards) {
        nextIndex = 0; // Wrap around to first card
    }
    cards[nextIndex].classList.add('next');
}

// Function to go to next card
function nextCard() {
    currentCardIndex++;
    
    // If we've reached the end, go back to the start
    if (currentCardIndex >= totalCards) {
        currentCardIndex = 0;
    }
    
    updateSlider();
}

// Function to go to previous card
function previousCard() {
    currentCardIndex--;
    
    // If we've gone before the start, go to the end
    if (currentCardIndex < 0) {
        currentCardIndex = totalCards - 1;
    }
    
    updateSlider();
}

// Function to view card details
function viewCardDetails() {
    // Get the active card
    const activeCard = document.querySelector('.card.active');
    
    // Get the card ID from data attribute
    const cardId = activeCard.getAttribute('data-card-id');
    
    // Redirect to product page with card ID
    window.location.href = 'product.php?id=' + cardId;
}

// Allow clicking on cards to view them
cards.forEach(function(card, index) {
    card.addEventListener('click', function() {
        currentCardIndex = index;
        updateSlider();
    });
});

// Optional: Keyboard navigation
document.addEventListener('keydown', function(event) {
    // Left arrow key
    if (event.key === 'ArrowLeft') {
        previousCard();
    }
    // Right arrow key
    else if (event.key === 'ArrowRight') {
        nextCard();
    }
    // Enter key to view details
    else if (event.key === 'Enter') {
        viewCardDetails();
    }
});