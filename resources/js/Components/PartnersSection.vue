<!-- resources\js\Components\PartnersSection.vue -->

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

/*
|--------------------------------------------------------------------------
| PARTNERS
|--------------------------------------------------------------------------
*/

const partners = ref([]);

const loading = ref(true);

const error = ref(null);

/*
|--------------------------------------------------------------------------
| FETCH PUBLIC PARTNERS
|--------------------------------------------------------------------------
*/

const fetchPartners = async () => {
    loading.value = true;
    error.value = null;

    try {
        const response = await axios.get('/api/public/partners');

        if (response.data.success) {
            partners.value = (response.data.partners || [])
                .filter(partner => partner.is_active)
                .map(partner => ({
                    ...partner,
                    logo: partner.logo_url,
                }));
        }
    } catch (err) {
        console.error('Unable to load partners:', err);

        error.value = 'Unable to load our partners at this time.';
    } finally {
        loading.value = false;
    }
};

/*
|--------------------------------------------------------------------------
| DECORATIVE PARTICLES
|--------------------------------------------------------------------------
*/

const particles = Array.from(
    { length: 12 },
    (_, index) => index
);

/*
|--------------------------------------------------------------------------
| INITIALIZE
|--------------------------------------------------------------------------
*/

onMounted(() => {
    fetchPartners();
});
</script>

<template>
    <section class="partners-section">
        <div class="partners-background"></div>

        <div class="partners-container">
            <div class="section-heading">
                <span class="heading-line"></span>
                <span class="heading-label">OUR NETWORK</span>
                <span class="heading-line"></span>

                <h2>
                    Our <span>Partners</span>
                </h2>

                <p>
                    Working together to connect aviation excellence.
                </p>
            </div>

<div class="partners-grid">

    <div
        v-for="(partner, index) in partners"
        :key="partner.id"
        class="partner-card"
        :style="{ '--delay': `${index * 1.2}s` }"
    >

        <!-- Decorative particles -->
        <span
            v-for="particle in particles"
            :key="particle"
            class="particle"
            :class="`particle-${particle + 1}`"
        ></span>

        <div class="logo-wrapper">

            <img
                :src="partner.logo"
                :alt="partner.name"
                class="partner-logo"
                loading="lazy"
            />

        </div>

        <span class="card-glow"></span>

    </div>

</div>


            <!-- <div class="partners-grid">
                <div
                    v-for="(partner, index) in partners"
                    :key="partner.name"
                    class="partner-card"
                    :style="{ '--delay': `${index * 1.2}s` }"
                >
                  
                    <span
                        v-for="particle in particles"
                        :key="particle"
                        class="particle"
                        :class="`particle-${particle + 1}`"
                    ></span>

                    <div class="logo-wrapper">
                        <img
                            :src="partner.logo"
                            :alt="partner.name"
                            class="partner-logo"
                            loading="lazy"
                        />
                    </div>

                    <span class="card-glow"></span>
                </div>
            </div> -->

            <div class="bottom-decoration">
                <span></span>
                <span class="gold-dot"></span>
                <span></span>
            </div>
        </div>
    </section>
</template>

<style scoped>
.partners-section {
    position: relative;
    overflow: hidden;
    padding: 85px 6% 75px;
    background: linear-gradient(
        135deg,
        #ffffff 0%,
        #f8f9fc 50%,
        #fffaf0 100%
    );
    font-family: "Poppins", sans-serif;
}

.partners-background {
    position: absolute;
    inset: 0;
    pointer-events: none;
    opacity: 0.35;
    background-image: radial-gradient(#c5a15b 0.7px, transparent 0.7px);
    background-size: 30px 30px;
    mask-image: linear-gradient(to bottom, transparent, black, transparent);
}

.partners-container {
    position: relative;
    z-index: 1;
    max-width: 1250px;
    margin: 0 auto;
}

.section-heading {
    text-align: center;
    margin-bottom: 55px;
}

.heading-line {
    display: inline-block;
    width: 42px;
    height: 1px;
    margin: 0 12px 4px;
    background: #c5a15b;
}

.heading-label {
    color: #c5a15b;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 4px;
}

.section-heading h2 {
    margin: 17px 0 8px;
    color: #102a4c;
    font-size: clamp(30px, 4vw, 43px);
    font-weight: 700;
    letter-spacing: -1.5px;
}

.section-heading h2 span {
    color: #c5a15b;
}

.section-heading p {
    margin: 0;
    color: #778294;
    font-size: 14px;
    letter-spacing: 0.3px;
}

.partners-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 30px;
}

