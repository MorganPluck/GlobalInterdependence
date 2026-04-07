<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

<div class="page-banner">
    <div class="container">
        <?php $cats = get_the_category(); if ( $cats ) echo '<p style="color:var(--green-accent);font-size:0.8rem;font-weight:700;text-transform:uppercase;margin-bottom:0.4rem;">' . esc_html( $cats[0]->name ) . '</p>'; ?>
        <h1 style="font-size:1.8rem;"><?php the_title(); ?></h1>
        <p>Published <?php echo get_the_date(); ?> &nbsp;·&nbsp; By <?php the_author(); ?></p>
    </div>
</div>

<section class="section bg-white">
    <div class="container">
        <div class="with-sidebar">
            <main>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div style="margin-bottom:1.5rem;border-radius:var(--radius);overflow:hidden;max-height:400px;">
                        <?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;object-fit:cover;' ) ); ?>
                    </div>
                <?php endif; ?>
                <div class="single-content">
                    <?php the_content(); ?>
                </div>
                <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--border);font-size:0.85rem;color:var(--text-light);">
                    <?php the_tags( 'Tags: ', ', ' ); ?>
                </div>
                <?php comments_template(); ?>
            </main>
            <aside>
                <div class="sidebar-widget">
                    <h4 class="widget-title">Explore</h4>
                    <ul class="sidebar-links">
                        <li><a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>">Environment</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/ai-impact/' ) ); ?>">AI Impact</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/climate-change/' ) ); ?>">Climate</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>">Solutions</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/take-action/' ) ); ?>">Take Action</a></li>
                    </ul>
                </div>
                <?php dynamic_sidebar( 'blog-sidebar' ); ?>
            </aside>
        </div>
    </div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
