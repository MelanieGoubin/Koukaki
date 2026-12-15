<?php
get_header();
?>

<style>
.banner {
    position: relative !important;
    overflow: hidden !important;
    height: 806px !important; 
}
.banner-video {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    min-width: 100% !important;
    min-height: 100% !important;
    width: auto !important;
    height: auto !important;
    z-index: 1 !important;
    object-fit: cover !important;
}
.banner img {
    position: relative !important;
    z-index: 2 !important;
}
</style>

<main id="primary" class="site-main">

    <section class="banner">
        <video autoplay loop muted playsinline class="banner-video">
            <source src="<?php echo get_stylesheet_directory_uri(); ?>/assets/Studio Koukaki video header.mp4" type="video/mp4">
        </video>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="logo Fleurs d'oranger & chats errants">
    </section>
        
    <section id="story" class="story">
        <h2>L'histoire</h2>
        <article class="story__article">
            <p><?php echo get_theme_mod('story'); ?></p>
        </article>
        
        <!-- BLOCK PERSONNAGES RE-INJECTÉ DIRECTEMENT ICI POUR FAIRE REVENIR LES CHATS -->
        <article id="characters">
            <div class="characters-title">
                <h3>Les personnages</h3>
            </div>
            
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
            <?php endif; ?>
        </article>
        
        <article id="place">
             <img
        class="cloud"
        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/Nuages.png"
        alt="Nuages">
            <div>
                <h3>Le Lieu</h3>
                <p><?php echo get_theme_mod('place'); ?></p>
            </div>
        </article>
    </section>

    <section id="studio">
        <h2>Studio Koukaki</h2>
        <div>
            <p>Acteur majeur de l’animation, Koukaki est un studio intégré fondé en 2012 qui crée, produit et distribue des programmes originaux dans plus de 190 pays pour les enfants et les adultes. Nous avons deux sections en activité : le long-métrage et le court-métrage. Nous développons des films fantastiques, principalement autour de la culture de notre pays natal, le Japon.</p>
            <p>Avec une créativité et une capacité d’innovation mondialement reconnues, une expertise éditoriale et commerciale à la pointe de son industrie, le studio Koukaki se positionne comme un acteur incontournable dans un marché en forte croissance. Koukaki construit chaque année de véritables succès, et capitalise sur de puissantes marques historiques. Cette année, il vous présente "Fleurs d’oranger et chats errants".</p>
        </div>
    </section>

   <section id="oscars">
        <div class="oscars-title">
            <h3>Fleurs d’oranger & chats errants est nommé aux Oscars Short Film Animated de 2022 !</h3>
        </div>
        <div class="oscars-logo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/oscar short film animated .png" alt="Nomination Oscars 2022">
        </div>
    </section>
    </section>

</main>

<?php
get_footer();
?>

