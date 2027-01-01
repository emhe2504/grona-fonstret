<?php get_header(); ?>

<main class="single-news">

    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>

            <article class="single-news-post">

                <h1><?php the_title(); ?></h1>

                <?php the_post_thumbnail('medium'); ?>

                <div class="single-news-content">
                    <?php the_content(); ?>
                </div>

            </article>

    <?php
        }
    }
    ?>

</main>

<?php get_footer(); ?>