<?php

return [
    'footer_type' => [
        '1' => 'Image Section',
        '2' => 'Listing'
    ],
    'child_list_diplay' => [
        '1' => 'row',
        '2' => 'square-card',
        '3' => 'circle-card'
    ],
    'action_link_type' => [
        '1' => 'internal',
    '0' => 'external'
    ],
    'extra_nav' => [
       'project_reference' => [
           'label' => [
               'en' =>'project-reference',
               'mm' =>'project-reference',
           ],
           'slug' =>'project-reference',
           'children' => null
       ],
        'support' => [
            'label' => [
                'en' =>'Support',
                'mm' =>'Support',
            ],
            'slug' =>'support',
            'children' => [
                'request_quote' => [
                    'label' => [
                        'en' =>'Request a Quote',
                        'mm' =>'Request a Quote',
                    ],
                    'slug' =>'request-a-quote',
                    'children' => null
                ],
                'good_to_know' => [
                    'label' => [
                        'en' =>'Good to Know',
                        'mm' =>'Good to Know',
                    ],
                    'slug' =>'good-to-know',
                    'children' => null
                ],
            ]
        ],
        'about' => [
            'label' => [
                'en' =>'About Us',
                'mm' =>'About Us',
            ],
            'slug' =>'about-us',
            'children' => null
        ],
        'contact' => [
            'label' => [
                'en' =>'Contact Us',
                'mm' =>'Contact Us',
            ],
            'slug' =>'contact-us',
            'children' => null
        ],
    ],
    'card_image' => [
        'circle' => 1,
        'square' => 2
    ],
    'card_style' => [
        'vertical' => 1,
        'horizontal' => 2
    ]
];
