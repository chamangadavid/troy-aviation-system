
<script setup>
import { ref, onMounted, onBeforeUnmount } from "vue";

const images = [
    {
        src: "/assets/bg5.png",
        title: "Private Aviation",
        category: "Luxury Travel",
    },
    {
        src: "/assets/bg-hero.png",
        title: "Aircraft Excellence",
        category: "Our Fleet",
    },
    {
        src: "/assets/bg.png",
        title: "Aviation Operations",
        category: "Operations",
    },
    {
        src: "/assets/bg-00.png",
        title: "Aviation Experience",
        category: "Our Services",
    },
    {
        src: "/assets/bg-001.png",
        title: "Executive Charter",
        category: "Private Jet",
    },
    {
        src: "/assets/bg-0010.png",
        title: "Aviation Academy",
        category: "Training",
    },
    {
        src: "/assets/bg-002.png",
        title: "Cargo Operations",
        category: "Cargo",
    },
    {
        src: "/assets/bg-0010.png",
        title: "Drone Technology",
        category: "Innovation",
    },
];

const activeImage = ref(null);
let slideshowTimer = null;

const openImage = (index) => {
    activeImage.value = index;
};

const closeImage = () => {
    activeImage.value = null;
};

const nextImage = () => {
    activeImage.value = (activeImage.value + 1) % images.length;
};

const previousImage = () => {
    activeImage.value =
        (activeImage.value - 1 + images.length) % images.length;
};

const handleKeydown = (event) => {
    if (activeImage.value === null) return;

    if (event.key === "Escape") closeImage();
    if (event.key === "ArrowRight") nextImage();
    if (event.key === "ArrowLeft") previousImage();
};

onMounted(() => {
    window.addEventListener("keydown", handleKeydown);
});

onBeforeUnmount(() => {
    window.removeEventListener("keydown", handleKeydown);
    clearInterval(slideshowTimer);
});
</script>

<template>
    <section class="gallery-section" id="gallery">

        <div class="gallery-container">

            <!-- SECTION HEADING -->
            <div class="gallery-heading">
                <span class="section-eyebrow">
                    TROY AVIATION COLLECTION
                </span>

                <h2>
                    A World Beyond
                    <span>Ordinary.</span>
                </h2>

                <div class="gold-divider"></div>

                <p>
                    Explore our world of aviation, excellence,
                    innovation and extraordinary experiences.
                </p>
            </div>

            <!-- GALLERY GRID -->
            <div class="gallery-grid">

                <button
                    v-for="(image, index) in images"
                    :key="index"
                    class="gallery-item"
                    :style="{ '--delay': `${index * 100}ms` }"
                    @click="openImage(index)"
                    :aria-label="`View ${image.title}`"
                >
                    <img
                        :src="image.src"
                        :alt="image.title"
                        loading="lazy"
                    />

                    <div class="image-overlay"></div>

                    <div class="image-number">
                        {{ String(index + 1).padStart(2, '0') }}
                    </div>

                    <div class="image-caption">
                        <span>{{ image.category }}</span>
                        <h3>{{ image.title }}</h3>
                    </div>

                    <div class="view-icon">
                        ↗
                    </div>
                </button>

            </div>

            <!-- FOOTER -->
            <div class="gallery-footer">
                <span>EXCELLENCE IN EVERY DETAIL</span>

                <div class="footer-line"></div>

                <span>01 — 08</span>
            </div>

        </div>

        <!-- IMAGE PREVIEW -->
        <Transition name="lightbox">
            <div
                v-if="activeImage !== null"
                class="lightbox"
                @click.self="closeImage"
            >
                <button
                    class="close-button"
                    @click="closeImage"
                    aria-label="Close preview"
                >
                    ×
                </button>

                <button
                    class="nav-button previous"
                    @click="previousImage"
                    aria-label="Previous image"
                >
                    ‹
                </button>

                <div class="lightbox-content">

                    <Transition name="image-fade" mode="out-in">
                        <img
                            :key="activeImage"
                            :src="images[activeImage].src"
                            :alt="images[activeImage].title"
                        />
                    </Transition>

                    <div class="lightbox-caption">
                        <span>
                            {{ images[activeImage].category }}
                        </span>

                        <h3>
                            {{ images[activeImage].title }}
                        </h3>

                        <p>
                            {{ String(activeImage + 1).padStart(2, '0') }}
                            / 08
                        </p>
                    </div>

                </div>

                <button
                    class="nav-button next"
                    @click="nextImage"
                    aria-label="Next image"
                >
                    ›
                </button>

            </div>
        </Transition>

    </section>
</template>

<style scoped>
/* =====================================
   GLOBAL BRAND COLORS
===================================== */

.gallery-section {
    --navy: #0B1F3A;
    --gold: #D4AF37;
    --white: #FFFFFF;

    background: var(--white);
    padding: 75px 0 65px;
    overflow: hidden;
}

.gallery-container {
    width: min(1180px, calc(100% - 50px));
    margin: auto;
}

/* =====================================
   HEADING
===================================== */

.gallery-heading {
    text-align: center;
    margin-bottom: 38px;
}

.section-eyebrow {
    display: inline-block;
    color: var(--gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 4px;
    margin-bottom: 12px;
}

.gallery-heading h2 {
    color: var(--navy);
    font-family: Georgia, serif;
    font-size: clamp(28px, 4vw, 43px);
    font-weight: 600;
    margin: 0;
    letter-spacing: -1px;
}

.gallery-heading h2 span {
    color: var(--gold);
    font-style: italic;
}

.gold-divider {
    width: 55px;
    height: 2px;
    background: var(--gold);
    margin: 17px auto;
}

.gallery-heading p {
    color: #788394;
    font-size: 13px;
    line-height: 1.8;
    max-width: 480px;
    margin: auto;
}

/* =====================================
   GALLERY GRID
===================================== */

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
}

