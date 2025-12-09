<?php 
// Global header
include 'header.php'; 
?>
<section class="hero-section">
    
    <h1>Find Your New Best Friend</h1>
    <p>Browse thousands of adoptable pets from our network of trusted rescues and shelters.</p>
    <div class="hero-actions">
        <a href="category.php" class="btn btn-adopt">Adopt a Pet</a>
        <a href="contact.php" class="btn btn-donate">Donate Now</a>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-header-row">
            <div>
                <h2>Browse by Category</h2>
                <p class="subtitle">Find your perfect companion by exploring our pet categories.</p>
            </div>
            <div class="nav-arrows">
                <button class="arrow-btn"><i class="fa-solid fa-arrow-left"></i></button>
                <button class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>

        <div class="category-grid">
            <a href="category.php" class="cat-card">
                <div class="cat-img">
                    <img src="https://images.pexels.com/photos/1629781/pexels-photo-1629781.jpeg" alt="Dogs">
                </div>
                <h3>Dogs</h3>
            </a>

            <a href="category.php" class="cat-card">
                <div class="cat-img">
                    <img src="https://images.pexels.com/photos/96428/pexels-photo-96428.jpeg" alt="Cats">
                </div>
                <h3>Cats</h3>
            </a>

            <a href="category.php" class="cat-card">
                <div class="cat-img">
                    <img src="https://images.pexels.com/photos/1406506/pexels-photo-1406506.jpeg" alt="Birds">
                </div>
                <h3>Birds</h3>
            </a>

            <a href="category.php" class="cat-card">
                <div class="cat-img">
                    <img src="https://images.pexels.com/photos/2883510/pexels-photo-2883510.jpeg" alt="Rabbits">
                </div>
                <h3>Rabbits</h3>
            </a>

            <a href="category.php" class="cat-card">
                <div class="cat-img">
                    <img src="https://images.pexels.com/photos/5264002/pexels-photo-5264002.jpeg" alt="Others">
                </div>
                <h3>Others</h3>
            </a>
        </div>
    </div>
</section>

<section class="section-bg-light section-padding">
    <div class="container">
        <div class="cta-banner-card">
            <div class="cta-text">
                <h2>Can't Adopt? You Can always Help!</h2>
                <p>Every contribution, big or small, helps us provide care, shelter, and medical attention to pets in need. Support our mission to find loving homes for every animal.</p>
            </div>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-gold">Donate Now</a>
                <a href="contact.php" class="btn btn-blue-light">Volunteer</a>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-center-header">
            <h2>Your Simple Path to Adoption</h2>
            <p class="subtitle">Our straightforward process is designed to unite you with your new companion safely and happily.</p>
        </div>

        <div class="steps-grid">
            <div class="step-item">
                <div class="step-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h4>1. Search</h4>
                <p>Browse profiles of pets available for adoption near you.</p>
            </div>

            <div class="step-item">
                <div class="step-icon">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <h4>2. Meet</h4>
                <p>Arrange a meeting with the pet to see if it's a good match.</p>
            </div>

            <div class="step-item">
                <div class="step-icon">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <h4>3. Finalize</h4>
                <p>Complete the adoption paperwork with the shelter or rescue.</p>
            </div>

            <div class="step-item">
                <div class="step-icon">
                    <i class="fa-solid fa-house-chimney"></i>
                </div>
                <h4>4. Welcome Home</h4>
                <p>Bring your new family member home and start your new life!</p>
            </div>
        </div>
    </div>
</section>

<?php 
// Global footer
require 'footer.php'; 
?>

