<?php
// Start session
session_start();

// Define all 11 available cards
$cards = array(
    1 => array(
        'id' => '1',
        'name' => 'Klein Moretti',
        'rarity' => 'Legendary',
        'price' => '49.99',
        'image' => 'images/klein-moretti.jpg',
        'description' => 'The protagonist of Lord of the Mysteries. Klein is a transmigrator who becomes a Sequence 0 "The Fool". Master of Sefirah Castle and controller of history.',
        'stats' => array(
            'Power' => '95',
            'Intelligence' => '98',
            'Luck' => '90',
            'Mystery' => '100'
        )
    ),
    2 => array(
        'id' => '2',
        'name' => 'Amon',
        'rarity' => 'Mythical',
        'price' => '59.99',
        'image' => 'images/amon.jpg',
        'description' => 'The Angel of Time, one of the most powerful beings in the LOTM universe. Known for his monocle and ability to steal anything, including fate itself.',
        'stats' => array(
            'Power' => '98',
            'Intelligence' => '99',
            'Luck' => '85',
            'Mystery' => '100'
        )
    ),
    3 => array(
        'id' => '3',
        'name' => 'Audrey Hall',
        'rarity' => 'Epic',
        'price' => '39.99',
        'image' => 'images/audrey-hall.jpg',
        'description' => 'Justice of the Tarot Club. Daughter of Earl Hall, Audrey is a Spectator pathway Beyonder with powerful mind-reading and psychological manipulation abilities.',
        'stats' => array(
            'Power' => '75',
            'Intelligence' => '92',
            'Luck' => '88',
            'Mystery' => '85'
        )
    ),
    4 => array(
        'id' => '4',
        'name' => 'Alger Wilson',
        'rarity' => 'Rare',
        'price' => '29.99',
        'image' => 'images/alger-wilson.jpg',
        'description' => 'The Hanged Man of the Tarot Club. A pirate and member who follows the Tyrant pathway, commanding storms and seeking revenge against his enemies.',
        'stats' => array(
            'Power' => '82',
            'Intelligence' => '80',
            'Luck' => '70',
            'Mystery' => '75'
        )
    ),
    5 => array(
        'id' => '5',
        'name' => 'The Fool',
        'rarity' => 'Divine',
        'price' => '99.99',
        'image' => 'images/the-fool.jpg',
        'description' => 'The ultimate card representing Klein\'s divine persona. Contains the complete essence of The Fool pathway at Sequence 0, master of all mysteries.',
        'stats' => array(
            'Power' => '100',
            'Intelligence' => '100',
            'Luck' => '100',
            'Mystery' => '100'
        )
    ),
    6 => array(
        'id' => '6',
        'name' => 'True Creator',
        'rarity' => 'Great Old One',
        'price' => '149.99',
        'image' => 'images/true-creator.jpg',
        'description' => 'The corrupted half of the Ancient Sun God. Embodiment of madness and chaos, spreading corruption across the world. A Great Old One of immense power.',
        'stats' => array(
            'Power' => '95',
            'Intelligence' => '90',
            'Luck' => '85',
            'Mystery' => '100'
        )
    ),
    7 => array(
        'id' => '7',
        'name' => 'Adam',
        'rarity' => 'King of Angels',
        'price' => '99.99',
        'image' => 'images/adam.jpg',
        'description' => 'Eldest son of the Ancient Sun God. Sequence 0 Visionary, master of mind manipulation and dream authority. One of the most intelligent beings in existence.',
        'stats' => array(
            'Power' => '98',
            'Intelligence' => '100',
            'Luck' => '90',
            'Mystery' => '100'
        )
    ),
    8 => array(
        'id' => '8',
        'name' => 'Celestial Worthy',
        'rarity' => 'Old One',
        'price' => '199.99',
        'image' => 'images/celestial-worthy.jpg',
        'description' => 'The previous Lord of Mysteries, original owner of Sefirah Castle. An existence beyond comprehension, the Celestial Worthy of Heaven and Earth.',
        'stats' => array(
            'Power' => '100',
            'Intelligence' => '100',
            'Luck' => '100',
            'Mystery' => '100'
        )
    ),
    9 => array(
        'id' => '9',
        'name' => 'Evernight Goddess',
        'rarity' => 'True God',
        'price' => '89.99',
        'image' => 'images/evernight-goddess.jpg',
        'description' => 'Goddess of the Church of Evernight. Controls both Darkness and Death pathways. Protector of the night, keeper of secrets, and guardian of the sleeping.',
        'stats' => array(
            'Power' => '92',
            'Intelligence' => '95',
            'Luck' => '88',
            'Mystery' => '98'
        )
    ),
    10 => array(
        'id' => '10',
        'name' => 'Eternal Blazing Sun',
        'rarity' => 'True God',
        'price' => '89.99',
        'image' => 'images/eternal-blazing-sun.jpg',
        'description' => 'God of the Church of the Eternal Blazing Sun. Sequence 0 of the Sun pathway. Bringer of light, purifier of evil, and embodiment of solar power.',
        'stats' => array(
            'Power' => '94',
            'Intelligence' => '87',
            'Luck' => '82',
            'Mystery' => '95'
        )
    ),
    11 => array(
        'id' => '11',
        'name' => 'Lord of Storms',
        'rarity' => 'True God',
        'price' => '89.99',
        'image' => 'images/lord-of-storms.jpg',
        'description' => 'God of the Church of Storms. Sequence 0 of the Tyrant pathway. Master of thunder, lightning, and natural catastrophes. Commander of all storms.',
        'stats' => array(
            'Power' => '95',
            'Intelligence' => '85',
            'Luck' => '80',
            'Mystery' => '95'
        )
    )
);

