
<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);

const slides = [
    {
        image: "/assets/bg-00.png",
        eyebrow: "WELCOME TO TROY AVIATION",
        subtitle: "Making Aviation Safe & Secure",
        description:
            "Delivering professional aviation solutions through safety, innovation and operational excellence.",
        buttonText: "Explore Our Services",
        secondaryText: "Contact Us",
    },
    {
        image: "/assets/bg-001.png",
        eyebrow: "YOUR TRUSTED AVIATION PARTNER",
        subtitle: "Excellence in Aviation Services",
        description:
            "Supporting the aviation industry through reliable services, expertise and an unwavering commitment to safety.",
        buttonText: "Discover More",
        secondaryText: "Contact Us",
    },
    {
        image: "/assets/bg-002.png",
        eyebrow: "CONNECTING AVIATION",
        subtitle: "Aviation Excellence Without Compromise",
        description:
            "Building a safer, more efficient and sustainable aviation environment through professional aviation solutions.",
        buttonText: "Our Services",
        secondaryText: "Get In Touch",
    },
];

const currentSlide = ref(0);

let slideTimer = null;

const nextSlide = () => {
    currentSlide.value =
        (currentSlide.value + 1) % slides.length;
};

const previousSlide = () => {
    currentSlide.value =
        (currentSlide.value - 1 + slides.length) % slides.length;
};

const goToSlide = (index) => {
    currentSlide.value = index;
    restartSlider();
};

const restartSlider = () => {
    if (slideTimer) {
        clearInterval(slideTimer);
    }

    slideTimer = setInterval(() => {
        nextSlide();
    }, 8000);
};

onMounted(() => {
    restartSlider();
});

onBeforeUnmount(() => {
    if (slideTimer) {
        clearInterval(slideTimer);
    }
});
</script>

<template>
    <section class="ta-hero">

        <!-- ======================================
             BACKGROUND IMAGE SLIDER
        ======================================= -->

        <div class="ta-hero-background">

            <div
                v-for="(slide, index) in slides"
                :key="slide.image"
                class="ta-hero-slide"
                :class="{
                    active: currentSlide === index
                }"
                :style="{
                    backgroundImage: `url('${slide.image}')`
                }"
            ></div>

        </div>


        <!-- ======================================
             DARK NAVY OVERLAY
        ======================================= -->

        <div class="ta-hero-overlay"></div>


        <!-- ======================================
             HERO CONTENT
        ======================================= -->

        <div class="ta-hero-container">

            <div
                v-for="(slide, index) in slides"
                :key="index"
                class="ta-hero-content"
                :class="{
                    active: currentSlide === index
                }"
                :aria-hidden="currentSlide !== index"
            >

                <!-- EYEBROW -->

                <p class="ta-hero-eyebrow">
                    <span class="ta-eyebrow-line"></span>

                    {{ slide.eyebrow }}
                </p>


                <!-- MAIN BRAND TITLE -->

                <h1 class="ta-hero-title">
                    TROY
                    <span>AVIATION</span>
                </h1>


                <!-- GOLD ACCENT -->

                <div class="ta-hero-divider"></div>


                <!-- SLIDE SUBTITLE -->

                <h2 class="ta-hero-subtitle">
                    {{ slide.subtitle }}
                </h2>


                <!-- DESCRIPTION -->

                <p class="ta-hero-description">
                    {{ slide.description }}
                </p>


                <!-- ACTION BUTTONS -->

<div class="ta-hero-actions">

    <a href="#services" class="ta-btn ta-btn-gold">
        {{ slide.buttonText }}
    </a>

    <a href="#contact" class="ta-btn ta-btn-outline">
        {{ slide.secondaryText }}
    </a>

    <!-- <template v-if="!user">
    <Link
        href="/login"
        class="ta-btn ta-btn-login"
    >
        LOGIN
    </Link>

    <Link
        href="/register"
        class="ta-btn ta-btn-register"
    >
        REGISTER
    </Link>
</template>

<Link
    v-else
    href="/dashboard"
    class="ta-btn ta-btn-register"
>
    MY DASHBOARD
