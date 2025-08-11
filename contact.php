<?php include 'includes/header.php'; ?>
<main class="contact-page">
    <section class="contact-wrapper">
        <h1 class="text-center">Get in Touch</h1>

        <!-- ----- CONTACT DETAILS (populated from contact.txt) ----- -->
        <div class="contact-details">
            <span><i class="fa fa-building"></i> <strong>Company:</strong> <span data-contact="CompanyName"></span></span>
            <span><i class="fa fa-map-marker-alt"></i> <strong>Address:</strong> <span data-contact="Address"></span></span>
            <span><i class="fa fa-phone"></i> <strong>Phone:</strong> <span data-contact="Phone"></span></span>
            <span><i class="fa fa-envelope"></i> <strong>Email:</strong> <span data-contact="Email"></span></span>
            <span><i class="fa fa-whatsapp"></i> <strong>WhatsApp:</strong> 
                <a id="whatsapp-btn" href="#" target="_blank" rel="noopener">Chat with us</a>
            </span>
        </div>

        <!-- ----- CONTACT FORM ----- -->
        <form class="contact-form" action="https://formspree.io/f/yourFormID" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="_replyto" placeholder="Your Email" required>
            <input type="tel" name="phone" placeholder="Phone (optional)">
            <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>