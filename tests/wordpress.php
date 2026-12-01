<?php
$widget = new WP_Widget_Text();
$widget->_set(2);
$settings = apply_filters('widget_update_callback', ['title'=>'News'], ['title_link'=>'https://example.test/news', 'title_link_target_blank'=>1, 'title_link_wrap'=>1], [], $widget);
$widget->save_settings([2=>$settings]);
$GLOBALS['wp_registered_widgets']['text-2']=['callback'=>[$widget,'display_callback']];
$args=[['widget_id'=>'text-2', 'before_title'=>'<h2>', 'after_title'=>'</h2>']];
$rendered=apply_filters('dynamic_sidebar_params',$args);
if (!str_contains($rendered[0]['before_title'],'href="https://example.test/news"') || !str_contains($rendered[0]['before_title'],'target="_blank"') || $rendered[0]['after_title']!=='</h2></a>') throw new RuntimeException('Linked classic widget title was not rendered around the heading');