</Link> -->

    <!-- <template v-if="!$page.props.auth?.user">

        <Link
            v-if="canLogin"
            href="/login"
            class="ta-btn ta-btn-login"
        >
            LOGIN
        </Link>

        <Link
            v-if="canRegister"
            href="/register"
            class="ta-btn ta-btn-register"
        >
            REGISTER
        </Link>

    </template>

    <Link
        v-else
        href="/dashboard"
        class="ta-btn ta-btn-register"
    >
        MY DASHBOARD
    </Link> -->

</div>


                <!-- <div class="ta-hero-actions">

                    <a
                        href="#services"
                        class="ta-btn ta-btn-gold"
                    >
                        {{ slide.buttonText }}
                    </a>

                    <a
                        href="#contact"
                        class="ta-btn ta-btn-outline"
                    >
                        {{ slide.secondaryText }}
                    </a>

                </div> -->

            </div>

        </div>


        <!-- ======================================
             PREVIOUS / NEXT CONTROLS
        ======================================= -->

        <button
            type="button"
            class="ta-hero-arrow ta-hero-arrow-left"
            aria-label="Previous slide"
            @click="previousSlide(); restartSlider()"
        >
            &#10094;
        </button>

        <button
            type="button"
            class="ta-hero-arrow ta-hero-arrow-right"
            aria-label="Next slide"
            @click="nextSlide(); restartSlider()"
        >
            &#10095;
        </button>


        <!-- ======================================
             SLIDER DOTS
        ======================================= -->

        <div class="ta-slider-navigation">

            <button
                v-for="(slide, index) in slides"
                :key="index"
                type="button"
                class="ta-slider-dot"
                :class="{
                    active: currentSlide === index
                }"
                :aria-label="`Go to slide ${index + 1}`"
                :aria-current="
                    currentSlide === index ? 'true' : undefined
                "
                @click="goToSlide(index)"
            ></button>

        </div>


        <!-- ======================================
             SLIDE COUNTER
        ======================================= -->

        <div class="ta-slide-counter">
            <span class="ta-current-number">
                0{{ currentSlide + 1 }}
            </span>

            <span class="ta-counter-divider">/</span>

            <span class="ta-total-number">
                0{{ slides.length }}
            </span>
        </div>

    </section>
</template>


<style scoped>

/* =====================================================
   HERO SECTION
===================================================== */

.ta-hero {
    position: relative;

    width: 100%;
    height: 620px;
    min-height: 560px;

    overflow: hidden;

    background: var(--royal-navy);
}


/* =====================================================
   BACKGROUND SLIDES
===================================================== */

.ta-hero-background {
    position: absolute;
    inset: 0;

    overflow: hidden;
}

.ta-hero-slide {
    position: absolute;
    inset: 0;

    width: 100%;
    height: 100%;

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    opacity: 0;
    transform: scale(1.08);

    transition:
        opacity 1.5s ease-in-out,
        transform 8s ease-in-out;

    z-index: 1;
}

.ta-hero-slide.active {
    opacity: 1;
    transform: scale(1);

    z-index: 2;
}


/* =====================================================
   NAVY OVERLAY
===================================================== */

.ta-hero-overlay {
    position: absolute;
    inset: 0;

    z-index: 3;

    background:
        linear-gradient(
            90deg,
            rgba(9, 27, 48, 0.90) 0%,
            rgba(16, 42, 76, 0.72) 42%,
            rgba(16, 42, 76, 0.25) 100%
        );
}


/* =====================================================
   HERO CONTAINER
===================================================== */

.ta-hero-container {
    position: relative;

    z-index: 5;

    width: 100%;
    max-width: 1400px;

    height: 100%;

    margin: 0 auto;

    padding: 130px 6% 60px;

}


/* =====================================================
   HERO CONTENT
   EXTRA TOP SPACING PREVENTS HEADER OVERLAP
===================================================== */

.ta-hero-content {
    position: absolute;

    top: 60%;
    left: 6%;

    width: 90%;
    max-width: 680px;

    opacity: 0;
    visibility: hidden;

    transform: translateY(-42%);

    transition:
        opacity 1s ease,
        transform 1s ease,
        visibility 1s;
}

