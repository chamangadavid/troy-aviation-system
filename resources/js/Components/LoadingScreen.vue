
<script>
export default {
    props: {
        progress: {
            type: Number,
            default: 0
        }
    },

    data() {
        return {
            isFadingOut: false,
            fadeTimer: null
        };
    },

    watch: {
        progress(newVal) {
            if (newVal >= 100 && !this.isFadingOut) {
                clearTimeout(this.fadeTimer);

                this.fadeTimer = setTimeout(() => {
                    this.isFadingOut = true;
                }, 900);
            } else if (newVal < 100) {
                clearTimeout(this.fadeTimer);
                this.isFadingOut = false;
            }
        }
    },

    beforeUnmount() {
        clearTimeout(this.fadeTimer);
    }
};
</script>

<template>
    <div
        class="loading-screen"
        :class="{ 'fade-out': isFadingOut }"
        :aria-hidden="isFadingOut"
    >
        <!-- Cinematic Background -->
        <div class="cinematic-background"></div>
        <div class="background-overlay"></div>
        <div class="background-vignette"></div>

        <!-- Decorative Lighting -->
        <div class="ambient-light ambient-light-one"></div>
        <div class="ambient-light ambient-light-two"></div>

        <!-- Main Content -->
        <div class="loading-content">

            <!-- Aviation Logo -->
            <div class="logo-section">
                <div class="logo-frame">

                    <div class="frame-corner corner-top-left"></div>
                    <div class="frame-corner corner-top-right"></div>
                    <div class="frame-corner corner-bottom-left"></div>
                    <div class="frame-corner corner-bottom-right"></div>

                    <div class="logo-inner">
                        <img
                            src="/assets/marz-logo.png"
                            alt="Troy Aviation"
                            class="loading-logo"
                        />
                    </div>

                    <div class="frame-shine"></div>
                </div>

                <div class="logo-caption">
                    <span></span>
                    ESTABLISHED EXCELLENCE
                    <span></span>
                </div>
            </div>

            <!-- Company Name -->
            <div class="company-info">
                <p class="company-overline">
                    WELCOME TO
                </p>

                <h1 class="company-name">
                    TROY <span>AVIATION</span>
                </h1>

                <div class="title-divider">
                    <span></span>
                    <div class="divider-diamond"></div>
                    <span></span>
                </div>

                <!-- <p class="company-tagline">
                    AVIATION <span>•</span>
                    EXCELLENCE <span>•</span>
                    INNOVATION
                </p> -->
            </div>

            <!-- Loading Progress -->
            <div class="progress-container">
                <div class="progress-heading">
                    <span class="loading-text">
                        PREPARING YOUR EXPERIENCE
                    </span>

                    <span class="percentage">
                        {{ Math.min(100, Math.max(0, progress)) }}%
                    </span>
                </div>

                <div
                    class="progress-bar"
                    role="progressbar"
                    :aria-valuenow="Math.min(100, Math.max(0, progress))"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="progress-fill"
                        :style="{
                            width: `${Math.min(100, Math.max(0, progress))}%`
                        }"
                    ></div>
                </div>

                <div class="progress-footer">
                    <span>ROYAL NAVY</span>
                    <span>SECURE • PROFESSIONAL • RELIABLE</span>
                </div>
            </div>

        </div>

        <!-- Bottom Branding -->
        <!-- <div class="screen-footer">
            <span>TROY AVIATION</span>
            <span class="footer-separator"></span>
            <span>YOUR JOURNEY BEGINS HERE</span>
        </div> -->
    </div>
</template>

<style scoped>
/* =========================================
   MAIN SCREEN
========================================= */
.loading-screen {
    --navy: #0B1F3A;
    --navy-dark: #050E1B;
    --gold: #C8A24D;
    --gold-light: #F2D58A;
    --white: #FFFFFF;

    position: fixed;
    inset: 0;
    z-index: 99999;

    display: flex;
    justify-content: center;
    align-items: center;

    overflow: hidden;
    isolation: isolate;

    background: var(--navy-dark);

    opacity: 1;
    visibility: visible;

    transition:
        opacity 1.2s ease,
        visibility 1.2s ease;
}

