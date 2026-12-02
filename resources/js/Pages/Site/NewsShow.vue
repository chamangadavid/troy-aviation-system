<script setup>
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'

import Header from '@/Components/Header.vue'
import AppFooter from '@/Components/AppFooter.vue'

const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
    relatedNews: {
        type: Array,
        default: () => [],
    },
})

const formatDate = (date) => {
    if (!date) return 'Recently published'

    return new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    })
}

const featuredImage = computed(() => {
    return props.article.image_url || '/assets/news/news-01.png'
})

const articleDate = computed(() => {
    return formatDate(
        props.article.published_at || props.article.created_at
    )
})
</script>

<template>

    <Head :title="`${article.title} | Troy Aviation`">
        <meta name="description" :content="article.excerpt || article.title" />
    </Head>

    <Header />

    <main class="news-article-page">

        <!-- Article Hero -->
        <section class="article-hero" :style="{
            '--article-hero-image': `url('${featuredImage}')`
        }">
            <div class="article-hero-overlay"></div>

            <div class="article-hero-content">
                <Link href="/news" class="back-to-news">
                    <span>←</span> Back to News
                </Link>

                <div class="article-category">
                    {{ article.category || 'Aviation News' }}
                </div>

                <h1 class="article-title">{{ article.title }}</h1>

                <div class="article-meta">
                    <span>📅 {{ articleDate }}</span>

                    <span v-if="article.label">
                        {{ article.label }}
                    </span>
                </div>
            </div>
        </section>

        <!-- Main Article -->
        <section class="article-container">
            <div class="article-main">

                <div class="featured-image-wrapper">
                    <img :src="featuredImage" :alt="article.title" class="featured-image"
                        @error="$event.target.src = '/assets/news/news-01.png'" />
                </div>

                <div class="article-body">

                    <p v-if="article.excerpt" class="article-excerpt">
                        {{ article.excerpt }}
                    </p>

                    <div class="article-content" v-html="article.content"></div>

                </div>

                <div class="article-bottom">
                    <Link href="/news" class="back-button">
                        ← Back to All News
                    </Link>
                </div>
            </div>
        </section>

        <!-- Related News -->
        <section v-if="relatedNews.length" class="related-news-section">
            <div class="related-news-container">

                <div class="section-heading">
                    <span class="section-label">KEEP READING</span>

                    <h2>Related News</h2>

                    <p>
                        Discover more updates and developments
                        from the aviation industry.
                    </p>
                </div>

                <div class="related-news-grid">

                    <article v-for="item in relatedNews" :key="item.id" class="related-news-card">
                        <Link :href="`/news/${item.slug}`" class="related-image-link">
                            <img :src="item.image_url || '/assets/news/news-01.png'" :alt="item.title"
                                class="related-image" @error="$event.target.src = '/assets/news/news-01.png'" />
                        </Link>

                        <div class="related-card-content">

                            <div class="related-meta">
                                <span>
                                    {{ item.category || 'Aviation' }}
                                </span>

                                <span>
                                    {{
                                        formatDate(
                                            item.published_at || item.created_at
                                        )
                                    }}
                                </span>
                            </div>

                            <h3>
                                <Link :href="`/news/${item.slug}`">
                                    {{ item.title }}
                                </Link>
                            </h3>

                            <p>
                                {{ item.excerpt }}
                            </p>

                            <Link :href="`/news/${item.slug}`" class="related-read-more">
                                Read Article <span>→</span>
                            </Link>

                        </div>
                    </article>

                </div>
            </div>
        </section>

    </main>

    <AppFooter />
</template>

<style scoped>
.news-article-page {
    background: #ffffff;
    color: #183247;
}

/* Hero */
.article-hero {
    position: relative;
    min-height: 590px;
    display: flex;
    align-items: center;
    padding: 90px 8%;
    overflow: hidden;

    background-color: #00213b;
    background-image:
        linear-gradient(90deg,
            rgba(0, 25, 45, 0.92) 0%,
            rgba(0, 45, 75, 0.72) 55%,
            rgba(0, 45, 75, 0.35) 100%),
        var(--article-hero-image);

    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

.article-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg,
            rgba(0, 25, 45, 0.25),
            transparent);
}

.article-hero-content {
    position: relative;
    z-index: 1;
    max-width: 1050px;
    width: 100%;
    margin: 0 auto;
    color: #ffffff;
}




/* .back-to-news {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #ffffff;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 35px;
    transition: 0.3s ease;
}

.back-to-news:hover {
    color: #60c1e5;
} */

.back-to-news {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #ffffff;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 35px;
    transition: 0.3s ease;
}

