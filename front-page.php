<?php get_header(); ?>

<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <h1>Our Planet. Our Responsibility. Our Future.</h1>
            <p>
                Exploring the intersection of artificial intelligence and environmental stewardship.
                Discover how technology is both threatening and protecting our world — and what we can
                do together to ensure a sustainable, thriving future for all life on Earth.
            </p>
            <div class="hero-btns">
                <a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>" class="btn btn-primary">Explore the Crisis</a>
                <a href="<?php echo esc_url( home_url( '/take-action/' ) ); ?>"  class="btn btn-outline">Take Action</a>
            </div>
        </div>
    </div>
</section>

<section class="section bg-off-white">
    <div class="container">
        <div class="grid-4">
            <div class="stat-box">
                <span class="stat-number">1.1°C</span>
                <span class="stat-label">Global Temperature Rise</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">8M</span>
                <span class="stat-label">Tons of Ocean Plastic Per Year</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">1M+</span>
                <span class="stat-label">Species Threatened With Extinction</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">7M</span>
                <span class="stat-label">Air Pollution Deaths Per Year</span>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="grid-2" style="align-items:start;">
            <div>
                <h2 class="section-title">What Is Global Interdependence?</h2>
                <p>
                    Global interdependence describes the complex web of connections between nations, ecosystems,
                    economies, and technologies that make our modern world function. What happens in one corner of
                    the planet reverberates across all others — from climate patterns shaped in the Arctic to
                    economic shocks felt in Southeast Asia.
                </p>
                <p>
                    Today, we face an unprecedented convergence: the rise of artificial intelligence colliding
                    with an escalating environmental crisis. Understanding both — and how they interact — is
                    essential to navigating the coming decades. AI holds extraordinary promise as a tool for
                    environmental monitoring, energy optimization, and climate modeling. Yet it also carries
                    significant environmental costs: massive data centers consuming enormous quantities of
                    electricity, rare earth metals mined at ecological cost, and training processes that generate
                    substantial carbon emissions.
                </p>
                <p>
                    This platform exists to illuminate these connections, empower informed citizens, and foster
                    the kind of global cooperation our planet urgently needs. We believe knowledge is the first
                    step toward meaningful action — and that action, however small, creates ripples that cross
                    all borders. No challenge is too large when the global community acts with shared purpose
                    and commitment to the science.
                </p>
                <a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>" class="btn btn-primary">Learn More</a>
            </div>
            <div>
                <img src="<?php echo get_template_directory_uri(); ?>/img/hero-earth.jpg" style="margin-bottom: 1rem;" alt="Earth">
            </div>
        </div>
    </div>
</section>

<section class="section bg-off-white">
    <div class="container">
        <h2 class="section-title center text-center">Critical Areas of Focus</h2>
        <p class="section-sub text-center">Dive into the environmental and technological challenges shaping our world.</p>

        <div class="grid-3">
            <div class="card">
                <div class="card-img" style="background:linear-gradient(135deg,#1b4332,#40916c);">🌿</div>
                <div class="card-body">
                    <span class="card-tag">Environment</span>
                    <h3 class="card-title">Environmental Degradation</h3>
                    <p class="card-text">
                        The Earth's natural systems — from rainforests and coral reefs to freshwater aquifers and
                        arctic ice — are under unprecedented stress from human activity. Deforestation, pollution,
                        and overexploitation are driving a global biodiversity crisis. The window for meaningful
                        intervention is narrowing. Learning the scale of the problem is the essential first step
                        toward building the collective will to solve it.
                    </p>
                </div>
                <div class="card-footer">
                    <a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>" class="btn btn-primary btn-sm">Read More</a>
                </div>
            </div>

            <div class="card">
                <div class="card-img" style="background:linear-gradient(135deg,#0d47a1,#1976d2);">🤖</div>
                <div class="card-body">
                    <span class="card-tag blue">AI Impact</span>
                    <h3 class="card-title">AI's Environmental Footprint</h3>
                    <p class="card-text">
                        Training a single large-scale AI model can consume more electricity than 125 average US
                        homes use in a year. Yet AI also offers our most powerful tools for climate modeling,
                        biodiversity tracking, and clean energy optimization. Understanding this paradox — AI as
                        both environmental threat and environmental solution — is critical to shaping responsible
                        technology policy in the coming decade.
                    </p>
                </div>
                <div class="card-footer">
                    <a href="<?php echo esc_url( home_url( '/ai-impact/' ) ); ?>" class="btn btn-blue btn-sm">Read More</a>
                </div>
            </div>

            <div class="card">
                <div class="card-img" style="background:linear-gradient(135deg,#e65100,#b71c1c);">🌡️</div>
                <div class="card-body">
                    <span class="card-tag red">Urgent</span>
                    <h3 class="card-title">Climate Change Crisis</h3>
                    <p class="card-text">
                        Rising global temperatures are disrupting weather patterns, threatening food security,
                        displacing millions of people, and causing irreversible damage to ecosystems that took
                        millions of years to evolve. Carbon dioxide levels in the atmosphere are higher today
                        than at any point in the past 3 million years. The science is clear, the urgency is real,
                        and the solutions exist — what's needed is the collective will to act.
                    </p>
                </div>
                <div class="card-footer">
                    <a href="<?php echo esc_url( home_url( '/climate-change/' ) ); ?>" class="btn btn-primary btn-sm">Read More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-green-dark">
    <div class="container text-center">
        <h2 style="color:var(--white);margin-bottom:0.8rem;">Ready to Be Part of the Solution?</h2>
        <p style="color:rgba(255,255,255,0.8);max-width:580px;margin:0 auto 1.5rem;">
            Join our global community of citizens, scientists, and advocates working toward a sustainable,
            technology-powered future. Every voice matters. Every action counts.
        </p>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url( home_url( '/take-action/' ) ); ?>" class="btn btn-primary">Take Action Today</a>
            <a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>"   class="btn btn-outline">Explore Solutions</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
