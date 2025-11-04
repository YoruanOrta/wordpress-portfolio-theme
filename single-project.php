<?php get_header(); ?>

<main class="single-project">
    <?php 
    if (have_posts()) :
        while (have_posts()) : the_post();
    ?>
        <article class="project-detail">
            <div class="project-header">
                <a href="<?php echo get_post_type_archive_link('project'); ?>" class="back-link">← Back to Projects</a>
                <h1><?php the_title(); ?></h1>
            </div>

            <?php if (has_post_thumbnail()) : ?>
                <div class="project-featured-image">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="project-content">
                <?php the_content(); ?>
            </div>

            <div class="project-meta">
                <div class="meta-item">
                    <strong>Published:</strong> <?php echo get_the_date(); ?>
                </div>
                <?php if (has_category()) : ?>
                <div class="meta-item">
                    <strong>Categories:</strong> <?php the_category(', '); ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="project-navigation">
                <div class="nav-previous">
                    <?php previous_post_link('%link', '← Previous Project'); ?>
                </div>
                <div class="nav-next">
                    <?php next_post_link('%link', 'Next Project →'); ?>
                </div>
            </div>
        </article>
    <?php 
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>