<?php get_header(); ?>

<div class="page-banner">
    <div class="container">
        <?php if ( is_home() ) : ?>
            <h1>Blog</h1>
        <?php elseif ( is_search() ) : ?>
            <h1>Search Results for: "<?php the_search_query(); ?>"</h1>
        <?php else : ?>
            <?php the_archive_title( '<h1>', '</h1>' ); ?>
        <?php endif; ?>
    </div>
</div>

<section class="section bg-white">
    <div class="container">
        <div class="with-sidebar">
            <main>
                <?php if ( have_posts() ) : ?>
                    <div class="grid-2" style="gap:1.5rem;">
                        <?php while ( have_posts() ) : the_post(); ?>
                        <article class="card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div style="height:180px;overflow:hidden;"><?php the_post_thumbnail( 'medium', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?></div>
                            <?php endif; ?>
                            <div class="card-body">
                                <?php $cats = get_the_category(); if ( $cats ) echo '<span class="card-tag">' . esc_html( $cats[0]->name ) . '</span>'; ?>
                                <h2 class="card-title" style="margin-top:0.5rem;font-size:1.05rem;">
                                    <a href="<?php the_permalink(); ?>" style="color:var(--text-dark);"><?php the_title(); ?></a>
                                </h2>
                                <p class="card-text"><?php the_excerpt(); ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Read More</a>
                                <small style="color:var(--text-light);"><?php echo get_the_date(); ?></small>
                            </div>
                        </article>
                        <?php endwhile; ?>
                    </div>
                    <div style="margin-top:2rem;"><?php echo paginate_links(); ?></div>
                <?php else : ?>
                    <div class="callout"><p>No posts found.</p></div>
                <?php endif; ?>
            </main>
            <aside>
                <div class="sidebar-widget">
                    <h4 class="widget-title">Navigation</h4>
                    <ul class="sidebar-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>">Environment</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/ai-impact/' ) ); ?>">AI Impact</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>">Solutions</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/take-action/' ) ); ?>">Take Action</a></li>
                    </ul>
                </div>
                <?php dynamic_sidebar( 'blog-sidebar' ); ?>
            </aside>
        </div>
    </div>
</section>

<?php get_footer(); ?>
