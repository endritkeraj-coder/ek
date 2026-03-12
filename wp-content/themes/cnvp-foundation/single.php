<?php
if (! defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="section">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="card">
                <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
                <h1><?php the_title(); ?></h1>
                <div><?php the_content(); ?></div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</main>
<?php get_footer(); ?>
