<?php
// File: class-custom-walker-nav-menu.php

class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {

    // Start element function to handle li class
    function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

        // Get the classes applied by filters
        $classes = apply_filters( 'nav_menu_css_class', array_filter( $item->classes ), $item, $args, $depth );

        // Add the base menu item class
        $classes[] = 'nk-menu-item';

        // Special handling for active state
        $is_active = false;

        // Check if this is an in-page link
        $is_hash_link = strpos($item->url, '#') !== false && substr($item->url, -1) !== '#';

        // Special handling for ticket/support pages
        $is_ticket_link = strpos($item->url, '/submit-ticket') !== false;
        $on_ticket_page = isset($_SERVER['REQUEST_URI']) &&
                         (strpos($_SERVER['REQUEST_URI'], '/ticket') !== false ||
                          preg_match('/-ticket/', $_SERVER['REQUEST_URI']));

        if ($is_hash_link) {
            // For in-page links, only add active if hash matches current URL hash
            if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '#') !== false) {
                $current_hash = substr($_SERVER['REQUEST_URI'], strpos($_SERVER['REQUEST_URI'], '#'));
                $item_hash = substr($item->url, strpos($item->url, '#'));

                if ($current_hash === $item_hash) {
                    $is_active = true;
                }
            }
        } elseif ($is_ticket_link && $on_ticket_page) {
            // If this is the support/ticket link and we're on any ticket page
            $is_active = true;
        } else {
            // For regular page links, check if the URL matches current URL
            // First remove any trailing slashes for consistent comparison
            $current_url = rtrim(home_url(add_query_arg(array(), isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '')), '/');
            $item_url = rtrim($item->url, '/');

            // Home page special case
            $is_home_link = ($item_url == home_url('/') || $item_url == home_url());
            $is_home_page = (is_front_page() || is_home()) && !isset($_SERVER['QUERY_STRING']) && !strpos($_SERVER['REQUEST_URI'], '#');

            if (($is_home_link && $is_home_page) || (!$is_home_link && $current_url == $item_url)) {
                $is_active = true;
            }
        }

        // Add active class if determined to be active
        if ($is_active) {
            $classes[] = 'active';
            $classes[] = 'current-page';
        } else {
            // Remove WordPress default active classes to let our custom logic handle it
            $classes = array_diff($classes, array('current-menu-item', 'current_page_item', 'active', 'current-page'));
        }

        $class_names = join( ' ', array_unique($classes) );
        $class_names = ' class="' . esc_attr($class_names) . '"';

        $output .= $indent . '<li id="menu-item-'. $item->ID . '"' . $class_names .'>';

        $attributes  = ! empty( $item->attr_title ) ? ' title="'  . esc_attr( $item->attr_title ) .'"' : '';
        $attributes .= ! empty( $item->target )     ? ' target="' . esc_attr( $item->target     ) .'"' : '';
        $attributes .= ! empty( $item->xfn )        ? ' rel="'    . esc_attr( $item->xfn        ) .'"' : '';
        $attributes .= ! empty( $item->url )        ? ' href="'   . esc_attr( $item->url        ) .'"' : '';

        $item_output = $args->before;
        $item_output .= '<a class="nk-menu-link"'. $attributes .'>';
        $item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }
}