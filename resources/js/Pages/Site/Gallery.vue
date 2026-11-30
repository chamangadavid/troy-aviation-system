<!-- resources\js\Pages\Site\Gallery.vue -->
<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from "vue";
import { Head } from "@inertiajs/vue3";
import axios from "axios";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

import {
    CameraOutlined,
    PictureOutlined,
    SearchOutlined,
    LeftOutlined,
    RightOutlined,
    CloseOutlined,
    ExpandOutlined,
    AppstoreOutlined,
    ArrowRightOutlined,
    InfoCircleOutlined,
    SafetyCertificateOutlined,
} from "@ant-design/icons-vue";


const collections = ref([]);

const loadingGallery = ref(false);
const galleryError = ref(null);

/*
|--------------------------------------------------------------------------
| FETCH PUBLIC GALLERY
|--------------------------------------------------------------------------
*/


const loading = ref(false);

async function fetchGallery() {
    loading.value = true;

    try {
        const response = await axios.get(
            "/api/public/gallery"
        );

        collections.value = (response.data.collections || []).map(
            (collection) => ({
                id: collection.id,
                title: collection.title,
                description: collection.description || "",
                cover: collection.cover_url,

                images: (collection.images || []).map((image) => ({
                    id: image.id,
                    src: image.image_url,
                    title: image.title || "",
                    description: image.description || "",
                })),
            })
        );

    } catch (error) {
        console.error(
            "Failed to fetch gallery collections:",
            error
        );
    } finally {
        loading.value = false;
    }
}

// async function fetchGallery() {

//     loadingGallery.value = true;
//     galleryError.value = null;

//     try {

//         const response = await axios.get('/api/public/gallery');

//         if (response.data.success) {

//             collections.value = response.data.data.map(collection => {

//                 const photographs = (collection.images || []).map(image => ({
//                     id: image.id,
//                     src: image.image_url,
//                     title: image.title || 'Untitled Photograph',
//                     description: image.description || ''
//                 }));

//                 return {
//                     id: collection.id,
//                     title: collection.title,
//                     description: collection.description || '',
//                     cover: collection.cover_url || photographs[0]?.src || '',
//                     images: photographs
//                 };

//             });

//         } else {

//             collections.value = [];
//             galleryError.value = response.data.message;

//         }

//     } catch (error) {

//         console.error('Gallery API Error:', error);

//         collections.value = [];

//         galleryError.value =
//             error.response?.data?.message ||
//             'Unable to load gallery photographs. Please try again later.';

//     } finally {

//         loadingGallery.value = false;

//     }
// }

