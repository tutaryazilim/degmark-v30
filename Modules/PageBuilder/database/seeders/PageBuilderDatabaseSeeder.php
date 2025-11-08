<?php

namespace Modules\PageBuilder\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\PageBuilder\app\Models\ErrorPage;
use Modules\PageBuilder\app\Models\AboutUsPage;
use Modules\PageBuilder\app\Models\ProductTypePage;
use Modules\PageBuilder\app\Models\BecomeAuthorPage;
use Modules\PageBuilder\app\Models\CustomizeablePage;
use Modules\PageBuilder\app\Models\ErrorPageTranslation;
use Modules\PageBuilder\app\Models\AboutUsPageTranslation;
use Modules\PageBuilder\app\Models\ProductTypePageTranslation;
use Modules\PageBuilder\app\Models\BecomeAuthorPageTranslation;
use Modules\PageBuilder\app\Models\CustomizablePageTranslation;

class PageBuilderDatabaseSeeder extends Seeder {
    public function run(): void {

        $pages = [
            [
                'slug'         => 'terms-conditions',
                'translations' => [
                    [
                        'lang_code'   => 'en',
                        'title'       => "Terms & Conditions",
                        'description' => '<h2 class="title">Introduction</h2>
                        <p>Welcome to our website. By accessing and using this site, you agree to comply with and be bound by the following terms and conditions of use, which together with our privacy policy govern our relationship with you in relation to this website.</p>

                        <h6 class="title">Intellectual Property</h6>
                        <p>All content on this website, including text, graphics, logos, icons, images, and software, is the property of our company or its content suppliers and is protected by international copyright laws.</p>

                        <h6 class="title">Use of Website</h6>
                        <p>You may not use this website for any illegal or unauthorized purpose. You must not, in the use of the service, violate any laws in your jurisdiction.</p>

                        <h6 class="title">User-Generated Content</h6>
                        <p>Users may submit comments or content where allowed. You agree not to submit anything unlawful, offensive, or harmful. We reserve the right to remove or modify such content at our discretion.</p>

                        <h6 class="title">Limitation of Liability</h6>
                        <p>We do not warrant that the website will be error-free or uninterrupted. We shall not be liable for any indirect, incidental, or consequential damages arising out of or related to the use of this website.</p>

                        <h6 class="title">Links to Other Websites</h6>
                        <p>Our website may contain links to third-party websites. These links are provided for your convenience to provide further information. We do not endorse the content and are not responsible for the content or practices of these websites.</p>

                        <h6 class="title">Modifications</h6>
                        <p>We may revise these terms at any time by updating this page. You should check this page periodically to ensure you are aware of any changes, as they are binding on you.</p>

                        <h6 class="title">Governing Law</h6>
                        <p>These terms and conditions are governed by and construed in accordance with the laws of [Your Country], and you irrevocably submit to the exclusive jurisdiction of the courts in that location.</p>

                        <p>By continuing to use this site, you agree to these terms and conditions in full. If you do not accept these terms, please do not use our website.</p>',
                    ],
                    [
                        'lang_code'   => 'hi',
                        'title'       => "नियम और शर्तें",
                        'description' => '<h2 class="title">परिचय</h2>
                        <p>हमारी वेबसाइट में आपका स्वागत है। इस साइट का उपयोग करके, आप निम्नलिखित नियमों और शर्तों का पालन करने और उनके द्वारा बंधे रहने के लिए सहमत होते हैं, जो हमारी गोपनीयता नीति के साथ मिलकर इस वेबसाइट के संबंध में हमारे साथ आपके संबंध को नियंत्रित करते हैं।</p>
                
                        <h6 class="title">बौद्धिक संपदा</h6>
                        <p>इस वेबसाइट की सभी सामग्री जैसे कि टेक्स्ट, ग्राफिक्स, लोगो, आइकन, इमेज और सॉफ्टवेयर हमारी कंपनी या उसके सामग्री आपूर्तिकर्ताओं की संपत्ति है और अंतरराष्ट्रीय कॉपीराइट कानूनों द्वारा संरक्षित है।</p>
                
                        <h6 class="title">वेबसाइट का उपयोग</h6>
                        <p>आप इस वेबसाइट का उपयोग किसी भी अवैध या अनधिकृत उद्देश्य के लिए नहीं कर सकते। सेवा के उपयोग में, आपको अपने क्षेत्राधिकार में किसी भी कानून का उल्लंघन नहीं करना चाहिए।</p>
                
                        <h6 class="title">उपयोगकर्ता-जनित सामग्री</h6>
                        <p>उपयोगकर्ता जहाँ अनुमति दी गई हो, वहां टिप्पणियाँ या सामग्री प्रस्तुत कर सकते हैं। आप सहमत हैं कि आप कुछ भी अवैध, आपत्तिजनक या हानिकारक प्रस्तुत नहीं करेंगे। हम ऐसी सामग्री को हटाने या संशोधित करने का अधिकार सुरक्षित रखते हैं।</p>
                
                        <h6 class="title">उत्तरदायित्व की सीमा</h6>
                        <p>हम यह गारंटी नहीं देते कि वेबसाइट त्रुटि-मुक्त या बिना रुकावट के चलेगी। हम इस वेबसाइट के उपयोग से उत्पन्न किसी भी अप्रत्यक्ष, आकस्मिक या परिणामी क्षति के लिए उत्तरदायी नहीं होंगे।</p>
                
                        <h6 class="title">अन्य वेबसाइटों के लिंक</h6>
                        <p>हमारी वेबसाइट में तीसरे पक्ष की वेबसाइटों के लिंक हो सकते हैं। ये लिंक आपकी सुविधा के लिए हैं और आगे की जानकारी प्रदान करते हैं। हम उन वेबसाइटों की सामग्री या प्रथाओं का समर्थन नहीं करते हैं और उनके लिए जिम्मेदार नहीं हैं।</p>
                
                        <h6 class="title">संशोधन</h6>
                        <p>हम कभी भी इस पृष्ठ को अपडेट करके इन शर्तों को संशोधित कर सकते हैं। आपको समय-समय पर इस पृष्ठ की जांच करनी चाहिए ताकि आप किसी भी परिवर्तन के बारे में जान सकें, क्योंकि वे आपके लिए बाध्यकारी हैं।</p>
                
                        <h6 class="title">प्रभावी कानून</h6>
                        <p>ये नियम और शर्तें [आपके देश] के कानूनों द्वारा शासित हैं और उनके अनुसार व्याख्यायित की जाती हैं, और आप उस स्थान के न्यायालयों के अनन्य क्षेत्राधिकार के अधीन होने के लिए अपरिवर्तनीय रूप से सहमत होते हैं।</p>
                
                        <p>इस साइट का उपयोग जारी रखकर, आप इन नियमों और शर्तों से पूर्णतः सहमत होते हैं। यदि आप इन शर्तों को स्वीकार नहीं करते हैं, तो कृपया हमारी वेबसाइट का उपयोग न करें।</p>',
                    ],
                    [
                        'lang_code'   => 'ar',
                        'title'       => "الشروط والأحكام",
                        'description' => '<h2 class="title">مقدمة</h2>
                        <p>مرحبًا بكم في موقعنا. من خلال الوصول إلى هذا الموقع واستخدامه، فإنك توافق على الالتزام بالشروط والأحكام التالية لاستخدامه، والتي تحكم علاقتنا بك فيما يتعلق بهذا الموقع إلى جانب سياسة الخصوصية الخاصة بنا.</p>
                
                        <h6 class="title">الملكية الفكرية</h6>
                        <p>جميع المحتويات على هذا الموقع، بما في ذلك النصوص والرسومات والشعارات والرموز والصور والبرامج، هي ملك لشركتنا أو موردي المحتوى لدينا ومحمي بموجب قوانين حقوق النشر الدولية.</p>
                
                        <h6 class="title">استخدام الموقع</h6>
                        <p>لا يجوز لك استخدام هذا الموقع لأي غرض غير قانوني أو غير مصرح به. يجب ألا تنتهك أي قوانين في نطاق سلطتك القضائية أثناء استخدام الخدمة.</p>
                
                        <h6 class="title">المحتوى الذي ينشئه المستخدم</h6>
                        <p>يجوز للمستخدمين تقديم تعليقات أو محتوى حيثما كان مسموحًا بذلك. أنت توافق على عدم تقديم أي شيء غير قانوني أو مسيء أو ضار. نحتفظ بالحق في إزالة هذا المحتوى أو تعديله وفقًا لتقديرنا الخاص.</p>
                
                        <h6 class="title">تحديد المسؤولية</h6>
                        <p>نحن لا نضمن أن الموقع سيكون خاليًا من الأخطاء أو دون انقطاع. لن نكون مسؤولين عن أي أضرار غير مباشرة أو عرضية أو تبعية تنشأ عن أو تتعلق باستخدام هذا الموقع.</p>
                
                        <h6 class="title">روابط لمواقع أخرى</h6>
                        <p>قد يحتوي موقعنا على روابط لمواقع ويب خاصة بطرف ثالث. يتم توفير هذه الروابط لتوفير مزيد من المعلومات فقط. نحن لا نصادق على محتوى هذه المواقع ولسنا مسؤولين عن محتواها أو ممارساتها.</p>
                
                        <h6 class="title">التعديلات</h6>
                        <p>قد نقوم بمراجعة هذه الشروط في أي وقت عن طريق تحديث هذه الصفحة. يجب عليك مراجعة هذه الصفحة بشكل دوري للتأكد من معرفتك بأي تغييرات، لأنها ملزمة لك.</p>
                
                        <h6 class="title">القانون المعمول به</h6>
                        <p>تخضع هذه الشروط والأحكام لقوانين [بلدك] ويتم تفسيرها وفقًا لها، وتوافق بشكل لا رجعة فيه على الخضوع للاختصاص القضائي الحصري لمحاكم ذلك الموقع.</p>
                
                        <p>من خلال الاستمرار في استخدام هذا الموقع، فإنك توافق بالكامل على هذه الشروط والأحكام. إذا كنت لا توافق على هذه الشروط، فيرجى عدم استخدام موقعنا.</p>',
                    ],
                ],
            ],
            [
                'slug'         => 'privacy-policy',
                'translations' => [
                    [
                        'lang_code'   => 'en',
                        'title'       => "Privacy Policy",
                        'description' => '<h2 class="title">Introduction</h2>
                    <p>We are committed to protecting your privacy. This Privacy Policy outlines how we collect, use, and safeguard your personal information when you visit or interact with our website.</p>

                    <h6 class="title">Information We Collect</h6>
                    <p>We may collect personal data such as your name, email address, IP address, browser information, and any details you voluntarily provide via forms or user registrations.</p>

                    <h6 class="title">How We Use Your Data</h6>
                    <p>Your data is used to improve website functionality, personalize your experience, respond to inquiries, and ensure security. We do not sell or rent your information to third parties.</p>

                    <h6 class="title">Cookies</h6>
                    <p>Our website uses cookies to enhance user experience, remember preferences, and analyze traffic. You can control cookie settings through your browser preferences.</p>

                    <h6 class="title">Third-Party Services</h6>
                    <p>We may use third-party tools such as analytics providers or embedded content (like videos) that might collect data as part of their service. These tools operate under their own privacy policies.</p>

                    <h6 class="title">Data Security</h6>
                    <p>We implement appropriate technical and organizational measures to safeguard your personal information against unauthorized access, alteration, or destruction.</p>

                    <h6 class="title">Your Rights</h6>
                    <p>You have the right to access, update, or request deletion of your personal data. If you have created an account, you can manage your data through your user dashboard or contact us for support.</p>

                    <h6 class="title">Changes to This Policy</h6>
                    <p>We may update this Privacy Policy from time to time. We encourage users to review this page regularly to stay informed about how we are protecting their information.</p>

                    <h6 class="title">Contact Us</h6>
                    <p>If you have any questions or concerns regarding this Privacy Policy, please contact us at: <a href="mailto:privacy@yourwebsite.com">privacy@yourwebsite.com</a></p>',
                    ],
                    [
                        'lang_code'   => 'hi',
                        'title'       => "गोपनीयता नीति",
                        'description' => '<h2 class="title">परिचय</h2>
                        <p>हम आपकी गोपनीयता की सुरक्षा के लिए प्रतिबद्ध हैं। यह गोपनीयता नीति बताती है कि हम आपकी व्यक्तिगत जानकारी कैसे एकत्रित, उपयोग और सुरक्षित रखते हैं जब आप हमारी वेबसाइट का उपयोग करते हैं।</p>
                
                        <h6 class="title">हम कौन सी जानकारी एकत्र करते हैं</h6>
                        <p>हम आपका नाम, ईमेल पता, आईपी पता, ब्राउज़र जानकारी और आपके द्वारा फॉर्म या पंजीकरण के माध्यम से दी गई जानकारी एकत्र कर सकते हैं।</p>
                
                        <h6 class="title">आपकी जानकारी का उपयोग कैसे किया जाता है</h6>
                        <p>आपकी जानकारी का उपयोग वेबसाइट की कार्यक्षमता सुधारने, अनुभव को वैयक्तिकृत करने, प्रश्नों का उत्तर देने और सुरक्षा सुनिश्चित करने के लिए किया जाता है। हम आपकी जानकारी को तीसरे पक्ष को नहीं बेचते या किराए पर नहीं देते।</p>
                
                        <h6 class="title">कुकीज़</h6>
                        <p>हमारी वेबसाइट उपयोगकर्ता अनुभव को बेहतर बनाने, प्राथमिकताओं को याद रखने और ट्रैफिक का विश्लेषण करने के लिए कुकीज़ का उपयोग करती है। आप अपने ब्राउज़र की सेटिंग के माध्यम से कुकीज़ को नियंत्रित कर सकते हैं।</p>
                
                        <h6 class="title">तृतीय-पक्ष सेवाएँ</h6>
                        <p>हम विश्लेषण प्रदाताओं या एम्बेडेड सामग्री (जैसे वीडियो) जैसे तृतीय-पक्ष टूल्स का उपयोग कर सकते हैं जो सेवा के भाग के रूप में डेटा एकत्र कर सकते हैं। ये उपकरण अपनी स्वयं की गोपनीयता नीतियों के अधीन काम करते हैं।</p>
                
                        <h6 class="title">डेटा सुरक्षा</h6>
                        <p>हम आपकी व्यक्तिगत जानकारी को अनधिकृत पहुंच, परिवर्तन या नष्ट होने से बचाने के लिए उचित तकनीकी और संगठनात्मक उपाय लागू करते हैं।</p>
                
                        <h6 class="title">आपके अधिकार</h6>
                        <p>आपको अपनी व्यक्तिगत जानकारी को एक्सेस, अपडेट या हटाने का अधिकार है। यदि आपने खाता बनाया है, तो आप अपने डैशबोर्ड से डेटा प्रबंधित कर सकते हैं या सहायता के लिए हमसे संपर्क कर सकते हैं।</p>
                
                        <h6 class="title">इस नीति में परिवर्तन</h6>
                        <p>हम समय-समय पर इस गोपनीयता नीति को अपडेट कर सकते हैं। हम उपयोगकर्ताओं को प्रोत्साहित करते हैं कि वे इस पृष्ठ की नियमित रूप से समीक्षा करें ताकि वे जान सकें कि हम उनकी जानकारी की सुरक्षा कैसे कर रहे हैं।</p>
                
                        <h6 class="title">संपर्क करें</h6>
                        <p>यदि आपके पास इस गोपनीयता नीति के बारे में कोई प्रश्न या चिंता है, तो कृपया हमसे संपर्क करें: <a href="mailto:privacy@yourwebsite.com">privacy@yourwebsite.com</a></p>'
                    ],
                    [
                        'lang_code'   => 'ar',
                        'title'       => "سياسة الخصوصية",
                        'description' => '<h2 class="title">مقدمة</h2>
                        <p>نحن ملتزمون بحماية خصوصيتك. توضح سياسة الخصوصية هذه كيفية جمع معلوماتك الشخصية واستخدامها وحمايتها عند زيارة موقعنا الإلكتروني أو التفاعل معه.</p>
                
                        <h6 class="title">المعلومات التي نجمعها</h6>
                        <p>قد نجمع بيانات شخصية مثل اسمك، عنوان بريدك الإلكتروني، عنوان IP، معلومات المتصفح، وأي تفاصيل تقدمها طوعًا عبر النماذج أو التسجيل.</p>
                
                        <h6 class="title">كيفية استخدامنا لمعلوماتك</h6>
                        <p>يتم استخدام بياناتك لتحسين وظائف الموقع، وتخصيص تجربتك، والرد على الاستفسارات، وضمان الأمان. نحن لا نبيع أو نؤجر معلوماتك لأطراف ثالثة.</p>
                
                        <h6 class="title">ملفات تعريف الارتباط (Cookies)</h6>
                        <p>يستخدم موقعنا الإلكتروني ملفات تعريف الارتباط لتعزيز تجربة المستخدم، وتذكر التفضيلات، وتحليل حركة المرور. يمكنك التحكم في إعدادات الكوكيز من خلال إعدادات المتصفح.</p>
                
                        <h6 class="title">الخدمات التابعة لأطراف ثالثة</h6>
                        <p>قد نستخدم أدوات تابعة لأطراف ثالثة مثل مزودي التحليلات أو محتوى مضمن (مثل مقاطع الفيديو) قد تجمع بيانات كجزء من خدماتها. تعمل هذه الأدوات وفقًا لسياسات الخصوصية الخاصة بها.</p>
                
                        <h6 class="title">أمان البيانات</h6>
                        <p>نحن نطبق تدابير تقنية وتنظيمية مناسبة لحماية معلوماتك الشخصية من الوصول غير المصرح به أو التغيير أو الإتلاف.</p>
                
                        <h6 class="title">حقوقك</h6>
                        <p>لديك الحق في الوصول إلى بياناتك الشخصية أو تحديثها أو طلب حذفها. إذا أنشأت حسابًا، يمكنك إدارة بياناتك من خلال لوحة المستخدم أو الاتصال بنا للدعم.</p>
                
                        <h6 class="title">تغييرات على هذه السياسة</h6>
                        <p>قد نقوم بتحديث سياسة الخصوصية هذه من وقت لآخر. نشجع المستخدمين على مراجعة هذه الصفحة بانتظام للبقاء على اطلاع بكيفية حماية معلوماتهم.</p>
                
                        <h6 class="title">اتصل بنا</h6>
                        <p>إذا كانت لديك أي أسئلة أو مخاوف بخصوص سياسة الخصوصية هذه، يرجى الاتصال بنا على: <a href="mailto:privacy@yourwebsite.com">privacy@yourwebsite.com</a></p>'
                    ]
                ],
            ],
            [
                'slug'         => 'custom',
                'translations' => [
                    [
                        'lang_code'   => 'en',
                        'title'       => "Custom Page",
                        'description' => '<h2 class="title">Welcome to Our Website</h2>
                    <p>Thank you for visiting our website. We are dedicated to providing quality content and services to our users, and this page outlines key information you may find helpful or informative about our platform.</p>

                    <h6 class="title">Who We Are</h6>
                    <p>We are a passionate team focused on delivering the best online experience through our platform. Whether you’re browsing content, shopping, learning, or just exploring — we’re here to serve you.</p>

                    <h6 class="title">Our Mission</h6>
                    <p>Our mission is to create valuable and user-centric services that make online experiences seamless, secure, and enjoyable. We strive to continuously innovate and improve based on user feedback.</p>

                    <h6 class="title">Content Guidelines</h6>
                    <p>All content on this site is carefully curated to ensure relevance, quality, and respect for all users. We expect visitors and members to engage respectfully and follow our community standards.</p>

                    <h6 class="title">User Accounts</h6>
                    <p>Registered users can manage their profiles, view personalized content, and access exclusive features. We value your privacy and ensure your data is handled with the utmost care and security.</p>

                    <h6 class="title">Contact & Support</h6>
                    <p>If you have any questions or need support, feel free to reach out via our <a href="/contact">Contact Page</a>. Our team is here to help you with anything you need.</p>

                    <h6 class="title">Stay Connected</h6>
                    <p>Follow us on social media or subscribe to our newsletter for updates, tips, and community highlights. We look forward to having you be part of our growing community.</p>',
                    ],
                    [
                        'lang_code'   => 'hi',
                        'title'       => "कस्टम पेज",
                        'description' => '<h2 class="title">हमारी वेबसाइट में आपका स्वागत है</h2>
                            <p>हमारी वेबसाइट पर आने के लिए धन्यवाद। हम अपने उपयोगकर्ताओं को गुणवत्तापूर्ण सामग्री और सेवाएं प्रदान करने के लिए प्रतिबद्ध हैं। यह पृष्ठ हमारे प्लेटफ़ॉर्म से संबंधित प्रमुख जानकारी प्रदान करता है जो आपके लिए सहायक या सूचनात्मक हो सकती है।</p>
                
                            <h6 class="title">हम कौन हैं</h6>
                            <p>हम एक समर्पित टीम हैं जो अपने प्लेटफ़ॉर्म के माध्यम से सर्वोत्तम ऑनलाइन अनुभव प्रदान करने पर केंद्रित है। चाहे आप सामग्री ब्राउज़ कर रहे हों, खरीदारी कर रहे हों, सीख रहे हों या बस एक्सप्लोर कर रहे हों — हम आपकी सेवा के लिए हैं।</p>
                
                            <h6 class="title">हमारा मिशन</h6>
                            <p>हमारा मिशन उपयोगकर्ता-केंद्रित और मूल्यवान सेवाएं प्रदान करना है जो ऑनलाइन अनुभव को सरल, सुरक्षित और आनंददायक बनाएं। हम उपयोगकर्ता प्रतिक्रिया के आधार पर लगातार नवाचार और सुधार के लिए प्रयासरत हैं।</p>
                
                            <h6 class="title">सामग्री दिशानिर्देश</h6>
                            <p>इस साइट की सभी सामग्री को प्रासंगिकता, गुणवत्ता और सभी उपयोगकर्ताओं के प्रति सम्मान सुनिश्चित करने के लिए सावधानीपूर्वक चुना गया है। हम अपेक्षा करते हैं कि आगंतुक और सदस्य सम्मानजनक तरीके से व्यवहार करें और हमारे सामुदायिक मानकों का पालन करें।</p>
                
                            <h6 class="title">उपयोगकर्ता खाते</h6>
                            <p>पंजीकृत उपयोगकर्ता अपनी प्रोफ़ाइल प्रबंधित कर सकते हैं, वैयक्तिकृत सामग्री देख सकते हैं और विशेष सुविधाओं का उपयोग कर सकते हैं। हम आपकी गोपनीयता को महत्व देते हैं और आपके डेटा को अत्यंत सावधानी और सुरक्षा के साथ संभालते हैं।</p>
                
                            <h6 class="title">संपर्क और सहायता</h6>
                            <p>यदि आपके कोई प्रश्न हैं या सहायता चाहिए, तो कृपया हमारे <a href="/contact">संपर्क पृष्ठ</a> के माध्यम से हमसे संपर्क करें। हमारी टीम आपकी मदद के लिए हमेशा उपलब्ध है।</p>
                
                            <h6 class="title">जुड़े रहें</h6>
                            <p>अपडेट, सुझाव और समुदाय की झलकियों के लिए हमें सोशल मीडिया पर फॉलो करें या हमारे न्यूज़लेटर की सदस्यता लें। हम आपको हमारे बढ़ते समुदाय का हिस्सा बनने के लिए उत्सुक हैं।</p>',
                    ],
                    [
                        'lang_code'   => 'ar',
                        'title'       => "صفحة مخصصة",
                        'description' => '<h2 class="title">مرحبًا بكم في موقعنا</h2>
                            <p>شكرًا لزيارتكم لموقعنا. نحن ملتزمون بتقديم محتوى وخدمات عالية الجودة لمستخدمينا، وتعرض هذه الصفحة معلومات رئيسية قد تجدونها مفيدة أو مهمة حول منصتنا.</p>
                
                            <h6 class="title">من نحن</h6>
                            <p>نحن فريق شغوف يركز على تقديم أفضل تجربة إلكترونية من خلال منصتنا. سواء كنت تتصفح المحتوى، تتسوق، تتعلم، أو تستكشف — فنحن هنا لخدمتك.</p>
                
                            <h6 class="title">مهمتنا</h6>
                            <p>مهمتنا هي إنشاء خدمات قيّمة ومتمحورة حول المستخدم لجعل التجارب الإلكترونية سلسة وآمنة وممتعة. نحن نسعى باستمرار للابتكار والتحسين بناءً على ملاحظات المستخدمين.</p>
                
                            <h6 class="title">إرشادات المحتوى</h6>
                            <p>يتم اختيار جميع المحتويات على هذا الموقع بعناية لضمان ملاءمتها وجودتها واحترامها لجميع المستخدمين. نتوقع من الزوار والأعضاء التفاعل باحترام واتباع معايير المجتمع الخاصة بنا.</p>
                
                            <h6 class="title">حسابات المستخدمين</h6>
                            <p>يمكن للمستخدمين المسجلين إدارة ملفاتهم الشخصية، وعرض المحتوى المخصص لهم، والوصول إلى ميزات حصرية. نحن نحترم خصوصيتكم ونتعامل مع بياناتكم بأقصى درجات الحذر والأمان.</p>
                
                            <h6 class="title">الاتصال والدعم</h6>
                            <p>إذا كان لديكم أي استفسارات أو تحتاجون إلى دعم، فلا تترددوا في التواصل معنا عبر <a href="/contact">صفحة الاتصال</a>. فريقنا هنا لمساعدتكم في كل ما تحتاجونه.</p>
                
                            <h6 class="title">ابق على تواصل</h6>
                            <p>تابعونا على وسائل التواصل الاجتماعي أو اشتركوا في النشرة الإخبارية للحصول على التحديثات والنصائح وأبرز أخبار المجتمع. نتطلع إلى أن تكونوا جزءًا من مجتمعنا المتنامي.</p>',
                    ],
                ],
            ],
        ];

        foreach ($pages as $data) {
            $page = new CustomizeablePage();
            $page->slug = $data['slug'];
            if ($page->save()) {
                foreach ($data['translations'] as $translation) {
                    CustomizablePageTranslation::create([
                        'customizeable_page_id' => $page->id,
                        'lang_code'             => $translation['lang_code'],
                        'title'                 => $translation['title'],
                        'description'           => $translation['description']
                    ]);
                }
            }
        }

        //about us page
        $aboutUs = new AboutUsPage();
        $aboutUs->image = 'uploads/website-images/about-us.webp';
        $aboutUs->save();

        //error us page
        $error_page = new ErrorPage();
        $error_page->image = 'uploads/website-images/error-page.webp';
        $error_page->save();

        //Select Category Page
        $product_type = new ProductTypePage();
        $product_type->image = 'uploads/website-images/product-type-page.webp';
        $product_type->save();


        //become author page
        $become_author_page = new BecomeAuthorPage();
        $become_author_page->item_one_image = 'uploads/website-images/become_author-icon-1.webp';
        $become_author_page->item_two_image = 'uploads/website-images/become_author-icon-2.webp';
        $become_author_page->item_three_image = 'uploads/website-images/become_author-icon-3.webp';
        $become_author_page->item_four_image = 'uploads/website-images/become_author-icon-4.webp';
        $become_author_page->image = 'uploads/website-images/become_author.webp';
        $become_author_page->save();

        $languages = allLanguages();
        foreach ($languages as $language) {
            //about us page
            $translationModel = new AboutUsPageTranslation();
            $translationModel->lang_code = $language->code;
            $translationModel->about_us_page_id = $aboutUs->id;
            $translationModel->title = "We’re Confident You’d [Feel Business] Success.";
            $translationModel->description = "<p>What if you had access to an advisor who can provide specialist advice to help your hospitality business grow? An expert accountant you don’t just see once a year at tax time.</p>
            <p>How about a team of book keepers that are always on hand to support your business and understand the need for ongoing support not just offer window of availability each week?</p>";
            $translationModel->save();

            //error page
            $translationModel = new ErrorPageTranslation();
            $translationModel->lang_code = $language->code;
            $translationModel->error_page_id = $error_page->id;
            $translationModel->title = "Sorry, Page Not Found.";
            $translationModel->button_text = "Go to Home";
            $translationModel->save();

            //Select Category Page
            $translationModel = new ProductTypePageTranslation();
            $translationModel->lang_code = $language->code;
            $translationModel->product_type_page_id = $product_type->id;
            $translationModel->title = "Need help selecting a category?";
            $translationModel->description = "A great way to start is by browsing through our categories to see what other authors are selling.";
            $translationModel->save();



            //become author page
            $translationModel = new BecomeAuthorPageTranslation();
            $translationModel->lang_code = $language->code;
            $translationModel->become_author_page_id = $become_author_page->id;
            $translationModel->item_one_title = "3 Million Members";
            $translationModel->item_two_title = "Easy Approved System";
            $translationModel->item_three_title = "All Payout System";
            $translationModel->item_four_title = "Community Support";
            $translationModel->top_title = "Sell your Products with Our Digital Marketplace";
            $translationModel->title = "We’re Confident You’d [Feel Business] Success.";
            $translationModel->description = "<p>What if you had access to an advisor who can provide specialist advice to help your hospitality business grow? An expert accountant you don’t just see once a year at tax time.</p>
            <p>How about a team of book keepers that are always on hand to support your business and understand the need for ongoing support not just offer window of availability each week?</p>";
            $translationModel->save();
        }
    }
}