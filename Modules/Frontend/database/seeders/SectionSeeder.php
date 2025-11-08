<?php

namespace Modules\Frontend\database\seeders;

use App\Enums\ThemeList;
use Illuminate\Database\Seeder;
use Modules\Frontend\app\Models\Home;
use Modules\Frontend\app\Models\SectionTranslation;

class SectionSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $home_pages = [
            [
                'slug'     => ThemeList::MAIN->value,
                'sections' => [
                    [
                        'name'           => 'hero_section',
                        'global_content' => [
                            'total_sold'    => 60,
                            'total_product' => 50,
                            'total_user'    => 55,
                        ],
                        'translations'   => [
                            'en' => [
                                'title'     => 'Digital Marketplace Sell Products & Play with DegMark',
                                'sub_title' => 'Save time with preconfigured environments that already have all the prerequisites installed, making it easier to get started.',
                            ],
                            'hi' => [
                                'title'     => 'डिजिटल मार्केटप्लेस में उत्पाद बेचें और DegMark के साथ खेलें',
                                'sub_title' => 'पहले से कॉन्फ़िगर किए गए वातावरण के साथ समय बचाएं, जिनमें पहले से ही सभी आवश्यकताएँ स्थापित हैं, जिससे शुरू करना आसान हो जाता है।',
                            ],
                            'ar' => [
                                'title'     => 'سوق رقمية لبيع المنتجات واللعب مع DegMark',
                                'sub_title' => 'وفر الوقت مع البيئات المهيأة مسبقًا التي تحتوي بالفعل على جميع المتطلبات المثبتة، مما يسهل عليك البدء.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'why_choose_us_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/why-choose-us-bg.webp',
                            'item_image_one'   => 'uploads/custom-images/why-choose-us-1.webp',
                            'item_image_two'   => 'uploads/custom-images/why-choose-us-2.webp',
                            'item_image_three' => 'uploads/custom-images/why-choose-us-3.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one'        => 'Save time with pre-installed software.',
                                'title_two'        => 'Why Choose DegMark',
                                'item_one_title'   => '15 days Money Back guarantee',
                                'item_two_title'   => '24/7 live Support & Forum Share',
                                'item_three_title' => 'Outstanding Simplicity',
                            ],
                            'hi' => [
                                'title_one'        => 'पहले से इंस्टॉल किए गए सॉफ़्टवेयर के साथ समय बचाएं।',
                                'title_two'        => 'डिगमार्क क्यों चुनें',
                                'item_one_title'   => '15 दिन की मनी बैक गारंटी',
                                'item_two_title'   => '24/7 लाइव समर्थन और फोरम शेयर',
                                'item_three_title' => 'बेहतरीन सादगी',
                            ],
                            'ar' => [
                                'title_one'        => 'وفر الوقت مع البرامج المثبتة مسبقًا.',
                                'title_two'        => 'لماذا تختار ديغ مارك؟',
                                'item_one_title'   => 'ضمان استعادة الأموال لمدة 15 يومًا',
                                'item_two_title'   => 'دعم مباشر 24/7 ومشاركة المنتدى',
                                'item_three_title' => 'بساطة رائعة',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'counter_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/counter_bg_1.webp',
                            'item_image_one'   => 'uploads/custom-images/counter_1_1.webp',
                            'item_image_two'   => 'uploads/custom-images/counter_1_2.webp',

                            'item_one_link'    => 'https://websolutionus.com',
                            'item_two_link'    => 'https://websolutionus.com',

                            'counter_one'      => 60,
                            'counter_two'      => 85,
                            'counter_three'    => 78,
                        ],
                        'translations'   => [
                            'en' => [
                                'item_one_title'          => 'Speed up Business',
                                'item_one_sub_title'      => 'Purchase one of our digital products from the biggest software directory and boot strap find to the into in a your business spending just bugs.',
                                'item_two_title'          => 'Sell Your Goods Here',
                                'item_two_sub_title'      => 'Our long history of ownership has provided find to ahe best inleiment evert to make it best quliss financial reassure,It has also firm continuity.',
                                'counter_one_title'       => 'Premimum Recourses',
                                'counter_one_sub_title'   => 'It is a long established fact that reader late by the reada.',
                                'counter_two_title'       => 'Premimum Recourses',
                                'counter_two_sub_title'   => 'It is a long established fact that reader late by the reada.',
                                'counter_three_title'     => 'Premimum Recourses',
                                'counter_three_sub_title' => 'It is a long established fact that reader late by the reada.',
                            ],
                            'hi' => [
                                'item_one_title'          => 'व्यवसाय को तेज करें',
                                'item_one_sub_title'      => 'हमारे सबसे बड़े सॉफ़्टवेयर डायरेक्टरी से हमारे डिजिटल उत्पादों में से एक खरीदें और केवल कुछ रुपये खर्च करके अपने व्यवसाय को आगे बढ़ाएं।',
                                'item_two_title'          => 'अपने उत्पाद यहाँ बेचें',
                                'item_two_sub_title'      => 'हमारे स्वामित्व के लंबे इतिहास ने सर्वोत्तम माहौल प्रदान किया है जिससे वित्तीय सुरक्षा और व्यवसाय की निरंतरता सुनिश्चित हो सके।',
                                'counter_one_title'       => 'प्रीमियम संसाधन',
                                'counter_one_sub_title'   => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                                'counter_two_title'       => 'प्रीमियम संसाधन',
                                'counter_two_sub_title'   => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                                'counter_three_title'     => 'प्रीमियम संसाधन',
                                'counter_three_sub_title' => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                            ],
                            'ar' => [
                                'item_one_title'          => 'سرّع عملك',
                                'item_one_sub_title'      => 'اشترِ أحد منتجاتنا الرقمية من أكبر دليل برمجي وابدأ في تطوير عملك بإنفاق بضعة دولارات فقط.',
                                'item_two_title'          => 'بع منتجاتك هنا',
                                'item_two_sub_title'      => 'لقد وفر تاريخنا الطويل في الملكية أفضل بيئة لضمان الأمن المالي واستمرارية الأعمال.',
                                'counter_one_title'       => 'موارد متميزة',
                                'counter_one_sub_title'   => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                                'counter_two_title'       => 'موارد متميزة',
                                'counter_two_sub_title'   => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                                'counter_three_title'     => 'موارد متميزة',
                                'counter_three_sub_title' => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'special_offer_section',
                        'global_content' => [
                            'background_image'     => 'uploads/custom-images/offer_bg_1.webp',
                            'foreground_image_one' => 'uploads/custom-images/offer_fg_1.webp',
                            'foreground_image_two' => 'uploads/custom-images/offer_fg_2.webp',

                            'link'                 => 'https://websolutionus.com',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one' => 'Check our software',
                                'title_two' => 'Megapack worth $565 for Only $39.',
                            ],
                            'hi' => [
                                'title_one' => 'हमारा सॉफ़्टवेयर जांचें',
                                'title_two' => '$565 मूल्य का मेगापैक केवल $39 में।',
                            ],
                            'ar' => [
                                'title_one' => 'تحقق من برنامجنا',
                                'title_two' => 'حزمة ميجا بقيمة 565 دولارًا مقابل 39 دولارًا فقط.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'mobile_app_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/mobile-app-bg-1.webp',
                            'foreground_image' => 'uploads/custom-images/mobile-app-fg-1.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one' => 'Get Our [ Mobile App ]',
                                'title_two' => 'It’s Make easy for your life !',
                                'sub_title' => 'Save time with preconfigured environments that alreadyinto into theon the find to find all the prerequisites installed for the news and as you make removes.',
                            ],
                            'hi' => [
                                'title_one' => 'हमारा [ मोबाइल ऐप ] प्राप्त करें',
                                'title_two' => 'यह आपके जीवन को आसान बनाता है!',
                                'sub_title' => 'पूर्व-कॉन्फ़िगर वातावरण के साथ समय बचाएं, जिनमें पहले से ही सभी आवश्यकताएँ इंस्टॉल होती हैं, ताकि आपको समाचार और अपडेट में आसानी हो।',
                            ],
                            'ar' => [
                                'title_one' => 'احصل على [ تطبيق الهاتف المحمول ]',
                                'title_two' => 'يجعل حياتك أسهل!',
                                'sub_title' => 'وفر الوقت مع بيئات مُعدة مسبقًا تحتوي بالفعل على جميع المتطلبات المثبتة للأخبار والتحديثات التي تقوم بها.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'subscription_box_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/subscription-box-bg-1.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title' => 'Subscribe Now',
                                'sub_title' => 'Get the updates, offers, tips and enhance your page building experience',
                            ],
                            'hi' => [
                                'title' => 'अभी सदस्यता लें',
                                'sub_title' => 'अपडेट, ऑफ़र, टिप्स प्राप्त करें और अपने पेज बिल्डिंग अनुभव को बढ़ाएँ',
                            ],
                            'ar' => [
                                'title' => 'اشترك الآن',
                                'sub_title' => 'احصل على التحديثات والعروض والنصائح وحسّن تجربة إنشاء صفحتك',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug'     => ThemeList::TWO->value,
                'sections' => [
                    [
                        'name'           => 'hero_section',
                        'global_content' => [
                            'total_sold'    => 60,
                            'total_product' => 50,
                            'total_user'    => 55,
                            'image'         => 'uploads/custom-images/intro_2.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title'     => 'Amazing Bootstrap & Plugin, Themes & Kits',
                                'sub_title' => 'Save time with preconfigured environments that already have all the prerequisites installed, making it easier to get started.',
                            ],
                            'hi' => [
                                'title'     => 'अद्भुत बूटस्ट्रैप और प्लगइन, थीम्स और किट्स',
                                'sub_title' => 'पहले से कॉन्फ़िगर किए गए वातावरण के साथ समय बचाएं, जिनमें पहले से ही सभी आवश्यकताएँ स्थापित हैं, जिससे शुरू करना आसान हो जाता है।',
                            ],
                            'ar' => [
                                'title'     => 'إطارات Bootstrap والمكونات الإضافية والسمات والمجموعات المذهلة',
                                'sub_title' => 'وفر الوقت مع البيئات المهيأة مسبقًا التي تحتوي بالفعل على جميع المتطلبات المثبتة، مما يسهل عليك البدء.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'why_choose_us_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/why-choose-us-bg_2.webp',
                            'item_image_one'   => 'uploads/custom-images/two-why-choose-us-1.webp',
                            'item_image_two'   => 'uploads/custom-images/two-why-choose-us-2.webp',
                            'item_image_three' => 'uploads/custom-images/two-why-choose-us-3.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one'        => 'Save time with pre-installed software.',
                                'title_two'        => 'Why Choose DegMark',
                                'item_one_title'   => '15 days Money Back guarantee',
                                'item_two_title'   => '24/7 live Support & Forum Share',
                                'item_three_title' => 'Outstanding Simplicity',
                            ],
                            'hi' => [
                                'title_one'        => 'पहले से इंस्टॉल किए गए सॉफ़्टवेयर के साथ समय बचाएं।',
                                'title_two'        => 'डिगमार्क क्यों चुनें',
                                'item_one_title'   => '15 दिन की मनी बैक गारंटी',
                                'item_two_title'   => '24/7 लाइव समर्थन और फोरम शेयर',
                                'item_three_title' => 'बेहतरीन सादगी',
                            ],
                            'ar' => [
                                'title_one'        => 'وفر الوقت مع البرامج المثبتة مسبقًا.',
                                'title_two'        => 'لماذا تختار ديغ مارك؟',
                                'item_one_title'   => 'ضمان استعادة الأموال لمدة 15 يومًا',
                                'item_two_title'   => 'دعم مباشر 24/7 ومشاركة المنتدى',
                                'item_three_title' => 'بساطة رائعة',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'counter_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/counter_bg_2.webp',
                            'item_image_one'   => 'uploads/custom-images/counter_2_1.webp',
                            'item_image_two'   => 'uploads/custom-images/counter_2_2.webp',

                            'item_one_link'    => 'https://websolutionus.com',
                            'item_two_link'    => 'https://websolutionus.com',

                            'counter_one'      => 60,
                            'counter_two'      => 85,
                            'counter_three'    => 78,
                        ],
                        'translations'   => [
                            'en' => [
                                'item_one_title'          => 'Speed up Business',
                                'item_one_sub_title'      => 'Purchase one of our digital products from the biggest software directory and boot strap find to the into in a your business spending just bugs.',
                                'item_two_title'          => 'Sell Your Goods Here',
                                'item_two_sub_title'      => 'Our long history of ownership has provided find to ahe best inleiment evert to make it best quliss financial reassure,It has also firm continuity.',
                                'counter_one_title'       => 'Premimum Recourses',
                                'counter_one_sub_title'   => 'It is a long established fact that reader late by the reada.',
                                'counter_two_title'       => 'Premimum Recourses',
                                'counter_two_sub_title'   => 'It is a long established fact that reader late by the reada.',
                                'counter_three_title'     => 'Premimum Recourses',
                                'counter_three_sub_title' => 'It is a long established fact that reader late by the reada.',
                            ],
                            'hi' => [
                                'item_one_title'          => 'व्यवसाय को तेज करें',
                                'item_one_sub_title'      => 'हमारे सबसे बड़े सॉफ़्टवेयर डायरेक्टरी से हमारे डिजिटल उत्पादों में से एक खरीदें और केवल कुछ रुपये खर्च करके अपने व्यवसाय को आगे बढ़ाएं।',
                                'item_two_title'          => 'अपने उत्पाद यहाँ बेचें',
                                'item_two_sub_title'      => 'हमारे स्वामित्व के लंबे इतिहास ने सर्वोत्तम माहौल प्रदान किया है जिससे वित्तीय सुरक्षा और व्यवसाय की निरंतरता सुनिश्चित हो सके।',
                                'counter_one_title'       => 'प्रीमियम संसाधन',
                                'counter_one_sub_title'   => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                                'counter_two_title'       => 'प्रीमियम संसाधन',
                                'counter_two_sub_title'   => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                                'counter_three_title'     => 'प्रीमियम संसाधन',
                                'counter_three_sub_title' => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                            ],
                            'ar' => [
                                'item_one_title'          => 'سرّع عملك',
                                'item_one_sub_title'      => 'اشترِ أحد منتجاتنا الرقمية من أكبر دليل برمجي وابدأ في تطوير عملك بإنفاق بضعة دولارات فقط.',
                                'item_two_title'          => 'بع منتجاتك هنا',
                                'item_two_sub_title'      => 'لقد وفر تاريخنا الطويل في الملكية أفضل بيئة لضمان الأمن المالي واستمرارية الأعمال.',
                                'counter_one_title'       => 'موارد متميزة',
                                'counter_one_sub_title'   => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                                'counter_two_title'       => 'موارد متميزة',
                                'counter_two_sub_title'   => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                                'counter_three_title'     => 'موارد متميزة',
                                'counter_three_sub_title' => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'special_offer_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/offer_bg_2.webp',

                            'link'             => 'https://websolutionus.com',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one' => 'Check our software',
                                'title_two' => 'Megapack worth $565 for Only $39.',
                            ],
                            'hi' => [
                                'title_one' => 'हमारा सॉफ़्टवेयर जांचें',
                                'title_two' => '$565 मूल्य का मेगापैक केवल $39 में।',
                            ],
                            'ar' => [
                                'title_one' => 'تحقق من برنامجنا',
                                'title_two' => 'حزمة ميجا بقيمة 565 دولارًا مقابل 39 دولارًا فقط.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'mobile_app_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/mobile-app-bg-2.webp',
                            'foreground_image' => 'uploads/custom-images/mobile-app-fg-2.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one' => 'Get Our [ Mobile App ]',
                                'title_two' => 'It’s Make easy for your life !',
                                'sub_title' => 'Save time with preconfigured environments that alreadyinto into theon the find to find all the prerequisites installed for the news and as you make removes.',
                            ],
                            'hi' => [
                                'title_one' => 'हमारा [ मोबाइल ऐप ] प्राप्त करें',
                                'title_two' => 'यह आपके जीवन को आसान बनाता है!',
                                'sub_title' => 'पूर्व-कॉन्फ़िगर वातावरण के साथ समय बचाएं, जिनमें पहले से ही सभी आवश्यकताएँ इंस्टॉल होती हैं, ताकि आपको समाचार और अपडेट में आसानी हो।',
                            ],
                            'ar' => [
                                'title_one' => 'احصل على [ تطبيق الهاتف المحمول ]',
                                'title_two' => 'يجعل حياتك أسهل!',
                                'sub_title' => 'وفر الوقت مع بيئات مُعدة مسبقًا تحتوي بالفعل على جميع المتطلبات المثبتة للأخبار والتحديثات التي تقوم بها.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'subscription_box_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/subscription-box-bg-2.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title' => 'Subscribe Now',
                                'sub_title' => 'Get the updates, offers, tips and enhance your page building experience',
                            ],
                            'hi' => [
                                'title' => 'अभी सदस्यता लें',
                                'sub_title' => 'अपडेट, ऑफ़र, टिप्स प्राप्त करें और अपने पेज बिल्डिंग अनुभव को बढ़ाएँ',
                            ],
                            'ar' => [
                                'title' => 'اشترك الآن',
                                'sub_title' => 'احصل على التحديثات والعروض والنصائح وحسّن تجربة إنشاء صفحتك',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug'     => ThemeList::THREE->value,
                'sections' => [
                    [
                        'name'           => 'hero_section',
                        'global_content' => [
                            'total_sold'    => 60,
                            'total_product' => 50,
                            'total_user'    => 55,
                            'image'         => 'uploads/custom-images/intro_3.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title'     => 'Excellent Bootstrap, Plugin, Themes and Kits',
                                'sub_title' => 'Save time with preconfigured environments that already have all the prerequisites installed, making it easier to get started.',
                            ],
                            'hi' => [
                                'title'     => 'उत्तम बूटस्ट्रैप, प्लगइन, थीम्स और किट्स',
                                'sub_title' => 'पहले से कॉन्फ़िगर किए गए वातावरण के साथ समय बचाएं, जिनमें पहले से ही सभी आवश्यकताएँ स्थापित हैं, जिससे शुरू करना आसान हो जाता है।',
                            ],
                            'ar' => [
                                'title'     => 'بوتستراب الممتاز، الإضافات، القوالب والمجموعات',
                                'sub_title' => 'وفر الوقت مع البيئات المهيأة مسبقًا التي تحتوي بالفعل على جميع المتطلبات المثبتة، مما يسهل عليك البدء.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'why_choose_us_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/why-choose-us-bg_3.webp',
                            'item_image_one'   => 'uploads/custom-images/three-why-choose-us-1.webp',
                            'item_image_two'   => 'uploads/custom-images/three-why-choose-us-2.webp',
                            'item_image_three' => 'uploads/custom-images/three-why-choose-us-3.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one'        => 'Save time with pre-installed software.',
                                'title_two'        => 'Why Choose DegMark',
                                'item_one_title'   => '15 days Money Back guarantee',
                                'item_two_title'   => '24/7 live Support & Forum Share',
                                'item_three_title' => 'Outstanding Simplicity',
                            ],
                            'hi' => [
                                'title_one'        => 'पहले से इंस्टॉल किए गए सॉफ़्टवेयर के साथ समय बचाएं।',
                                'title_two'        => 'डिगमार्क क्यों चुनें',
                                'item_one_title'   => '15 दिन की मनी बैक गारंटी',
                                'item_two_title'   => '24/7 लाइव समर्थन और फोरम शेयर',
                                'item_three_title' => 'बेहतरीन सादगी',
                            ],
                            'ar' => [
                                'title_one'        => 'وفر الوقت مع البرامج المثبتة مسبقًا.',
                                'title_two'        => 'لماذا تختار ديغ مارك؟',
                                'item_one_title'   => 'ضمان استعادة الأموال لمدة 15 يومًا',
                                'item_two_title'   => 'دعم مباشر 24/7 ومشاركة المنتدى',
                                'item_three_title' => 'بساطة رائعة',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'counter_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/counter_bg_3.webp',
                            'item_image_one' => 'uploads/custom-images/counter_3_1.webp',
                            'item_image_two' => 'uploads/custom-images/counter_3_2.webp',

                            'item_one_link'  => 'https://websolutionus.com',
                            'item_two_link'  => 'https://websolutionus.com',

                            'counter_one'    => 60,
                            'counter_two'    => 85,
                            'counter_three'  => 78,
                        ],
                        'translations'   => [
                            'en' => [
                                'item_one_title'          => 'Speed up Business',
                                'item_one_sub_title'      => 'Purchase one of our digital products from the biggest software directory and boot strap find to the into in a your business spending just bugs.',
                                'item_two_title'          => 'Sell Your Goods Here',
                                'item_two_sub_title'      => 'Our long history of ownership has provided find to ahe best inleiment evert to make it best quliss financial reassure,It has also firm continuity.',
                                'counter_one_title'       => 'Premimum Recourses',
                                'counter_one_sub_title'   => 'It is a long established fact that reader late by the reada.',
                                'counter_two_title'       => 'Premimum Recourses',
                                'counter_two_sub_title'   => 'It is a long established fact that reader late by the reada.',
                                'counter_three_title'     => 'Premimum Recourses',
                                'counter_three_sub_title' => 'It is a long established fact that reader late by the reada.',
                            ],
                            'hi' => [
                                'item_one_title'          => 'व्यवसाय को तेज करें',
                                'item_one_sub_title'      => 'हमारे सबसे बड़े सॉफ़्टवेयर डायरेक्टरी से हमारे डिजिटल उत्पादों में से एक खरीदें और केवल कुछ रुपये खर्च करके अपने व्यवसाय को आगे बढ़ाएं।',
                                'item_two_title'          => 'अपने उत्पाद यहाँ बेचें',
                                'item_two_sub_title'      => 'हमारे स्वामित्व के लंबे इतिहास ने सर्वोत्तम माहौल प्रदान किया है जिससे वित्तीय सुरक्षा और व्यवसाय की निरंतरता सुनिश्चित हो सके।',
                                'counter_one_title'       => 'प्रीमियम संसाधन',
                                'counter_one_sub_title'   => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                                'counter_two_title'       => 'प्रीमियम संसाधन',
                                'counter_two_sub_title'   => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                                'counter_three_title'     => 'प्रीमियम संसाधन',
                                'counter_three_sub_title' => 'यह एक लंबे समय से स्थापित तथ्य है कि पाठक उच्च गुणवत्ता वाली सामग्री से जुड़ते हैं।',
                            ],
                            'ar' => [
                                'item_one_title'          => 'سرّع عملك',
                                'item_one_sub_title'      => 'اشترِ أحد منتجاتنا الرقمية من أكبر دليل برمجي وابدأ في تطوير عملك بإنفاق بضعة دولارات فقط.',
                                'item_two_title'          => 'بع منتجاتك هنا',
                                'item_two_sub_title'      => 'لقد وفر تاريخنا الطويل في الملكية أفضل بيئة لضمان الأمن المالي واستمرارية الأعمال.',
                                'counter_one_title'       => 'موارد متميزة',
                                'counter_one_sub_title'   => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                                'counter_two_title'       => 'موارد متميزة',
                                'counter_two_sub_title'   => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                                'counter_three_title'     => 'موارد متميزة',
                                'counter_three_sub_title' => 'إنها حقيقة معروفة منذ فترة طويلة أن القرّاء يتفاعلون مع المحتوى عالي الجودة.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'special_offer_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/offer_bg_3.webp',

                            'link'             => 'https://websolutionus.com',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one' => 'Check our software',
                                'title_two' => 'Megapack worth $565 for Only $39.',
                            ],
                            'hi' => [
                                'title_one' => 'हमारा सॉफ़्टवेयर जांचें',
                                'title_two' => '$565 मूल्य का मेगापैक केवल $39 में।',
                            ],
                            'ar' => [
                                'title_one' => 'تحقق من برنامجنا',
                                'title_two' => 'حزمة ميجا بقيمة 565 دولارًا مقابل 39 دولارًا فقط.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'mobile_app_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/mobile-app-bg-3.webp',
                            'foreground_image' => 'uploads/custom-images/mobile-app-fg-3.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title_one' => 'Get Our [ Mobile App ]',
                                'title_two' => 'It’s Make easy for your life !',
                                'sub_title' => 'Save time with preconfigured environments that alreadyinto into theon the find to find all the prerequisites installed for the news and as you make removes.',
                            ],
                            'hi' => [
                                'title_one' => 'हमारा [ मोबाइल ऐप ] प्राप्त करें',
                                'title_two' => 'यह आपके जीवन को आसान बनाता है!',
                                'sub_title' => 'पूर्व-कॉन्फ़िगर वातावरण के साथ समय बचाएं, जिनमें पहले से ही सभी आवश्यकताएँ इंस्टॉल होती हैं, ताकि आपको समाचार और अपडेट में आसानी हो।',
                            ],
                            'ar' => [
                                'title_one' => 'احصل على [ تطبيق الهاتف المحمول ]',
                                'title_two' => 'يجعل حياتك أسهل!',
                                'sub_title' => 'وفر الوقت مع بيئات مُعدة مسبقًا تحتوي بالفعل على جميع المتطلبات المثبتة للأخبار والتحديثات التي تقوم بها.',
                            ],
                        ],
                    ],
                    [
                        'name'           => 'subscription_box_section',
                        'global_content' => [
                            'background_image' => 'uploads/custom-images/subscription-box-bg-3.webp',
                        ],
                        'translations'   => [
                            'en' => [
                                'title' => 'Subscribe Now',
                                'sub_title' => 'Get the updates, offers, tips and enhance your page building experience',
                            ],
                            'hi' => [
                                'title' => 'अभी सदस्यता लें',
                                'sub_title' => 'अपडेट, ऑफ़र, टिप्स प्राप्त करें और अपने पेज बिल्डिंग अनुभव को बढ़ाएँ',
                            ],
                            'ar' => [
                                'title' => 'اشترك الآن',
                                'sub_title' => 'احصل على التحديثات والعروض والنصائح وحسّن تجربة إنشاء صفحتك',
                            ],
                        ],
                    ],
                ],
            ],
        ];
        foreach ($home_pages as $home) {
            $page = Home::create(['slug' => $home['slug']]);

            foreach ($home['sections'] as $section) {
                $page_section = $page->sections()->create(['name' => $section['name'], 'global_content' => $section['global_content']]);

                if (isset($section['translations'])) {
                    $translations = [];
                    foreach ($section['translations'] as $lang_code => $content) {
                        $translations[] = [
                            'section_id' => $page_section->id,
                            'lang_code'  => $lang_code,
                            'content'    => json_encode($content),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                    SectionTranslation::insert($translations);
                }
            }
        }
    }
}