.loading-screen.fade-out {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

/* =========================================
   CINEMATIC BACKGROUND
========================================= */
.cinematic-background {
    position: absolute;
    inset: 0;
    z-index: -3;

    background-image: url("/assets/bg-00.png");
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;

    transform: scale(1.08);
    animation: cinematicZoom 18s ease-in-out infinite alternate;
}

@keyframes cinematicZoom {
    from {
        transform: scale(1.08);
    }

    to {
        transform: scale(1.17);
    }
}

/* =========================================
   NAVY OVERLAY
========================================= */
.background-overlay {
    position: absolute;
    inset: 0;
    z-index: -2;

    background:
        linear-gradient(
            90deg,
            rgba(5, 14, 27, 0.91) 0%,
            rgba(11, 31, 58, 0.76) 50%,
            rgba(5, 14, 27, 0.91) 100%
        ),
        linear-gradient(
            180deg,
            rgba(5, 14, 27, 0.3) 0%,
            rgba(5, 14, 27, 0.72) 100%
        );
}

.background-vignette {
    position: absolute;
    inset: 0;
    z-index: -1;

    background:
        radial-gradient(
            ellipse at center,
            transparent 15%,
            rgba(0, 0, 0, 0.35) 100%
        );
}

/* =========================================
   AMBIENT GOLD LIGHTING
========================================= */
.ambient-light {
    position: absolute;
    width: 380px;
    height: 380px;
    border-radius: 50%;

    background: radial-gradient(
        circle,
        rgba(200, 162, 77, 0.12),
        transparent 70%
    );

    pointer-events: none;
    filter: blur(20px);
}

.ambient-light-one {
    top: -180px;
    left: -100px;
    animation: ambientMove 10s ease-in-out infinite alternate;
}

.ambient-light-two {
    right: -130px;
    bottom: -200px;
    animation: ambientMove 12s ease-in-out infinite alternate-reverse;
}

@keyframes ambientMove {
    from {
        transform: translate(0, 0);
        opacity: 0.5;
    }

    to {
        transform: translate(40px, 30px);
        opacity: 1;
    }
}

/* =========================================
   CONTENT
========================================= */
.loading-content {
    width: min(650px, calc(100% - 35px));

    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 36px;

    padding: 30px 0;

    animation: contentReveal 1.2s ease both;
}

@keyframes contentReveal {
    from {
        opacity: 0;
        transform: translateY(35px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================
   SQUARE LOGO FRAME
========================================= */
.logo-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 17px;
}

.logo-frame {
    position: relative;

    width: 155px;
    height: 155px;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 9px;

    border: 1px solid rgba(200, 162, 77, 0.75);

    background: rgba(11, 31, 58, 0.45);

    box-shadow:
        0 0 30px rgba(200, 162, 77, 0.13),
        inset 0 0 25px rgba(200, 162, 77, 0.08);

    backdrop-filter: blur(8px);

    animation: frameGlow 3s ease-in-out infinite alternate;
}

@keyframes frameGlow {
    from {
        box-shadow:
            0 0 18px rgba(200, 162, 77, 0.12),
            inset 0 0 15px rgba(200, 162, 77, 0.04);
    }

    to {
        box-shadow:
            0 0 38px rgba(200, 162, 77, 0.27),
            inset 0 0 25px rgba(200, 162, 77, 0.12);
    }
}

.logo-inner {
    width: 100%;
    height: 100%;

    display: flex;
    justify-content: center;
    align-items: center;

    background: rgba(255, 255, 255, 0.96);
    overflow: hidden;
}

.loading-logo {
    width: 88%;
    height: 88%;
    object-fit: contain;

    animation: logoReveal 1.5s ease both;
}

@keyframes logoReveal {
    from {
        opacity: 0;
        transform: scale(0.85);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* =========================================
   FRAME CORNERS
========================================= */
.frame-corner {
    position: absolute;
    width: 19px;
    height: 19px;
    z-index: 3;
    border-color: var(--gold-light);
    border-style: solid;
}

.corner-top-left {
    top: -4px;
    left: -4px;
    border-width: 2px 0 0 2px;
}

.corner-top-right {
    top: -4px;
    right: -4px;
    border-width: 2px 2px 0 0;
}

.corner-bottom-left {
    bottom: -4px;
    left: -4px;
    border-width: 0 0 2px 2px;
}

.corner-bottom-right {
    bottom: -4px;
    right: -4px;
    border-width: 0 2px 2px 0;
}

/* =========================================
   GOLD LIGHT SWEEP
========================================= */
.frame-shine {
    position: absolute;
    inset: 0;
    z-index: 4;

    overflow: hidden;
    pointer-events: none;
}

.frame-shine::after {
    content: "";
    position: absolute;

    top: -100%;
    left: -80%;

    width: 45%;
    height: 300%;

    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.2),
        transparent
    );

    transform: rotate(35deg);
    animation: lightSweep 4s ease-in-out infinite;
}

@keyframes lightSweep {
    0% {
        left: -80%;
    }

    50% {
        left: 140%;
    }

    100% {
        left: 140%;
    }
}

/* =========================================
   LOGO CAPTION
========================================= */
.logo-caption {
    display: flex;
    align-items: center;
    gap: 10px;

    color: var(--gold-light);

    font-size: 9px;
    font-weight: 600;
    letter-spacing: 3px;
}

.logo-caption span {
    width: 22px;
    height: 1px;
    background: var(--gold);
}

/* =========================================
   COMPANY BRANDING
========================================= */
.company-info {
    width: 100%;
    text-align: center;
}

.company-overline {
    margin: 0 0 12px;

    color: rgba(255, 255, 255, 0.75);

    font-size: 11px;
    font-weight: 500;
    letter-spacing: 5px;
}

.company-name {
    margin: 0;

    color: var(--white);

    font-size: clamp(30px, 5vw, 48px);
    font-weight: 800;
    line-height: 1.2;

    letter-spacing: 4px;
}

.company-name span {
    color: var(--gold-light);
}

.title-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    margin: 20px auto;
}

.title-divider > span {
    width: 65px;
    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        var(--gold)
    );
}

.title-divider > span:last-child {
    transform: rotate(180deg);
}

.divider-diamond {
    width: 7px;
    height: 7px;

    background: var(--gold);
    transform: rotate(45deg);
}

.company-tagline {
    margin: 0;

    color: rgba(255, 255, 255, 0.85);

    font-size: 11px;
    font-weight: 500;
    letter-spacing: 3px;
}

.company-tagline span {
    padding: 0 5px;
    color: var(--gold);
}

/* =========================================
   PROGRESS
========================================= */
.progress-container {
    width: min(350px, 85vw);
    margin-top: 8px;
}

.progress-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;

    margin-bottom: 12px;
}

