<?php
/**
 * Terra do Rei functions and definitions
 *
 * @package TerraDoRei
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Definição de constantes do tema
define('TERRADOREI_VERSION', '1.0.0');
define('TERRADOREI_TEMPLATE_DIR', get_template_directory());
define('TERRADOREI_TEMPLATE_URI', get_template_directory_uri());

// Configuração do tema
if (!function_exists('terradorei_setup')) :
    function terradorei_setup() {
        // Suporte a traduções
        load_theme_textdomain('terradorei', TERRADOREI_TEMPLATE_DIR . '/languages');

        // Suporte a tags do HTML5
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ));

        // Suporte a título
        add_theme_support('title-tag');

        // Suporte a thumbnails
        add_theme_support('post-thumbnails');

        // Tamanhos de imagem personalizados
        add_image_size('terradorei-featured', 800, 500, true);
        add_image_size('terradorei-card', 400, 250, true);
        add_image_size('terradorei-thumbnail', 150, 150, true);

        // Suporte a menus
        register_nav_menus(array(
            'primary' => __('Menu Principal', 'terradorei'),
            'footer' => __('Menu do Rodapé', 'terradorei'),
        ));

        // Suporte a widgets
        add_theme_support('widgets');
        add_theme_support('widgets-block-editor');

        // Suporte a logo personalizada
        add_theme_support('custom-logo', array(
            'height' => 60,
            'width' => 200,
            'flex-height' => true,
            'flex-width' => true,
        ));

        // Suporte a wide alignment no editor
        add_theme_support('align-wide');

        // Suporte a estilos do editor
        add_theme_support('editor-styles');
        add_editor_style('assets/css/editor-style.css');

        // Suporte a core block patterns
        add_theme_support('core-block-patterns');

        // Remover estilos padrão da galeria
        add_filter('use_default_gallery_style', '__return_false');
    }
endif;
add_action('after_setup_theme', 'terradorei_setup');

// Enfileirar scripts e estilos
function terradorei_scripts() {
    // Estilo principal
    wp_enqueue_style('terradorei-style', get_stylesheet_uri(), array(), TERRADOREI_VERSION);
    
    // Google Fonts
    wp_enqueue_style('terradorei-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null);
    
    // Font Awesome
    wp_enqueue_style('terradorei-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Script principal
    wp_enqueue_script('terradorei-script', TERRADOREI_TEMPLATE_URI . '/js/navigation.js', array(), TERRADOREI_VERSION, true);
    
    // Adiciona dados para scripts
    wp_localize_script('terradorei-script', 'terradorei_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('terradorei_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'terradorei_scripts');

/**
 * Adiciona opções ao Personalizador do WordPress.
 */
