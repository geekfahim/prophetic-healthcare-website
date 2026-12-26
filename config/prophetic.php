<?php

$phone = '01780609746';

return [
    'pages' => [
        'home' => '/',
        'ruqyah' => 'ruqyah',
        'survey' => 'ruqyah/self-diagnosis',
        'ruqyah-audio' => 'ruqyah-audio',
        'hijama' => 'hijama',
        'massage' => 'massage',
        'acupuncture' => 'acupuncture',
        'supplements' => 'ruqyah-supplements',
        'about' => 'about',
        'faq' => 'faq',
        'contact' => 'contact-us',
        'blog' => 'blog',
        'branches' => 'branches',
        'privacy' => 'privacy',
        'terms' => 'terms',
        'disclaimer' => 'medical-disclaimer',
    ],

    'phone' => $phone,
    'whatsapp' => '88'.$phone,
    'branches' => [
        'dhaka' => [
            'name' => [
                'bn' => 'Prophetic Healthcare - রুকইয়াহ ও হিজামা',
                'en' => 'Prophetic Healthcare - Ruqyah and Hijama',
            ],
            'address' => [
                'bn' => 'রাজিয়া সুলতানা রোড, মোহাম্মাদপুর, ঢাকা।',
                'en' => 'Razia Sultana Road, Mohammadpur, Dhaka',
            ],
            'map_url' => 'https://maps.app.goo.gl/eMMcjakvP6KRnZtk8',
            'map_cid' => '1393325510605434312',
        ],
        'gazipur' => [
            'name' => [
                'bn' => 'Gazipur Ruqyah Healing',
                'en' => 'Gazipur Ruqyah Healing',
            ],
            'address' => [
                'bn' => 'ভূরুলিয়া, মারকাজ মসজিদ রোড, গাজীপুর।',
                'en' => 'Bhurulia, Markaz Masjid Road, Gazipur',
            ],
            'map_url' => 'https://maps.app.goo.gl/WKUyMhbUsGax7rWB9',
            'map_cid' => '1367801514861955211',
            'hours' => ['bn' => 'সকাল ৯টা – রাত ৯টা', 'en' => '9 AM – 9 PM'],
        ],
    ],

    /*
    | Brand. Bangla name is the public default until locale files exist.
    */
    'name' => 'Prophetic Healthcare',
    'name_bn' => 'প্রফেটিক হেলথকেয়ার',

    'locales' => ['bn', 'en'],
    'default_locale' => 'bn',

    /*
    | TODO(owner): real inbox. Set SITE_EMAIL in .env. See docs/OPEN_QUESTIONS.md.
    */
    'email' => env('SITE_EMAIL'),

    /*
    | TODO(owner): Facebook, YouTube, and other profile URLs. Leave empty until supplied.
    | The self-care post below is the owner-supplied link from docs/content/CONTENT_MAP.md.
    */
    'reviews' => 'https://www.youtube.com/playlist?list=PLWijWokGf9oVMK8fJgrTJoPF7ODV3l3uU',
    'social' => [
        'facebook' => env('SOCIAL_FACEBOOK'),
        'youtube' => env('SOCIAL_YOUTUBE'),
    ],

    'self_care_facebook' => 'https://www.facebook.com/share/p/1PNUbvzsmq/',
    'youtube_data_api_key' => env('YOUTUBE_DATA_API_KEY'),

    /*
    | Disclaimer copy from docs/content/disclaimer.md. Do not rewrite.
    */
    'disclaimer' => [
        'bn' => 'রুকইয়াহ শরইয়াহ কুরআন ও সুন্নাহভিত্তিক একটি চিকিৎসা পদ্ধতি। এখানে প্রদত্ত তথ্য ও সেবাসমূহ চিকিৎসকের পরামর্শের বিকল্প নয়। শারীরিক বা মানসিক অসুস্থতার ক্ষেত্রে প্রয়োজনে যোগ্য চিকিৎসকের পরামর্শ গ্রহণ করুন। শিফা একমাত্র আল্লাহর পক্ষ থেকেই আসে।',
        'en' => 'Ruqyah Shar\'iyyah is a treatment method based on the Quran and Sunnah. The information and services here are not a substitute for a doctor\'s advice. For physical or mental illness, please consult a qualified doctor when needed. Healing comes only from Allah.',
    ],

    'signs_notice' => [
        'bn' => 'এগুলো জ্বীন, জাদু বা বদনজরের নিশ্চিত প্রমাণ নয়; শারীরিক ও মানসিক কারণও থাকতে পারে। চিকিৎসকের পরামর্শের পাশাপাশি শরিয়াহসম্মত রুকইয়াহ করা যেতে পারে।',
        'en' => 'These are not definite proof of jinn, magic or evil eye; physical and mental causes may also exist. Along with medical advice, Shar\'i-compliant ruqyah may be considered.',
    ],

    'therapy_notice' => [
        'bn' => 'সহায়ক থেরাপি; চিকিৎসকের পরামর্শের বিকল্প নয়।',
        'en' => 'Supportive therapy; not a replacement for medical treatment. Consult a qualified doctor.',
    ],

];
