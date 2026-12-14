<?php
if (!function_exists('covernews_banner_tabbed_posts')) :
  /**
   * Ticker Slider
   *
   * @since CoverNews 1.0.0
   *
   */
  function covernews_banner_tabbed_posts()
  {
    
    $section_mode = covernews_get_option('select_main_banner_section_mode');

    $latest_tab_panel_title = covernews_get_option('latest_tab_panel_title');
    $latest_tab_panel_category = covernews_get_option('latest_tab_panel_category');

    $popular_tab_panel_title = covernews_get_option('popular_tab_panel_title');
    $popular_tab_panel_category = covernews_get_option('popular_tab_panel_category');

    $hot_tab_panel_title = covernews_get_option('hot_tab_panel_title');
    $hot_tab_panel_category = covernews_get_option('hot_tab_panel_category');

    $number_of_posts = 5;
    if ($section_mode == 'slider-list-tabbed') {
      $number_of_posts = 4;
    }
    $is_recent_active = true;
?>
    <?php
    $tabs = [
      'recent' => [
          'title' => $latest_tab_panel_title,
          'category' => $latest_tab_panel_category,
      ],
      'popular' => [
          'title' => $popular_tab_panel_title,
          'category' => $popular_tab_panel_category,
      ],
      'categorised' => [
          'title' => $hot_tab_panel_title,
          'category' => $hot_tab_panel_category,
      ],
  ];
  covernews_render_tabbed_container($tabs, 'main-banner', false, 0, $number_of_posts);
  
    
    ?>
    <!-- Trending line END -->
<?php

  }
endif;

add_action('covernews_action_banner_tabbed_posts', 'covernews_banner_tabbed_posts', 10);
