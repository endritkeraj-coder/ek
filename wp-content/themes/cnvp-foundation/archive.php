<?php
if (! defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="section">
    <div class="container">
        <h1 class="section-title"><?php the_archive_title(); ?></h1>
        <p><?php the_archive_description(); ?></p>
        <div class="grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="card">
                    <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                </article>
            <?php endwhile; else : ?>
                <article class="card"><p><?php esc_html_e('No entries published yet.', 'cnvp-foundation'); ?></p></article>
            <?php endif; ?>
        </div>
        <div><?php the_posts_pagination(); ?></div>
    </div>
</main>
<?php get_footer(); ?>
