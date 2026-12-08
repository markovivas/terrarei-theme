<?php
/**
 * Template para a página inicial estilo Canal de Notícias
 *
 * @package TerraDoRei
 */

get_header();

// Array para armazenar IDs já exibidos e evitar duplicidade de matérias
$displayed_posts = array();
?>

<main id="primary" class="site-main news-portal-home">

    <!-- ======================================================================
         BANNER 1: TOPO / LEADERBOARD 970x150 (PUBLICIDADE)
         ====================================================================== -->
    <?php terradorei_render_ad_banner('top'); ?>

    <!-- ======================================================================
         1. GRADE PRINCIPAL DE MANCHETES & AGENDA DE EVENTOS
         ====================================================================== -->
    <section class="lead-news-section">
        <div class="container">
            <div class="lead-news-layout">
                
                <!-- Coluna de Destaques (Super Manchete + 2 Secundárias) -->
                <div class="lead-main-column">
                    <?php
                    // Busca os 3 posts para as manchetes principais (categoria "destaque" ou mais recentes como fallback)
                    $featured_query = new WP_Query(array(
                        'posts_per_page'      => 3,
                        'category_name'       => 'destaque',
                        'ignore_sticky_posts' => 1,
                    ));

                    // Fallback se não houver pelo menos 3 posts na categoria 'destaque'
                    if ($featured_query->post_count < 3) {
                        $featured_query = new WP_Query(array(
                            'posts_per_page'      => 3,
                            'ignore_sticky_posts' => 1,
                        ));
                    }

                    if ($featured_query->have_posts()) :
                        $post_index = 0;
                        $secondary_posts = array();

                        while ($featured_query->have_posts()) :
                            $featured_query->the_post();
                            $displayed_posts[] = get_the_ID();

                            // O primeiro post é a SUPER MANCHETE PRINCIPAL
                            if ($post_index === 0) :
                                $categories = get_the_category();
                                $cat_name = !empty($categories) ? $categories[0]->name : __('Destaque', 'terradorei');
                                $cat_link = !empty($categories) ? get_category_link($categories[0]->term_id) : '#';
                                ?>
                                <article id="post-<?php the_ID(); ?>" <?php post_class('lead-primary-card'); ?>>
                                    <div class="lead-primary-thumb">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                                <?php the_post_thumbnail('terradorei-featured', array('loading' => 'eager')); ?>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?php echo esc_url($cat_link); ?>" class="news-kicker-badge">
                                            <?php echo esc_html($cat_name); ?>
                                        </a>
                                    </div>
                                    <div class="lead-primary-content">
                                        <header class="lead-primary-header">
                                            <h2 class="lead-primary-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h2>
                                            <?php terradorei_post_meta(); ?>
                                        </header>
                                        <div class="lead-primary-excerpt">
                                            <?php the_excerpt(); ?>
                                        </div>
                                        <footer class="lead-primary-footer">
                                            <a href="<?php the_permalink(); ?>" class="read-more-link">
                                                <?php esc_html_e('Ler reportagem completa', 'terradorei'); ?> <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </footer>
                                    </div>
                                </article>
                                <?php
                            else :
                                // Guarda os posts 2 e 3 para a grade secundária logo abaixo
                                $secondary_posts[] = array(
                                    'id'        => get_the_ID(),
                                    'title'     => get_the_title(),
                                    'permalink' => get_permalink(),
                                    'thumb'     => get_the_post_thumbnail(get_the_ID(), 'terradorei-card'),
                                    'category'  => get_the_category(),
                                    'date'      => get_the_date(),
                                );
                            endif;

                            $post_index++;
                        endwhile;
                        wp_reset_postdata();

                        // Exibe as 2 Sub-manchetes em grade de 2 colunas
                        if (!empty($secondary_posts)) :
                            ?>
                            <div class="lead-secondary-grid">
                                <?php foreach ($secondary_posts as $sub_post) : 
                                    $sub_cat_name = !empty($sub_post['category']) ? $sub_post['category'][0]->name : __('Notícia', 'terradorei');
                                    $sub_cat_link = !empty($sub_post['category']) ? get_category_link($sub_post['category'][0]->term_id) : '#';
                                    ?>
                                    <article class="lead-secondary-card">
                                        <?php if (!empty($sub_post['thumb'])) : ?>
                                            <div class="lead-secondary-thumb">
                                                <a href="<?php echo esc_url($sub_post['permalink']); ?>" tabindex="-1" aria-hidden="true">
                                                    <?php echo $sub_post['thumb']; ?>
                                                </a>
                                                <a href="<?php echo esc_url($sub_cat_link); ?>" class="news-kicker-badge sub">
                                                    <?php echo esc_html($sub_cat_name); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                        <div class="lead-secondary-content">
                                            <h3 class="lead-secondary-title">
                                                <a href="<?php echo esc_url($sub_post['permalink']); ?>">
                                                    <?php echo esc_html($sub_post['title']); ?>
                                                </a>
                                            </h3>
                                            <span class="post-date"><i class="far fa-clock"></i> <?php echo esc_html($sub_post['date']); ?></span>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                            <?php
                        endif;
                    endif;
                    ?>
                </div>

                <!-- Coluna Lateral: Calendário & Próximos Eventos -->
                <aside class="sidebar calendar-sidebar">
                    <div class="sidebar-widget calendar-widget" id="eventos">
                        <h3 class="widget-title"><i class="far fa-calendar-alt"></i> <?php esc_html_e('Calendário', 'terradorei'); ?></h3>
                        <div class="calendar-container">
                            <?php echo do_shortcode('[mostra-calendario-widget]'); ?>
                        </div>
                    </div>
                    
                    <div class="sidebar-widget events-widget">
                        <h3 class="widget-title"><i class="fas fa-calendar-check"></i> <?php esc_html_e('Próximos Eventos', 'terradorei'); ?></h3>
                        <div class="events-list">
                            <?php echo do_shortcode('[mostra-prox-eventos]'); ?>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <!-- ======================================================================
         2. CANAIS DA REDAÇÃO & SERVIÇOS PÚBLICOS (QUICK ACCESS)
         ====================================================================== -->
    <?php terradorei_render_quick_access_section(); ?>

    <!-- ======================================================================
         BANNER 2: MEIO DA PÁGINA 970x150 (PUBLICIDADE)
         ====================================================================== -->
    <?php terradorei_render_ad_banner('middle'); ?>

    <!-- ======================================================================
         3. ÚLTIMAS NOTÍCIAS + BARRA LATERAL (PORTAL LAYOUT)
         ====================================================================== -->
    <section class="latest-news-section">
        <div class="container">
            <div class="news-portal-columns">

                <!-- Coluna Principal: Grade de Notícias Recentes -->
                <div class="news-portal-main">
                    <h2 class="section-title"><?php esc_html_e('Últimas Notícias', 'terradorei'); ?></h2>
                    
                    <div class="news-grid">
                        <?php
                        $latest_query = new WP_Query(array(
                            'posts_per_page'      => 6,
                            'post__not_in'        => $displayed_posts,
                            'ignore_sticky_posts' => 1
                        ));

                        if ($latest_query->have_posts()) :
                            while ($latest_query->have_posts()) : $latest_query->the_post();
                                $l_cats = get_the_category();
                                $l_cat_name = !empty($l_cats) ? $l_cats[0]->name : '';
                                $l_cat_link = !empty($l_cats) ? get_category_link($l_cats[0]->term_id) : '#';
                                ?>
                                <article id="post-<?php the_ID(); ?>" <?php post_class('news-card'); ?>>
                                    <div class="news-thumbnail">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('terradorei-card'); ?>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($l_cat_name) : ?>
                                            <a href="<?php echo esc_url($l_cat_link); ?>" class="news-kicker-badge sub">
                                                <?php echo esc_html($l_cat_name); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="news-content">
                                        <header class="news-header">
                                            <h3 class="news-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h3>
                                            <?php terradorei_post_meta(); ?>
                                        </header>
                                        <div class="news-excerpt">
                                            <?php the_excerpt(); ?>
                                        </div>
                                        <footer class="news-footer">
                                            <a href="<?php the_permalink(); ?>" class="btn-read-more">
                                                <?php esc_html_e('Leia mais', 'terradorei'); ?> <i class="fas fa-angle-right"></i>
                                            </a>
                                        </footer>
                                    </div>
                                </article>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            ?>
                            <p><?php esc_html_e('Nenhuma notícia encontrada.', 'terradorei'); ?></p>
                            <?php
                        endif;
                        ?>
                    </div>

                    <div class="view-all">
                        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn btn-primary">
                            <i class="fas fa-newspaper"></i> <?php esc_html_e('Ver todas as notícias do portal', 'terradorei'); ?>
                        </a>
                    </div>
                </div>

                <!-- Coluna Lateral: Mais Lidas / Destaques + Widgets -->
                <aside class="news-portal-sidebar">
                    
                    <!-- Bloco "Mais Lidas" com Ranking Numerado 1 a 5 -->
                    <div class="sidebar-widget trending-widget">
                        <h3 class="widget-title"><?php esc_html_e('Mais Lidas', 'terradorei'); ?></h3>
                        <div class="trending-list">
                            <?php
                            $trending_query = new WP_Query(array(
                                'posts_per_page'      => 5,
                                'orderby'             => 'comment_count',
                                'order'               => 'DESC',
                                'ignore_sticky_posts' => 1
                            ));

                            if ($trending_query->have_posts()) :
                                $rank = 1;
                                while ($trending_query->have_posts()) :
                                    $trending_query->the_post();
                                    $t_cats = get_the_category();
                                    $t_cat_name = !empty($t_cats) ? $t_cats[0]->name : '';
                                    ?>
                                    <div class="trending-item">
                                        <span class="trending-rank"><?php echo $rank; ?></span>
                                        <div class="trending-info">
                                            <?php if ($t_cat_name) : ?>
                                                <span class="trending-category"><?php echo esc_html($t_cat_name); ?></span>
                                            <?php endif; ?>
                                            <h4 class="trending-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h4>
                                        </div>
                                    </div>
                                    <?php
                                    $rank++;
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                    </div>

                    <!-- ==================================================================
                         BANNER 3: BARRA LATERAL 1 (PUBLICIDADE 300x300)
                         ================================================================== -->
                    <?php terradorei_render_ad_banner('sidebar'); ?>

                    <!-- Widgets do WordPress (Sidebar 1) -->
                    <?php if (is_active_sidebar('sidebar-1')) : ?>
                        <?php dynamic_sidebar('sidebar-1'); ?>
                    <?php endif; ?>

                    <!-- ==================================================================
                         BANNER 4: BARRA LATERAL 2 (PUBLICIDADE 300x300)
                         ================================================================== -->
                    <?php terradorei_render_ad_banner('sidebar_2'); ?>

                </aside>

            </div>
        </div>
    </section>

    <!-- ==================================================================
         BANNER 5: INFERIOR DA HOME 970x150 (PUBLICIDADE)
         ================================================================== -->
    <?php terradorei_render_ad_banner('bottom'); ?>

</main><!-- #main -->

<?php
get_footer();
