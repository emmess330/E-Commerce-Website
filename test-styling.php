<?php
include 'includes/header.php';
?>

<!-- Test Page for Styling -->
<div style="padding: 2rem; max-width: 1200px; margin: 0 auto;">
    <h1 style="color: var(--primary-color); text-align: center; margin-bottom: 2rem;">
        🎨 Styling Test Page
    </h1>
    
    <div style="background: var(--white); padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--shadow-light); margin-bottom: 2rem;">
        <h2>CSS Variables Test</h2>
        <p>This page tests if the CSS variables and styling are working correctly.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 2rem;">
            <div style="background: var(--gradient-primary); color: white; padding: 1rem; border-radius: var(--border-radius); text-align: center;">
                Primary Gradient
            </div>
            <div style="background: var(--gradient-secondary); color: white; padding: 1rem; border-radius: var(--border-radius); text-align: center;">
                Secondary Gradient
            </div>
            <div style="background: var(--gradient-accent); color: white; padding: 1rem; border-radius: var(--border-radius); text-align: center;">
                Accent Gradient
            </div>
        </div>
    </div>
    
    <div style="background: var(--white); padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--shadow-light); margin-bottom: 2rem;">
        <h2>Button Test</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="#" class="btn btn-primary">Primary Button</a>
            <a href="#" class="btn btn-danger">Danger Button</a>
            <a href="#" class="cta-button">CTA Button</a>
        </div>
    </div>
    
    <div style="background: var(--white); padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--shadow-light); margin-bottom: 2rem;">
        <h2>Typography Test</h2>
        <h1>Heading 1</h1>
        <h2>Heading 2</h2>
        <h3>Heading 3</h3>
        <p>This is a paragraph with normal text. The styling should be applied correctly.</p>
    </div>
    
    <div style="background: var(--white); padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--shadow-light);">
        <h2>Color Test</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
            <div style="background: var(--primary-color); color: white; padding: 1rem; border-radius: var(--border-radius); text-align: center;">
                Primary Color
            </div>
            <div style="background: var(--secondary-color); color: white; padding: 1rem; border-radius: var(--border-radius); text-align: center;">
                Secondary Color
            </div>
            <div style="background: var(--accent-color); color: white; padding: 1rem; border-radius: var(--border-radius); text-align: center;">
                Accent Color
            </div>
            <div style="background: var(--success-color); color: white; padding: 1rem; border-radius: var(--border-radius); text-align: center;">
                Success Color
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 