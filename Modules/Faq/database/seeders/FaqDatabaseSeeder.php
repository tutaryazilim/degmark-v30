<?php

namespace Modules\Faq\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Faq\app\Models\Faq;
use Modules\Faq\app\Models\FaqTranslation;

class FaqDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $dummyData = [
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'How long will I get the service support?', 'answer' => 'At the end of the service session, are you puzzled? Okay, you may pay a little amount to renew support at any moment. In the vast majority of circumstances, it is not necessary. We like assisting our customers.'],
                    ['lang_code' => 'hi', 'question' => 'मैं सेवा समर्थन कितने समय तक प्राप्त करूंगा?', 'answer' => 'सेवा सत्र के अंत में, क्या आप उलझन में हैं? ठीक है, आप किसी भी समय समर्थन को नवीनीकरण करने के लिए थोड़ा शुल्क दे सकते हैं। अधिकांश मामलों में, यह आवश्यक नहीं है। हम अपने ग्राहकों की मदद करना पसंद करते हैं।'],
                    ['lang_code' => 'ar', 'question' => 'كم من الوقت سأحصل على دعم الخدمة؟', 'answer' => 'في نهاية جلسة الخدمة، هل أنت مشوش؟ حسنًا، يمكنك دفع مبلغ صغير لتجديد الدعم في أي وقت. في معظم الحالات، لا يكون ذلك ضروريًا. نحن نحب مساعدة عملائنا.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'What is the refund policy detail?', 'answer' => 'Because you are using the best digital product and service, most of the time refunds will not be necessary, and because no returns will be given for digital items unless the product you bought is probably unnecessary, and you submitted a support request but had no response within one business day, and the product\'s primary statement was completely false. For additional information, please see our Refund Policy.'],
                    ['lang_code' => 'hi', 'question' => 'रिफंड नीति का विवरण क्या है?', 'answer' => 'क्योंकि आप सबसे अच्छा डिजिटल उत्पाद और सेवा का उपयोग कर रहे हैं, अधिकांश समय रिफंड की आवश्यकता नहीं होगी, और क्योंकि डिजिटल आइटम्स के लिए रिटर्न नहीं दिया जाएगा, जब तक कि उत्पाद जो आपने खरीदा है शायद अनावश्यक न हो, और आपने एक समर्थन अनुरोध सबमिट किया है लेकिन एक व्यावसायिक दिन के भीतर कोई प्रतिक्रिया नहीं मिली है, और उत्पाद का मुख्य बयान पूरी तरह से झूठा था। अतिरिक्त जानकारी के लिए, कृपया हमारी रिफंड नीति देखें।'],
                    ['lang_code' => 'ar', 'question' => 'ما هي تفاصيل سياسة الاسترداد؟', 'answer' => 'نظرًا لأنك تستخدم أفضل منتج وخدمة رقمية، في معظم الأحيان لن تكون هناك حاجة للاسترداد، ولأنه لن يتم قبول العوائد على العناصر الرقمية ما لم يكن المنتج الذي اشتريته ربما غير ضروري، وقد قمت بتقديم طلب دعم ولكن لم تتلق أي رد خلال يوم عمل واحد، وكان البيان الأساسي للمنتج غير صحيح تمامًا. للحصول على مزيد من المعلومات، يرجى الرجوع إلى سياسة الاسترداد لدينا.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'Can I avail the maintenance support for my clients?', 'answer' => 'Yes, you may design websites for your clients using our services, including scripting and themes. We like providing attractive and practical design ideas for clients.'],
                    ['lang_code' => 'hi', 'question' => 'क्या मैं अपने क्लाइंट्स के लिए रखरखाव समर्थन प्राप्त कर सकता हूँ?', 'answer' => 'हां, आप हमारी सेवाओं का उपयोग करके अपने क्लाइंट्स के लिए वेबसाइट डिजाइन कर सकते हैं, जिसमें स्क्रिप्टिंग और थीम शामिल हैं। हम क्लाइंट्स के लिए आकर्षक और व्यावहारिक डिजाइन विचार प्रदान करना पसंद करते हैं।'],
                    ['lang_code' => 'ar', 'question' => 'هل يمكنني الاستفادة من دعم الصيانة لعملائي؟', 'answer' => 'نعم، يمكنك تصميم مواقع الويب لعملائك باستخدام خدماتنا، بما في ذلك البرمجة والسمات. نحن نحب تقديم أفكار تصميم جذابة وعملية للعملاء.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'What do we assist?', 'answer' => 'Degmark is a group of talented application developers that create products for marketplaces like Codecanyon and Themeforest. Degmark also creates customized websites, software, and applications for a variety of clients and businesses all around the world. Degmark offers exceptional assistance to ensure a successful business platform. We are envato marketplace approved and provide direct sales also.'],
                    ['lang_code' => 'hi', 'question' => 'हम किसकी सहायता करते हैं?', 'answer' => 'Degmark एक प्रतिभाशाली एप्लिकेशन डेवलपर्स का समूह है जो Codecanyon और Themeforest जैसे मार्केटप्लेस के लिए उत्पाद बनाता है। Degmark कस्टम वेबसाइट, सॉफ़्टवेयर, और विभिन्न प्रकार के ग्राहकों और व्यवसायों के लिए एप्लिकेशन भी बनाता है। Degmark एक सफल व्यापार मंच सुनिश्चित करने के लिए असाधारण सहायता प्रदान करता है। हम envato मार्केटप्लेस द्वारा स्वीकृत हैं और सीधे बिक्री भी प्रदान करते हैं।'],
                    ['lang_code' => 'ar', 'question' => 'ماذا نقدم؟', 'answer' => 'Degmark هي مجموعة من مطوري التطبيقات الموهوبين الذين يقومون بإنشاء منتجات لأسواق مثل Codecanyon و Themeforest. تقوم Degmark أيضًا بإنشاء مواقع ويب مخصصة وبرامج وتطبيقات لعدد من العملاء والشركات في جميع أنحاء العالم. تقدم Degmark دعمًا استثنائيًا لضمان نجاح منصة الأعمال. نحن معتمدون من سوق Envato ونقدم مبيعات مباشرة أيضًا.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'Can I test your product before purchase?', 'answer' => 'We currently do not offer this service, but soon we will start this service.'],
                    ['lang_code' => 'hi', 'question' => 'क्या मैं आपके उत्पाद को खरीदने से पहले परीक्षण कर सकता हूँ?', 'answer' => 'हम फिलहाल यह सेवा प्रदान नहीं करते हैं, लेकिन जल्द ही हम इस सेवा की शुरुआत करेंगे।'],
                    ['lang_code' => 'ar', 'question' => 'هل يمكنني اختبار منتجك قبل الشراء؟', 'answer' => 'نحن لا نقدم هذه الخدمة حاليًا، ولكننا سوف نبدأ هذه الخدمة قريبًا.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'Do you provide customization service?', 'answer' => 'Yes, we provide the customization service for a small amount of fee. But it depends. If we become busy with projects, we do not take any custom orders.'],
                    ['lang_code' => 'hi', 'question' => 'क्या आप अनुकूलन सेवा प्रदान करते हैं?', 'answer' => 'हां, हम एक छोटे शुल्क के लिए अनुकूलन सेवा प्रदान करते हैं। लेकिन यह निर्भर करता है। यदि हम परियोजनाओं में व्यस्त हो जाते हैं, तो हम कोई कस्टम ऑर्डर नहीं लेते हैं।'],
                    ['lang_code' => 'ar', 'question' => 'هل تقدم خدمة التخصيص؟', 'answer' => 'نعم، نحن نقدم خدمة التخصيص مقابل رسوم صغيرة. لكن الأمر يعتمد. إذا أصبحنا مشغولين بالمشاريع، فإننا لا نأخذ أي طلبات مخصصة.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'Will I get the complete source code?', 'answer' => 'Yes, our source codes are open. If you purchase our product, you will get the complete source code.'],
                    ['lang_code' => 'hi', 'question' => 'क्या मुझे पूरा स्रोत कोड मिलेगा?', 'answer' => 'हां, हमारे स्रोत कोड खुले हैं। यदि आप हमारा उत्पाद खरीदते हैं, तो आपको पूरा स्रोत कोड मिलेगा।'],
                    ['lang_code' => 'ar', 'question' => 'هل سأحصل على الكود المصدري الكامل؟', 'answer' => 'نعم، أكوادنا المصدرية مفتوحة. إذا قمت بشراء منتجنا، فستحصل على الكود المصدري الكامل.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'Do you have an affiliate program?', 'answer' => 'We are currently working on our affiliate program setup. Soon it will be released to the public.'],
                    ['lang_code' => 'hi', 'question' => 'क्या आपके पास एक सहयोगी कार्यक्रम है?', 'answer' => 'हम वर्तमान में अपने सहयोगी कार्यक्रम सेटअप पर काम कर रहे हैं। जल्द ही इसे जनता के लिए जारी किया जाएगा।'],
                    ['lang_code' => 'ar', 'question' => 'هل لديك برنامج تابع؟', 'answer' => 'نحن حاليًا نعمل على إعداد برنامج الشركاء الخاص بنا. قريبًا سيتم إصداره للجمهور.'],
                ],
            ],
            [
                'translations' => [
                    ['lang_code' => 'en', 'question' => 'What does Degmark do?', 'answer' => 'Degmark provides the best web solutions (web design, web development, search engine optimization, etc.) for international clients.'],
                    ['lang_code' => 'hi', 'question' => 'Degmark क्या करता है?', 'answer' => 'Degmark अंतर्राष्ट्रीय ग्राहकों के लिए सबसे अच्छे वेब समाधान (वेब डिज़ाइन, वेब विकास, खोज इंजन अनुकूलन, आदि) प्रदान करता है।'],
                    ['lang_code' => 'ar', 'question' => 'ماذا تفعل Degmark؟', 'answer' => 'توفر Degmark أفضل حلول الويب (تصميم الويب، تطوير الويب، تحسين محركات البحث، إلخ) للعملاء الدوليين.'],
                ],
            ],
        ];
        

        foreach ($dummyData as $dummy) {
            $data = new Faq();
            $data->status = true;

            if ($data->save()) {
                foreach ($dummy['translations'] as $translation) {
                    FaqTranslation::create([
                        'faq_id'    => $data->id,
                        'lang_code' => $translation['lang_code'],
                        'question'  => $translation['question'],
                        'answer'    => $translation['answer'],
                    ]);
                }
            }
        }
    }
}
