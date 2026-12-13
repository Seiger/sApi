<?php

/**
 * sApi Plugin
 *
 * Add sApi menu item to Evolution CMS manager
 *
 * @package Seiger\sApi
 * @author Seiger IT Team
 * @since 1.0.0
 */
Event::listen('evolution.OnManagerMenuPrerender', function($params) {
    if (evo()->hasPermission('sapi_manager')) {
        // Same glyph as images/logo.svg, inline with currentColor so it takes the menu colour like other items.
        $iconHtml = '<i class="fa fa-plug"></i>';
        if (function_exists('svg')) {
            $iconHtml = svg('tabler-api-app', '', [
                'aria-hidden' => 'true',
                'focusable' => 'false',
                'style' => 'flex:0 0 auto;display:inline-block;',
            ])->toHtml();
        }

        $menu['sapi'] = [
            'sapi',
            'tools',
            $iconHtml . __('sApi::global.title'),
            route('sApi.dashboard'),
            __('sApi::global.title'),
            "",
            "",
            "main",
            0,
            50,
        ];

        return serialize(array_merge($params['menu'], $menu));
    }
});