.loading-text {
    color: rgba(255, 255, 255, 0.72);

    font-size: 9px;
    font-weight: 600;
    letter-spacing: 1.8px;
}

.percentage {
    color: var(--gold-light);

    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.progress-bar {
    width: 100%;
    height: 3px;

    overflow: hidden;

    background: rgba(255, 255, 255, 0.16);
}

.progress-fill {
    position: relative;

    height: 100%;

    background: linear-gradient(
        90deg,
        #A67C2D,
        var(--gold-light),
        #A67C2D
    );

    background-size: 200% 100%;

    transition: width 0.45s ease;

    animation: progressShimmer 2s linear infinite;
}

@keyframes progressShimmer {
    from {
        background-position: 100% 0;
    }

    to {
        background-position: -100% 0;
    }
}

.progress-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;

    margin-top: 12px;

    color: rgba(255, 255, 255, 0.5);

    font-size: 8px;
    letter-spacing: 1px;
}

/* =========================================
   BOTTOM BRANDING
========================================= */
.screen-footer {
    position: absolute;
    bottom: 25px;
    left: 0;
    right: 0;

    display: flex;
    justify-content: center;
    align-items: center;
    gap: 13px;

    color: rgba(255, 255, 255, 0.55);

    font-size: 9px;
    font-weight: 500;
    letter-spacing: 2px;
}

.screen-footer span:first-child {
    color: var(--gold);
}

.footer-separator {
    width: 20px;
    height: 1px;
    background: var(--gold);
}

/* =========================================
   RESPONSIVE
========================================= */
@media (max-width: 600px) {
    .loading-content {
        gap: 30px;
    }

    .logo-frame {
        width: 125px;
        height: 125px;
    }

    .company-name {
        font-size: 29px;
        letter-spacing: 2px;
    }

    .company-overline {
        font-size: 9px;
        letter-spacing: 4px;
    }

    .company-tagline {
        font-size: 9px;
        letter-spacing: 1.5px;
    }

    .logo-caption {
        font-size: 8px;
        letter-spacing: 2px;
    }

    .progress-container {
        width: 280px;
    }

    .screen-footer {
        bottom: 17px;
        font-size: 7px;
        letter-spacing: 1px;
    }
}

@media (max-width: 380px) {
    .company-name {
        font-size: 24px;
    }

    .logo-frame {
        width: 110px;
        height: 110px;
    }

    .progress-footer {
        font-size: 7px;
    }
}

/* =========================================
   REDUCED MOTION ACCESSIBILITY
========================================= */
@media (prefers-reduced-motion: reduce) {
    .cinematic-background,
    .loading-content,
    .loading-logo,
    .logo-frame,
    .frame-shine::after,
    .ambient-light {
        animation: none !important;
    }

    .loading-screen,
    .progress-fill {
        transition-duration: 0.01ms !important;
    }
}
</style>
