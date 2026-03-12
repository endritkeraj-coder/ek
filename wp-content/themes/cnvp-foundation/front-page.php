<?php
if (! defined('ABSPATH')) {
    exit;
}
get_header();
?>
<section class="hero">
    <div class="container">
        <p class="meta"><?php esc_html_e('CNVP Foundation', 'cnvp-foundation'); ?></p>
        <h1><?php esc_html_e('Growing livelihoods and healthy landscapes for future generations', 'cnvp-foundation'); ?></h1>
        <p><?php esc_html_e('A multilingual NGO platform designed for impact storytelling, project discoverability, and transparent donor communication.', 'cnvp-foundation'); ?></p>
        <a class="btn" href="<?php echo esc_url(get_post_type_archive_link('project')); ?>"><?php esc_html_e('Explore projects', 'cnvp-foundation'); ?></a>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('Featured projects', 'cnvp-foundation'); ?></h2>
        <div class="grid">
            <?php
            $project_query = new WP_Query([
                'post_type'      => 'project',
                'posts_per_page' => 3,
            ]);

            if ($project_query->have_posts()) :
                while ($project_query->have_posts()) :
                    $project_query->the_post();
                    ?>
                    <article class="card">
                        <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
                    </article>
                <?php endwhile; wp_reset_postdata();
            else : ?>
                <article class="card"><p><?php esc_html_e('Add projects to populate this section.', 'cnvp-foundation'); ?></p></article>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section impact-band">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('Impact at a glance', 'cnvp-foundation'); ?></h2>
        <div class="impact-grid">
            <div class="metric"><strong>500+</strong><?php esc_html_e('community initiatives supported', 'cnvp-foundation'); ?></div>
            <div class="metric"><strong>100K+</strong><?php esc_html_e('hectares under improved stewardship', 'cnvp-foundation'); ?></div>
            <div class="metric"><strong>40+</strong><?php esc_html_e('partners and donors', 'cnvp-foundation'); ?></div>
            <div class="metric"><strong>5</strong><?php esc_html_e('countries with active country pages', 'cnvp-foundation'); ?></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('Newsroom', 'cnvp-foundation'); ?></h2>
        <div class="grid">
            <?php
            $news_query = new WP_Query([
                'post_type'      => 'news',
                'posts_per_page' => 3,
            ]);

            if ($news_query->have_posts()) :
                while ($news_query->have_posts()) :
                    $news_query->the_post();
                    ?>
                    <article class="card">
                        <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                    </article>
                <?php endwhile; wp_reset_postdata();
            else : ?>
                <article class="card"><p><?php esc_html_e('Publish news items to build your newsroom feed.', 'cnvp-foundation'); ?></p></article>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>
