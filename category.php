<?php 
// Global header
include 'header.php'; 
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Perfect Pet</title>
    <link rel="stylesheet" href="style/category.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="hero-section">
        <h1>Find Your Perfect Pet</h1>
        <p>Your new best friend is just a few clicks away. Browse our lovely pets waiting for a forever home.</p>
    </header>

    <main class="container">
        <aside class="filters-sidebar">
            <h2 class="filters-title">Filters</h2>
            <div class="search-box">
                <input type="text" id="search-input" placeholder="Search by name, breed...">
                <i class="fas fa-search"></i>
            </div>
            
            <form id="filter-form">
                <div class="filter-group">
                    <h3>Animal Type</h3>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="type" value="Dog" checked> Dogs (<span id="dog-count">6</span>)</label>
                        <label><input type="checkbox" name="type" value="Cat" checked> Cats (<span id="cat-count">3</span>)</label>
                        <label><input type="checkbox" name="type" value="Rabbit"> Rabbits (0)</label>
                        <label><input type="checkbox" name="type" value="Bird"> Birds (0)</label>
                        <label><input type="checkbox" name="type" value="Other"> Other (0)</label>
                    </div>
                </div>

                <div class="filter-group">
                    <h3>Age Range</h3>
                    <div class="radio-group">
                        <label><input type="radio" name="age_range" value="any" checked> Any</label>
                        <label><input type="radio" name="age_range" value="young"> Young (0-1 yr)</label>
                        <label><input type="radio" name="age_range" value="adult"> Adult (2-7 yrs)</label>
                        <label><input type="radio" name="age_range" value="senior"> Senior (8+ yrs)</label>
                    </div>
                </div>

                <div class="filter-group">
                    <h3>Size</h3>
                    <div class="size-group">
                        <label class="size-btn"><input type="checkbox" name="size" value="Small"> Small</label>
                        <label class="size-btn"><input type="checkbox" name="size" value="Medium"> Medium</label>
                        <label class="size-btn"><input type="checkbox" name="size" value="Large"> Large</label>
                    </div>
                </div>

                <div class="filter-group">
                    <h3>Location</h3>
                    <select id="location-select">
                        <option value="Anywhere">Anywhere</option>
                        <option value="City A">City A</option>
                        <option value="City B">City B</option>
                    </select>
                </div>
            </form>

            <div class="filter-actions">
                <button id="apply-filters-btn" class="btn-primary">Apply Filters</button>
                <button id="reset-filters-btn" class="btn-secondary">Reset</button>
            </div>
        </aside>

        <!-- Main Pet Grid Showcase -->
        <section class="pet-list-section">
            <div class="pet-list-header">
                <div class="header-left">
                    <h2>Available Pets</h2>
                    <p>Showing <span id="pet-count">...</span> pets. Use our advanced filters to find your perfect match.</p>
                </div>
                
                <div class="header-controls">
                    <button id="list-view-btn" class="view-btn" title="List View"><i class="fas fa-list"></i></button>
                    <button id="grid-view-btn" class="view-btn active" title="Grid View"><i class="fas fa-th-large"></i></button>
                    
                    <select id="sort-select" class="sort-select">
                        <option value="newest">Sort by Newest</option>
                        <option value="age-asc">Sort by Age (Low to High)</option>
                        <option value="name-asc">Sort by Name (A-Z)</option>
                    </select>
                </div>
            </div>
            
            <div id="pet-list" class="pet-grid">
                <!-- Pet cards populated by JavaScript -->
            </div>

            <div class="pagination">
                <a href="#" class="pagination-prev">&lsaquo;</a>
                <a href="#" class="page-link active" data-page="1">1</a>
                <a href="#" class="page-link" data-page="2">2</a>
                <a href="#" class="page-link" data-page="3">3</a>
                <a href="#" class="pagination-next">&rsaquo;</a>
            </div>
        </section>
    </main>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-card">
                <i class="fas fa-heart"></i>
                <h3 id="total-pets-stat">16</h3>
                <p>Pets Available</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-paw"></i>
                <h3 id="dogs-stat">6</h3>
                <p>Adorable Dogs</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-cat"></i>
                <h3 id="cats-stat">10</h3>
                <p>Cuddly Cats</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-home"></i>
                <h3>Homes Found</h3>
                <p>200+ Happy Families</p>
            </div>
        </div>
    </section>

    <!-- Why Adopt Section -->
    <section class="why-adopt-section">
        <h2>Why Adopt From Us?</h2>
        <div class="benefits-grid">
            <div class="benefit-card">
                <i class="fas fa-check-circle"></i>
                <h4>Health Checked</h4>
                <p>All pets are vet-checked and up-to-date with vaccinations</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-graduation-cap"></i>
                <h4>Trained & Ready</h4>
                <p>Our pets are socialized and ready for their new homes</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-shield-alt"></i>
                <h4>Support Guarantee</h4>
                <p>We offer lifetime support and adoption counseling</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-heart-pulse"></i>
                <h4>Save a Life</h4>
                <p>Every adoption makes room for another animal in need</p>
            </div>
        </div>
    </section>

    <!-- Adoption Email Modal -->
    <div id="adoptionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAdoptionModal()">&times;</span>
            <h2>Interested in Adopting?</h2>
            
            <div class="pet-details">
                <img id="modalPetImage" src="" alt="Pet" class="modal-pet-image">
                <div class="modal-pet-info">
                    <h3 id="modalPetName"></h3>
                    <p id="modalPetDescription"></p>
                    <p><strong>Pet ID:</strong> <span id="modalPetId"></span></p>
                </div>
            </div>

            <form id="adoptionForm">
                <div class="form-group">
                    <label>Your Name:</label>
                    <input type="text" id="adopterName" required placeholder="Full Name">
                </div>
                <div class="form-group">
                    <label>Your Email:</label>
                    <input type="email" id="adopterEmail" required placeholder="your.email@example.com">
                </div>
                <div class="form-group">
                    <label>Phone Number:</label>
                    <input type="tel" id="adopterPhone" required placeholder="(123) 456-7890">
                </div>
                <div class="form-group">
                    <label>Address:</label>
                    <textarea id="adopterAddress" required placeholder="Your full address"></textarea>
                </div>
                <div class="form-group">
                    <label>Why do you want to adopt this pet?</label>
                    <textarea id="adoptionReason" required placeholder="Tell us about yourself and why you'd be a great home..."></textarea>
                </div>
                <button type="submit" class="btn-submit">Send Adoption Request</button>
            </form>
        </div>
    </div>

    <!-- No Results Modal -->
    <div id="noResultsModal" class="modal">
        <div class="modal-content no-results-modal">
            <span class="close" onclick="closeNoResultsModal()">&times;</span>
            <div class="no-results-content">
                <i class="fas fa-heart-broken" style="font-size: 3em; color: var(--primary-color); margin-bottom: 15px;"></i>
                <h2>Sorry, No Matches Found!</h2>
                <p>We don't have this type of animal available right now.</p>
                <p style="color: #999; font-size: 0.9em;">But don't worry! New pets arrive regularly.</p>
                
                <div class="notification-section">
                    <h3>Get Notified When We Have New Pets</h3>
                    <p>Subscribe to our newsletter to be the first to know when matching pets become available.</p>
                    
                    <div class="newsletter-form">
                        <input type="email" id="notificationEmail" placeholder="Enter your email address" required>
                        <button type="button" onclick="subscribeToNotifications()" class="btn-submit">Subscribe</button>
                    </div>
                </div>
                
                <button type="button" onclick="closeNoResultsModal()" class="btn-secondary" style="width: 100%; margin-top: 15px;">Try Different Filters</button>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-col">
                <h3>About Us</h3>
                <p>We are a non-profit organization dedicated to rehoming pets. Our mission is to find loving forever homes for every animal in our care.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact Us</h3>
                <p>123 Pet Lane, Animal City, NE 12345</p>
                <p><i class="fas fa-envelope"></i> info@petadopt.com</p>
                <p><i class="fas fa-phone"></i> (123) 456-7890</p>
            </div>
            <div class="footer-col newsletter">
                <h3>Newsletter</h3>
                <p>Get the latest news and updates on our available pets.</p>
                <div class="newsletter-input">
                    <input type="email" placeholder="Your email address">
                    <button type="submit"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 PetAdopt. All rights reserved.</p>
        </div>
    </footer>

    <script src="script/category.js"></script>
</body>

<?php 
// Global footer
require 'footer.php'; 
?>