function terradorei_customize_register( $wp_customize ) {
    // Seção Hero
    $wp_customize->add_section('terradorei_hero_section', array(
        'title' => __('Seção Hero', 'terradorei'),
        'description' => __('Opções para a seção Hero na página inicial.', 'terradorei'),
        'priority' => 30,
    ));

    // Título
    $wp_customize->add_setting('hero_title', ['default' => __('Notícias da Cidade', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage']);
    $wp_customize->add_control('hero_title', ['label' => __('Título', 'terradorei'), 'section' => 'terradorei_hero_section', 'type' => 'text']);

    // Descrição
    $wp_customize->add_setting('hero_description', ['default' => __('Fique por dentro de tudo o que acontece em nossa cidade e região', 'terradorei'), 'sanitize_callback' => 'wp_kses_post', 'transport' => 'postMessage']);
    $wp_customize->add_control('hero_description', ['label' => __('Descrição', 'terradorei'), 'section' => 'terradorei_hero_section', 'type' => 'textarea']);

    // Imagem de Fundo
    $wp_customize->add_setting('hero_background_image', ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image', ['label' => __('Imagem de Fundo', 'terradorei'), 'section' => 'terradorei_hero_section']));

    // Texto do Botão Primário
    $wp_customize->add_setting('hero_button_primary_text', ['default' => __('Ver Notícias', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage']);
    $wp_customize->add_control('hero_button_primary_text', ['label' => __('Texto do Botão Primário', 'terradorei'), 'section' => 'terradorei_hero_section', 'type' => 'text']);

    // Link do Botão Primário
    $wp_customize->add_setting('hero_button_primary_link', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('hero_button_primary_link', ['label' => __('Link do Botão Primário', 'terradorei'), 'section' => 'terradorei_hero_section', 'type' => 'url']);

    // Texto do Botão Secundário
    $wp_customize->add_setting('hero_button_secondary_text', ['default' => __('Saiba Mais', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage']);
    $wp_customize->add_control('hero_button_secondary_text', ['label' => __('Texto do Botão Secundário', 'terradorei'), 'section' => 'terradorei_hero_section', 'type' => 'text']);

    // Link do Botão Secundário
    $wp_customize->add_setting('hero_button_secondary_link', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('hero_button_secondary_link', ['label' => __('Link do Botão Secundário', 'terradorei'), 'section' => 'terradorei_hero_section', 'type' => 'url']);

    // Habilitar Live Preview
    $wp_customize->get_setting('hero_title')->transport = 'postMessage';
    $wp_customize->get_setting('hero_description')->transport = 'postMessage';
    $wp_customize->get_setting('hero_button_primary_text')->transport = 'postMessage';
    $wp_customize->get_setting('hero_button_secondary_text')->transport = 'postMessage';

    $wp_customize->selective_refresh->add_partial('hero_title', [
        'selector' => '.hero-content h1',
        'render_callback' => function() { return get_theme_mod('hero_title'); },
    ]);
    $wp_customize->selective_refresh->add_partial('hero_description', [
        'selector' => '.hero-content p',
        'render_callback' => function() { return get_theme_mod('hero_description'); },
    ]);

    // =========================================================================
    // Seção de Canais da Redação & Serviços (Home)
    // =========================================================================
    $wp_customize->add_section('terradorei_services_section', array(
        'title'       => __('Canais da Redação & Serviços (Home)', 'terradorei'),
        'description' => __('Personalize os 4 botões de serviços da redação exibidos na página inicial.', 'terradorei'),
        'priority'    => 35,
    ));

    // Exibir/Ocultar seção
    $wp_customize->add_setting('service_section_show', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('service_section_show', array(
        'label'   => __('Exibir esta seção na Página Inicial', 'terradorei'),
        'section' => 'terradorei_services_section',
        'type'    => 'checkbox',
    ));

    // --- ITEM 1: WhatsApp da Redação ---
    $wp_customize->add_setting('service_1_title', array('default' => __('WhatsApp da Redação', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_1_title', array('label' => __('1. WhatsApp: Título', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    $wp_customize->add_setting('service_1_desc', array('default' => __('Envie denúncias, fotos e sugestões de pauta', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_1_desc', array('label' => __('1. WhatsApp: Descrição', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'textarea'));

    $wp_customize->add_setting('service_1_link', array('default' => 'https://wa.me/', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_1_link', array('label' => __('1. WhatsApp: Link (ex: https://wa.me/5511...)', 'terradorei'), 'description' => __('Link direto para o número de WhatsApp da equipe.', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'url'));

    $wp_customize->add_setting('service_1_icon', array('default' => 'fab fa-whatsapp', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_1_icon', array('label' => __('1. WhatsApp: Ícone Font Awesome', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    // --- ITEM 2: Plantão de Notícias ---
    $wp_customize->add_setting('service_2_title', array('default' => __('Plantão de Notícias', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_2_title', array('label' => __('2. Plantão: Título', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    $wp_customize->add_setting('service_2_desc', array('default' => __('Acompanhe os acontecimentos da cidade e região', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_2_desc', array('label' => __('2. Plantão: Descrição', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'textarea'));

    $wp_customize->add_setting('service_2_link', array('default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_2_link', array('label' => __('2. Plantão: Link de Destino', 'terradorei'), 'description' => __('Deixe em branco para usar o link da página de notícias.', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'url'));

    $wp_customize->add_setting('service_2_icon', array('default' => 'fas fa-bolt', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_2_icon', array('label' => __('2. Plantão: Ícone Font Awesome', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    // --- ITEM 3: Agenda Cultural ---
    $wp_customize->add_setting('service_3_title', array('default' => __('Agenda Cultural', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_3_title', array('label' => __('3. Agenda: Título', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    $wp_customize->add_setting('service_3_desc', array('default' => __('Shows, feiras e eventos programados na cidade', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_3_desc', array('label' => __('3. Agenda: Descrição', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'textarea'));

    $wp_customize->add_setting('service_3_link', array('default' => '#eventos', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_3_link', array('label' => __('3. Agenda: Link de Destino', 'terradorei'), 'description' => __('Ex: #eventos ou link para a página de eventos.', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    $wp_customize->add_setting('service_3_icon', array('default' => 'fas fa-calendar-alt', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_3_icon', array('label' => __('3. Agenda: Ícone Font Awesome', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    // --- ITEM 4: Anuncie Conosco ---
    $wp_customize->add_setting('service_4_title', array('default' => __('Anuncie Conosco', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_4_title', array('label' => __('4. Anuncie: Título', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    $wp_customize->add_setting('service_4_desc', array('default' => __('Destaque seu negócio no principal portal regional', 'terradorei'), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_4_desc', array('label' => __('4. Anuncie: Descrição', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'textarea'));

    $wp_customize->add_setting('service_4_link', array('default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_4_link', array('label' => __('4. Anuncie: Link de Destino', 'terradorei'), 'description' => __('Deixe em branco para usar o link /contato.', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'url'));

    $wp_customize->add_setting('service_4_icon', array('default' => 'fas fa-bullhorn', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage'));
    $wp_customize->add_control('service_4_icon', array('label' => __('4. Anuncie: Ícone Font Awesome', 'terradorei'), 'section' => 'terradorei_services_section', 'type' => 'text'));

    // Selective Refresh para os 4 botões de serviços
    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial('terradorei_services_partial', array(
            'selector'            => '.quick-access',
            'settings'            => array(
                'service_section_show',
                'service_1_title', 'service_1_desc', 'service_1_link', 'service_1_icon',
                'service_2_title', 'service_2_desc', 'service_2_link', 'service_2_icon',
                'service_3_title', 'service_3_desc', 'service_3_link', 'service_3_icon',
                'service_4_title', 'service_4_desc', 'service_4_link', 'service_4_icon',
            ),
            'render_callback'     => 'terradorei_render_quick_access_section',
            'container_inclusive' => true,
        ));
    }

    // =========================================================================
    // Seção de Cabeçalho - Botão Ao Vivo / Agenda
    // =========================================================================
    $wp_customize->add_section('terradorei_header_live_section', array(
        'title'       => __('Cabeçalho - Botão Ao Vivo / Agenda', 'terradorei'),
        'description' => __('Configure o botão de ação rápida exibido ao lado da busca no cabeçalho.', 'terradorei'),
        'priority'    => 28,
    ));

    $wp_customize->add_setting('header_live_show', array(
        'default'           => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('header_live_show', array(
        'label'       => __('Exibir Botão de Destaque no Cabeçalho', 'terradorei'),
        'description' => __('Marque para exibir o botão ao lado da busca.', 'terradorei'),
        'section'     => 'terradorei_header_live_section',
        'type'        => 'checkbox',
    ));

    $wp_customize->add_setting('header_live_text', array(
        'default'           => __('EVENTOS', 'terradorei'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('header_live_text', array(
        'label'   => __('Texto do Botão', 'terradorei'),
        'section' => 'terradorei_header_live_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('header_live_url', array(
        'default'           => '#eventos',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('header_live_url', array(
        'label'       => __('Link de Destino', 'terradorei'),
        'description' => __('Ex: #eventos para ir ao calendário, ou link de transmissão.', 'terradorei'),
        'section'     => 'terradorei_header_live_section',
        'type'        => 'url',
    ));

    // =========================================================================
    // Seção de Banners de Publicidade (Home)
    // =========================================================================
    $wp_customize->add_section('terradorei_advertising_section', array(
        'title'       => __('Banners de Publicidade (Home)', 'terradorei'),
        'description' => __('Gerencie os 3 espaços de publicidade e anúncios da página inicial.', 'terradorei'),
        'priority'    => 36,
    ));

    // --- BANNER 1: TOPO (Leaderboard 970x90) ---
    $wp_customize->add_setting('ad_top_show', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('ad_top_show', array(
        'label'   => __('1. Banner Topo: Exibir', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('ad_top_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'ad_top_image', array(
        'label'       => __('1. Banner Topo: Imagem (970x90 ou responsivo)', 'terradorei'),
        'description' => __('Se vazio, exibe o anúncio elegante padrão do portal.', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
    )));

    $wp_customize->add_setting('ad_top_link', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('ad_top_link', array(
        'label'       => __('1. Banner Topo: Link de Destino', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
        'type'        => 'url',
    ));

    $wp_customize->add_setting('ad_top_target', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('ad_top_target', array(
        'label'   => __('1. Banner Topo: Abrir em Nova Aba', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('ad_top_alt', array(
        'default'           => __('Espaço Publicitário - Anuncie no Portal Terra do Rei', 'terradorei'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('ad_top_alt', array(
        'label'   => __('1. Banner Topo: Texto Alternativo (Alt)', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ad_top_code', array(
        'default'           => '',
        'sanitize_callback' => '',
    ));
    $wp_customize->add_control('ad_top_code', array(
        'label'       => __('1. Banner Topo: Código AdSense / HTML (Opcional)', 'terradorei'),
        'description' => __('Substitui a imagem se preenchido.', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
        'type'        => 'textarea',
    ));

    // --- BANNER 2: MEIO DA PÁGINA (Billboard / Faixa Central) ---
    $wp_customize->add_setting('ad_middle_show', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('ad_middle_show', array(
        'label'   => __('2. Banner Meio: Exibir', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('ad_middle_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'ad_middle_image', array(
        'label'       => __('2. Banner Meio: Imagem (Widescreen / Billboard)', 'terradorei'),
        'description' => __('Se vazio, usa o banner_home.png do tema como padrão.', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
    )));

    $wp_customize->add_setting('ad_middle_link', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('ad_middle_link', array(
        'label'       => __('2. Banner Meio: Link de Destino', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
        'type'        => 'url',
    ));

    $wp_customize->add_setting('ad_middle_target', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('ad_middle_target', array(
        'label'   => __('2. Banner Meio: Abrir em Nova Aba', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('ad_middle_alt', array(
        'default'           => __('Terra do Rei - Anuncie Conosco', 'terradorei'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('ad_middle_alt', array(
        'label'   => __('2. Banner Meio: Texto Alternativo (Alt)', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ad_middle_code', array(
        'default'           => '',
        'sanitize_callback' => '',
    ));
    $wp_customize->add_control('ad_middle_code', array(
        'label'       => __('2. Banner Meio: Código AdSense / HTML (Opcional)', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
        'type'        => 'textarea',
    ));

    // --- BANNER 3: LATERAL / SIDEBAR (300x250 ou 300x600) ---
    $wp_customize->add_setting('ad_sidebar_show', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('ad_sidebar_show', array(
        'label'   => __('3. Banner Lateral: Exibir', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('ad_sidebar_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'ad_sidebar_image', array(
        'label'       => __('3. Banner Lateral: Imagem (300x250 ou 300x600)', 'terradorei'),
        'description' => __('Se vazio, exibe o card de publicidade lateral.', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
    )));

    $wp_customize->add_setting('ad_sidebar_link', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('ad_sidebar_link', array(
        'label'       => __('3. Banner Lateral: Link de Destino', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
        'type'        => 'url',
    ));

    $wp_customize->add_setting('ad_sidebar_target', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('ad_sidebar_target', array(
        'label'   => __('3. Banner Lateral: Abrir em Nova Aba', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('ad_sidebar_alt', array(
        'default'           => __('Espaço Publicitário - Anuncie Aqui', 'terradorei'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('ad_sidebar_alt', array(
        'label'   => __('3. Banner Lateral: Texto Alternativo (Alt)', 'terradorei'),
        'section' => 'terradorei_advertising_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ad_sidebar_code', array(
        'default'           => '',
        'sanitize_callback' => '',
    ));
    $wp_customize->add_control('ad_sidebar_code', array(
        'label'       => __('3. Banner Lateral: Código AdSense / HTML (Opcional)', 'terradorei'),
        'section'     => 'terradorei_advertising_section',
        'type'        => 'textarea',
    ));
}
add_action('customize_register', 'terradorei_customize_register');

/**
 * Renderiza a seção de Canais da Redação & Serviços na Home
 */
function terradorei_render_quick_access_section() {
    if (!get_theme_mod('service_section_show', true)) {
        return;
    }
    ?>
    <section class="quick-access">
        <div class="container">
            <div class="quick-access-buttons">
                <?php
                $default_posts_page = get_permalink(get_option('page_for_posts')) ?: '#';
                $contact_url = home_url('/contato');

                $services = array(
                    1 => array(
                        'title'  => get_theme_mod('service_1_title', __('WhatsApp da Redação', 'terradorei')),
                        'desc'   => get_theme_mod('service_1_desc', __('Envie denúncias, fotos e sugestões de pauta', 'terradorei')),
                        'link'   => get_theme_mod('service_1_link', 'https://wa.me/'),
                        'icon'   => get_theme_mod('service_1_icon', 'fab fa-whatsapp'),
                        'target' => '_blank',
                    ),
                    2 => array(
                        'title'  => get_theme_mod('service_2_title', __('Plantão de Notícias', 'terradorei')),
                        'desc'   => get_theme_mod('service_2_desc', __('Acompanhe os acontecimentos da cidade e região', 'terradorei')),
                        'link'   => get_theme_mod('service_2_link', '') ?: $default_posts_page,
                        'icon'   => get_theme_mod('service_2_icon', 'fas fa-bolt'),
                        'target' => '_self',
                    ),
                    3 => array(
                        'title'  => get_theme_mod('service_3_title', __('Agenda Cultural', 'terradorei')),
                        'desc'   => get_theme_mod('service_3_desc', __('Shows, feiras e eventos programados na cidade', 'terradorei')),
                        'link'   => get_theme_mod('service_3_link', '#eventos') ?: '#eventos',
                        'icon'   => get_theme_mod('service_3_icon', 'fas fa-calendar-alt'),
                        'target' => '_self',
                    ),
                    4 => array(
                        'title'  => get_theme_mod('service_4_title', __('Anuncie Conosco', 'terradorei')),
                        'desc'   => get_theme_mod('service_4_desc', __('Destaque seu negócio no principal portal regional', 'terradorei')),
                        'link'   => get_theme_mod('service_4_link', '') ?: $contact_url,
                        'icon'   => get_theme_mod('service_4_icon', 'fas fa-bullhorn'),
                        'target' => '_self',
                    ),
                );

                foreach ($services as $srv) :
                    if (empty($srv['title'])) continue;
                    $target_attr = ($srv['target'] === '_blank') ? ' target="_blank" rel="noopener noreferrer"' : '';
                    ?>
                    <a href="<?php echo esc_url($srv['link']); ?>" class="quick-access-button"<?php echo $target_attr; ?>>
                        <?php if (!empty($srv['icon'])) : ?>
                            <div class="quick-access-icon"><i class="<?php echo esc_attr($srv['icon']); ?>"></i></div>
                        <?php endif; ?>
                        <h3 class="quick-access-title"><?php echo esc_html($srv['title']); ?></h3>
                        <div class="quick-access-description"><?php echo esc_html($srv['desc']); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/**
 * Renderiza os Banners de Publicidade da Home (Topo, Meio, Lateral)
 *
 * @param string $position 'top', 'middle', 'sidebar'
 */
function terradorei_render_ad_banner($position = 'middle') {
    $contact_url = home_url('/contato');

    if ($position === 'top') {
        if (!get_theme_mod('ad_top_show', true)) {
            return;
        }
        $code   = get_theme_mod('ad_top_code', '');
        $image  = get_theme_mod('ad_top_image', '');
        $link   = get_theme_mod('ad_top_link', '') ?: $contact_url;
        $target = get_theme_mod('ad_top_target', true) ? ' target="_blank" rel="noopener noreferrer"' : '';
        $alt    = get_theme_mod('ad_top_alt', __('Espaço Publicitário - Anuncie no Portal Terra do Rei', 'terradorei'));
        ?>
        <div class="ad-banner-section ad-banner-top-section">
            <div class="container">
                <div class="ad-banner-container">
                    <span class="ad-badge"><?php esc_html_e('Publicidade', 'terradorei'); ?></span>
                    <div class="ad-banner-content ad-format-leaderboard">
                        <?php if (!empty($code)) : ?>
                            <div class="ad-custom-code"><?php echo $code; ?></div>
                        <?php elseif (!empty($image)) : ?>
                            <a href="<?php echo esc_url($link); ?>" class="ad-banner-link"<?php echo $target; ?>>
                                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy" />
                            </a>
                        <?php else : ?>
                            <a href="<?php echo esc_url($link); ?>" class="ad-placeholder-card"<?php echo $target; ?>>
                                <div class="ad-placeholder-info">
                                    <div class="ad-placeholder-icon"><i class="fas fa-bullhorn"></i></div>
                                    <div>
                                        <h4 class="ad-placeholder-title"><?php esc_html_e('Espaço Publicitário Disponível', 'terradorei'); ?></h4>
                                        <p class="ad-placeholder-desc"><?php esc_html_e('Destaque sua marca para milhares de leitores diários na região', 'terradorei'); ?></p>
                                    </div>
                                </div>
                                <span class="ad-placeholder-btn"><?php esc_html_e('Anuncie Aqui', 'terradorei'); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } elseif ($position === 'middle') {
        if (!get_theme_mod('ad_middle_show', true)) {
            return;
        }
        $code   = get_theme_mod('ad_middle_code', '');
        $image  = get_theme_mod('ad_middle_image', '');
        
        // Se nenhuma imagem foi informada, verifica o banner_home.png do tema
        if (empty($image) && empty($code)) {
            $banner_file = get_template_directory() . '/banner_home.png';
            if (file_exists($banner_file)) {
                $image = get_template_directory_uri() . '/banner_home.png';
            }
        }
        
        $link   = get_theme_mod('ad_middle_link', '') ?: $contact_url;
        $target = get_theme_mod('ad_middle_target', true) ? ' target="_blank" rel="noopener noreferrer"' : '';
        $alt    = get_theme_mod('ad_middle_alt', __('Terra do Rei - Anuncie Conosco', 'terradorei'));
        ?>
        <div class="ad-banner-section ad-banner-middle-section">
            <div class="container">
                <div class="ad-banner-container">
                    <span class="ad-badge"><?php esc_html_e('Publicidade', 'terradorei'); ?></span>
                    <div class="ad-banner-content ad-format-billboard">
                        <?php if (!empty($code)) : ?>
                            <div class="ad-custom-code"><?php echo $code; ?></div>
                        <?php elseif (!empty($image)) : ?>
                            <a href="<?php echo esc_url($link); ?>" class="ad-banner-link"<?php echo $target; ?>>
                                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy" />
                            </a>
                        <?php else : ?>
                            <a href="<?php echo esc_url($link); ?>" class="ad-placeholder-card"<?php echo $target; ?>>
                                <div class="ad-placeholder-info">
                                    <div class="ad-placeholder-icon"><i class="fas fa-chart-line"></i></div>
                                    <div>
                                        <h4 class="ad-placeholder-title"><?php esc_html_e('Anuncie no Portal Terra do Rei', 'terradorei'); ?></h4>
                                        <p class="ad-placeholder-desc"><?php esc_html_e('O portal de notícias mais acessado da nossa cidade e região.', 'terradorei'); ?></p>
                                    </div>
                                </div>
                                <span class="ad-placeholder-btn"><?php esc_html_e('Fale com a Redação', 'terradorei'); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } elseif ($position === 'sidebar') {
        if (!get_theme_mod('ad_sidebar_show', true)) {
            return;
        }
        $code   = get_theme_mod('ad_sidebar_code', '');
        $image  = get_theme_mod('ad_sidebar_image', '');
        $link   = get_theme_mod('ad_sidebar_link', '') ?: $contact_url;
        $target = get_theme_mod('ad_sidebar_target', true) ? ' target="_blank" rel="noopener noreferrer"' : '';
        $alt    = get_theme_mod('ad_sidebar_alt', __('Espaço Publicitário - Anuncie Aqui', 'terradorei'));
        ?>
        <div class="sidebar-widget ad-widget">
            <span class="ad-badge"><?php esc_html_e('Publicidade', 'terradorei'); ?></span>
            <div class="ad-banner-content ad-format-sidebar">
                <?php if (!empty($code)) : ?>
                    <div class="ad-custom-code"><?php echo $code; ?></div>
                <?php elseif (!empty($image)) : ?>
                    <a href="<?php echo esc_url($link); ?>" class="ad-banner-link"<?php echo $target; ?>>
                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy" />
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url($link); ?>" class="ad-placeholder-sidebar"<?php echo $target; ?>>
                        <div class="ad-placeholder-icon"><i class="fas fa-store"></i></div>
                        <h4 class="ad-placeholder-title"><?php esc_html_e('Sua Empresa Aqui', 'terradorei'); ?></h4>
                        <p class="ad-placeholder-desc"><?php esc_html_e('Conquiste novos clientes e fortaleça a presença da sua marca na região.', 'terradorei'); ?></p>
                        <span class="ad-placeholder-btn"><?php esc_html_e('Anuncie Agora', 'terradorei'); ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}

/**
 * Enfileira script para o live preview do Customizer.
 */
function terradorei_customizer_live_preview() {
    wp_enqueue_script(
        'terradorei-customizer',
        get_template_directory_uri() . '/assets/js/customizer.js',
        array('jquery', 'customize-preview'),
        TERRADOREI_VERSION,
        true
    );
}
add_action('customize_preview_init', 'terradorei_customizer_live_preview');

// Registrar áreas de widgets
function terradorei_widgets_init() {
    register_sidebar(array(
        'name' => __('Sidebar Principal', 'terradorei'),
        'id' => 'sidebar-1',
        'description' => __('Widgets que aparecem na sidebar principal.', 'terradorei'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => __('Rodapé - Coluna 1', 'terradorei'),
        'id' => 'footer-1',
        'description' => __('Widgets que aparecem na primeira coluna do rodapé.', 'terradorei'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => __('Rodapé - Coluna 2', 'terradorei'),
        'id' => 'footer-2',
        'description' => __('Widgets que aparecem na segunda coluna do rodapé.', 'terradorei'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => __('Rodapé - Coluna 3', 'terradorei'),
        'id' => 'footer-3',
        'description' => __('Widgets que aparecem na terceira coluna do rodapé.', 'terradorei'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'terradorei_widgets_init');

// Funções personalizadas
function terradorei_post_meta() {
    $reading_time = terradorei_reading_time();

    echo '<div class="post-meta">';
    echo '<span class="post-date"><i class="far fa-calendar-alt"></i> ' . get_the_date() . '</span>';
    echo '<span class="post-reading-time"><i class="far fa-clock"></i> ' . esc_html($reading_time) . '</span>';
    echo '</div>';
}

function terradorei_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Média de 200 palavras por minuto

    if ($reading_time < 1) {
        return __('Menos de 1 min de leitura', 'terradorei');
    }

    $time_string = sprintf(_n('%s min de leitura', '%s min de leitura', $reading_time, 'terradorei'), $reading_time);
    return $time_string;
}

// Função para botões de compartilhamento social
function terradorei_social_share() {
    $post_url = urlencode(get_permalink());
    $post_title = urlencode(get_the_title());
    
    $social_links = [
        'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $post_url,
        'twitter' => 'https://twitter.com/intent/tweet?text=' . $post_title . '&url=' . $post_url,
        'linkedin' => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $post_url . '&title=' . $post_title,
        'whatsapp' => 'https://api.whatsapp.com/send?text=' . $post_title . ' ' . $post_url,
        'instagram' => 'https://www.instagram.com', // O Instagram não tem URL de compartilhamento direto. Este link pode ser alterado para o perfil da empresa.
    ];
    
    echo '<div class="post-share">';
    echo '<span class="share-label">' . esc_html__('Compartilhar:', 'terradorei') . '</span>';
    echo '<div class="share-buttons">';
    
    foreach ($social_links as $platform => $link) {
        echo '<a href="' . esc_url($link) . '" class="share-btn ' . esc_attr($platform) . '" target="_blank" rel="noopener noreferrer">';
        echo '<i class="fab fa-' . esc_attr($platform) . '"></i>';
        echo '</a>';
    }
    
    // Botão de Imprimir
    echo '<button onclick="window.print()" class="share-btn print-btn" title="' . esc_attr__('Imprimir', 'terradorei') . '">';
    echo '<i class="fas fa-print"></i>';
    echo '</button>';
    echo '</div></div>';
}

// Shortcodes personalizados
function terradorei_calendar_shortcode($atts) {
    $atts = shortcode_atts(array(
        'show_title' => true,
        'show_navigation' => true
    ), $atts);
    
    ob_start();
    ?>
    <div class="terradorei-calendar">
        <?php if ($atts['show_title']) : ?>
            <h3><?php _e('Calendário de Eventos', 'terradorei'); ?></h3>
        <?php endif; ?>
        <?php echo do_shortcode('[mostra-calendario-widget]'); ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('terradorei_calendar', 'terradorei_calendar_shortcode');

function terradorei_events_shortcode($atts) {
    $atts = shortcode_atts(array(
        'limit' => 5,
        'show_title' => true
    ), $atts);
    
    ob_start();
    ?>
    <div class="terradorei-events">
        <?php if ($atts['show_title']) : ?>
            <h3><?php _e('Próximos Eventos', 'terradorei'); ?></h3>
        <?php endif; ?>
        <?php echo do_shortcode('[mostra-prox-eventos]'); ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('terradorei_events', 'terradorei_events_shortcode');

// Otimizações e funcionalidades adicionais
function terradorei_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'terradorei_excerpt_length');

function terradorei_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'terradorei_excerpt_more');

// Suporte a SVG
function terradorei_svg_support($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'terradorei_svg_support');

// Remover emojis do WordPress (para melhor performance)
function terradorei_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'terradorei_disable_emojis');

// Otimizar consultas do WordPress
function terradorei_optimize_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        if ($query->is_home() || $query->is_front_page()) {
            $query->set('posts_per_page', 6);
        }
    }
}
add_action('pre_get_posts', 'terradorei_optimize_queries');

// Adicionar suporte a WebP
function terradorei_webp_support($mimes) {
    $mimes['webp'] = 'image/webp';
    return $mimes;
}
add_filter('mime_types', 'terradorei_webp_support');

// Customizar a pesquisa
function terradorei_search_filter($query) {
    if ($query->is_search && !is_admin()) {
        $query->set('post_type', 'post');
    }
    return $query;
}
add_filter('pre_get_posts', 'terradorei_search_filter');

// Adicionar suporte a lazy loading para imagens
function terradorei_lazy_load_images($content) {
    if (is_feed() || is_admin()) {
        return $content;
    }
    
    $content = preg_replace_callback('/<img[^>]+/', function($matches) {
        $img = $matches[0];
        
        // Skip if already has lazy loading
        if (strpos($img, 'loading=') !== false) {
            return $img;
        }
        
        // Add loading="lazy" attribute
        $img = preg_replace('/<img(.*?)>/i', '<img$1 loading="lazy">', $img);
        
        return $img;
    }, $content);
    
    return $content;
}
add_filter('the_content', 'terradorei_lazy_load_images');

// Adicionar schema markup para melhor SEO
function terradorei_schema_markup() {
    if (is_single()) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => get_the_title(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author()
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'logo' => array(
                    '@type' => 'ImageObject',
                    'url' => wp_get_attachment_url(get_theme_mod('custom_logo'))
                )
            )
        );
        
        if (has_post_thumbnail()) {
            $schema['image'] = array(
                '@type' => 'ImageObject',
                'url' => get_the_post_thumbnail_url(),
                'width' => 1200,
                'height' => 630
            );
        }
        
        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'terradorei_schema_markup');

/**
 * Custom Post Type para Botões de Acesso Rápido.
 */
function terradorei_register_quick_access_cpt() {
    $labels = array(
        'name'                  => _x( 'Botões de Acesso Rápido', 'Post Type General Name', 'terradorei' ),
        'singular_name'         => _x( 'Botão de Acesso Rápido', 'Post Type Singular Name', 'terradorei' ),
        'menu_name'             => __( 'Acesso Rápido', 'terradorei' ),
        'name_admin_bar'        => __( 'Botão de Acesso Rápido', 'terradorei' ),
        'archives'              => __( 'Arquivos de Botões', 'terradorei' ),
        'attributes'            => __( 'Atributos do Botão', 'terradorei' ),
        'parent_item_colon'     => __( 'Botão Pai:', 'terradorei' ),
        'all_items'             => __( 'Todos os Botões', 'terradorei' ),
        'add_new_item'          => __( 'Adicionar Novo Botão', 'terradorei' ),
        'add_new'               => __( 'Adicionar Novo', 'terradorei' ),
        'new_item'              => __( 'Novo Botão', 'terradorei' ),
        'edit_item'             => __( 'Editar Botão', 'terradorei' ),
        'update_item'           => __( 'Atualizar Botão', 'terradorei' ),
        'view_item'             => __( 'Ver Botão', 'terradorei' ),
        'view_items'            => __( 'Ver Botões', 'terradorei' ),
        'search_items'          => __( 'Procurar Botão', 'terradorei' ),
    );
    $args = array(
        'label'                 => __( 'Botão de Acesso Rápido', 'terradorei' ),
        'description'           => __( 'Botões para a seção de acesso rápido na home.', 'terradorei' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'page-attributes' ),
        'hierarchical'          => false,
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-screenoptions',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => false,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'page',
    );
    register_post_type( 'quick_access_button', $args );
}
add_action( 'init', 'terradorei_register_quick_access_cpt', 0 );

/**
 * Meta Box para campos extras dos botões.
 */
function terradorei_quick_access_meta_box() {
    add_meta_box( 'quick_access_details', __( 'Detalhes do Botão', 'terradorei' ), 'terradorei_quick_access_meta_box_callback', 'quick_access_button' );
}
add_action( 'add_meta_boxes', 'terradorei_quick_access_meta_box' );

function terradorei_quick_access_meta_box_callback( $post ) {
    wp_nonce_field( 'terradorei_save_quick_access_meta', 'terradorei_quick_access_nonce' );
    $icon = get_post_meta( $post->ID, '_button_icon', true );
    $link = get_post_meta( $post->ID, '_button_link', true );
    ?>
    <p>
        <label for="button_icon"><?php esc_html_e( 'Ícone (ex: fas fa-newspaper):', 'terradorei' ); ?></label>
        <input type="text" id="button_icon" name="button_icon" value="<?php echo esc_attr( $icon ); ?>" style="width:100%;" />
        <small><?php echo sprintf( __( 'Encontre ícones no site do %s.', 'terradorei' ), '<a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>' ); ?></small>
    </p>
    <p>
        <label for="button_link"><?php esc_html_e( 'Link do Botão:', 'terradorei' ); ?></label>
        <input type="url" id="button_link" name="button_link" value="<?php echo esc_url( $link ); ?>" style="width:100%;" />
    </p>
    <?php
}

function terradorei_save_quick_access_meta( $post_id ) {
    if ( ! isset( $_POST['terradorei_quick_access_nonce'] ) || ! wp_verify_nonce( $_POST['terradorei_quick_access_nonce'], 'terradorei_save_quick_access_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    update_post_meta( $post_id, '_button_icon', sanitize_text_field( $_POST['button_icon'] ?? '' ) );
    update_post_meta( $post_id, '_button_link', esc_url_raw( $_POST['button_link'] ?? '' ) );
}
add_action( 'save_post', 'terradorei_save_quick_access_meta' );

/**
 * Configura as páginas padrão na ativação do tema.
 * Cria as páginas 'Início' e 'Blog' e as define nas configurações de leitura.
 */
function terradorei_setup_default_pages() {
    // Verifica se a página 'Início' já existe
    $home_page = get_page_by_title( 'Início' );

    if ( ! $home_page ) {
        $home_page_id = wp_insert_post( array(
            'post_title'   => 'Início',
            'post_content' => '<!-- wp:paragraph -->Esta é a sua página inicial. Edite-a para adicionar seu próprio conteúdo.<!-- /wp:paragraph -->',
            'post_status'  => 'publish',
            'post_author'  => 1,
            'post_type'    => 'page',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ) );
    } else {
        $home_page_id = $home_page->ID;
    }

    // Verifica se a página 'Blog' já existe
    $blog_page = get_page_by_title( 'Blog' );

    if ( ! $blog_page ) {
        $blog_page_id = wp_insert_post( array(
            'post_title'   => 'Blog',
            'post_content' => '<!-- wp:paragraph -->Esta página exibirá suas últimas notícias.<!-- /wp:paragraph -->',
            'post_status'  => 'publish',
            'post_author'  => 1,
            'post_type'    => 'page',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ) );
    } else {
        $blog_page_id = $blog_page->ID;
    }

    // Define as páginas nas configurações de Leitura do WordPress
    if ( isset( $home_page_id ) && isset( $blog_page_id ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_page_id );
        update_option( 'page_for_posts', $blog_page_id );
    }
}
add_action( 'after_switch_theme', 'terradorei_setup_default_pages' );