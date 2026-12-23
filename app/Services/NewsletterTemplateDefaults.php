<?php

namespace App\Services;

class NewsletterTemplateDefaults
{
    /**
     * Definitions of the built-in newsletter templates, seeded as system templates.
     *
     * @return array<int, array{name: string, blocks: array<int, array<string, mixed>>, style: array<string, string>}>
     */
    public static function all(): array
    {
        return [self::standard(), self::undipMonthly(), self::seasonsGreetings()];
    }

    private static function standard(): array
    {
        return [
            'name' => 'Standar',
            'blocks' => [
                [
                    'type' => 'header',
                    'logo_url' => '',
                    'title' => 'UNDIP Newsletter',
                    'subtitle' => 'Universitas Diponegoro',
                    'edition' => '',
                    'background' => '#002060',
                ],
                [
                    'type' => 'text',
                    'text' => 'Dear {name},',
                ],
                ['type' => 'response'],
                [
                    'type' => 'footer',
                    'text' => 'This email was sent automatically by Reputation Office - RPGC, Universitas Diponegoro.',
                    'socials' => [],
                    'background' => '#002060',
                ],
            ],
            'style' => [
                'accent' => '#F37021',
                'title_color' => '#002060',
                'body_color' => '#334155',
                'page_background' => '#f1f5f9',
                'content_background' => '#ffffff',
                'font' => 'Arial',
            ],
        ];
    }

    private static function undipMonthly(): array
    {
        return [
            'name' => 'UNDIP Monthly',
            'blocks' => [
                [
                    'type' => 'header',
                    'logo_url' => '',
                    'title' => 'NEWS',
                    'subtitle' => 'MONTHLY EDITION',
                    'edition' => 'Issue 9 - September 2026 Edition',
                    'background' => '#123b70',
                ],
                [
                    'type' => 'text',
                    'text' => 'Embrace the World with Knowledge',
                ],
                [
                    'type' => 'image',
                    'url' => '',
                    'alt' => 'UNDIP Monthly',
                    'link' => '',
                ],
                [
                    'type' => 'text',
                    'text' => "Dear Colleagues and Partners,\n\n"
                        . 'Welcome to this edition of UNDIP Monthly, featuring selected stories from Universitas Diponegoro in Semarang, Indonesia. '
                        . "Discover highlights of academic excellence, student achievement, research innovation, and partnerships that contribute to meaningful impact.\n\n"
                        . 'We invite you to explore the latest developments across our university community.',
                ],
                [
                    'type' => 'featured',
                    'image_url' => '',
                    'title' => 'UNDIP Faculty of Medicine Strengthens Collaboration with Radboudumc',
                    'summary' => 'UNDIP and Radboudumc renewed their partnership, strengthening congenital adrenal hyperplasia research, international academic exchanges, clinical expertise, and advancing patient care.',
                    'link' => 'https://undip.ac.id/language/en/post/59821/breaking-walls-building-bridges-strengthening-collaboration-between-faculty-of-medicine-universitas-diponegoro-and-radboud-university-medical-center.html',
                    'button_label' => 'READ THE STORY',
                ],
                [
                    'type' => 'grid',
                    'cards' => [
                        [
                            'image_url' => '',
                            'title' => 'UNDIP and Universiti Teknologi Malaysia (UTM) Develop Hollow Fiber Technology for Waste Treatment',
                            'summary' => "UNDIP's partnership with UTM strengthened international academic collaboration, prepared seven manuscripts for publication, and advanced membrane technology research for waste treatment.",
                            'link' => 'https://undip.ac.id/language/en/post/59375/undip-and-universiti-teknologi-malaysia-utm-develop-hollow-fiber-technology-for-waste-treatment.html',
                            'link_label' => 'Read more',
                        ],
                        [
                            'image_url' => '',
                            'title' => 'UNDIP Expands International Collaboration in AI, Robotics, and Industry with Partner Universities in China',
                            'summary' => 'UNDIP expanded its partnerships in Guangdong, China, through an MoU supporting student mobility, artificial intelligence, robotics, and stronger university–industry collaboration.',
                            'link' => 'https://undip.ac.id/language/en/post/59026/undip-expands-international-collaboration-in-ai-robotics-and-industry-with-partner-universities-in-china.html',
                            'link_label' => 'Read more',
                        ],
                        [
                            'image_url' => '',
                            'title' => 'UNDIP Expands Strategic Partnership with Sciences Po Paris Toward Global Top 500',
                            'summary' => "UNDIP's strategic visit to Sciences Po opened opportunities for international research collaboration, joint publications, academic mobility, and doctoral studies through LPDP scholarships.",
                            'link' => 'https://undip.ac.id/language/en/post/59016/undip-expands-strategic-partnership-with-sciences-po-paris-toward-global-top-500.html',
                            'link_label' => 'Read more',
                        ],
                        [
                            'image_url' => '',
                            'title' => 'UNDIP Wins 3 UI GreenMetric 2026 Awards, Maintains Second Place for Seven Consecutive Years',
                            'summary' => 'UNDIP retained second place nationally in UI GreenMetric for seven consecutive years, earning awards for Energy and Climate Change and Transportation.',
                            'link' => 'https://undip.ac.id/language/en/post/59340/undip-wins-3-ui-greenmetric-2026-awards-maintains-second-place-for-seven-consecutive-years.html',
                            'link_label' => 'Read more',
                        ],
                    ],
                ],
                ['type' => 'response'],
                [
                    'type' => 'footer',
                    'text' => 'Universitas Diponegoro · Tembalang, Semarang, Indonesia · www.undip.ac.id',
                    'socials' => [
                        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/undip.official/'],
                        ['label' => 'Facebook', 'url' => 'https://www.facebook.com/undip.official/'],
                        ['label' => 'TikTok', 'url' => 'https://www.tiktok.com/@undip.official'],
                        ['label' => 'X', 'url' => 'https://x.com/undip'],
                        ['label' => 'YouTube', 'url' => 'https://www.youtube.com/@UndipTV'],
                        ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/school/diponegoro-university-indonesia/home/'],
                    ],
                    'background' => '#14345f',
                ],
            ],
            'style' => [
                'accent' => '#123b70',
                'title_color' => '#aa961e',
                'body_color' => '#334155',
                'page_background' => '#eeeeee',
                'content_background' => '#f1f1f1',
                'font' => 'Arial',
            ],
        ];
    }