// const collections = ref([
//     {
//         id: "fleet",
//         title: "Our Fleet",
//         description:
//             "A curated look at the aircraft that carry our clients across the world.",
//         cover: "https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1600&q=80",
//         images: [
//             {
//                 id: 1,
//                 src: "https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1600&q=80",
//                 title: "Gulfstream G700",
//                 description: "Ultra-long-range business jet on the apron in Dubai.",
//             },
//             {
//                 id: 2,
//                 src: "https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?w=1600&q=80",
//                 title: "Bombardier Global 7500",
//                 description: "Ready for a transatlantic charter departure.",
//             },
//             {
//                 id: 3,
//                 src: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1600&q=80",
//                 title: "Cessna Citation XLS",
//                 description: "Light jet configured for a European business trip.",
//             },
//             {
//                 id: 4,
//                 src: "https://images.unsplash.com/photo-1474302770737-173ee21bab63?w=1600&q=80",
//                 title: "Embraer Legacy 600",
//                 description: "Taxiing after a routine inspection.",
//             },
//         ],
//     },
//     {
//         id: "interiors",
//         title: "Cabin Interiors",
//         description:
//             "Hand-finished cabins designed for comfort, privacy and productivity.",
//         cover: "https://images.unsplash.com/photo-1540339832862-474599807836?w=1600&q=80",
//         images: [
//             {
//                 id: 5,
//                 src: "https://images.unsplash.com/photo-1540339832862-474599807836?w=1600&q=80",
//                 title: "Executive Suite",
//                 description: "Reclining leather seats in a private cabin.",
//             },
//             {
//                 id: 6,
//                 src: "https://images.unsplash.com/photo-1569154941061-e231b4725ef1?w=1600&q=80",
//                 title: "Conference Cabin",
//                 description: "Four-seat meeting configuration with full connectivity.",
//             },
//             {
//                 id: 7,
//                 src: "https://images.unsplash.com/photo-1556388158-158ea5ccacbd?w=1600&q=80",
//                 title: "Aft Lounge",
//                 description: "Relaxed dining and lounge area at the rear of the cabin.",
//             },
//         ],
//     },
//     {
//         id: "crew",
//         title: "Crew & Operations",
//         description:
//             "The people and facilities that keep every flight on schedule.",
//         cover: "https://images.unsplash.com/photo-1521727857535-28d2047619b1?w=1600&q=80",
//         images: [
//             {
//                 id: 8,
//                 src: "https://images.unsplash.com/photo-1521727857535-28d2047619b1?w=1600&q=80",
//                 title: "Flight Crew Briefing",
//                 description: "Pre-flight briefing before departure.",
//             },
//             {
//                 id: 9,
//                 src: "https://images.unsplash.com/photo-1559077390-9a7f6c6f4f7e?w=1600&q=80",
//                 title: "Maintenance Hangar",
//                 description: "Licensed engineers performing scheduled maintenance.",
//             },
//             {
//                 id: 10,
//                 src: "https://images.unsplash.com/photo-1569154941061-e231b4725ef1?w=1600&q=80",
//                 title: "Ground Operations",
//                 description: "Ground handling and ramp coordination.",
//             },
//             {
//                 id: 11,
//                 src: "https://images.unsplash.com/photo-1610642372651-fe6e7bc20b6d?w=1600&q=80",
//                 title: "Dispatch Center",
//                 description: "24/7 flight dispatch monitoring every route.",
//             },
//         ],
//     },
//     {
//         id: "events",
//         title: "Events & Milestones",
//         description:
//             "Moments worth remembering from our journey so far.",
//         cover: "https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?w=1600&q=80",
//         images: [
//             {
//                 id: 12,
//                 src: "https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?w=1600&q=80",
//                 title: "New Hangar Opening",
//                 description: "Ribbon-cutting ceremony at our Dubai South facility.",
//             },
//             {
//                 id: 13,
//                 src: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1600&q=80",
//                 title: "Aviation Excellence Award",
//                 description: "Recognised as Best Charter Operator 2025.",
//             },
//             {
//                 id: 14,
//                 src: "https://images.unsplash.com/photo-1474302770737-173ee21bab63?w=1600&q=80",
//                 title: "Fleet Expansion",
//                 description: "Welcoming the Gulfstream G700 to our charter fleet.",
//             },
//         ],
//     },
// ]);

/* =========================================================
   SEARCH
========================================================= */
const searchQuery = ref("");

const filteredCollections = computed(() => {
    const query = searchQuery.value.toLowerCase().trim();
    if (!query) return collections.value;

    return collections.value.filter(
        (collection) =>
            collection.title.toLowerCase().includes(query) ||
            collection.description.toLowerCase().includes(query) ||
            collection.images.some(
                (img) =>
                    img.title.toLowerCase().includes(query) ||
                    img.description?.toLowerCase().includes(query)
            )
    );
});

const totalImages = computed(() =>
    collections.value.reduce((sum, c) => sum + c.images.length, 0)
);

/* =========================================================
   LIGHTBOX STATE
========================================================= */
const activeCollectionIndex = ref(null);
const activeImageIndex = ref(0);

const isLightboxOpen = computed(() => activeCollectionIndex.value !== null);

const activeCollection = computed(() =>
    activeCollectionIndex.value !== null
        ? collections.value[activeCollectionIndex.value]
        : null
);

