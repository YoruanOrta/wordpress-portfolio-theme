<?php get_header(); ?>

<main>
    <h1>My Projects Portfolio 🚀</h1>

    <p class="project-count">
        Showcasing <?php 
        $count = wp_count_posts('project');
        echo $count->publish;
        ?> amazing projects
    </p>
    
    <div class="projects-grid">
        <?php 
        if (have_posts()) :
            while (have_posts()) : the_post();
        ?>
            <article class="project-card">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="project-thumbnail">
                        <?php the_post_thumbnail('medium'); ?>
                    </div>
                <?php endif; ?>
                
                <div class="project-content">
                    <h2><?php the_title(); ?></h2>
                    <div class="project-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="project-link">View Project →</a>
                </div>
            </article>
        <?php 
            endwhile;
        else :
            echo '<p>No projects found yet. Stay tuned!</p>';
        endif;
        ?>
    </div>
</main>

<?php get_footer(); ?>