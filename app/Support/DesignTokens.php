<?php

// Generated from design/tokens.json. Do not edit.
return [
    'version' => 1,
    'name' => 'PrairieRentals',
    'fontFamily' => 'Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, \'Segoe UI\', sans-serif',
    'primitives' => [
        'color' => [
            'emerald' => [
                '500' => '#087A4C',
                '600' => '#066541',
                '700' => '#075235',
                '50' => '#EAF6F0',
                '400' => '#34D399',
                '300' => '#6EE7B7'
            ],
            'amber' => [
                '500' => '#F59E0B',
                '600' => '#D97706',
                '50' => '#FFF7E6'
            ],
            'graphite' => [
                '950' => '#111827',
                '900' => '#1F2937',
                '800' => '#273444'
            ],
            'neutral' => [
                '0' => '#FFFFFF',
                '50' => '#F5F7FA',
                '100' => '#E9EDF2',
                '300' => '#CBD3DD',
                '500' => '#6B7280',
                '700' => '#374151',
                '900' => '#111827'
            ],
            'success' => [
                '500' => '#16834A',
                '50' => '#EAF7EF',
                '400' => '#4ADE80'
            ],
            'warning' => [
                '500' => '#B45309',
                '50' => '#FFF7E6'
            ],
            'error' => [
                '500' => '#C93636',
                '50' => '#FFF0F0',
                '400' => '#F87171'
            ],
            'info' => [
                '500' => '#2563A8',
                '50' => '#EFF6FF',
                '400' => '#60A5FA'
            ],
            'indigo' => [
                '500' => '#4338CA',
                '400' => '#A5B4FC'
            ]
        ],
        'space' => [
            '1' => '4px',
            '2' => '8px',
            '3' => '12px',
            '4' => '16px',
            '6' => '24px',
            '8' => '32px',
            '12' => '48px',
            '16' => '64px'
        ],
        'fontSize' => [
            'xs' => '12px',
            'sm' => '14px',
            'base' => '16px',
            'lg' => '18px',
            'xl' => '20px',
            '2xl' => '24px',
            '3xl' => '32px',
            '2xs' => '10px',
            'caption' => '11px',
            'label' => '13px',
            'heading' => '22px',
            'display' => '56px'
        ],
        'radius' => [
            'sm' => '6px',
            'md' => '10px',
            'lg' => '16px',
            'full' => '9999px'
        ],
        'shadow' => [
            'sm' => '0 1px 2px rgb(17 24 39 / 0.06)',
            'md' => '0 8px 24px rgb(17 24 39 / 0.08)'
        ],
        'motion' => [
            'fast' => '120ms',
            'normal' => '180ms',
            'ease' => 'cubic-bezier(0.2, 0, 0, 1)'
        ],
        'layout' => [
            'content' => '1200px',
            'sidebar' => '256px',
            'touchTarget' => '48px',
            'copy' => '700px'
        ],
        'dimension' => [
            '1' => '1px',
            '2' => '2px',
            '3' => '3px',
            '6' => '6px',
            '9' => '9px',
            '10' => '10px',
            '11' => '11px',
            '13' => '13px',
            '22' => '22px',
            '28' => '28px',
            '34' => '34px',
            '36' => '36px',
            '40' => '40px',
            '56' => '56px',
            '72' => '72px',
            '82' => '82px',
            '100' => '100px',
            '110' => '110px',
            '120' => '120px',
            '200' => '200px',
            '220' => '220px',
            '240' => '240px',
            '250' => '250px',
            '260' => '260px',
            '320' => '320px',
            '560' => '560px'
        ],
        'fontWeight' => [
            'normal' => '400',
            'medium' => '500',
            'semibold' => '600',
            'bold' => '700'
        ],
        'lineHeight' => [
            'normal' => '1',
            'heading' => '1.06',
            'snug' => '1.2',
            'body' => '1.6'
        ]
    ],
    'themes' => [
        'light' => [
            'surface' => 'neutral.0',
            'surfaceMuted' => 'neutral.50',
            'surfaceRaised' => 'neutral.0',
            'foreground' => 'neutral.900',
            'foregroundMuted' => 'neutral.500',
            'border' => 'neutral.100',
            'action' => 'emerald.500',
            'actionHover' => 'emerald.600',
            'accent' => 'amber.500',
            'focus' => 'emerald.500',
            'success' => 'success.500',
            'warning' => 'warning.500',
            'error' => 'error.500',
            'info' => 'info.500',
            'onAccent' => 'neutral.900',
            'onAction' => 'neutral.0',
            'onSuccess' => 'neutral.0',
            'onError' => 'neutral.0',
            'onInfo' => 'neutral.0',
            'rented' => 'indigo.500',
            'onRented' => 'neutral.0'
        ],
        'dark' => [
            'surface' => 'graphite.950',
            'surfaceMuted' => 'graphite.900',
            'surfaceRaised' => 'graphite.800',
            'foreground' => 'neutral.0',
            'foregroundMuted' => 'neutral.300',
            'border' => 'graphite.800',
            'action' => 'emerald.400',
            'actionHover' => 'emerald.300',
            'accent' => 'amber.500',
            'focus' => 'amber.500',
            'success' => 'success.400',
            'warning' => 'amber.500',
            'error' => 'error.400',
            'info' => 'info.400',
            'onAccent' => 'neutral.900',
            'onAction' => 'graphite.950',
            'onSuccess' => 'graphite.950',
            'onError' => 'graphite.950',
            'onInfo' => 'graphite.950',
            'rented' => 'indigo.400',
            'onRented' => 'graphite.950'
        ]
    ],
    'components' => [
        'button' => [
            'radius' => 'md',
            'fontSize' => 'sm',
            'minHeight' => 'touchTarget'
        ],
        'card' => [
            'radius' => 'lg',
            'shadow' => 'sm',
            'padding' => '6'
        ],
        'field' => [
            'radius' => 'md',
            'height' => 'touchTarget',
            'border' => 'neutral.500'
        ]
    ]
];