const activeImage = computed(() =>
    activeCollection.value
        ? activeCollection.value.images[activeImageIndex.value]
        : null
);

function openCollection(collectionIndex) {
    activeCollectionIndex.value = collectionIndex;
    activeImageIndex.value = 0;
    document.body.style.overflow = "hidden";
}

function closeLightbox() {
    activeCollectionIndex.value = null;
    document.body.style.overflow = "";
}

function nextImage() {
    if (!activeCollection.value) return;
    activeImageIndex.value =
        (activeImageIndex.value + 1) % activeCollection.value.images.length;
}

function prevImage() {
    if (!activeCollection.value) return;
    activeImageIndex.value =
        (activeImageIndex.value - 1 + activeCollection.value.images.length) %
        activeCollection.value.images.length;
}

function jumpTo(index) {
    activeImageIndex.value = index;
}

/* =========================================================
   KEYBOARD NAVIGATION
========================================================= */
function onKeydown(e) {
    if (!isLightboxOpen.value) return;
    if (e.key === "Escape") closeLightbox();
    if (e.key === "ArrowRight") nextImage();
    if (e.key === "ArrowLeft") prevImage();
}

// onMounted(() => window.addEventListener("keydown", onKeydown));
onMounted(() => {

    window.addEventListener("keydown", onKeydown);

    fetchGallery();

});

onBeforeUnmount(() => {
    window.removeEventListener("keydown", onKeydown);
    document.body.style.overflow = "";
});

watch(activeCollectionIndex, () => {
    activeImageIndex.value = 0;
});
</script>