.ta-hero-content.active {
    opacity: 1;
    visibility: visible;

    transform: translateY(-50%);
}


/* =====================================================
   EYEBROW
===================================================== */

.ta-hero-eyebrow {
    display: flex;
    align-items: center;

    gap: 12px;

    margin: 0 0 20px;

    color: var(--metallic-gold);

    font-size: 13px;
    font-weight: 600;

    letter-spacing: 3px;
    text-transform: uppercase;
}

.ta-eyebrow-line {
    width: 38px;
    height: 2px;

    background: var(--metallic-gold);
}


/* =====================================================
   MAIN TITLE
===================================================== */

.ta-hero-title {
    margin: 0;

    color: var(--pure-white) !important;

    font-family: var(--font-primary);

    font-size: clamp(48px, 5.5vw, 72px);

    font-weight: 700;

    letter-spacing: -2px;
    line-height: 1.12;

    text-shadow: 0 3px 20px rgba(0, 0, 0, 0.25);
}

.ta-hero-title span {
    display: block;

    color: var(--metallic-gold);

    font-family: var(--font-primary);
    font-weight: 700;
}


/* =====================================================
   GOLD DIVIDER
===================================================== */

.ta-hero-divider {
    width: 75px;
    height: 4px;

    margin: 24px 0;

    background: var(--metallic-gold);
}


/* =====================================================
   SUBTITLE
===================================================== */

.ta-hero-subtitle {
    margin: 0 0 15px;

    color: var(--pure-white) !important;

    font-family: var(--font-primary);

    font-size: clamp(19px, 2vw, 26px);

    font-weight: 500;
}


/* =====================================================
   DESCRIPTION
===================================================== */

.ta-hero-description {
    max-width: 560px;

    margin: 0 0 30px;

    color: rgba(255, 255, 255, 0.92);

    font-family: var(--font-primary);

    font-size: 15px;
    font-weight: 400;

    line-height: 1.9;
}


/* =====================================================
   HERO BUTTONS
===================================================== */

.ta-hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;

    gap: 15px;
}

.ta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-height: 47px;

    padding: 12px 27px;

    border-radius: 5px;

    font-family: var(--font-primary);

    font-size: 13px;
    font-weight: 600;

    text-decoration: none;

    transition: all 0.3s ease;
}


/* GOLD BUTTON */

.ta-btn-gold {
    color: var(--deep-navy);

    background: var(--metallic-gold);

    border: 1px solid var(--metallic-gold);
}

.ta-btn-gold:hover {
    color: var(--royal-navy);

    background: var(--pure-white);

    border-color: var(--pure-white);

    transform: translateY(-3px);
}


/* OUTLINE BUTTON */

.ta-btn-outline {
    color: var(--pure-white);

    background: transparent;

    border: 1px solid rgba(255, 255, 255, 0.85);
}

.ta-btn-outline:hover {
    color: var(--royal-navy);

    background: var(--pure-white);

    border-color: var(--pure-white);

    transform: translateY(-3px);
}


/* =====================================================
   SLIDER ARROWS
===================================================== */

.ta-hero-arrow {
    position: absolute;

    top: 50%;
    z-index: 10;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 42px;
    height: 42px;

    border: 1px solid rgba(255,255,255,0.5);
    border-radius: 50%;

    color: var(--pure-white);

    background: rgba(9,27,48,0.35);

    cursor: pointer;

    opacity: 0.65;

    transform: translateY(-50%);

    transition: all 0.3s ease;
}

.ta-hero-arrow:hover {
    opacity: 1;

    color: var(--royal-navy);

    background: var(--metallic-gold);

    border-color: var(--metallic-gold);
}

.ta-hero-arrow-left {
    left: 20px;
}

.ta-hero-arrow-right {
    right: 20px;
}


/* =====================================================
   SLIDER DOTS
===================================================== */

.ta-slider-navigation {
    position: absolute;

    z-index: 10;

    bottom: 28px;
    left: 6%;

    display: flex;
    align-items: center;

    gap: 10px;
}

