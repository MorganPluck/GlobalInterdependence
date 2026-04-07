<?php get_header(); ?>

<div class="page-banner">
    <div class="container">
        <?php the_title( '<h1>', '</h1>' ); ?>
    </div>
</div>

<section class="section bg-white">
    <div class="container">
        <div class="with-sidebar">
            <main>
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="page-content"><?php the_content(); ?></div>
                <?php endwhile; ?>
            </main>
            <aside>
                <div class="sidebar-widget">
                    <h4 class="widget-title">Navigation</h4>
                    <ul class="sidebar-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>">Environment</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/ai-impact/' ) ); ?>">AI Impact</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/climate-change/' ) ); ?>">Climate</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/global-facts/' ) ); ?>">Global Facts</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>">Solutions</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/research/' ) ); ?>">Research</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/take-action/' ) ); ?>">Take Action</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php get_footer(); ?>