<template>
    <Head title="Gallery | Troy Aviation" />

    <div class="gallery-page">
        <Header />

        <!-- =========================================================
             HERO — mirrors the Documents hero layout exactly
        ========================================================= -->
        <section class="gallery-hero">
            <div class="gallery-hero-overlay"></div>

            <div class="gallery-hero-content">
                <span class="gallery-eyebrow">
                    <span></span>
                    TROY AVIATION VISUAL ARCHIVE
                </span>

                <h1>
                    Our
                    <span>Gallery</span>
                </h1>

                <p>
                    Explore our fleet, cabins, crew and milestones —
                    thoughtfully organised into visual collections.
                    Click any collection to open the full set.
                </p>

                <div class="gallery-hero-line"></div>

                <div class="gallery-hero-caption">
                    <CameraOutlined />
                    <span>Every Flight. Every Detail. Every Moment.</span>
                </div>
            </div>

            <div class="gallery-hero-bottom">
                <span>VISUAL ARCHIVE</span>
                <span>EXPLORE OUR COLLECTIONS</span>
            </div>
        </section>

        <!-- =========================================================
             MAIN
        ========================================================= -->
        <main class="gallery-main">
            <div class="gallery-container">

                <!-- INTRO -->
                <div class="gallery-heading">
                    <div>
                        <span class="section-eyebrow">
                            VISUAL LIBRARY
                        </span>

                        <h2>
                            Moments That
                            <span>Define Us</span>
                        </h2>
                    </div>

                    <p>
                        Browse a curated selection of photographs taken
                        across our operations. Use search to narrow the
                        collections, or open any collection to view all
                        images with their full titles and descriptions.
                    </p>
                </div>

                <!-- STATS ROW -->
                <div class="gallery-stats">
                    <div class="gallery-stat">
                        <div class="stat-icon">
                            <AppstoreOutlined />
                        </div>
                        <div>
                            <strong>{{ collections.length }}</strong>
                            <span>Collections</span>
                        </div>
                    </div>

                    <div class="gallery-stat">
                        <div class="stat-icon">
                            <PictureOutlined />
                        </div>
                        <div>
                            <strong>{{ totalImages }}</strong>
                            <span>Photographs</span>
                        </div>
                    </div>

                    <div class="gallery-stat">
                        <div class="stat-icon">
                            <SafetyCertificateOutlined />
                        </div>
                        <div>
                            <strong>Curated</strong>
                            <span>By Our Team</span>
                        </div>
                    </div>
                </div>

                <!-- SEARCH -->
                <div class="gallery-search">
                    <SearchOutlined />

                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Search collections by title, description or image..."
                        aria-label="Search collections"
                    />

                    <span class="search-shortcut">SEARCH</span>
                </div>

                <!-- RESULTS HEADER -->
                <div class="results-heading">
                    <span>GALLERY COLLECTIONS</span>
                    <span>
                        {{ filteredCollections.length }}
                        {{ filteredCollections.length === 1 ? "COLLECTION" : "COLLECTIONS" }}
                    </span>
                </div>

                <!-- GRID -->
                <div
                    v-if="filteredCollections.length"
                    class="gallery-grid"
                >
                    <article
                        v-for="(collection, collectionIndex) in filteredCollections"
                        :key="collection.id"
                        class="gallery-tile"
                    >
                        <button
                            type="button"
                            class="gallery-tile-cover"
                            :aria-label="`Open ${collection.title} collection`"
                            @click="openCollection(collections.indexOf(collection))"
                        >
                            <img
                                :src="collection.cover"
                                :alt="collection.title"
                                loading="lazy"
                            />

                            <span class="gallery-tile-count">
                                <PictureOutlined />
                                {{ collection.images.length }} Photos
                            </span>

                            <span class="gallery-tile-open">
                                <ExpandOutlined />
                            </span>
                        </button>

                        <div class="gallery-tile-body">
                            <div class="gallery-tile-meta">
                                <span class="gallery-tile-label">
                                    COLLECTION
                                </span>
                                <span class="gallery-tile-number">
                                    {{ String(collectionIndex + 1).padStart(2, "0") }}
                                </span>
                            </div>

                            <h3>{{ collection.title }}</h3>
                            <p>{{ collection.description }}</p>

                            <button
                                type="button"
                                class="gallery-tile-cta"
                                @click="openCollection(collections.indexOf(collection))"
                            >
                                VIEW COLLECTION
                                <ArrowRightOutlined />
                            </button>
                        </div>
                    </article>
                </div>

                <!-- EMPTY STATE -->
                <div
                    v-else
                    class="gallery-empty"
                >
                    <div class="empty-icon">
                        <CameraOutlined />
                    </div>

                    <h4>No Collections Found</h4>

                    <p v-if="collections.length">
                        We couldn't find any collections matching your search.
                        Try another search term.
                    </p>

                    <p v-else>
                        Collections will appear here once photographs have
                        been added to the visual archive.
                    </p>

                    <button
                        v-if="searchQuery"
                        type="button"
                        @click="searchQuery = ''"
                    >
                        Clear Search
                        <ArrowRightOutlined />
                    </button>
                </div>

                <!-- FOOTER CTA -->
                <div class="gallery-footer-cta">
                    <div class="gallery-footer-cta-icon">
                        <InfoCircleOutlined />
                    </div>

                    <div>
                        <strong>Want to use one of these images?</strong>
                        <p>
                            For press, media and licensing enquiries,
                            contact our team directly.
                        </p>
                    </div>

                    <a href="/contact-us">
                        CONTACT US
                        <ArrowRightOutlined />
                    </a>
                </div>
            </div>
        </main>

        <AppFooter />

        <!-- =========================================================
             LIGHTBOX
        ========================================================= -->
        <Transition name="lightbox-fade">
            <div
                v-if="isLightboxOpen && activeCollection && activeImage"
                class="lightbox"
                role="dialog"
                aria-modal="true"
                :aria-label="`${activeCollection.title} gallery`"
                @click.self="closeLightbox"
            >
                <header class="lightbox-topbar">
                    <div class="lightbox-meta">
                        <span class="lightbox-group">
                            {{ activeCollection.title }}
                        </span>
                        <span class="lightbox-counter">
                            {{ activeImageIndex + 1 }} / {{ activeCollection.images.length }}
                        </span>
                    </div>

                    <button
                        class="lightbox-close"
                        type="button"
                        aria-label="Close gallery"
                        @click="closeLightbox"
                    >
                        <CloseOutlined />
                    </button>
                </header>

                <div class="lightbox-stage">
                    <button
                        class="lightbox-nav lightbox-nav-prev"
                        type="button"
                        aria-label="Previous image"
                        @click="prevImage"
                    >
                        <LeftOutlined />
                    </button>

                    <Transition name="image-fade" mode="out-in">
                        <figure :key="activeImage.id" class="lightbox-figure">
                            <img
                                :src="activeImage.src"
                                :alt="activeImage.title"
                                class="lightbox-image"
                            />

                            <figcaption class="lightbox-caption">
                                <span class="lightbox-caption-label">
                                    {{ String(activeImageIndex + 1).padStart(2, "0") }}
                                    / {{ String(activeCollection.images.length).padStart(2, "0") }}
                                </span>
                                <h3>{{ activeImage.title }}</h3>
                                <p>{{ activeImage.description }}</p>
                            </figcaption>
                        </figure>
                    </Transition>

                    <button
                        class="lightbox-nav lightbox-nav-next"
                        type="button"
                        aria-label="Next image"
                        @click="nextImage"
                    >
                        <RightOutlined />
                    </button>
                </div>

                <div class="lightbox-filmstrip">
                    <button
                        v-for="(img, idx) in activeCollection.images"
                        :key="img.id"
                        class="lightbox-thumb"
                        :class="{ 'is-active': idx === activeImageIndex }"
                        type="button"
                        :aria-label="`View ${img.title}`"
                        @click="jumpTo(idx)"
                    >
                        <img :src="img.src" :alt="img.title" />
                    </button>
                </div>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
