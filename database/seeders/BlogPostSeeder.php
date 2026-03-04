<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogPosts = [
            [
                'title' => [
                    'en' => 'The Future of Digital Marketing',
                    'ar' => 'مستقبل التسويق الرقمي'
                ],
                'description' => [
                    'en' => 'Exploring the latest trends and technologies shaping digital marketing',
                    'ar' => 'استكشاف أحدث الاتجاهات والتقنيات التي تشكل التسويق الرقمي'
                ],
                'content' => [
                    'en' => '<h2>The Digital Revolution</h2><p>Digital marketing continues to evolve at breakneck speed. From AI-powered personalization to voice search optimization, businesses must stay ahead of emerging trends to remain competitive.</p><h3>Key Trends to Watch</h3><ul><li><strong>Artificial Intelligence Integration:</strong> AI is revolutionizing how we understand and engage with customers.</li><li><strong>Privacy-First Marketing:</strong> With increased data protection regulations, marketers are adapting strategies.</li><li><strong>Video Content Dominance:</strong> Short-form video content continues to drive engagement across platforms.</li></ul><p>The future belongs to brands that can seamlessly blend technology with authentic human connection.</p>',
                    'ar' => '<h2>الثورة الرقمية</h2><p>يستمر التسويق الرقمي في التطور بسرعة مذهلة. من التخصيص المدعوم بالذكاء الاصطناعي إلى تحسين البحث الصوتي، يجب على الشركات البقاء في المقدمة للبقاء قادرة على المنافسة.</p><h3>الاتجاهات الرئيسية للمراقبة</h3><ul><li><strong>تكامل الذكاء الاصطناعي:</strong> الذكاء الاصطناعي يثور كيف نفهم ونتفاعل مع العملاء.</li><li><strong>التسويق الذي يركز على الخصوصية:</strong> مع زيادة لوائح حماية البيانات، يتكيف المسوقون مع الاستراتيجيات.</li><li><strong>هيمنة المحتوى المرئي:</strong> المحتوى المرئي قصير المدى يستمر في قيادة المشاركة عبر المنصات.</li></ul><p>المستقبل ينتمي للعلامات التجارية التي يمكنها دمج التكنولوجيا مع الاتصال الإنساني الأصيل بسلاسة.</p>'
                ],
                'category' => [
                    'en' => 'Digital Marketing',
                    'ar' => 'التسويق الرقمي'
                ],
                'image_url' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?w=600&h=400&fit=crop',
                'tags' => ['SEO', 'Social Media', 'Analytics'],
                'results' => [
                    'en' => 'Comprehensive guide to modern marketing strategies',
                    'ar' => 'دليل شامل لاستراتيجيات التسويق الحديثة'
                ],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => [
                    'en' => 'Building Sustainable Brands',
                    'ar' => 'بناء العلامات التجارية المستدامة'
                ],
                'description' => [
                    'en' => 'How eco-conscious branding is reshaping consumer behavior',
                    'ar' => 'كيف تعيد الهوية التجارية الواعية بيئياً تشكيل سلوك المستهلك'
                ],
                'content' => [
                    'en' => '<h2>The Rise of Conscious Consumerism</h2><p>Today\'s consumers are more environmentally aware than ever before. They actively seek brands that align with their values and demonstrate genuine commitment to sustainability.</p><h3>Building Authentic Sustainable Brands</h3><p>Successful sustainable branding goes beyond green marketing. It requires:</p><ul><li>Transparent supply chain practices</li><li>Measurable environmental impact reductions</li><li>Community engagement and social responsibility</li><li>Long-term commitment to sustainable practices</li></ul><blockquote><p>"Sustainability is no longer a nice-to-have; it\'s a business imperative that drives customer loyalty and brand differentiation."</p></blockquote>',
                    'ar' => '<h2>صعود الاستهلاك الواعي</h2><p>المستهلكون اليوم أكثر وعياً بيئياً من أي وقت مضى. يبحثون بنشاط عن العلامات التجارية التي تتماشى مع قيمهم وتظهر التزاماً حقيقياً بالاستدامة.</p><h3>بناء علامات تجارية مستدامة أصيلة</h3><p>نجح التسويق المستدام يتجاوز التسويق الأخضر. يتطلب:</p><ul><li>ممارسات شفافة لسلسلة التوريد</li><li>تخفيضات قابلة للقياس في التأثير البيئي</li><li>مشاركة المجتمع والمسؤولية الاجتماعية</li><li>التزام طويل الأمد بالممارسات المستدامة</li></ul><blockquote><p>"الاستدامة لم تعد رفاهية؛ إنها ضرورة تجارية تدفع ولاء العملاء وتمايز العلامة التجارية."</p></blockquote>'
                ],
                'category' => [
                    'en' => 'Branding',
                    'ar' => 'الهوية التجارية'
                ],
                'image_url' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=600&h=400&fit=crop',
                'tags' => ['Sustainability', 'Brand Strategy', 'Consumer Psychology'],
                'results' => [
                    'en' => 'Insights into environmentally conscious branding',
                    'ar' => 'رؤى حول الهوية التجارية الواعية بيئياً'
                ],
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'title' => [
                    'en' => 'Web Design Trends 2025',
                    'ar' => 'اتجاهات تصميم الويب 2025'
                ],
                'description' => [
                    'en' => 'Latest design trends and user experience innovations',
                    'ar' => 'أحدث اتجاهات التصميم وابتكارات تجربة المستخدم'
                ],
                'content' => [
                    'en' => '<h2>Design Trends Shaping 2025</h2><p>Web design continues to evolve, driven by technological advances and changing user expectations. Here are the key trends defining modern web experiences.</p><h3>Accessibility-First Design</h3><p>Universal design principles are becoming standard practice, ensuring websites work for users of all abilities.</p><h3>Minimalist Aesthetics</h3><p>Clean, uncluttered interfaces with purposeful white space continue to dominate, improving both usability and loading speeds.</p><h3>Micro-Interactions</h3><p>Subtle animations and feedback mechanisms enhance user engagement without overwhelming the experience.</p><p>The most successful websites in 2025 will be those that prioritize user needs while embracing innovative design solutions.</p>',
                    'ar' => '<h2>اتجاهات التصميم التي تشكل 2025</h2><p>يستمر تصميم الويب في التطور، مدفوعاً بالتقدم التكنولوجي وتغير توقعات المستخدمين. إليك الاتجاهات الرئيسية التي تحدد تجارب الويب الحديثة.</p><h3>التصميم الذي يركز على إمكانية الوصول</h3><p>مبادئ التصميم الشامل تصبح ممارسة معيارية، مما يضمن عمل المواقع لجميع المستخدمين من جميع القدرات.</p><h3>الجماليات البسيطة</h3><p>الواجهات النظيفة وغير المزدحمة مع المساحات البيضاء الهادفة تستمر في الهيمنة، مما يحسن كلاً من سهولة الاستخدام وسرعات التحميل.</p><h3>التفاعلات الدقيقة</h3><p>الرسوم المتحركة الدقيقة وآليات التغذية الراجعة تعزز مشاركة المستخدم دون إرهاق التجربة.</p><p>المواقع الأكثر نجاحاً في 2025 ستكون تلك التي تعطي الأولوية لاحتياجات المستخدم بينما تتبنى حلول التصميم المبتكرة.</p>'
                ],
                'category' => [
                    'en' => 'Web Design',
                    'ar' => 'تصميم الويب'
                ],
                'image_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
                'tags' => ['UI/UX', 'Responsive Design', 'Accessibility'],
                'results' => [
                    'en' => 'Complete guide to modern web design',
                    'ar' => 'دليل كامل لتصميم الويب الحديث'
                ],
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => [
                    'en' => 'Content Marketing Mastery',
                    'ar' => 'إتقان تسويق المحتوى'
                ],
                'description' => [
                    'en' => 'Strategies for creating engaging content that converts',
                    'ar' => 'استراتيجيات لإنشاء محتوى جذاب يحقق التحويل'
                ],
                'category' => [
                    'en' => 'Content Marketing',
                    'ar' => 'تسويق المحتوى'
                ],
                'image_url' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=600&h=400&fit=crop',
                'tags' => ['Content Strategy', 'Storytelling', 'Conversion Optimization'],
                'results' => [
                    'en' => 'Comprehensive content marketing framework',
                    'ar' => 'إطار عمل شامل لتسويق المحتوى'
                ],
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($blogPosts as $item) {
            \App\Models\BlogPost::create($item);
        }
    }
}