.partner-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 155px;
    overflow: hidden;
    border: 1px solid rgba(197, 161, 91, 0.2);
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.85);
    box-shadow: 0 8px 28px rgba(16, 42, 76, 0.045);
    transition: border-color 0.4s ease, box-shadow 0.4s ease;
}

.partner-card:hover {
    border-color: #c5a15b;
    box-shadow: 0 14px 35px rgba(16, 42, 76, 0.1);
}

.logo-wrapper {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 75%;
    height: 105px;
}

.partner-logo {
    display: block;
    max-width: 100%;
    max-height: 85px;
    object-fit: contain;
    opacity: 0;
    filter: grayscale(100%);
    transform: scale(0.75) rotateY(-90deg);
    animation: logoSequence 7.2s ease-in-out infinite;
    animation-delay: var(--delay);
}

.partner-card:hover .partner-logo {
    filter: grayscale(0%);
}

.card-glow {
    position: absolute;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: rgba(197, 161, 91, 0.12);
    filter: blur(35px);
    opacity: 0;
    animation: glowSequence 7.2s ease-in-out infinite;
    animation-delay: var(--delay);
}

/* Floating particle effects */
.particle {
    position: absolute;
    z-index: 1;
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #c5a15b;
    opacity: 0;
    box-shadow: 0 0 8px rgba(197, 161, 91, 0.8);
    animation: particleFloat 4s ease-in-out infinite;
}

.particle-1 { top: 20%; left: 15%; animation-delay: 0s; }
.particle-2 { top: 65%; left: 20%; animation-delay: .5s; }
.particle-3 { top: 30%; right: 15%; animation-delay: 1s; }
.particle-4 { bottom: 15%; right: 25%; animation-delay: 1.5s; }
.particle-5 { top: 50%; left: 8%; animation-delay: 2s; }
.particle-6 { top: 15%; right: 35%; animation-delay: 2.5s; }
.particle-7 { bottom: 20%; left: 40%; animation-delay: 3s; }
.particle-8 { top: 75%; right: 10%; animation-delay: 1.2s; }
.particle-9 { top: 10%; left: 50%; animation-delay: 2.2s; }
.particle-10 { bottom: 10%; left: 70%; animation-delay: 3.2s; }
.particle-11 { top: 45%; right: 8%; animation-delay: 1.8s; }
.particle-12 { bottom: 35%; left: 12%; animation-delay: 2.8s; }

@keyframes logoSequence {
    0% {
        opacity: 0;
        transform: scale(0.75) rotateY(-90deg);
    }
    12% {
        opacity: 1;
        transform: scale(1) rotateY(0deg);
    }
    22% {
        opacity: 1;
        transform: scale(1) rotateY(360deg);
    }
    55% {
        opacity: 1;
        transform: scale(1) rotateY(720deg);
    }
    75% {
        opacity: 0;
        transform: scale(0.85) rotateY(900deg);
    }
    100% {
        opacity: 0;
        transform: scale(0.75) rotateY(900deg);
    }
}

@keyframes glowSequence {
    0%, 75%, 100% { opacity: 0; }
    20%, 50% { opacity: 1; }
}

@keyframes particleFloat {
    0%, 100% {
        opacity: 0;
        transform: translateY(12px) scale(0.5);
    }
    50% {
        opacity: 0.9;
        transform: translateY(-15px) scale(1.2);
    }
}

.bottom-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    margin-top: 50px;
}

.bottom-decoration span:not(.gold-dot) {
    width: 45px;
    height: 1px;
    background: linear-gradient(90deg, transparent, #c5a15b);
}

.bottom-decoration span:last-child {
    transform: rotate(180deg);
}

.gold-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #c5a15b;
}

@media (max-width: 768px) {
    .partners-section {
        padding: 65px 5%;
    }

    .partners-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .partner-card {
        min-height: 130px;
    }

    .partner-logo {
        max-height: 70px;
    }

    .section-heading {
        margin-bottom: 38px;
    }
}

@media (max-width: 420px) {
    .partners-grid {
        gap: 12px;
    }

    .partner-card {
        min-height: 115px;
    }

    .heading-label {
        letter-spacing: 2.5px;
    }

    .section-heading p {
        font-size: 12px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .partner-logo,
    .particle,
    .card-glow {
        animation: none;
        opacity: 1;
        transform: none;
    }
}
</style>