/* =====================================================
   PAGE
===================================================== */

.gallery-page {
    min-height: 100vh;
    background: var(--pure-white, #ffffff);
    color: var(--deep-navy, #10243a);
    font-family: var(--font-primary, Arial, sans-serif);
}

/* =====================================================
   HERO — same pattern as Documents page
===================================================== */

.gallery-hero {
    position: relative;
    min-height: 540px;
    padding: 190px 8% 100px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background-image: url("https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1920&q=80");
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

.gallery-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(
            90deg,
            rgba(7, 24, 43, 0.96) 0%,
            rgba(7, 24, 43, 0.85) 48%,
            rgba(7, 24, 43, 0.42) 100%
        );
}

.gallery-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 850px;
    color: white;
}

.gallery-eyebrow,
.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--metallic-gold, #c5a15b);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.gallery-eyebrow span {
    width: 32px;
    height: 2px;
    background: var(--metallic-gold, #c5a15b);
}

.gallery-hero h1 {
    max-width: 750px;
    margin: 24px 0 18px;
    color: #ffffff;
    font-size: clamp(48px, 6vw, 78px);
    line-height: 1.04;
    font-weight: 800;
    letter-spacing: -2px;
}

.gallery-hero h1 span {
    display: block;
    color: var(--metallic-gold, #c5a15b);
}

.gallery-hero-content > p {
    max-width: 590px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 16px;
    line-height: 1.9;
}

.gallery-hero-line {
    width: 75px;
    height: 3px;
    margin: 30px 0 22px;
    background: var(--metallic-gold, #c5a15b);
}

.gallery-hero-caption {
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.gallery-hero-caption :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 19px;
}

.gallery-hero-bottom {
    position: absolute;
    z-index: 2;
    bottom: 0;
    left: 8%;
    right: 8%;
    min-height: 54px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    color: rgba(255, 255, 255, 0.75);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

/* =====================================================
   MAIN
===================================================== */

.gallery-main {
    padding: 100px 6%;
    background: var(--pure-white, #ffffff);
}

.gallery-container {
    max-width: 1400px;
    margin: 0 auto;
}

.gallery-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 40px;
    margin-bottom: 42px;
}

.gallery-heading h2 {
    margin: 15px 0 0;
    color: var(--royal-navy, #102b48);
    font-size: clamp(30px, 4vw, 43px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.gallery-heading h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.gallery-heading > p {
    max-width: 470px;
    margin: 0 0 4px;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

/* =====================================================
   STATS
===================================================== */

.gallery-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 32px;
}

.gallery-stat {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
}

.stat-icon {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 20px;
}

.gallery-stat strong {
    display: block;
    color: var(--royal-navy, #102b48);
    font-size: 18px;
    line-height: 1.1;
}

.gallery-stat span {
    display: block;
    margin-top: 4px;
    color: #87919c;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

/* =====================================================
   SEARCH
===================================================== */

.gallery-search {
    min-height: 54px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 17px;
    border: 1px solid #e2e7ec;
    background: #fbfcfd;
    transition: border-color 0.2s ease;
    margin-bottom: 30px;
}

.gallery-search:focus-within {
    border-color: var(--metallic-gold, #c5a15b);
}

.gallery-search > :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 17px;
}

.gallery-search input {
    width: 100%;
    min-width: 0;
    height: 52px;
    border: none;
    outline: none;
    background: transparent;
    color: var(--royal-navy, #102b48);
    font-family: inherit;
    font-size: 12px;
}

.gallery-search input::placeholder {
    color: #a3acb5;
}

.search-shortcut {
    flex-shrink: 0;
    color: #a1aab3;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* =====================================================
   RESULTS HEADER
===================================================== */

.results-heading {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e7ebef;
    color: var(--royal-navy, #102b48);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.4px;
    margin-bottom: 30px;
}

.results-heading span:last-child {
    color: #a0a9b2;
}

/* =====================================================
   GRID
===================================================== */

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
    gap: 28px;
}

.gallery-tile {
    display: flex;
    flex-direction: column;
    background: #ffffff;
    border: 1px solid #e9edf1;
    border-radius: 5px;
    overflow: hidden;
    transition: box-shadow 0.3s ease, transform 0.3s ease, border-color 0.3s ease;
}

.gallery-tile:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 44px rgba(13, 35, 58, 0.09);
    border-color: rgba(197, 161, 91, 0.5);
}

.gallery-tile-cover {
    position: relative;
    width: 100%;
    height: 240px;
    padding: 0;
    border: none;
    background: none;
    cursor: pointer;
    overflow: hidden;
    display: block;
}

.gallery-tile-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.7s ease;
}

.gallery-tile-cover::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        rgba(7, 24, 43, 0) 45%,
        rgba(7, 24, 43, 0.55) 100%
    );
    pointer-events: none;
}

.gallery-tile:hover .gallery-tile-cover img {
    transform: scale(1.06);
}

.gallery-tile-count {
    position: absolute;
    z-index: 2;
    top: 14px;
    right: 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    background: rgba(7, 24, 43, 0.78);
    backdrop-filter: blur(6px);
    color: #ffffff;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.gallery-tile-open {
    position: absolute;
    z-index: 2;
    bottom: 14px;
    right: 14px;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--metallic-gold, #c5a15b);
    color: #ffffff;
    font-size: 14px;
    opacity: 0;
    transform: translateY(6px);
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.gallery-tile:hover .gallery-tile-open {
    opacity: 1;
    transform: translateY(0);
}

.gallery-tile-body {
    padding: 22px 22px 24px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.gallery-tile-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.gallery-tile-label {
    color: var(--metallic-gold, #c5a15b);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.gallery-tile-number {
    color: #b9c1c9;
    font-size: 20px;
    font-weight: 800;
    line-height: 1;
}

.gallery-tile-body h3 {
    margin: 0 0 8px;
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    font-weight: 800;
    line-height: 1.3;
}

.gallery-tile-body p {
    margin: 0 0 18px;
    color: #84909b;
    font-size: 12px;
    line-height: 1.75;
    flex: 1;
}

.gallery-tile-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    align-self: flex-start;
    padding: 0;
    border: none;
    background: none;
    color: var(--royal-navy, #102b48);
    font-family: inherit;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1.2px;
    cursor: pointer;
    transition: color 0.25s ease;
}

.gallery-tile-cta :deep(.anticon) {
    transition: transform 0.25s ease;
}

.gallery-tile-cta:hover {
    color: var(--metallic-gold, #c5a15b);
}

.gallery-tile-cta:hover :deep(.anticon) {
    transform: translateX(4px);
}

/* =====================================================
   EMPTY STATE
===================================================== */

.gallery-empty {
    padding: 65px 20px;
    text-align: center;
}

.empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f5f7;
    color: var(--metallic-gold, #c5a15b);
    font-size: 27px;
}

.gallery-empty h4 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    font-weight: 800;
}

.gallery-empty p {
    max-width: 380px;
    margin: 0 auto;
    color: #84909b;
    font-size: 12px;
    line-height: 1.8;
}

.gallery-empty button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 22px;
    padding: 11px 17px;
    border: none;
    background: var(--royal-navy, #102b48);
    color: #ffffff;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

/* =====================================================
   FOOTER CTA
===================================================== */

.gallery-footer-cta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 40px;
    padding: 20px;
    background: #f7f8fa;
    border-left: 3px solid var(--metallic-gold, #c5a15b);
}

.gallery-footer-cta-icon {
    flex-shrink: 0;
    color: var(--metallic-gold, #c5a15b);
    font-size: 23px;
}

.gallery-footer-cta > div:nth-child(2) {
    flex: 1;
    min-width: 0;
}

.gallery-footer-cta strong {
    display: block;
    margin-bottom: 4px;
    color: var(--royal-navy, #102b48);
    font-size: 11px;
    font-weight: 800;
}

.gallery-footer-cta p {
    margin: 0;
    color: #84909b;
    font-size: 10px;
    line-height: 1.6;
}

.gallery-footer-cta > a {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--royal-navy, #102b48);
    text-decoration: none;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 0.8px;
}

.gallery-footer-cta > a:hover {
    color: var(--metallic-gold, #c5a15b);
}

/* =====================================================
   LIGHTBOX
===================================================== */

.lightbox {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(7, 24, 43, 0.97);
    backdrop-filter: blur(8px);
    display: flex;
    flex-direction: column;
    color: #ffffff;
}

.lightbox-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 28px;
    flex-shrink: 0;
}

.lightbox-meta {
    display: flex;
    align-items: center;
    gap: 18px;
}

.lightbox-group {
    color: var(--metallic-gold, #c5a15b);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.lightbox-counter {
    padding: 4px 12px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 999px;
    color: rgba(255, 255, 255, 0.75);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
}

.lightbox-close {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.25s ease;
}

.lightbox-close:hover {
    background: var(--metallic-gold, #c5a15b);
    border-color: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
}

.lightbox-stage {
    flex: 1;
    min-height: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    padding: 0 80px;
}

.lightbox-figure {
    margin: 0;
    width: 100%;
    max-width: 1200px;
    max-height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.lightbox-image {
    max-width: 100%;
    max-height: calc(100vh - 320px);
    object-fit: contain;
    border-radius: 4px;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.55);
    display: block;
}

.lightbox-caption {
    margin-top: 22px;
    text-align: center;
    max-width: 720px;
    padding: 0 16px;
}

.lightbox-caption-label {
    display: inline-block;
    color: var(--metallic-gold, #c5a15b);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.lightbox-caption h3 {
    margin: 0 0 8px;
    color: #ffffff;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.3;
}

.lightbox-caption p {
    margin: 0;
    color: rgba(255, 255, 255, 0.72);
    font-size: 13px;
    line-height: 1.7;
}

.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 56px;
    height: 56px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.25s ease;
    z-index: 2;
}

.lightbox-nav:hover {
    background: var(--metallic-gold, #c5a15b);
    border-color: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
}

.lightbox-nav-prev {
    left: 24px;
}

.lightbox-nav-next {
    right: 24px;
}

/* =====================================================
   FILMSTRIP
===================================================== */

.lightbox-filmstrip {
    flex-shrink: 0;
    display: flex;
    gap: 10px;
    padding: 20px 28px 26px;
    overflow-x: auto;
    justify-content: center;
    scrollbar-width: thin;
}

.lightbox-thumb {
    flex: 0 0 84px;
    height: 60px;
    border-radius: 4px;
    overflow: hidden;
    border: 2px solid transparent;
    cursor: pointer;
    padding: 0;
    background: transparent;
    opacity: 0.55;
    transition: all 0.25s ease;
}

.lightbox-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.lightbox-thumb:hover {
    opacity: 1;
}

.lightbox-thumb.is-active {
    opacity: 1;
    border-color: var(--metallic-gold, #c5a15b);
    transform: translateY(-3px);
}

/* =====================================================
   TRANSITIONS
===================================================== */

.lightbox-fade-enter-active,
.lightbox-fade-leave-active {
    transition: opacity 0.3s ease;
}

.lightbox-fade-enter-from,
.lightbox-fade-leave-to {
    opacity: 0;
}

.image-fade-enter-active,
.image-fade-leave-active {
    transition: opacity 0.25s ease, transform 0.25s ease;
}

.image-fade-enter-from {
    opacity: 0;
    transform: scale(0.98);
}

.image-fade-leave-to {
    opacity: 0;
    transform: scale(0.98);
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1050px) {
    .gallery-main {
        padding: 75px 5%;
    }

    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 22px;
    }
}

@media (max-width: 800px) {
    .gallery-hero {
        min-height: 480px;
        padding: 160px 6% 85px;
    }

    .gallery-hero-bottom {
        left: 6%;
        right: 6%;
    }

    .gallery-heading {
        display: block;
    }

    .gallery-heading > p {
        margin-top: 18px;
    }

    .gallery-stats {
        grid-template-columns: 1fr;
    }

    .lightbox-stage {
        padding: 0 24px;
    }

    .lightbox-nav {
        width: 46px;
        height: 46px;
    }

    .lightbox-nav-prev {
        left: 8px;
    }

    .lightbox-nav-next {
        right: 8px;
    }
}

@media (max-width: 580px) {
    .gallery-hero {
        min-height: 440px;
        padding: 145px 6% 85px;
        background-position: 60% center;
    }

    .gallery-hero h1 {
        font-size: 47px;
        letter-spacing: -1.5px;
    }

    .gallery-hero-content > p {
        font-size: 13px;
    }

    .gallery-hero-bottom {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .gallery-main {
        padding: 60px 5%;
    }

    .gallery-heading {
        margin-bottom: 30px;
    }

    .gallery-heading h2 {
        font-size: 31px;
    }

    .gallery-grid {
        grid-template-columns: 1fr;
    }

    .gallery-tile-cover {
        height: 210px;
    }

    .gallery-footer-cta {
        flex-wrap: wrap;
    }

    .gallery-footer-cta > a {
        margin-left: 37px;
    }

    .lightbox-image {
        max-height: calc(100vh - 280px);
    }

    .lightbox-caption h3 {
        font-size: 18px;
    }

    .lightbox-filmstrip {
        padding: 14px 14px 18px;
    }

    .lightbox-thumb {
        flex: 0 0 70px;
        height: 50px;
    }
}

@media (max-width: 380px) {
    .gallery-hero h1 {
        font-size: 39px;
    }

    .search-shortcut {
        display: none;
    }
}

/* =====================================================
   ACCESSIBILITY
===================================================== */

@media (prefers-reduced-motion: reduce) {
    .gallery-tile,
    .gallery-tile-cover img,
    .gallery-tile-open,
    .gallery-tile-cta :deep(.anticon),
    .lightbox-thumb,
    .lightbox-fade-enter-active,
    .lightbox-fade-leave-active,
    .image-fade-enter-active,
    .image-fade-leave-active {
        transition: none !important;
    }
}
</style>