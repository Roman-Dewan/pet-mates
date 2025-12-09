<?php
// PHP LOGIC: Handle form submission
$messageSent = false;
$name = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = htmlspecialchars($_POST['full_name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);

    // Simulate sending email/saving to DB
    $messageSent = true;
}

// 1. INCLUDE THE GLOBAL HEADER
include 'header.php'; 
?>

<div class="container">
    
    <header class="header">
        <h1>Contact Our Pet Adoption Center</h1>
        <p>Get in touch with us for pet adoption inquiries, volunteering, or general questions.</p>
        <link rel="stylesheet" href="style/contact.css">
    </header>

    <?php if ($messageSent): ?>
        <div class="success-banner">
            Thank you, <?php echo htmlspecialchars($name); ?>! We have received your message.
        </div>
    <?php endif; ?>

    <div class="grid-container">
        <div class="card">
            <h2>Get in Touch</h2>
            
            <div class="contact-item">
                <div class="icon-box"><i class="fa-solid fa-location-dot"></i></div>
                <div class="contact-text">Joydevpur, Gazipur, Dhaka</div>
            </div>

            <div class="contact-item">
                <div class="icon-box"><i class="fa-solid fa-phone"></i></div>
                <div class="contact-text">+880 1521738765</div>
            </div>

            <div class="contact-item">
                <div class="icon-box"><i class="fa-solid fa-envelope"></i></div>
                <div class="contact-text">info@pawmatesbd.org</div>
            </div>
        </div>

        <div class="card">
            <h2>Send Us a Message</h2>
            <form id="contactForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="full_name" placeholder="User Name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="user.name@example.com" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone (Optional)</label>
                    <input type="text" id="phone" name="phone" placeholder="+880 012345231">
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="How can we help you today?" required></textarea>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">Send Message</button>
            </form>
        </div>

    </div>

    <div class="card volunteer-section">
        <h2>Join Our Team of Volunteers</h2>
        <p>Make a difference in the lives of pets. We're always looking for passionate people to join our cause.</p>
        <a href="#" class="btn-secondary btn">Become a Volunteer</a>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    // find element
    const form = document.getElementById("contactForm");
    const submitBtn = document.getElementById("submitBtn");

    if(form) {
        form.addEventListener("submit", function(event) {
            // listening for the submit
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
            submitBtn.style.opacity = "0.7";
            submitBtn.style.cursor = "not-allowed";
        });
    }
});
</script>

<?php 
// 2. REQUIRE THE GLOBAL FOOTER
require 'footer.php'; 
?>