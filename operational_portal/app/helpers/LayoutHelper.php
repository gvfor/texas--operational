<?php

namespace App\Helpers;

class LayoutHelper
{
    public static function getSidebarMenu()
    {
        return [
            [
                'title' => 'Dashboard',
                'icon' => 'fas fa-home',
                'route' => 'dashboard',
                'children' => [
                    ['title' => 'Overview', 'route' => 'dashboard'],
                    ['title' => 'Analytics', 'route' => 'dashboard.analytics'],
                ]
            ],
            [
                'title' => 'Projects',
                'icon' => 'fas fa-project-diagram',
                'route' => 'projects.index',
                'badge' => 'New'
            ],
            // Add more menu items
        ];
    }
}