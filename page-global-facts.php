<?php get_header(); ?>

<?php gi_banner( 'Global Facts Database', 'Verified Environmental Data from Leading Research Institutions', 'earth' ); ?>

<section class="section bg-white">
    <div class="container">

        <h2 class="section-title center text-center">The Evidence Is Clear</h2>
        <p class="section-sub text-center">
            Data doesn't lie. These are verified facts about our planet's environmental health,
            sourced from internationally recognized scientific institutions.
        </p>

        <div class="grid-4" style="margin-bottom:3rem;">
            <div class="stat-box">
                <span class="stat-number">40B</span>
                <span class="stat-label">Tons of CO₂ Released Per Year</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">10M</span>
                <span class="stat-label">Hectares Deforested Per Year</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">150+</span>
                <span class="stat-label">Species Extinct Per Day</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">91B</span>
                <span class="stat-label">Tons of Plastic Made Since 1950</span>
            </div>
        </div>

        <div class="tab-section">
            <nav class="tab-nav">
                <button class="tab-btn active" data-tab="facts-all">All Facts</button>
                <button class="tab-btn"        data-tab="facts-climate">Climate</button>
                <button class="tab-btn"        data-tab="facts-ocean">Oceans</button>
                <button class="tab-btn"        data-tab="facts-good">Good News</button>
            </nav>

            <div id="facts-all" class="tab-content active">
                <?php $all = gi_get_facts( '', 20 ); ?>
                <?php if ( ! empty( $all ) ) : ?>
                <div class="grid-3" style="margin-top:1.5rem;">
                    <?php foreach ( $all as $f ) : ?>
                    <div class="card">
                        <div class="card-body">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.6rem;">
                                <?php echo gi_badge( $f->severity ); ?>
                                <small style="color:var(--text-light);text-transform:uppercase;font-size:0.7rem;"><?php echo esc_html( $f->category ); ?></small>
                            </div>
                            <p style="font-size:0.88rem;"><?php echo esc_html( $f->fact_text ); ?></p>
                            <small style="color:var(--text-light);">
                                <strong><?php echo esc_html( $f->source ); ?></strong> — <?php echo esc_html( $f->year ); ?>
                            </small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else : ?>
                <div class="callout"><p>No facts in the database yet. Add them via the admin panel or by re-activating the theme.</p></div>
                <?php endif; ?>
            </div>

            <div id="facts-climate" class="tab-content">
                <div class="grid-2" style="margin-top:1.5rem;gap:1.2rem;">
                    <div class="fact-box" style="border-color:var(--red);">
                        <span class="badge badge-red">Critical</span>
                        <p>The last decade (2011–2020) was the warmest on record globally. Each of the last 40 years has been warmer than the 20th-century average, a statistically unprecedented run.</p>
                        <small>NOAA — 2023</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--red);">
                        <span class="badge badge-red">Critical</span>
                        <p>Arctic sea ice is declining at a rate of 13% per decade relative to the 1981–2010 average, with summer minimum extents repeatedly reaching record lows.</p>
                        <small>NASA — 2023</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--orange);">
                        <span class="badge badge-orange">High</span>
                        <p>Global average sea levels have risen about 8–9 inches (21–24 cm) since 1880, with the rate of rise accelerating in recent decades as ice sheets destabilize.</p>
                        <small>NASA Sea Level — 2023</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--orange);">
                        <span class="badge badge-orange">High</span>
                        <p>Extreme heat events that used to occur once every 50 years now occur once every decade due to climate change and are projected to occur every 5–10 years by 2050.</p>
                        <small>IPCC AR6 — 2022</small>
                    </div>
                </div>
            </div>

            <div id="facts-ocean" class="tab-content">
                <div class="grid-2" style="margin-top:1.5rem;gap:1.2rem;">
                    <div class="fact-box" style="border-color:var(--red);">
                        <span class="badge badge-red">Critical</span>
                        <p>Oceans have absorbed more than 90% of the excess heat generated from enhanced greenhouse gases. Ocean heat content is at record highs and continuing to rise year over year.</p>
                        <small>IPCC — 2021</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--red);">
                        <span class="badge badge-red">Critical</span>
                        <p>The ocean has become 26% more acidic since the Industrial Revolution, threatening shell-forming marine life including corals, oysters, and many plankton species essential to the food web.</p>
                        <small>NOAA Ocean Acidification — 2023</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--orange);">
                        <span class="badge badge-orange">High</span>
                        <p>There are now over 500 ocean dead zones worldwide — areas so depleted of oxygen that most marine life cannot survive — covering a combined area larger than the United Kingdom.</p>
                        <small>UNEP — 2022</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--orange);">
                        <span class="badge badge-orange">High</span>
                        <p>Microplastics have been found at the deepest points of the ocean (Mariana Trench), in Arctic sea ice, in polar bear blood, and in 90% of seabirds studied worldwide.</p>
                        <small>Nature — 2022</small>
                    </div>
                </div>
            </div>

            <div id="facts-good" class="tab-content">
                <div class="grid-2" style="margin-top:1.5rem;gap:1.2rem;">
                    <div class="fact-box" style="border-color:var(--green-accent);">
                        <span class="badge badge-green">Positive</span>
                        <p>The cost of solar photovoltaic electricity has fallen by 89% in the last decade, making it the cheapest source of new electricity generation in most of the world as of 2023.</p>
                        <small>IRENA — 2023</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--green-accent);">
                        <span class="badge badge-green">Positive</span>
                        <p>Electric vehicle sales reached 14 million globally in 2023, accounting for 18% of all car sales — up from just 4% in 2020. Growth is accelerating in all major markets.</p>
                        <small>IEA — 2024</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--green-accent);">
                        <span class="badge badge-green">Positive</span>
                        <p>The ozone layer is recovering. Thanks to the 1987 Montreal Protocol banning ozone-depleting substances, the ozone hole over Antarctica is expected to fully heal by 2066.</p>
                        <small>WMO/UNEP — 2022</small>
                    </div>
                    <div class="fact-box" style="border-color:var(--green-accent);">
                        <span class="badge badge-green">Positive</span>
                        <p>AI-powered precision agriculture is helping farms in India reduce water use by up to 45% while improving crop yields — a model being replicated across South and Southeast Asia.</p>
                        <small>World Bank — 2023</small>
                    </div>
                </div>
            </div>
        </div><!-- /.tab-section -->

        <!-- Data Sources -->
        <div style="margin-top:3rem;padding:2rem;background:var(--off-white);border-radius:var(--radius);border:1px solid var(--border);">
            <h3 style="margin-bottom:0.8rem;">Our Data Sources</h3>
            <p style="font-size:0.9rem;">All facts on this platform are sourced from peer-reviewed research and reputable international scientific organizations. We update our database regularly and welcome corrections and additions via our <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">contact form</a>.</p>
            <div class="grid-4" style="margin-top:1.2rem;gap:1rem;">
                <?php foreach ( array('IPCC','NASA','NOAA','UNEP','WHO','IEA','IPBES','WWF') as $org ) : ?>
                <div style="text-align:center;padding:0.8rem;background:var(--white);border-radius:var(--radius);border:1px solid var(--border);">
                    <strong style="color:var(--green-mid);font-size:0.9rem;"><?php echo esc_html( $org ); ?></strong>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>
