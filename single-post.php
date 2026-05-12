<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

?>

<main class="single-post">
    <div class="container single-conteiner">
        <?php while(have_posts()) : the_post(); ?>

        <article class="single-card">

            <a href="<?= esc_url(home_url('/')); ?>" class="back-link">
                ← Zpět na úvod
            </a>

            <h1>
                <?php the_title(); ?>
            </h1>

            <div class="post-meta">
                Publikováno: <?= get_the_date(); ?>
            </div>

            <div class="post-content">
                <?php the_content(); ?>
            </div>
        </article>

        <?php endwhile; ?>
    </div>
</main>

<?php

get_footer();
    