<?php

namespace Modules\Blog\database\seeders;

use App\Models\Admin;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Blog\app\Models\Blog;
use Modules\Blog\app\Models\BlogCategory;
use Modules\Blog\app\Models\BlogCategoryTranslation;
use Modules\Blog\app\Models\BlogComment;
use Modules\Blog\app\Models\BlogTranslation;

class BlogDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Faker::create();

        $dummyCategories = [
            [
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'Apps Development'],
                    ['lang_code' => 'hi', 'title' => 'ऐप्स डेवलपमेंट'],
                    ['lang_code' => 'ar', 'title' => 'تطوير التطبيقات'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'Artificial Intelligence'],
                    ['lang_code' => 'hi', 'title' => 'कृत्रिम बुद्धिमत्ता'],
                    ['lang_code' => 'ar', 'title' => 'الذكاء الاصطناعي'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'Blockchain Technology'],
                    ['lang_code' => 'hi', 'title' => 'ब्लॉकचेन टेक्नोलॉजी'],
                    ['lang_code' => 'ar', 'title' => 'تقنية البلوكشين'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'Machine Learning'],
                    ['lang_code' => 'hi', 'title' => 'मशीन लर्निंग'],
                    ['lang_code' => 'ar', 'title' => 'تعلم الآلة'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'Web Design'],
                    ['lang_code' => 'hi', 'title' => 'वेब डिज़ाइन'],
                    ['lang_code' => 'ar', 'title' => 'تصميم الويب'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'Web Development'],
                    ['lang_code' => 'hi', 'title' => 'वेब विकास'],
                    ['lang_code' => 'ar', 'title' => 'تطوير الويب'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'WordPress Development'],
                    ['lang_code' => 'hi', 'title' => 'वर्डप्रेस विकास'],
                    ['lang_code' => 'ar', 'title' => 'تطوير ووردبريس'],
                ],
            ],
        ];
        
        foreach ($dummyCategories as $item) {
            $category = new BlogCategory();
            $category->slug = Str::slug($item['translations'][0]['title']);
            $category->save();

            foreach ($item['translations'] as $translattion) {
                $categoryTranslation = new BlogCategoryTranslation();
                $categoryTranslation->blog_category_id = $category->id;
                $categoryTranslation->lang_code = $translattion['lang_code'];
                $categoryTranslation->title = $translattion['title'];
                $categoryTranslation->save();
            }
        }

        $description = [
            'en' => "<p>Are you tired of your 9-to-5 job and yearning to pursue your passion? Imagine transforming your hobbies or interests into a profitable side business. In this blog post, we'll explore the step-by-step process to help you turn your passion into a successful venture, allowing you to do what you love while earning extra income.</p>
        
            <p>The first crucial step is to identify your passion. Take some time to reflect on your interests, skills, and talents. What activities make you lose track of time? Once you've discovered your true passion, we'll guide you through the process of brainstorming potential business ideas that align with your strengths and goals.</p>
        
            <p>Next, we'll delve into market research. It's essential to identify your target audience, evaluate the competition, and assess the demand for your product or service. By understanding your potential customers' needs and preferences, you can tailor your offerings to meet their requirements and stand out in the market.</p>
        
            <p>Now that you have a business idea and a target audience, it's time to create a solid business plan. We'll discuss the key components of a business plan, including defining your unique value proposition, setting realistic goals, outlining your marketing strategy, and planning your finances. A well-structured business plan will serve as a roadmap for your success.</p>
        
            <p>Building your brand and establishing an online presence are critical for any business. We'll provide you with practical tips on creating a memorable brand identity, designing a professional website, utilizing social media platforms to reach your audience, and leveraging online marketing techniques to promote your side business effectively.</p>",
        
            'hi' => "<p>क्या आप अपनी 9 से 5 की नौकरी से थक चुके हैं और अपने जुनून को आगे बढ़ाना चाहते हैं? कल्पना करें कि आप अपने शौक या रुचियों को एक लाभदायक साइड बिजनेस में बदल रहे हैं। इस ब्लॉग पोस्ट में, हम चरण-दर-चरण प्रक्रिया का पता लगाएंगे जो आपको अपने जुनून को एक सफल उद्यम में बदलने में मदद करेगी, जिससे आप अपनी पसंद का काम कर सकें और अतिरिक्त आय अर्जित कर सकें।</p>
        
            <p>पहला महत्वपूर्ण कदम आपके जुनून की पहचान करना है। अपने रुचियों, कौशलों और प्रतिभाओं पर विचार करने के लिए कुछ समय निकालें। कौन सी गतिविधियाँ आपको समय का एहसास नहीं होने देतीं? एक बार जब आप अपने सच्चे जुनून की खोज कर लेते हैं, तो हम आपको संभावित व्यावसायिक विचारों को खोजने की प्रक्रिया में मार्गदर्शन करेंगे जो आपकी ताकत और लक्ष्यों के अनुरूप हों।</p>
        
            <p>इसके बाद, हम बाजार अनुसंधान में गहराई से जाएंगे। अपने लक्षित दर्शकों की पहचान करना, प्रतिस्पर्धा का मूल्यांकन करना और आपके उत्पाद या सेवा की मांग का आकलन करना आवश्यक है। अपने संभावित ग्राहकों की जरूरतों और प्राथमिकताओं को समझकर, आप अपनी पेशकशों को उनकी आवश्यकताओं के अनुसार अनुकूलित कर सकते हैं और बाजार में खुद को अलग स्थापित कर सकते हैं।</p>
        
            <p>अब जब आपके पास एक व्यावसायिक विचार और एक लक्षित दर्शक हैं, तो एक ठोस व्यवसाय योजना बनाने का समय आ गया है। हम व्यावसायिक योजना के प्रमुख घटकों पर चर्चा करेंगे, जिनमें आपकी अद्वितीय मूल्य प्रस्तावना को परिभाषित करना, यथार्थवादी लक्ष्य निर्धारित करना, अपनी मार्केटिंग रणनीति को रूपरेखा देना और अपनी वित्तीय योजना बनाना शामिल है। एक सुव्यवस्थित व्यवसाय योजना आपकी सफलता का रोडमैप होगी।</p>
        
            <p>अपने ब्रांड का निर्माण करना और एक ऑनलाइन उपस्थिति स्थापित करना किसी भी व्यवसाय के लिए महत्वपूर्ण है। हम आपको एक यादगार ब्रांड पहचान बनाने, एक पेशेवर वेबसाइट डिज़ाइन करने, अपने दर्शकों तक पहुँचने के लिए सोशल मीडिया प्लेटफ़ॉर्म का उपयोग करने और अपने साइड बिजनेस को प्रभावी ढंग से बढ़ावा देने के लिए ऑनलाइन मार्केटिंग तकनीकों का लाभ उठाने के व्यावहारिक सुझाव प्रदान करेंगे।</p>",
        
            'ar' => "<p>هل سئمت من وظيفتك التقليدية من الساعة 9 إلى 5 وتتوق إلى متابعة شغفك؟ تخيل تحويل هواياتك أو اهتماماتك إلى مشروع جانبي مربح. في هذه المقالة، سنستعرض الخطوات العملية التي تساعدك على تحويل شغفك إلى مشروع ناجح، مما يتيح لك القيام بما تحب وكسب دخل إضافي.</p>
        
            <p>الخطوة الأولى والأهم هي تحديد شغفك. خذ بعض الوقت للتفكير في اهتماماتك ومهاراتك ومواهبك. ما الأنشطة التي تجعلك تفقد الإحساس بالوقت؟ بمجرد اكتشاف شغفك الحقيقي، سنرشدك خلال عملية العصف الذهني لإيجاد أفكار لمشاريع تجارية تتماشى مع نقاط قوتك وأهدافك.</p>
        
            <p>بعد ذلك، سنتعمق في البحث السوقي. من الضروري تحديد جمهورك المستهدف، وتقييم المنافسة، وتحليل الطلب على منتجك أو خدمتك. من خلال فهم احتياجات عملائك المحتملين وتفضيلاتهم، يمكنك تخصيص عروضك لتلبية متطلباتهم والتميز في السوق.</p>
        
            <p>الآن بعد أن أصبحت لديك فكرة مشروع وجمهور مستهدف، حان الوقت لإنشاء خطة عمل متكاملة. سنتحدث عن العناصر الأساسية لخطة العمل، بما في ذلك تحديد عرض القيمة الفريد الخاص بك، ووضع أهداف واقعية، وتحديد استراتيجيات التسويق، والتخطيط المالي. ستساعدك خطة العمل الجيدة في توجيه مشروعك نحو النجاح.</p>
        
            <p>يُعد بناء علامتك التجارية وإنشاء حضور قوي عبر الإنترنت أمرًا ضروريًا لأي مشروع. سنزودك بنصائح عملية حول كيفية إنشاء هوية تجارية مميزة، وتصميم موقع إلكتروني احترافي، واستخدام منصات التواصل الاجتماعي للوصول إلى جمهورك، والاستفادة من تقنيات التسويق الإلكتروني للترويج لمشروعك الجانبي بفعالية.</p>"
        ];

        $tags = ['Passion','Business','transforming','Blockchain Technology','Website', 'Exploring','Transformative','Potential','Technology','Strategies','Supercharge','Apps Development'];
        

        //Blogs
        $dummyBlogs = [
            [
                'tags' => ['Passion','Business','transforming'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'How to Turn Your Passion into a Successful Side Business'],
                    ['lang_code' => 'hi', 'title' => 'अपने जुनून को सफल साइड बिजनेस में कैसे बदलें'],
                    ['lang_code' => 'ar', 'title' => 'كيف تحول شغفك إلى مشروع جانبي ناجح'],
                ]
            ],
            [
                'tags' => ['Exploring','Transformative','Potential','Technology'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'Exploring the Transformative Potential of VR Technology'],
                    ['lang_code' => 'hi', 'title' => 'वीआर तकनीक की रूपांतरकारी क्षमता की खोज'],
                    ['lang_code' => 'ar', 'title' => 'استكشاف الإمكانات التحويلية لتقنية الواقع الافتراضي'],
                ]
            ],
            [
                'tags' => ['Strategies','Supercharge','Apps Development'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => '10 Strategies to Supercharge Your Efficiency'],
                    ['lang_code' => 'hi', 'title' => 'आपकी दक्षता को सुपरचार्ज करने के लिए 10 रणनीतियाँ'],
                    ['lang_code' => 'ar', 'title' => '10 استراتيجيات لتعزيز كفاءتك'],
                ]
            ],
            [
                'tags' => ['Things','Shaving','Machine Learning'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => '9 Things I Love About Shaving My Head During Quarantine'],
                    ['lang_code' => 'hi', 'title' => 'संक्रमणकाल के दौरान सिर मुंडवाने के 9 फायदे जो मुझे पसंद हैं'],
                    ['lang_code' => 'ar', 'title' => '9 أشياء أحبها حول حلق رأسي أثناء الحجر الصحي'],
                ]
            ],
            [
                'tags' => ['Blockchain Technology','Website'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => '10 Reasons To Start Your Own, Profitable Website!'],
                    ['lang_code' => 'hi', 'title' => 'अपनी खुद की लाभदायक वेबसाइट शुरू करने के 10 कारण!'],
                    ['lang_code' => 'ar', 'title' => '10 أسباب لبدء موقع ويب مربح خاص بك!'],
                ]
            ],
            [
                'tags' => ['Benifits','Impressive','Services'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'List Of Benefits And Impressive Listeo Services'],
                    ['lang_code' => 'hi', 'title' => 'लाभों की सूची और प्रभावशाली Listeo सेवाएँ'],
                    ['lang_code' => 'ar', 'title' => 'قائمة الفوائد والخدمات المذهلة لـ Listeo'],
                ]
            ],
            [
                'tags' => ['Beach','Seaside'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'A Seaside Reset In Zim Dolor Laguna Beach'],
                    ['lang_code' => 'hi', 'title' => 'ज़िम डोलोर लगुना बीच में एक समुद्री तट पुनरारंभ'],
                    ['lang_code' => 'ar', 'title' => 'إعادة ضبط على شاطئ البحر في زيم دولور لاجونا بيتش'],
                ]
            ],
            [
                'tags' => ['America','National Parks'],
                'translations' => [
                    ['lang_code' => 'en', 'title' => 'America National Parks With Denver'],
                    ['lang_code' => 'hi', 'title' => 'डेनवर के साथ अमेरिका के राष्ट्रीय उद्यान'],
                    ['lang_code' => 'ar', 'title' => 'الحدائق الوطنية الأمريكية مع دنفر'],
                ]
            ],
        ];

        foreach ($dummyBlogs as $index => $value) {
            $itemOrder = $index + 1;

            $blog = new Blog();
            $blog->admin_id = Admin::inRandomOrder()->first()->id ?? 1;
            $blog->blog_category_id = BlogCategory::inRandomOrder()->first()->id ?? 1;
            $blog->slug = Str::slug($value['translations'][0]['title']);
            $blog->image = "uploads/custom-images/blog_{$itemOrder}.webp";
            $blog->views = $faker->numberBetween(0, 400);
            $blog->show_homepage = true;
            $blog->is_popular = $faker->boolean;
            $blog->tags = json_encode(array_map(fn($tag) => ['value' => $tag], $value['tags']));
            $blog->status = true;
            $blog->save();
        
            foreach ($value['translations'] as $data) {
                $blogTranslation = new BlogTranslation();
                $blogTranslation->blog_id = $blog->id;
                $blogTranslation->lang_code = $data['lang_code'];
                $blogTranslation->title = $data['title'];
                $blogTranslation->description = $description[$data['lang_code']] ?? '';
                $blogTranslation->seo_title = $data['title'];
                $blogTranslation->seo_description = $data['title'];
                $blogTranslation->save();
            }

            for ($j = 0; $j < 3; $j++) {
                $comment = new BlogComment();
                $comment->user_id = User::inRandomOrder()->first()->id ?? 1;
                $comment->blog_id = $blog->id;
                $comment->name = $faker->name;
                $comment->email = $faker->email;
                $comment->phone = $faker->phoneNumber;
                $comment->comment = $faker->paragraph;
                $comment->image = 'uploads/website-images/default-avatar.webp';
                $comment->status = 1;
                $comment->save();
            }
        }

    }
}