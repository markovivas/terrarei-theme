<?php
/**
 * O cabeçalho do tema - Estilo Canal de Notícias
 *
 * @package TerraDoRei
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="skip-link sr-only" href="#primary"><?php esc_html_e('Pular para o conteúdo', 'terradorei'); ?></a>

    <header id="masthead" class="site-header">

        <!-- ==================================================================
             1. TOP BAR JORNALÍSTICA (DATA, WHATSAPP & REDES SOCIAIS)
             ================================================================== -->
        <div class="top-bar">
            <div class="container">
                
                <!-- Data Atual em Português -->
                <div class="top-bar-left">
                    <?php
                    $dias = array(
                        __('Domingo', 'terradorei'),
                        __('Segunda-feira', 'terradorei'),
                        __('Terça-feira', 'terradorei'),
                        __('Quarta-feira', 'terradorei'),
                        __('Quinta-feira', 'terradorei'),
                        __('Sexta-feira', 'terradorei'),
                        __('Sábado', 'terradorei')
                    );
                    $meses = array(
                        1  => __('Janeiro', 'terradorei'),
                        2  => __('Fevereiro', 'terradorei'),
                        3  => __('Março', 'terradorei'),
                        4  => __('Abril', 'terradorei'),
                        5  => __('Maio', 'terradorei'),
                        6  => __('Junho', 'terradorei'),
                        7  => __('Julho', 'terradorei'),
                        8  => __('Agosto', 'terradorei'),
                        9  => __('Setembro', 'terradorei'),
                        10 => __('Outubro', 'terradorei'),
                        11 => __('Novembro', 'terradorei'),
                        12 => __('Dezembro', 'terradorei')
                    );
                    $dia_semana = $dias[(int)current_time('w')];
                    $dia_mes    = current_time('j');
                    $mes        = $meses[(int)current_time('n')];
                    $ano        = current_time('Y');
                    $data_portal = "{$dia_semana}, {$dia_mes} de {$mes} de {$ano}";
                    ?>
                    <div class="top-bar-date">
                        <i class="far fa-calendar-alt"></i>
                        <span><?php echo esc_html($data_portal); ?></span>
                    </div>

                    <?php
                    $phone = get_theme_mod('terradorei_phone', get_theme_mod('newstc_phone'));
                    $email = get_theme_mod('terradorei_email', get_theme_mod('newstc_email'));
                    if ($phone) : ?>
                        <a href="tel:<?php echo esc_attr($phone); ?>" class="top-bar-link">
                            <i class="fas fa-phone"></i> <?php echo esc_html($phone); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ($email) : ?>
                        <a href="mailto:<?php echo esc_attr($email); ?>" class="top-bar-link">
                            <i class="fas fa-envelope"></i> <?php echo esc_html($email); ?>
                        </a>
                    <?php endif; ?>
                </div>
                
                <!-- WhatsApp da Redação & Redes Sociais -->
                <div class="top-bar-right">
                    <?php
                    $whatsapp_custom_link = get_theme_mod('service_1_link');
                    $whatsapp_num = get_theme_mod('terradorei_whatsapp', get_theme_mod('newstc_phone', ''));
                    if (!empty($whatsapp_custom_link) && $whatsapp_custom_link !== 'https://wa.me/') {
                        $whatsapp_link = $whatsapp_custom_link;
                    } elseif (!empty($whatsapp_num)) {
                        $whatsapp_link = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp_num);
                    } else {
                        $whatsapp_link = 'https://wa.me/';
                    }
                    $whatsapp_label = get_theme_mod('service_1_title', __('WhatsApp da Redação', 'terradorei'));
                    ?>
                    <a href="<?php echo esc_url($whatsapp_link); ?>" class="top-bar-whatsapp" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp"></i>
                        <span><?php echo esc_html($whatsapp_label); ?></span>
                    </a>

                    <div class="top-bar-social">
                        <?php
                        $social_links = array(
                            'facebook'  => get_theme_mod('newstc_facebook'),
                            'twitter'   => get_theme_mod('newstc_twitter'),
                            'instagram' => get_theme_mod('newstc_instagram'),
                            'youtube'   => get_theme_mod('newstc_youtube'),
                            'linkedin'  => get_theme_mod('newstc_linkedin')
                        );
                        
                        foreach ($social_links as $platform => $url) {
                            if ($url) {
                                $icon_class = ($platform === 'twitter') ? 'fa-brands fa-x-twitter' : 'fab fa-' . esc_attr($platform);
                                echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr($platform) . '">';
                                echo '<i class="' . esc_attr($icon_class) . '"></i>';
                                echo '</a>';
                            }
                        }
                        ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- ==================================================================
             2. CABEÇALHO PRINCIPAL (LOGO, MENU & BOTÃO AO VIVO)
             ================================================================== -->
        <div class="main-header">
            <div class="container">
                <div class="site-branding">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        echo '<div class="site-title-wrap">';
                        echo '<h1 class="site-title"><a href="' . esc_url(home_url('/')) . '" rel="home">' . get_bloginfo('name') . '</a></h1>';
                        if (get_bloginfo('description')) {
                            echo '<p class="site-description">' . get_bloginfo('description') . '</p>';
                        }
                        echo '</div>';
                    }
                    ?>
                </div>

                <div class="header-nav-wrap">
                    <nav id="site-navigation" class="main-navigation">
                        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                            <i class="fas fa-bars"></i>
                            <span class="sr-only"><?php esc_html_e('Menu Principal', 'terradorei'); ?></span>
                        </button>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'container'      => false,
                            'menu_class'     => 'primary-menu',
                            'fallback_cb'    => false
                        ));
                        ?>
                    </nav>

                    <div class="header-quick-actions">
                        <?php if (get_theme_mod('header_live_show', false)) : ?>
                            <!-- Botão AO VIVO / Agenda com pulso luminoso -->
                            <a href="<?php echo esc_url(get_theme_mod('header_live_url', home_url('/#eventos'))); ?>" class="header-live-btn">
                                <span class="pulse-dot"></span>
                                <span><?php echo esc_html(get_theme_mod('header_live_text', __('AO VIVO', 'terradorei'))); ?></span>
                            </a>
                        <?php endif; ?>

                        <!-- Botão Lupa de Busca -->
                        <button type="button" class="header-search-toggle" id="headerSearchToggle" aria-label="<?php esc_attr_e('Abrir pesquisa', 'terradorei'); ?>">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Caixa de busca suspensa -->
            <div class="header-search-bar" id="headerSearchBar">
                <div class="container">
                    <form role="search" method="get" class="header-search-form" action="<?php echo esc_url(home_url('/')); ?>">
                        <input type="search" class="search-field" placeholder="<?php echo esc_attr_x('Digite sua busca e pressione Enter...', 'placeholder', 'terradorei'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                        <button type="submit" class="search-submit"><i class="fas fa-search"></i></button>
                        <button type="button" class="search-close" id="headerSearchClose" aria-label="<?php esc_attr_e('Fechar busca', 'terradorei'); ?>"><i class="fas fa-times"></i></button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==================================================================
             3. BARRA DE PLANTÃO URGENTE (BREAKING NEWS TICKER)
             ================================================================== -->
        <div class="breaking-news-bar">
            <div class="container">
                <div class="ticker-wrapper">
                    
                    <div class="ticker-badge">
                        <i class="fas fa-bolt"></i>
                        <span><?php esc_html_e('PLANTÃO', 'terradorei'); ?></span>
                    </div>

                    <div class="ticker-slider">
                        <ul class="ticker-items" id="tickerItems">
                            <?php
                            $ticker_query = new WP_Query(array(
                                'posts_per_page'      => 6,
                                'ignore_sticky_posts' => 1,
                            ));

                            if ($ticker_query->have_posts()) :
                                $t_index = 0;
                                while ($ticker_query->have_posts()) :
                                    $ticker_query->the_post();
                                    $active_class = ($t_index === 0) ? ' active' : '';
                                    ?>
                                    <li class="ticker-item<?php echo esc_attr($active_class); ?>">
                                        <span class="ticker-time"><?php echo get_the_time('H:i'); ?></span>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </li>
                                    <?php
                                    $t_index++;
                                endwhile;
                                wp_reset_postdata();
                            else :
                                ?>
                                <li class="ticker-item active">
                                    <span><?php esc_html_e('Acompanhe a cobertura completa dos principais fatos em tempo real.', 'terradorei'); ?></span>
                                </li>
                                <?php
                            endif;
                            ?>
                        </ul>
                    </div>

                    <div class="ticker-nav">
                        <button type="button" class="ticker-nav-btn" id="tickerPrev" aria-label="<?php esc_attr_e('Notícia anterior', 'terradorei'); ?>">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" class="ticker-nav-btn" id="tickerNext" aria-label="<?php esc_attr_e('Próxima notícia', 'terradorei'); ?>">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </header>
