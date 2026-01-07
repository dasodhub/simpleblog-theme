<?php get_header(); ?>

<div class="container">
<main>

    <h1>Blog</h1>

    <?php if (have_posts() ) : ?>

        <?php while (have_posts() ) : the_post(); ?>

            <article>
                <?php if (has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail('medium'); ?>
                <?php endif ?>
                <h2>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                    <p class="post-meta">
                        Published on <?php the_time('F j, Y'); ?>
                    </p>
                </h2>

                <div>
                    <?php the_excerpt(); ?>
                </div>
            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <p>No posts found</p>


    <?php endif; ?>




</main>

<?php get_sidebar(); ?>
</div>




<?php get_footer(); ?>