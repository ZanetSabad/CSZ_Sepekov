<?php get_header(); ?>

<main class="archive-page">
  <div class="container">

    <header class="archive-header">
      <h1>Archiv akcí</h1>
      <p>Starší pozvánky, fotky a ohlédnutí za akcemi.</p>
    </header>

    <div class="archive-grid">

      <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

          <article class="archive-card">

            <?php if (has_post_thumbnail()) : ?>
              <a href="<?php the_permalink(); ?>" class="archive-image">
                <?php the_post_thumbnail('medium_large'); ?>
              </a>
            <?php endif; ?>

            <div class="archive-card-content">
              <span class="archive-date">
                <?php echo get_the_date(); ?>
              </span>

              <h2>
                <a href="<?php the_permalink(); ?>">
                  <?php the_title(); ?>
                </a>
              </h2>

              <p>
                <?php echo wp_trim_words(get_the_excerpt(), 22); ?>
              </p>

              <a href="<?php the_permalink(); ?>" class="read-more">
                Číst více
              </a>
            </div>

          </article>
          

        <?php endwhile; ?>

      <?php else : ?>

        <p>Zatím zde nejsou žádné akce.</p>

      <?php endif; ?>

    </div>

  </div>
</main>

<?php get_footer(); ?>