<?php
$args = array(
    'post_type'      => 'characters',
    'posts_per_page' => -1,
    'meta_key'       => '_main_char_field',
    'orderby'        => 'meta_value_num',
);
$characters_query = new WP_Query($args);
?>

<?php if ( $characters_query->have_posts() ) : ?>
<article id="characters">
    
    <div class="characters-title">
        <h3>Les personnages</h3>
    </div>

    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            
            <?php while ( $characters_query->have_posts() ) : $characters_query->the_post(); ?>
                <div class="swiper-slide">
                    <figure>
                        <?php the_post_thumbnail( get_the_ID(), 'full' ); ?>
                        <figcaption><?php the_title(); ?></figcaption>
                    </figure>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</article>
<?php endif; ?>