.gallery-item {
    position: relative;
    display: block;
    padding: 0;
    height: 205px;
    overflow: hidden;
    border: none;
    background: var(--navy);
    cursor: pointer;
    text-align: left;
    animation: revealImage 1s both;
    animation-delay: var(--delay);
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition:
        transform 1.8s cubic-bezier(.2,.7,.2,1),
        filter 1.2s ease;
    animation: cinematicDrift 12s ease-in-out infinite alternate;
}

.gallery-item:nth-child(even) img {
    animation-delay: -5s;
}

.gallery-item:hover img {
    transform: scale(1.12);
    filter: brightness(1.12);
    animation-play-state: paused;
}

@keyframes cinematicDrift {
    from {
        transform: scale(1);
    }

    to {
        transform: scale(1.055);
    }
}

.image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(11, 31, 58, .92),
        rgba(11, 31, 58, .05) 65%
    );
    transition: background .5s ease;
}

.gallery-item:hover .image-overlay {
    background: linear-gradient(
        to top,
        rgba(11, 31, 58, .95),
        rgba(11, 31, 58, .12)
    );
}

/* =====================================
   IMAGE DETAILS
===================================== */

.image-number {
    position: absolute;
    top: 13px;
    left: 14px;
    color: var(--white);
    font-size: 10px;
    letter-spacing: 2px;
}

.image-caption {
    position: absolute;
    bottom: 17px;
    left: 16px;
    right: 35px;
    transition: transform .5s ease;
}

.image-caption span {
    display: block;
    color: var(--gold);
    font-size: 9px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 5px;
}

.image-caption h3 {
    color: var(--white);
    font-family: Georgia, serif;
    font-size: 16px;
    font-weight: 500;
    margin: 0;
}

.gallery-item:hover .image-caption {
    transform: translateY(-5px);
}

.view-icon {
    position: absolute;
    right: 14px;
    bottom: 17px;
    color: var(--gold);
    font-size: 19px;
    opacity: 0;
    transform: translate(-5px, 5px);
    transition: .4s ease;
}

.gallery-item:hover .view-icon {
    opacity: 1;
    transform: translate(0);
}

@keyframes revealImage {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =====================================
   GALLERY FOOTER
===================================== */

.gallery-footer {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-top: 23px;
    color: var(--navy);
    font-size: 9px;
    letter-spacing: 2px;
    font-weight: 600;
}

.footer-line {
    flex: 1;
    height: 1px;
    background: rgba(11, 31, 58, .15);
}

/* =====================================
   LIGHTBOX
===================================== */

.lightbox {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(5, 17, 33, .97);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px;
    backdrop-filter: blur(12px);
}

.lightbox-content {
    width: min(850px, 80vw);
    text-align: center;
}

.lightbox-content img {
    display: block;
    width: 100%;
    height: min(65vh, 600px);
    object-fit: contain;
}

.lightbox-caption {
    padding-top: 18px;
}

.lightbox-caption span {
    color: var(--gold);
    font-size: 10px;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.lightbox-caption h3 {
    color: var(--white);
    font-family: Georgia, serif;
    font-size: 24px;
    font-weight: 500;
    margin: 7px 0;
}

.lightbox-caption p {
    color: rgba(255,255,255,.5);
    font-size: 10px;
    letter-spacing: 2px;
}

.close-button,
.nav-button {
    position: absolute;
    border: 1px solid rgba(212,175,55,.5);
    background: rgba(255,255,255,.06);
    color: var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: .3s ease;
}

.close-button:hover,
.nav-button:hover {
    background: var(--gold);
    color: var(--navy);
}

.close-button {
    top: 25px;
    right: 30px;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    font-size: 27px;
}

.nav-button {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    font-size: 35px;
}

.previous {
    left: 35px;
}

.next {
    right: 35px;
}

/* =====================================
   TRANSITIONS
===================================== */

.lightbox-enter-active,
.lightbox-leave-active {
    transition: opacity .6s ease;
}

.lightbox-enter-from,
.lightbox-leave-to {
    opacity: 0;
}

.image-fade-enter-active,
.image-fade-leave-active {
    transition: opacity .7s ease, transform .7s ease;
}

.image-fade-enter-from {
    opacity: 0;
    transform: scale(.97);
}

.image-fade-leave-to {
    opacity: 0;
    transform: scale(1.02);
}

/* =====================================
   TABLET
===================================== */

@media (max-width: 900px) {
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .gallery-item {
        height: 200px;
    }
}

/* =====================================
   MOBILE
===================================== */

@media (max-width: 550px) {
    .gallery-section {
        padding: 50px 0;
    }

    .gallery-container {
        width: calc(100% - 28px);
    }

    .gallery-grid {
        gap: 9px;
    }

    .gallery-item {
        height: 155px;
    }

    .image-caption {
        left: 10px;
        bottom: 11px;
    }

    .image-caption h3 {
        font-size: 12px;
    }

    .image-caption span {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .image-number {
        left: 10px;
        top: 10px;
    }

    .lightbox {
        padding: 15px;
    }

    .lightbox-content {
        width: 100%;
    }

    .lightbox-content img {
        height: 55vh;
    }

    .nav-button {
        width: 37px;
        height: 37px;
        font-size: 27px;
    }

    .previous {
        left: 8px;
    }

    .next {
        right: 8px;
    }

    .close-button {
        top: 15px;
        right: 15px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .gallery-item,
    .gallery-item img {
        animation: none;
        transition: none;
    }
}
</style>
