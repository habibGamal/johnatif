import Navigation from "@/Components/Navigation";
import Footer from "@/Components/Footer";
import AnimatedBackground from "@/Components/AnimatedBackground";
import WhatsAppFloat from "@/Components/WhatsAppFloat";
import { Button } from "@/Components/ui/button";
import { Card, CardContent } from "@/Components/ui/card";
import { Badge } from "@/Components/ui/badge";
import { useTranslation } from "react-i18next";
import { ArrowLeft, Calendar, Clock, Share2, User } from "lucide-react";
import { Head, Link } from "@inertiajs/react";

interface BlogPost {
    id: number;
    title: string;
    description: string;
    content: string;
    category: string;
    image: string;
    tags: string[];
    results: string;
    is_featured: boolean;
    created_at?: string;
    updated_at?: string;
}

interface BlogPostProps {
    blogPost: BlogPost;
}

const BlogPost = ({ blogPost }: BlogPostProps) => {
    const { t } = useTranslation();

    return (
        <div className="min-h-screen relative">
            <Head>
                <title>{blogPost.title}</title>
                <meta name="description" content={blogPost.description} />
                {blogPost.tags?.length > 0 && (
                    <meta name="keywords" content={blogPost.tags.join(", ")} />
                )}
                <meta property="og:title" content={blogPost.title} />
                <meta property="og:description" content={blogPost.description} />
                {blogPost.image && <meta property="og:image" content={blogPost.image} />}
                <meta name="twitter:card" content={blogPost.image ? "summary_large_image" : "summary"} />
            </Head>
            <AnimatedBackground />
            <Navigation />

            {/* Back to Blog Link */}
            <section className="pt-24 pb-8 px-4 relative z-10">
                <div className="max-w-4xl mx-auto">
                    <Link
                        href="/blog"
                        className="inline-flex items-center text-primary hover:text-primary/80 transition-colors mb-6"
                    >
                        <ArrowLeft className="h-4 w-4 mr-2" />
                        {t("blog.backToBlog", "Back to Blog")}
                    </Link>
                </div>
            </section>

            {/* Hero Section */}
            <section className="pb-16 px-4 relative z-10">
                <div className="max-w-4xl mx-auto">
                    <div className="text-center mb-8">
                        <Badge className="mb-4">{blogPost.category}</Badge>
                        <h1 className="text-4xl md:text-5xl font-bold mb-6 animate-fade-in">
                            {blogPost.title}
                        </h1>
                        <p className="text-xl text-muted-foreground max-w-3xl mx-auto mb-8 animate-fade-in">
                            {blogPost.description}
                        </p>

                        {/* Meta Information */}
                        <div className="flex items-center justify-center space-x-6 text-sm text-muted-foreground mb-8">
                            <div className="flex items-center">
                                <Calendar className="h-4 w-4 mr-1" />
                                {blogPost.created_at
                                    ? new Date(
                                          blogPost.created_at
                                      ).toLocaleDateString()
                                    : new Date().toLocaleDateString()}
                            </div>
                            <div className="flex items-center">
                                <Clock className="h-4 w-4 mr-1" />
                                {Math.max(
                                    2,
                                    Math.ceil(blogPost.description.length / 200)
                                )}{" "}
                                {t("blogPost.minRead")}
                            </div>
                            <div className="flex items-center">
                                <User className="h-4 w-4 mr-1" />
                                {t("blogPost.author")}
                            </div>
                        </div>

                        {/* Tags */}
                        <div className="flex flex-wrap gap-2 justify-center mb-8">
                            {blogPost.tags.map((tag, index) => (
                                <Badge
                                    key={index}
                                    variant="outline"
                                    className="text-xs"
                                >
                                    {tag}
                                </Badge>
                            ))}
                        </div>
                    </div>

                    {/* Featured Image */}
                    <div className="relative overflow-hidden rounded-2xl mb-12">
                        <img
                            src={blogPost.image}
                            alt={blogPost.title}
                            className="w-full h-64 md:h-96 object-cover"
                        />
                        <div className="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
            </section>

            {/* Article Content */}
            <section className="pb-16 px-4 relative z-10">
                <div className="max-w-4xl mx-auto">
                    <Card className="p-8 md:p-12">
                        <CardContent className="p-0 dark">
                            <div className="prose prose-lg dark:prose-invert max-w-none">
                                <div
                                    className="blog-content"
                                    dangerouslySetInnerHTML={{
                                        __html: blogPost.content,
                                    }}
                                />
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </section>

            {/* CTA Section */}
            <section className="pb-16 px-4 relative z-10">
                <div className="max-w-4xl mx-auto">
                    <Card className="bg-gradient-to-r from-primary/10 to-accent/10 border-primary/20">
                        <CardContent className="p-8 text-center">
                            <h3 className="text-2xl font-bold mb-4">
                                {t("blogPost.ctaTitle")}
                            </h3>
                            <p className="text-muted-foreground mb-6 max-w-2xl mx-auto">
                                {t("blogPost.ctaSubtitle")}
                            </p>
                            <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                <Link href="/contact">
                                    <Button className="btn-gradient">
                                        {t("blogPost.getStarted")}
                                    </Button>
                                </Link>
                                <Link href="/blog">
                                    <Button variant="outline">
                                        {t("blogPost.readMore")}
                                    </Button>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </section>

            <Footer />
            <WhatsAppFloat />
        </div>
    );
};

export default BlogPost;
