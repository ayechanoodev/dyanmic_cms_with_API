<?php

return [
    'footer_type' => [
        1 => 'Image Section',
        2 => 'Listing',
    ],
    'child_list_diplay' => [
        '1' => 'row',
        '2' => 'square-card',
        '3' => 'circle-card',
    ],
    'action_link_type' => [
        '1' => 'internal',
        '0' => 'external',
    ],
    'extra_nav' => [

        'support' => [
            'label' => [
                'en' => 'Support',
                'mm' => 'Support',
            ],
            'slug'     => 'support',
            'children' => [
                'request_quote' => [
                    'label' => [
                        'en' => 'Request a Quote',
                        'mm' => 'Request a Quote',
                    ],
                    'slug'     => 'request-a-quote',
                    'children' => null,
                ],
                'good_to_know' => [
                    'label' => [
                        'en' => 'Good to Know',
                        'mm' => 'Good to Know',
                    ],
                    'slug'     => 'good-to-know',
                    'children' => null,
                ],
            ],
        ],
        'about' => [
            'label' => [
                'en' => 'About Us',
                'mm' => 'About Us',
            ],
            'slug'     => 'about-us',
            'children' => null,
        ],
        'contact' => [
            'label' => [
                'en' => 'Contact Us',
                'mm' => 'Contact Us',
            ],
            'slug'     => 'contact-us',
            'children' => null,
        ],
    ],
    'card_image' => [
        'circle' => 1,
        'square' => 2,
    ],
    'card_style' => [
        'vertical'   => 1,
        'horizontal' => 2,
    ],
    'link_grade' => [
        'banner_one'   => 10,
        'banner_two'   => 11,
        'banner_three' => 12,
        'banner_four' => 13,
        'banner_five' => 14,
        'video' => 2,
        'main_sec' => 3,
        'footer_sec' => 4,
        'img_sec' => 5,
        'setting_support_banner' => 20,
        'setting_support_gtoknow' => 21,
        'setting_support_quote' => 22,
        'setting_about_banner' => 8,
        'setting_about_footer' => 9,
        'setting_contact_footer' => 10,
    ],
    //              1 for external url, 2 for phone, 3 for internal url
    'action_types' => [
        'external_url' => 1,
        'phone_url'    => 2,
        'internal_url' => 3,
    ],
];
