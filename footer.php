<section class="newsletter-strip">
    <div class="container">
        <h2>Stay Informed — Subscribe to Our Newsletter</h2>
        <p>Weekly insights on environmental science, AI developments, and actionable steps to protect our planet.</p>
        <form id="newsletter-form" novalidate>
            <div class="form-inline">
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required aria-label="Email address">
                <button type="submit" class="btn btn-outline">Subscribe</button>
            </div>
            <div class="form-message" aria-live="polite" style="margin-top:0.6rem;"></div>
        </form>
    </div>
</section>

<footer id="site-footer">
    <div class="container">
        <div class="footer-grid">

            <div>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">🌍 Global Interdependence</a>
                <p class="footer-about" style="color:white;opacity:0.5;margin-top:0.5rem;">
                    A platform dedicated to educating the world on the connections between artificial intelligence, environmental stewardship, and global sustainability. Knowledge is the first step toward meaningful action.
                </p>
            </div>

            <div>
                <h4 class="footer-heading">Explore</h4>
                <ul class="footer-nav">
                    <li><a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>">Environmental Impact</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/ai-impact/' ) ); ?>">AI &amp; Environment</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/climate-change/' ) ); ?>">Climate Change</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/global-facts/' ) ); ?>">Global Facts</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>">Solutions</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading">Get Involved</h4>
                <ul class="footer-nav">
                    <li><a href="<?php echo esc_url( home_url( '/take-action/' ) ); ?>">Take Action</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/research/' ) ); ?>">Research Hub</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Us</a></li>
                    <li><a href="#">Partner With Us</a></li>
                    <li><a href="#">Donate</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading">Resources</h4>
                <ul class="footer-nav">
                    <li><a href="#">Research Papers</a></li>
                    <li><a href="#">Educational Guides</a></li>
                    <li><a href="#">Data Dashboard</a></li>
                    <li><a href="#">Documentary Library</a></li>
                    <li><a href="#">Sitemap</a></li>
                </ul>
            </div>

        </div>
    </div>

    <div style="background:rgba(0,0,0,0.25);">
        <div class="container">
            <div class="footer-bottom">
                <p style="color:white;opacity:0.5">&copy; <?php echo date( 'Y' ); ?> Global Interdependence. All rights reserved.</p>
                <div style="display:flex;gap:1.2rem;">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Use</a>
                </div>
            </div>
        </div>
    </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
