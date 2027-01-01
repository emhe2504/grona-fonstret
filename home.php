<?php get_header(); ?>

<main class="news-page">

    <h1><?php echo get_the_title(get_option('page_for_posts')); ?></h1>

    <div class="news-grid">

        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
        ?>

                <article class="news-post-card">

                    <div class="news-post-text">
                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        <?php the_excerpt(); ?>
                    </div>

                    <div class="news-post-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>

                </article>

        <?php
            }
        }
        ?>

    </div>

</main>

<?php get_footer(); ?>