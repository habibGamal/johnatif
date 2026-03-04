import Navigation from "@/Components/Navigation";
import Footer from "@/Components/Footer";
import AnimatedBackground from "@/Components/AnimatedBackground";
import WhatsAppFloat from "@/Components/WhatsAppFloat";
import { Button } from "@/Components/ui/button";
import { Card, CardContent } from "@/Components/ui/card";
import { Badge } from "@/Components/ui/badge";
import { useTranslation } from 'react-i18next';
import { ExternalLink, User } from "lucide-react";
import { Link } from '@inertiajs/react';

interface BlogPost {
  id: number;
  title: string;
  description: string;
  category: string;
  image: string;
  tags: string[];
  results: string;
  is_featured: boolean;
}

interface BlogProps {
  blogPosts?: BlogPost[];
  featuredItems?: BlogPost[];
}

const Blog = ({ blogPosts: databaseItems = [], featuredItems = [] }: BlogProps) => {
  const { t } = useTranslation();

  // Fallback blog posts if no database data
  const fallbackItems = [
    {
      id: 1,
      title: "The Future of Digital Marketing",
      category: t('blogPage.filters.branding'),
      image: "https://images.unsplash.com/photo-1611224923853-80b023f02d71?w=600&h=400&fit=crop",
      description: "Exploring the latest trends and technologies shaping digital marketing",
      tags: ["SEO", "Social Media", "Analytics"],
      results: "Comprehensive guide to modern marketing strategies",
      is_featured: true,
    },
    {
      id: 2,
      title: "Building Sustainable Brands",
      category: t('blogPage.filters.socialMedia'),
      image: "https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=600&h=400&fit=crop",
      description: "How eco-conscious branding is reshaping consumer behavior",
      tags: ["Sustainability", "Brand Strategy", "Consumer Psychology"],
      results: "Insights into environmentally conscious branding",
      is_featured: false,
    },
    {
      id: 3,
      title: "Web Design Trends 2025",
      category: t('blogPage.filters.webDesign'),
      image: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop",
      description: "Latest design trends and user experience innovations",
      tags: ["UI/UX", "Responsive Design", "Accessibility"],
      results: "Complete guide to modern web design",
      is_featured: true,
    },
    {
      id: 4,
      title: "Content Marketing Mastery",
      category: t('blogPage.filters.advertising'),
      image: "https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=600&h=400&fit=crop",
      description: "Strategies for creating engaging content that converts",
      tags: ["Content Strategy", "Storytelling", "Conversion Optimization"],
      results: "Comprehensive content marketing framework",
      is_featured: false,
    },
    {
      id: 5,
      title: "Social Media Analytics Deep Dive",
      category: t('blogPage.filters.content'),
      image: "https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=600&h=400&fit=crop",
      description: "Understanding metrics that matter for social media success",
      tags: ["Analytics", "Social Media", "Data Analysis"],
      results: "Expert guide to social media measurement",
      is_featured: false,
    },
    {
      id: 6,
      title: "SEO Best Practices Guide",
      category: "SEO",
      image: "https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=400&fit=crop",
      description: "Comprehensive guide to search engine optimization",
      tags: ["Technical SEO", "Content Optimization", "Link Building"],
      results: "Complete SEO methodology and best practices",
      is_featured: true,
    },
  ];

  const blogPosts = databaseItems.length > 0 ? databaseItems : fallbackItems;

  const categories = [
    t('blogPage.filters.all'),
    t('blogPage.filters.branding'),
    t('blogPage.filters.socialMedia'),
    t('blogPage.filters.webDesign'),
    t('blogPage.filters.advertising'),
    t('blogPage.filters.content'),
    t('blogPage.filters.graphics')
  ];

  return (
    <div className="min-h-screen relative">
      <AnimatedBackground />
      <Navigation />

      {/* Hero Section */}
      <section className="pt-24 pb-16 px-4 relative z-10">
        <div className="max-w-7xl mx-auto text-center">
          <h1 className="text-5xl md:text-6xl font-bold mb-6 animate-fade-in">
            {t('blogPage.hero.title')} <span className="text-gradient">{t('blogPage.hero.highlight')}</span>
          </h1>
          <p className="text-xl text-muted-foreground max-w-3xl mx-auto mb-8 animate-fade-in">
            {t('blogPage.hero.description')}
          </p>
        </div>
      </section>

      {/* Filter Buttons */}
      <section className="pb-16 px-4">
        <div className="max-w-7xl mx-auto">
          <div className="flex flex-wrap justify-center gap-4 mb-12">
            {categories.map((category) => (
              <Button
                key={category}
                variant={category === t('blogPage.filters.all') ? "default" : "outline"}
                className="px-6 py-2"
              >
                {category}
              </Button>
            ))}
          </div>
        </div>
      </section>

      {/* Blog Posts Grid */}
      <section className="pb-16 px-4">
        <div className="max-w-7xl mx-auto">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {blogPosts.map((item) => (
              <Card key={item.id} className="card-hover overflow-hidden group">
                <div className="relative overflow-hidden">
                  <img
                    src={item.image}
                    alt={item.title}
                    className="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110"
                  />
                  <div className="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                  </div>
                </div>
                <CardContent className="p-6">
                  <div className="flex items-center justify-between mb-3">
                    <Badge variant="secondary">{item.category}</Badge>
                  </div>
                  <h3 className="text-xl font-semibold mb-3">{item.title}</h3>
                  <p className="text-muted-foreground mb-4">{item.description}</p>
                  <div className="flex flex-wrap gap-2 mb-4">
                    {item.tags.map((tag, index) => (
                      <Badge key={index} variant="outline" className="text-xs">
                        {tag}
                      </Badge>
                    ))}
                  </div>
                  <div className="pt-4 border-t">
                    <div className="flex items-center justify-between">
                      <p className="text-sm font-medium text-primary">{item.results}</p>
                      <Link href={`/blog/${item.id}`}>
                        <Button variant="outline" size="sm" className="ml-2">
                          {t('blog.viewCaseStudy')}
                        </Button>
                      </Link>
                    </div>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      </section>

      {/* Featured Projects */}
      <section className="py-16 px-4 bg-secondary">
        <div className="max-w-7xl mx-auto">
          <div className="text-center mb-12">
            <h2 className="text-4xl font-bold mb-4">{t('blogPage.featured.title')}</h2>
            <p className="text-xl text-muted-foreground max-w-2xl mx-auto">
              {t('blogPage.featured.description')}
            </p>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
            <div className="animate-slide-up">
              <img
                src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop"
                alt="TechFlow case study"
                className="rounded-lg shadow-lg"
              />
            </div>
            <div className="animate-fade-in">
              <Badge className="mb-4">{t('blogPage.featured.badge')}</Badge>
              <h3 className="text-3xl font-bold mb-4">{t('blogPage.featured.caseTitle')}</h3>
              <p className="text-lg text-muted-foreground mb-6">
                {t('blogPage.featured.caseDescription')}
              </p>
              <div className="grid grid-cols-2 gap-6 mb-6">
                <div>
                  <div className="text-2xl font-bold text-primary">40%</div>
                  <div className="text-muted-foreground">{t('blogPage.featured.metric1')}</div>
                </div>
                <div>
                  <div className="text-2xl font-bold text-primary">60%</div>
                  <div className="text-muted-foreground">{t('blogPage.featured.metric2')}</div>
                </div>
              </div>
              <Link href="/contact">
                <Button className="btn-gradient">
                  {t('contactPage.cta.primaryButton')}
                </Button>
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* Client Testimonials */}
      <section className="py-16 px-4">
        <div className="max-w-7xl mx-auto">
          <div className="text-center mb-12">
            <h2 className="text-4xl font-bold mb-4">{t('blogPage.testimonials.title')}</h2>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <Card className="p-6">
              <CardContent>
                <p className="text-muted-foreground mb-4">
                  {t('blogPage.testimonials.testimonial1.quote')}
                </p>
                <div className="flex items-center space-x-4 rtl:space-x-reverse">
                  <div className="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                    <User className="w-6 h-6 text-primary" />
                  </div>
                  <div>
                    <div className="font-semibold">{t('blogPage.testimonials.testimonial1.name')}</div>
                    <div className="text-sm text-muted-foreground">{t('blogPage.testimonials.testimonial1.title')}</div>
                  </div>
                </div>
              </CardContent>
            </Card>
            <Card className="p-6">
              <CardContent>
                <p className="text-muted-foreground mb-4">
                  {t('blogPage.testimonials.testimonial2.quote')}
                </p>
                <div className="flex items-center space-x-4 rtl:space-x-reverse">
                  <div className="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                    <User className="w-6 h-6 text-primary" />
                  </div>
                  <div>
                    <div className="font-semibold">{t('blogPage.testimonials.testimonial2.name')}</div>
                    <div className="text-sm text-muted-foreground">{t('blogPage.testimonials.testimonial2.title')}</div>
                  </div>
                </div>
              </CardContent>
            </Card>
            <Card className="p-6">
              <CardContent>
                <p className="text-muted-foreground mb-4">
                  {t('blogPage.testimonials.testimonial3.quote')}
                </p>
                <div className="flex items-center space-x-4 rtl:space-x-reverse">
                  <div className="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                    <User className="w-6 h-6 text-primary" />
                  </div>
                  <div>
                    <div className="font-semibold">{t('blogPage.testimonials.testimonial3.name')}</div>
                    <div className="text-sm text-muted-foreground">{t('blogPage.testimonials.testimonial3.title')}</div>
                  </div>
                </div>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-16 px-4 bg-secondary">
        <div className="max-w-4xl mx-auto text-center">
          <h2 className="text-4xl font-bold mb-6">{t('blogPage.cta.title')}</h2>
          <p className="text-xl text-muted-foreground mb-8">
            {t('blogPage.cta.description')}
          </p>
          <Link href="/contact">
            <Button className="btn-gradient text-lg px-8 py-4">
              {t('blogPage.cta.button')}
            </Button>
          </Link>
        </div>
      </section>

      <Footer />
      <WhatsAppFloat />
    </div>
  );
};

export default Blog;
