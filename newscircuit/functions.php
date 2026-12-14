<?php
/*This file is part of NewsCircuit child theme.

All functions of this file will be loaded before of parent theme functions.
Learn more at https://codex.wordpress.org/Child_Themes.

Note: this function loads the parent stylesheet before, then child theme stylesheet
(leave it in place unless you know what you are doing.)
*/

function newscircuit_enqueue_child_styles()
{
    $min = defined('SCRIPT_DEBUG') && SCRIPT_DEBUG ? '' : '.min';

    $parent_style = 'covernews-style';
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/bootstrap/css/bootstrap' . $min . '.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css');
    wp_enqueue_style(
        'newscircuit',
        get_stylesheet_directory_uri() . '/style.css',
        array('bootstrap', $parent_style),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'newscircuit_enqueue_child_styles');

/**
 * Trending posts additions.
 */
require get_stylesheet_directory() . '/inc/hooks/hook-front-page-banner-tabbed-posts.php';

/**
 * slider additions.
 */
require get_stylesheet_directory() . '/inc/hooks/hook-front-page-main-banner-section-9.php';

add_action('init', 'covernews_remove_action');
function covernews_remove_action()
{
    remove_action('covernews_action_front_page_main_section_1', 'covernews_front_page_main_section_1', 40);
}


/**
 * Front-page main banner section layout
 */
if (!function_exists('newscircuit_front_page_main_section_selection')) {

    function newscircuit_front_page_main_section_selection()
    {

        $hide_on_blog = covernews_get_option('disable_main_banner_on_blog_archive');

        if ($hide_on_blog) {
            if (is_front_page()) {
                do_action('covernews_action_front_page_main_section_1');
            }

        } else {
            if (is_front_page() || is_home()) {
                do_action('covernews_action_front_page_main_section_1');
            }

        }
    }
}
add_action('newscircuit_action_front_page_main_section', 'newscircuit_front_page_main_section_selection');

function newscircuit_filter_default_theme_options($defaults)
{
    $defaults['site_title_font_size']    = 72;
    $defaults['select_main_banner_section_mode'] = 'slider-list-tabbed';
    $defaults['latest_tab_panel_title'] = __("Latest", 'newscircuit');
    $defaults['latest_tab_panel_category'] = 0;
    $defaults['popular_tab_panel_title'] = __("Popular", 'newscircuit');
    $defaults['popular_tab_panel_category'] = 0;
    $defaults['hot_tab_panel_title'] = __("Top Picks", 'newscircuit');
    $defaults['hot_tab_panel_category'] = 0;
    $defaults['select_main_banner_section_order_1'] = 'order-2';
    $defaults['show_date_section'] = 1;
    $defaults['show_social_menu_section'] = 1;


    return $defaults;
}
add_filter('covernews_filter_default_theme_options', 'newscircuit_filter_default_theme_options', 1);


function newscircuit_customize_register($wp_customize)
{
    $default = covernews_get_default_theme_options();
    // Setting - select_main_banner_section_mode.
    $wp_customize->remove_control('editors_picks_panel_section_title');
    $wp_customize->remove_control('editors_picks_title');
    $wp_customize->remove_control('select_editors_picks_category');
    // Latest posts tab for banner

    //section title
    $wp_customize->add_setting(
        'latest_tab_panel_section_title',
        array(
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        new CoverNews_Section_Title(
            $wp_customize,
            'latest_tab_panel_section_title',
            array(
                'label' => esc_html__("Latest Posts Section", 'newscircuit'),
                'section' => 'frontpage_main_banner_section_settings',
                'priority' => 23,
                'active_callback' => function ($control) {
                    return (covernews_main_banner_section_status($control)

                    );
                },

            )
        )
    );

    // Setting - number_of_slides.
    $wp_customize->add_setting(
        'latest_tab_panel_title',
        array(
            'default'           => $default['latest_tab_panel_title'],
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'latest_tab_panel_title',
        array(
            'label'    => esc_html__("Latest Tab Title", 'newscircuit'),
            'section'  => 'frontpage_main_banner_section_settings',
            'type'     => 'text',
            'priority' => 23,
            'active_callback' => function ($control) {
                return (covernews_main_banner_section_status($control)

                );
            },

        )
    );

    // Setting - drop down category for slider.
    $wp_customize->add_setting(
        'latest_tab_panel_category',
        array(
            'default'           => $default['latest_tab_panel_category'],
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'absint',
        )
    );


    $wp_customize->add_control(new CoverNews_Dropdown_Taxonomies_Control(
        $wp_customize,
        'latest_tab_panel_category',
        array(
            'label'       => esc_html__("Latest Posts Category", 'newscircuit'),
            'description' => esc_html__("Select category", 'newscircuit'),
            'section'     => 'frontpage_main_banner_section_settings',
            'type'        => 'dropdown-taxonomies',
            'taxonomy'    => 'category',
            'priority'    => 23,
            'active_callback' => function ($control) {
                return (covernews_main_banner_section_status($control)

                );
            },
        )
    ));

    // Popular posts tab for banner

    //section title
    $wp_customize->add_setting(
        'popular_tab_panel_section_title',
        array(
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        new CoverNews_Section_Title(
            $wp_customize,
            'popular_tab_panel_section_title',
            array(
                'label' => esc_html__("Popular Posts Section", 'newscircuit'),
                'section' => 'frontpage_main_banner_section_settings',
                'priority' => 23,
                'active_callback' => function ($control) {
                    return (covernews_main_banner_section_status($control)

                    );
                },

            )
        )
    );

    // Setting - number_of_slides.
    $wp_customize->add_setting(
        'popular_tab_panel_title',
        array(
            'default'           => $default['popular_tab_panel_title'],
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'popular_tab_panel_title',
        array(
            'label'    => esc_html__("Popular Tab Title", 'newscircuit'),
            'section'  => 'frontpage_main_banner_section_settings',
            'type'     => 'text',
            'priority' => 23,
            'active_callback' => function ($control) {
                return (covernews_main_banner_section_status($control)

                );
            },

        )
    );

    // Setting - drop down category for slider.
    $wp_customize->add_setting(
        'popular_tab_panel_category',
        array(
            'default'           => $default['popular_tab_panel_category'],
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'absint',
        )
    );


    $wp_customize->add_control(new CoverNews_Dropdown_Taxonomies_Control(
        $wp_customize,
        'popular_tab_panel_category',
        array(
            'label'       => esc_html__("Popular Posts Category", 'newscircuit'),
            'description' => esc_html__("Select category", 'newscircuit'),
            'section'     => 'frontpage_main_banner_section_settings',
            'type'        => 'dropdown-taxonomies',
            'taxonomy'    => 'category',
            'priority'    => 23,
            'active_callback' => function ($control) {
                return (covernews_main_banner_section_status($control)

                );
            },
        )
    ));

    // Hot posts tab for banner

    //section title
    $wp_customize->add_setting(
        'hot_tab_panel_section_title',
        array(
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        new CoverNews_Section_Title(
            $wp_customize,
            'hot_tab_panel_section_title',
            array(
                'label' => esc_html__("Hot News Section", 'newscircuit'),
                'section' => 'frontpage_main_banner_section_settings',
                'priority' => 23,
                'active_callback' => function ($control) {
                    return (covernews_main_banner_section_status($control)

                    );
                },

            )
        )
    );

    // Setting - number_of_slides.
    $wp_customize->add_setting(
        'hot_tab_panel_title',
        array(
            'default'           => $default['hot_tab_panel_title'],
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'hot_tab_panel_title',
        array(
            'label'    => esc_html__("Hot Tab Title", 'newscircuit'),
            'section'  => 'frontpage_main_banner_section_settings',
            'type'     => 'text',
            'priority' => 23,
            'active_callback' => function ($control) {
                return (covernews_main_banner_section_status($control)

                );
            },

        )
    );

    // Setting - drop down category for slider.
    $wp_customize->add_setting(
        'hot_tab_panel_category',
        array(
            'default'           => $default['hot_tab_panel_category'],
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'absint',
        )
    );


    $wp_customize->add_control(new CoverNews_Dropdown_Taxonomies_Control(
        $wp_customize,
        'hot_tab_panel_category',
        array(
            'label'       => esc_html__("Hot News Category", 'newscircuit'),
            'description' => esc_html__("Select category", 'newscircuit'),
            'section'     => 'frontpage_main_banner_section_settings',
            'type'        => 'dropdown-taxonomies',
            'taxonomy'    => 'category',
            'priority'    => 23,
            'active_callback' => function ($control) {
                return (covernews_main_banner_section_status($control)

                );
            },
        )
    ));
}
add_action('customize_register', 'newscircuit_customize_register', 99999);
