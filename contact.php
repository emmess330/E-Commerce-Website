<?php
include 'includes/header.php';
?>

<main class="main-content">
    <div style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
        <h1 class="section-title">Contact Us</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-top: 3rem;">
            <!-- Contact Info -->
            <div class="content-section">
                <h2>Get in Touch</h2>
                <p style="margin-bottom: 2rem; color: var(--dark-gray);">
                    Have questions about our products? We're here to help!
                </p>
                
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fas fa-envelope" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                        <div>
                            <h4>Email</h4>
                            <p style="color: var(--dark-gray);">support@techstore.com</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fas fa-phone" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                        <div>
                            <h4>Phone</h4>
                            <p style="color: var(--dark-gray);">+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fas fa-map-marker-alt" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                        <div>
                            <h4>Address</h4>
                            <p style="color: var(--dark-gray);">123 Tech Street, Digital City, DC 12345</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="content-section">
                <h2>Send us a Message</h2>
                <form style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" placeholder="Your name">
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" placeholder="your@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" class="form-control" placeholder="How can we help?">
                    </div>
                    
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" rows="5" placeholder="Tell us more..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<style>
.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--black);
}

.form-control {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

@media (max-width: 768px) {
    .main-content > div:first-child {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?> 