// Get card ID from URL
$cardId = isset($_GET['id']) ? $_GET['id'] : '1';

// Check if card exists
if (!isset($cards[$cardId])) {
    $cardId = '1';
}

$card = $cards[$cardId];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $card['name']; ?> - LOTM Cards</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/product.css">
</head>
<body>
    <!-- Shiny Background -->
    <div class="fog-container">
        <div class="fog fog-1"></div>
        <div class="fog fog-2"></div>
        <div class="fog fog-3"></div>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">LOTM Trading Cards</h1>
            <ul class="nav-menu">
                <li><a href="index.html">Home</a></li>
                <li><a href="index.html#collection">Collection</a></li>
                <li><a href="cart.php">Cart (<span id="cart-count">0</span>)</a></li>
            </ul>
        </div>
    </nav>

    <!-- Product Details Section -->
    <section class="product-section">
        <div class="product-container">
            <!-- Product Image -->
            <div class="product-image-container">
                <div class="product-card">
                    <img src="<?php echo $card['image']; ?>" alt="<?php echo $card['name']; ?>" class="product-image">
                </div>
            </div>

            <!-- Product Information -->
            <div class="product-info">
                <h1 class="product-title"><?php echo $card['name']; ?></h1>
                <p class="product-rarity rarity-<?php echo strtolower(str_replace(' ', '-', $card['rarity'])); ?>">
                    <?php echo $card['rarity']; ?> Card
                </p>
                <p class="product-price">$<?php echo $card['price']; ?></p>
                
                <div class="product-description">
                    <h3>Description</h3>
                    <p><?php echo $card['description']; ?></p>
                </div>

                <div class="product-stats">
                    <h3>Card Stats</h3>
                    <?php foreach ($card['stats'] as $statName => $statValue): ?>
                    <div class="stat-bar">
                        <span class="stat-name"><?php echo $statName; ?></span>
                        <div class="stat-progress">
                            <div class="stat-fill" style="width: <?php echo $statValue; ?>%"></div>
                        </div>
                        <span class="stat-value"><?php echo $statValue; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Add to Cart Button -->
                <button class="add-to-cart-btn" onclick="addToCart('<?php echo $card['id']; ?>', '<?php echo $card['name']; ?>', '<?php echo $card['price']; ?>', '<?php echo $card['image']; ?>')">
                    Add to Cart
                </button>

                <a href="index.html" class="back-link">← Back to Collection</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 LOTM Trading Cards. All Rights Reserved.</p>
    </footer>

    <script src="js/cart.js"></script>
</body>
</html>