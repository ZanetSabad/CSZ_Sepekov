<?php get_header(); ?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">Sepekov . od roku 1948</span>
            
            <h1>
                Sepekovské ženy <em> v akci</em>
            </h1>
            
            <p class="lead">
                Pořádáme akce pro děti, ženy i celé rodiny.
                Navazujeme na místní tradice a podporujeme komunitní život.
            </p>

            <div class="actions">
                <a href="<?= esc_url(home_url('/aktualne/')); ?>" class="btn">Podívat se na akce</a>
                <a href="<?= esc_url(home_url('/kontakt/')); ?>" classé="btn">Kontakt</a>
            </div>    
        </div>

        <div class="hero-card">
            <div class="program-card">
                <?php 
                $hero_event = new WP_Query([
                    'post_type' => 'akce',
                    'post_per_page' => 1,
                    'meta_key' => 'datum_akce',
                    'orderby' => 'meta_value',
                    'order' => 'ASC'
                ]);
                ?>

                <?php if ($hero_event->have_posts()): ?>

                    <?php while ($hero_event->have_posts()) : $hero_event->the_post(); ?>

                    <span class="tag">
                        Nejbližší akce
                    </span>

                    <h3>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h3>

                    <?php if (get_field('datum_akce')) : ?>
                        <div class="event-date">
                            <?php echo date_i18n('j. n. Y', strtotime(get_field('datum_akce'))); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (get_field('misto_akce')) : ?>
                        <div class="event-place">
                            <?php the_field('misto_akce'); ?>
                        </div>
                    <?php endif; ?>

                    <?php endwhile; ?>

                    <?php wp_reset_postdata(); ?>

                    <?php else : ?>

                    <p>Zatím nejsou naplánované žádné akce.</p>

                    <?php endif; ?>

            </div>
        </div>
    </section>

<section class="section">
    <div class="container">

        <div class="section-head">
            <h2>Aktuálně</h2>
            <p>To nejdůležitější z našich aktivit.</p>
        </div>

        <div class="cards">

        <?php 

            $today = date('Ymd');

            // vezmi nové akce - seřaď je podle data - ukaž první 2
            $akce = new WP_Query([
                'post_type' => 'akce',
                'posts_per_page' => 2,

                'meta_key' => 'datum_akce',

                'orderby' => 'meta_value',
                'order' => 'ASC',

                'meta_query' => [
                    [
                        'key' => 'datum_akce',
                        'value' => $today,
                        'compare' => '>=',
                        'type' => 'NUMERIC'
                    ]
                ]
            ]);
        ?>

        <?php if ($akce->have_posts()): ?>
            <!-- Dokud existují nějaké akce - vezmi jednu akci - vypiš ji - pak další - pak další -->
            <!-- have_post = je ještě nějaké akce, the_post = OK, vezmi aktuální akci -->
            <?php while ($akce->have_posts()) : $akce->the_post(); ?>

            <article class="card white-card">
                <?php if (function_exists('get_field') && get_field('datum_akce')) : ?>
                    <div class="event-date">
                        <?php echo date_i18n('j. n. Y', strtotime(get_field('datum_akce'))); ?>
                    </div>
                <?php endif; ?>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="card-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium_large') ?>
                        </a>
                    </div>
                <?php endif; ?>    
                <span class="tag">Akce</span>
            
            <h3>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>

            <p>
                <?= wp_trim_words(get_the_excerpt(), 18); ?>
            </p>

            <a href="<?php the_permalink(); ?>" class="read-more">
                Číst více
            </a>
            </article>

            <?php endwhile; ?>

            <?php wp_reset_postdata(); ?>

            <?php else : ?>
                <p>Zatím nejsou přidané žádné aktuality.</p>
            <?php endif; ?>

            <!-- <article class="card featured">
                <div>
                    <span class="tag">Nejbližší akce</span>
                    <h3>Dětský karneval</h3>
                    <p>Hudba, masky a soutěže pro děti.</p>
                </div>

                <a href="#">
                    Zobrazit detail
                </a>
            </article> -->

        </div>    

        <div class="quick-links">
            <a href="<?= esc_url(home_url('/detsky-klubik/')); ?>" class="quick-link">
                <strong>Dětský klubík</strong>
                <span>Program pro děti.</span>
            </a>

            <a href="<?= esc_url(home_url('/archiv-akci/')); ?>" class="quick-link">
                <strong>Archiv akcí</strong>
                <span>starší akce a fotky.</span>
            </a>

            <a href="<?= esc_url(home_url('/kontakt/')); ?>" class="quick-link">
                <strong>Kontakt</strong>
                <span>Napište nám.</span>
            </a>
        </div>

    </div>

</section>

<?php 

    if(has_post_thumbnail()) : ?>
        <div>
            <?php the_post_thumbnail('medium_large'); ?>
        </div>

    <?php endif; ?>    


<?php    
get_footer(); ?>