.ta-slider-dot {
    width: 10px;
    height: 10px;

    padding: 0;

    border: 1px solid var(--pure-white);
    border-radius: 50%;

    background: transparent;

    cursor: pointer;

    transition: all 0.3s ease;
}

.ta-slider-dot.active {
    width: 28px;

    border-radius: 20px;

    background: var(--metallic-gold);
    border-color: var(--metallic-gold);
}


/* =====================================================
   SLIDE COUNTER
===================================================== */

.ta-slide-counter {
    position: absolute;

    right: 6%;
    bottom: 23px;

    z-index: 10;

    display: flex;
    align-items: center;

    gap: 6px;

    font-size: 15px;
    font-weight: 600;
}

.ta-current-number {
    color: var(--metallic-gold);
}

.ta-counter-divider,
.ta-total-number {
    color: rgba(255,255,255,0.7);
    font-size: 12px;
}


/* =====================================================
   TABLETS
===================================================== */

@media (max-width: 992px) {

    .ta-hero {
        height: 620px;
    }

    .ta-hero-content {
        left: 5%;
        width: 88%;
    }

    .ta-hero-container {
        padding-top: 150px;
    }

    .ta-hero-title {
        font-size: 56px;
    }

    .ta-hero-arrow {
        display: none;
    }
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 768px) {

    .ta-hero {
        height: 680px;
        min-height: 620px;
    }

    .ta-hero-container {
        padding: 175px 7% 70px;
    }

    .ta-hero-content {
        top: 60%;
        left: 7%;

        width: 86%;
        max-width: 580px;
    }

    .ta-hero-title {
        font-size: 49px;
    }

    .ta-hero-eyebrow {
        font-size: 11px;
        letter-spacing: 2px;
    }

    .ta-hero-subtitle {
        font-size: 21px;
    }

    .ta-hero-description {
        font-size: 14px;
        line-height: 1.8;
    }

    .ta-hero-overlay {
        background:
            linear-gradient(
                90deg,
                rgba(9,27,48,0.93),
                rgba(16,42,76,0.75)
            );
    }

    .ta-slider-navigation {
        left: 7%;
    }
}


/* LOGIN BUTTON */

.ta-btn-login {
    color: var(--pure-white);
    background: transparent;
    border: 1px solid var(--metallic-gold);
}

.ta-btn-login:hover {
    color: var(--royal-navy);
    background: var(--metallic-gold);
    border-color: var(--metallic-gold);
}

/* REGISTER BUTTON */

.ta-btn-register {
    color: var(--royal-navy);
    background: var(--metallic-gold);
    border: 1px solid var(--metallic-gold);
}

.ta-btn-register:hover {
    color: var(--royal-navy);
    background: var(--pure-white);
    border-color: var(--pure-white);
}

/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 480px) {

    .ta-hero {
        height: 680px;
        min-height: 650px;
    }

    .ta-hero-container {
        padding: 185px 24px 65px;
    }

    .ta-hero-content {
        top: 60%;
        left: 24px;

        width: calc(100% - 48px);
    }

    .ta-hero-title {
        font-size: 42px;
        letter-spacing: -1px;
    }

    .ta-hero-eyebrow {
        font-size: 9px;
        letter-spacing: 1.4px;

        gap: 8px;
    }

    .ta-eyebrow-line {
        width: 25px;
    }

    .ta-hero-subtitle {
        font-size: 18px;
    }

    .ta-hero-description {
        font-size: 13px;
        line-height: 1.8;
    }

    .ta-hero-actions {
        gap: 10px;
    }

    .ta-btn {
        min-height: 43px;
        padding: 10px 15px;

        font-size: 11px;
    }

    .ta-slider-navigation {
        left: 24px;
        bottom: 25px;
    }

    .ta-slide-counter {
        right: 24px;
        bottom: 22px;
    }
}


/* =====================================================
   REDUCED MOTION
===================================================== */

@media (prefers-reduced-motion: reduce) {

    .ta-hero-slide,
    .ta-hero-content {
        transition: none;
    }
}

</style>
