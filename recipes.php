<?php
// Set headers
header('Content-Type: text/html; charset=UTF-8');

// Database of traditional recipes
$recipes = [
    [
        'id' => 1,
        'title' => 'Japanese Ramen',
        'image' => 'img/recipe/japaneseramen.jpg',
        'time' => '4 hours',
        'servings' => '4 servings',
        'difficulty' => 'Advanced',
        'description' => 'Authentic Japanese ramen with rich tonkotsu broth, chashu pork, and perfect noodles.',
        'ingredients' => [
            'Pork bones 2kg',
            'Chicken carcasses 1kg',
            'Water 5 liters',
            'Garlic 1 head',
            'Ginger 50g',
            'Green onions 1 bunch',
            'Soy sauce 200ml',
            'Ramen noodles 500g',
            'Chashu pork belly 400g',
            'Soft-boiled eggs 4',
            'Bamboo shoots 100g',
            'Nori seaweed 4 sheets'
        ],
        'instructions' => [
            'Blanch pork bones and chicken carcasses, then rinse.',
            'Simmer bones with water for 12 hours to make broth.',
            'Add aromatics (garlic, ginger, onions) last 2 hours.',
            'Season broth with soy sauce and salt to taste.',
            'Cook noodles separately according to package.',
            'Slice chashu pork and prepare other toppings.',
            'Assemble: noodles in bowl, hot broth, then toppings.'
        ],
        'tags' => ['Japanese', 'Noodles', 'Traditional'],
        'country' => 'Japan',
        'created_at' => '2023-05-15'
    ],
    [
        'id' => 2,
        'title' => 'Italian Risotto alla Milanese',
        'image' => 'img/recipe/italirisotto.jpg',
        'time' => '45 mins',
        'servings' => '4 servings',
        'difficulty' => 'Medium',
        'description' => 'Creamy Italian risotto flavored with saffron and parmesan cheese.',
        'ingredients' => [
            'Arborio rice 400g',
            'Chicken or vegetable stock 1.5 liters',
            'White wine 150ml',
            'Shallots 2 (finely chopped)',
            'Butter 50g',
            'Olive oil 2 tbsp',
            'Saffron threads 1/2 tsp',
            'Parmesan cheese 100g (grated)',
            'Salt and pepper to taste'
        ],
        'instructions' => [
            'Heat stock and keep warm. Infuse saffron in 1/2 cup hot stock.',
            'Sauté shallots in butter and oil until soft but not brown.',
            'Add rice and stir to coat grains with fat (toast for 2 mins).',
            'Add wine and stir until absorbed.',
            'Begin adding hot stock, one ladle at a time, stirring constantly.',
            'When rice is almost done (about 18 mins), add saffron infusion.',
            'Remove from heat, stir in remaining butter and parmesan.',
            'Cover and let rest 2 mins before serving.'
        ],
        'tags' => ['Italian', 'Rice', 'Traditional'],
        'country' => 'Italy',
        'created_at' => '2023-06-20'
    ],
    // More traditional recipes...
    [
        'id' => 7,
        'title' => 'Mexican Mole Poblano',
        'image' => 'img/recipe/maxicanmolepoblano.jpg',
        'time' => '3 hours',
        'servings' => '6 servings',
        'difficulty' => 'Advanced',
        'description' => 'Complex sauce with chocolate and chilies served over tender chicken.',
        'ingredients' => [
            'Chicken pieces 1.5kg',
            'Dried ancho chilies 5',
            'Dried pasilla chilies 3',
            'Dried mulato chilies 2',
            'Tomatoes 3',
            'Tomatillos 3',
            'Onion 1 (quartered)',
            'Garlic 6 cloves',
            'Raisins 1/4 cup',
            'Almonds 1/4 cup',
            'Sesame seeds 2 tbsp',
            'Mexican chocolate 100g',
            'Cinnamon stick 1',
            'Cloves 5',
            'Cumin 1 tsp',
            'Chicken stock 1 liter',
            'Tortillas 2',
            'Salt to taste'
        ],
        'instructions' => [
            'Toast chilies briefly, then soak in hot water for 30 mins.',
            'Roast tomatoes, tomatillos, onion and garlic until charred.',
            'Toast spices, nuts and seeds separately.',
            'Blend all ingredients (except chicken) with some stock until smooth.',
            'Strain sauce into pot and simmer for 1 hour, stirring frequently.',
            'Season chicken with salt and brown in oil, then add to sauce.',
            'Simmer gently for 1 hour until chicken is tender.',
            'Serve with rice and warm tortillas.'
        ],
        'tags' => ['Mexican', 'Main', 'Traditional'],
        'country' => 'Mexico',
        'created_at' => '2023-07-10'
    ],
    [
        'id' => 8,
        'title' => 'French Bouillabaisse',
        'image' => 'img/recipe/frenchbouillabaisse.jpg',
        'time' => '2 hours',
        'servings' => '6 servings',
        'difficulty' => 'Medium',
        'description' => 'Traditional Provençal fish stew from Marseille.',
        'ingredients' => [
            'Mixed fish (monkfish, sea bass, red mullet) 1.5kg',
            'Mussels 1kg',
            'Fennel bulb 1 (sliced)',
            'Onion 1 (sliced)',
            'Leek 1 (white part only, sliced)',
            'Garlic 4 cloves (minced)',
            'Tomatoes 4 (peeled and chopped)',
            'Orange peel 1 strip',
            'Saffron threads 1/2 tsp',
            'Olive oil 1/4 cup',
            'Fish stock 1.5 liters',
            'White wine 200ml',
            'Bay leaves 2',
            'Thyme 1 tsp',
            'Rouille sauce (for serving)',
            'Baguette (for serving)'
        ],
        'instructions' => [
            'Clean and cut fish into large chunks, scrub mussels.',
            'Sauté vegetables in olive oil until soft.',
            'Add tomatoes, orange peel, herbs and saffron, cook 5 mins.',
            'Add wine and reduce by half, then add stock and bring to boil.',
            'Add firm fish first, then delicate fish after 10 mins.',
            'Add mussels last and cook until they open.',
            'Discard any unopened mussels and orange peel.',
            'Serve with rouille spread on toasted baguette slices.'
        ],
        'tags' => ['French', 'Seafood', 'Traditional'],
        'country' => 'France',
        'created_at' => '2023-08-05'
    ]
];