.back-to-news:hover {
    color: #ffffff;
}

.article-hero h1,
.article-title {
    max-width: 900px;
    color: #ffffff !important;
    font-size: clamp(30px, 5vw, 52px);
    line-height: 1.15;
    font-weight: 800;
    margin: 0 0 25px;
}

.article-category {
    display: inline-block;
    padding: 8px 16px;
    background: #abddf0;
    color: #003a60;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 18px;
}

.article-hero h1 {
    max-width: 900px;
    font-size: clamp(30px, 5vw, 52px);
    line-height: 1.15;
    font-weight: 800;
    margin: 0 0 25px;
}

.article-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 22px;
    font-size: 14px;
    color: #e0edf5;
}

/* Article */
.article-container {
    max-width: 1050px;
    margin: 0 auto;
    padding: 65px 25px 80px;
}

.article-main {
    width: 100%;
}

.featured-image-wrapper {
    width: 100%;
    height: 480px;
    overflow: hidden;
    border-radius: 12px;
    background: #edf3f7;
    margin-bottom: 42px;
}

.featured-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.article-body {
    max-width: 850px;
    margin: 0 auto;
}

.article-excerpt {
    color: #36566e;
    font-size: 21px;
    line-height: 1.7;
    font-weight: 600;
    padding-left: 22px;
    border-left: 4px solid #60c1e5;
    margin-bottom: 35px;
}

.article-content {
    color: #40596c;
    font-size: 17px;
    line-height: 1.9;
    overflow-wrap: anywhere;
}

.article-content :deep(h1),
.article-content :deep(h2),
.article-content :deep(h3) {
    color: #003b63;
    font-weight: 800;
    line-height: 1.35;
    margin: 35px 0 15px;
}

.article-content :deep(p) {
    margin-bottom: 22px;
}

.article-content :deep(ul),
.article-content :deep(ol) {
    padding-left: 25px;
    margin: 20px 0;
}

.article-content :deep(li) {
    margin-bottom: 10px;
}

.article-content :deep(img) {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 25px 0;
}

.article-content :deep(a) {
    color: #0077b8;
    text-decoration: underline;
}

.article-bottom {
    max-width: 850px;
    margin: 45px auto 0;
    padding-top: 25px;
    border-top: 1px solid #e3ebf0;
}

.back-button {
    display: inline-block;
    padding: 13px 22px;
    color: #ffffff;
    background: #005a9c;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    transition: 0.3s ease;
}

.back-button:hover {
    background: #003d6b;
}

/* Related news */
.related-news-section {
    padding: 75px 25px 90px;
    background: #f3f8fb;
}

.related-news-container {
    max-width: 1200px;
    margin: 0 auto;
}

.section-heading {
    text-align: center;
    margin-bottom: 42px;
}

.section-label {
    color: #0084bd;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.section-heading h2 {
    color: #003b63;
    font-size: 36px;
    font-weight: 800;
    margin: 10px 0;
}

.section-heading p {
    color: #718494;
    font-size: 15px;
}

.related-news-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

.related-news-card {
    overflow: hidden;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0, 45, 75, 0.07);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.related-news-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0, 45, 75, 0.12);
}

.related-image-link {
    display: block;
    height: 210px;
    overflow: hidden;
}

.related-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.related-news-card:hover .related-image {
    transform: scale(1.05);
}

.related-card-content {
    padding: 22px;
}

.related-meta {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    color: #0084bd;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.related-card-content h3 {
    color: #003b63;
    font-size: 19px;
    line-height: 1.4;
    margin: 15px 0 10px;
}

.related-card-content h3 a {
    color: inherit;
    text-decoration: none;
}

.related-card-content p {
    color: #718494;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 18px;
}

.related-read-more {
    display: inline-flex;
    gap: 10px;
    align-items: center;
    color: #0077b8;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
}

.related-read-more:hover {
    color: #003b63;
}

/* Responsive */
@media (max-width: 900px) {
    .related-news-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .featured-image-wrapper {
        height: 380px;
    }
}

@media (max-width: 600px) {
    .article-hero {
        min-height: 350px;
        padding: 65px 22px;
    }

    .article-hero h1 {
        font-size: 32px;
    }

    .article-container {
        padding: 40px 18px 55px;
    }

    .featured-image-wrapper {
        height: 250px;
        margin-bottom: 30px;
    }

    .article-excerpt {
        font-size: 18px;
    }

    .article-content {
        font-size: 15px;
    }

    .related-news-grid {
        grid-template-columns: 1fr;
    }

    .section-heading h2 {
        font-size: 29px;
    }

    .related-news-section {
        padding: 55px 18px;
    }
}
</style>