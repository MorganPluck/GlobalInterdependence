<?php get_header(); ?>

<?php gi_banner( 'Contact Us', 'We\'d Love to Hear From You', 'earth' ); ?>

<section class="section bg-white">
    <div class="container">
        <div class="grid-2" style="align-items:start;gap:3rem;">

            <!-- Contact Form -->
            <div>
                <h2 class="section-title">Send Us a Message</h2>
                <p>
                    Have a question about environmental data, want to collaborate on research, suggest a
                    correction to our database, or simply share your thoughts? We read and respond to all
                    messages within 48 hours.
                </p>

                <form id="contact-form" novalidate style="margin-top:1.5rem;">
                    <div class="grid-2" style="gap:1rem;">
                        <div class="form-group">
                            <label for="contact-name">Full Name *</label>
                            <input type="text" id="contact-name" name="name" class="form-control" placeholder="Your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Email Address *</label>
                            <input type="email" id="contact-email" name="email" class="form-control" placeholder="you@example.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact-subject">Subject</label>
                        <select id="contact-subject" name="subject" class="form-control">
                            <option value="">Select a topic...</option>
                            <option>General Inquiry</option>
                            <option>Research Collaboration</option>
                            <option>Data Correction or Addition</option>
                            <option>Partnership Opportunity</option>
                            <option>Media & Press</option>
                            <option>Educational Use</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="contact-message">Message *</label>
                        <textarea id="contact-message" name="message" class="form-control" rows="6"
                            placeholder="Tell us what's on your mind..." required style="resize:vertical;"></textarea>
                    </div>
                    <div class="form-message" aria-live="polite"></div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div>
                <h2 class="section-title">Other Ways to Connect</h2>

                <div style="padding:1.5rem;background:var(--off-white);border-radius:var(--radius);border:1px solid var(--border);margin-bottom:1.5rem;">
                    <div style="display:flex;gap:1rem;align-items:flex-start;margin-bottom:1.2rem;">
                        <span style="font-size:1.3rem;">📧</span>
                        <div>
                            <strong style="display:block;font-size:0.88rem;margin-bottom:0.2rem;">Email</strong>
                            <a href="mailto:info@globalinterdependence.org">info@globalinterdependence.org</a>
                        </div>
                    </div>
                    <div style="display:flex;gap:1rem;align-items:flex-start;margin-bottom:1.2rem;">
                        <span style="font-size:1.3rem;">🌐</span>
                        <div>
                            <strong style="display:block;font-size:0.88rem;margin-bottom:0.2rem;">Social Media</strong>
                            <p style="font-size:0.88rem;color:var(--text-light);margin:0;">Follow us on Twitter, Instagram, and LinkedIn @GlobalInterdep</p>
                        </div>
                    </div>
                    <div style="display:flex;gap:1rem;align-items:flex-start;">
                        <span style="font-size:1.3rem;">📰</span>
                        <div>
                            <strong style="display:block;font-size:0.88rem;margin-bottom:0.2rem;">Newsletter</strong>
                            <p style="font-size:0.88rem;color:var(--text-light);margin:0;">Subscribe to our weekly environmental digest using the form in the footer below.</p>
                        </div>
                    </div>
                </div>

                <div class="cta-box">
                    <h3>Our Mission</h3>
                    <p>
                        Global Interdependence exists to bridge the gap between environmental science and public
                        awareness. We are a non-partisan, evidence-based platform committed to making complex
                        environmental and AI-related information accessible to everyone, regardless of background
                        or prior knowledge.
                    </p>
                    <p>
                        We believe that an informed global citizenry is the most powerful force for environmental
                        protection and sustainable development. We welcome collaboration, critique, and partnership
                        from individuals, organizations, researchers, and communities around the world.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