// Get requested recipe ID
$recipeId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Find specific recipe
$recipe = null;
if ($recipeId > 0) {
    foreach ($recipes as $item) {
        if ($item['id'] === $recipeId) {
            $recipe = $item;
            break;
        }
    }
}

// If no ID specified or recipe not found, show all recipes list
if (!$recipe) {
    displayRecipeList($recipes);
} else {
    displayRecipeDetail($recipe);
}

// Display recipe list
function displayRecipeList($recipes) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>All Traditional Recipes - Chapter II</title>
        <link rel="stylesheet" href="style1.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <a href="index1.html" class="logo">
                    <img src="img/Chapter_11.jpeg" alt="Chapter II Recipes">
                    <span>Chapter II Recipes</span>
                </a>
                <ul class="nav-links">
                    <li><a href="index1.html#home">Home</a></li>
                    <li><a href="recipes.php">Recipes</a></li>
                    <li><a href="index1.html#countries">Countries</a></li>
                    <li><a href="index1.html#about">About</a></li>
                    <li><a href="index1.html#contact">Contact</a></li>
                    <li><a href="login.html">LogOut</a></li>
                </ul>
                <div class="search-box">
                    <input type="text" placeholder="Search recipes...">
                    <button><i class="fas fa-search"></i></button>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>

        <!-- Recipe List -->
        <section class="all-recipes">
            <div class="container">
                <h2 class="section-title">Traditional Recipes</h2>
                <p class="section-subtitle">Authentic dishes from around the world</p>
                
                <div class="recipes-grid">
                    <?php foreach ($recipes as $recipe): ?>
                    <div class="recipe-card">
                        <div class="recipe-image">
                            <img src="<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                        </div>
                        <div class="recipe-content">
                            <h3 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h3>
                            <div class="recipe-meta">
                                <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($recipe['time']); ?></span>
                                <span><i class="fas fa-utensils"></i> <?php echo htmlspecialchars($recipe['servings']); ?></span>
                                <span><i class="fas fa-globe"></i> <?php echo htmlspecialchars($recipe['country']); ?></span>
                            </div>
                            <p class="recipe-description"><?php echo htmlspecialchars($recipe['description']); ?></p>
                            <div class="recipe-tags">
                                <?php foreach ($recipe['tags'] as $tag): ?>
                                    <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <a href="recipes.php?id=<?php echo $recipe['id']; ?>" class="btn-gold-outline" style="display: inline-block; margin-top: 15px;">View Recipe</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-column">
                        <h3>Chapter II</h3>
                        <p>Preserving world culinary heritage</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <div class="footer-column">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="index1.html#home">Home</a></li>
                            <li><a href="recipes.php">Recipes</a></li>
                            <li><a href="index1.html#countries">Countries</a></li>
                            <li><a href="index1.html#about">About</a></li>
                            <li><a href="index1.html#contact">Contact</a></li>
                            <li><a href="login.html">LogOut</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Help</h3>
                        <ul>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Use</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Newsletter</h3>
                        <p>Subscribe for traditional recipes</p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Your Email Address">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; 2025 Chapter II Recipes. </p>
                </div>
            </div>
        </footer>

        <script src="script1.js"></script>
    </body>
    </html>
    <?php
}