    private static function seasonsGreetings(): array
    {
        return [
            'name' => 'Season\'s Greetings',
            'blocks' => [
                [
                    'type' => 'image',
                    'url' => 'https://global.undip.ac.id/wp-content/uploads/2026/12/HNY-2027.jpeg',
                    'alt' => 'Happy New Year 2027 – Memayu Hayuning Bawana: In Harmony with Nature, for The Future. Greeting from Universitas Diponegoro.',
                    'link' => '',
                ],
                [
                    // A featured block with only a title renders as the gold headline.
                    'type' => 'featured',
                    'image_url' => '',
                    'title' => 'Season’s Greetings from Universitas Diponegoro',
                    'summary' => '',
                    'link' => '',
                    'button_label' => '',
                ],
                [
                    'type' => 'text',
                    'text' => "Dear colleagues and university partners,\n\n"
                        . "As 2026 draws to a close, we send you our warmest wishes and thank you for your partnership throughout the year.\n\n"
                        . 'The design of UNDIP’s Muladi Dome draws inspiration from the *besek*, a traditional Indonesian woven bamboo basket. '
                        . "On festive occasions, gifts are often presented in a *besek* to friends and partners as a gesture of goodwill and appreciation.\n\n"
                        . '**Just as strands of bamboo gain strength when woven together, our universities grow stronger when we share knowledge and bring our expertise together. '
                        . "We value what we learn from one another and the opportunities we create together for our students, faculty, and the communities we serve.**\n\n"
                        . "May this festive season bring peace and joy to you and your loved ones. We look forward to continuing our collaboration and creating new opportunities together in 2027.\n\n"
                        . "Warm regards,\n**Universitas Diponegoro (UNDIP)**",
                ],
                ['type' => 'response'],
                [
                    'type' => 'footer',
                    'text' => 'Universitas Diponegoro · Tembalang, Semarang, Indonesia · www.undip.ac.id',
                    'socials' => [
                        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/undip.official/'],
                        ['label' => 'Facebook', 'url' => 'https://www.facebook.com/undip.official/'],
                        ['label' => 'TikTok', 'url' => 'https://www.tiktok.com/@undip.official'],
                        ['label' => 'X', 'url' => 'https://x.com/undip'],
                        ['label' => 'YouTube', 'url' => 'https://www.youtube.com/@UndipTV'],
                        ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/school/diponegoro-university-indonesia/home/'],
                    ],
                    'background' => '#14345f',
                ],
            ],
            'style' => [
                'accent' => '#14345f',
                'title_color' => '#aa961e',
                'body_color' => '#333333',
                'page_background' => '#eeeeee',
                'content_background' => '#f1f1f1',
                'font' => 'Arial',
            ],
        ];
    }
}
