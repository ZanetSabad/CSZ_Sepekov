<?php get_header(); ?>

<div class="event-meta">

  <?php if (get_field('datum_akce')) : ?>
    <div>
      <strong>Datum:</strong>
      <?php the_field('datum_akce'); ?>
    </div>
  <?php endif; ?>

  <?php if (get_field('cas_akce')) : ?>
    <div>
      <strong>Čas:</strong>
      <?php the_field('cas_akce'); ?>
    </div>
  <?php endif; ?>

  <?php if (get_field('misto_akce')) : ?>
    <div>
      <strong>Místo:</strong>
      <?php the_field('misto_akce'); ?>
    </div>
  <?php endif; ?>

</div>

<main class="single-post">
  <div class="container single-container">

    <?php while (have_posts()) : the_post(); ?>

      <article class="single-card">
        <a href="<?php echo esc_url(home_url('/akce/')); ?>" class="back-link">
          ← Zpět na archiv akcí
        </a>

        <h1><?php the_title(); ?></h1>

        <div class="post-content">
          <?php the_content(); ?>
        </div>
      </article>

    <?php endwhile; ?>

  </div>
</main>

<?php get_footer(); ?>