// Display recipe detail
function displayRecipeDetail($recipe) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($recipe['title']); ?> - Chapter II Recipes</title>
        <link rel="stylesheet" href="style1.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <a href="index1.html" class="logo">
                    <img src="img/Chapter_11.jpeg" alt="Chapter II Recipes">
                    <span>Chapter II Recipes</span>
                </a>
                <ul class="nav-links">
                    <li><a href="index1.html#home">Home</a></li>
                    <li><a href="recipes.php">Recipes</a></li>
                    <li><a href="index1.html#countries">Countries</a></li>
                    <li><a href="index1.html#about">About</a></li>
                    <li><a href="index1.html#contact">Contact</a></li>
                    <li><a href="login.html">LogOut</a></li>
                </ul>
                <div class="search-box">
                    <input type="text" placeholder="Search recipes...">
                    <button><i class="fas fa-search"></i></button>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>

        <!-- Recipe Detail -->
        <section class="recipe-detail">
            <div class="container">
                <div class="recipe-header">
                    <h1 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h1>
                    <div class="recipe-meta">
                        <span><i class="far fa-clock"></i> Prep Time: <?php echo htmlspecialchars($recipe['time']); ?></span>
                        <span><i class="fas fa-utensils"></i> Servings: <?php echo htmlspecialchars($recipe['servings']); ?></span>
                        <span><i class="fas fa-signal"></i> Difficulty: <?php echo htmlspecialchars($recipe['difficulty']); ?></span>
                        <span><i class="fas fa-globe"></i> Origin: <?php echo htmlspecialchars($recipe['country']); ?></span>
                    </div>
                    <div class="recipe-tags">
                        <?php foreach ($recipe['tags'] as $tag): ?>
                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="recipe-content">
                    <div class="recipe-image">
                        <img src="<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                    </div>
                    
                    <div class="recipe-description">
                        <h3>About This Dish</h3>
                        <p><?php echo htmlspecialchars($recipe['description']); ?></p>
                        <p><strong>Origin:</strong> <?php echo htmlspecialchars($recipe['country']); ?></p>
                    </div>
                    
                    <div class="recipe-ingredients">
                        <h3>Ingredients</h3>
                        <ul>
                            <?php foreach ($recipe['ingredients'] as $ingredient): ?>
                                <li><?php echo htmlspecialchars($ingredient); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="recipe-instructions">
                        <h3>Instructions</h3>
                        <ol>
                            <?php foreach ($recipe['instructions'] as $instruction): ?>
                                <li><?php echo htmlspecialchars($instruction); ?></li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
                
                <div class="recipe-actions">
                    <a href="country.php?country=<?php echo strtolower($recipe['country']); ?>" class="btn-gold-outline">
                        <i class="fas fa-arrow-left"></i> More <?php echo htmlspecialchars($recipe['country']); ?> Recipes
                    </a>
                    <button class="btn-gold" id="print-recipe"><i class="fas fa-print"></i> Print Recipe</button>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-column">
                        <h3>Chapter II</h3>
                        <p>Preserving world culinary heritage</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <div class="footer-column">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="index1.html#home">Home</a></li>
                            <li><a href="recipes.php">Recipes</a></li>
                            <li><a href="index1.html#countries">Countries</a></li>
                            <li><a href="index1.html#about">About</a></li>
                            <li><a href="index1.html#contact">Contact</a></li>
                            <li><a href="login.html">LogOut</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Help</h3>
                        <ul>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Use</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Newsletter</h3>
                        <p>Subscribe for traditional recipes</p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Your Email Address">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; 2025 Chapter II Recipes.</p>
                </div>
            </div>
        </footer>

        <script src="script1.js"></script>
        <script>
            // Print recipe functionality
            document.getElementById('print-recipe').addEventListener('click', function() {
                window.print();
            });
        </script>
    </body>
    </html>
    <?php
}
?>