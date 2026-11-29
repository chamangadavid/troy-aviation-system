
<script setup>
import { ArrowUpOutlined } from "@ant-design/icons-vue";

const services = [
    {
        number: "01",
        title: "Private Jet",
        subtitle: "PRIVATE AVIATION",
        description:
            "Experience exceptional private air travel with comfort, flexibility and personalised service.",
        icon: "plane",
        link: "#contact",
    },
    {
        number: "02",
        title: "Cargo",
        subtitle: "AIR CARGO SOLUTIONS",
        description:
            "Reliable air cargo solutions designed to move your goods safely, efficiently and on time.",
        icon: "cargo",
        link: "#contact",
    },
    {
        number: "03",
        title: "Drones",
        subtitle: "UNMANNED AVIATION",
        description:
            "Innovative drone services delivering advanced aerial capabilities and operational solutions.",
        icon: "drone",
        link: "#contact",
    },
    {
        number: "04",
        title: "MedEvac",
        subtitle: "MEDICAL AIR EVACUATION",
        description:
            "Responsive medical evacuation services focused on patient care, safety and timely transportation.",
        icon: "medical",
        link: "#contact",
    },
    {
        number: "05",
        title: "Academy",
        subtitle: "AVIATION TRAINING",
        description:
            "Developing aviation professionals through quality training, practical knowledge and industry expertise.",
        icon: "academy",
        link: "#contact",
    },
];
</script>

<template>
    <section id="services" class="services-section">
        <div class="services-container">

            <!-- Section heading -->
            <div class="section-heading">
                <div class="eyebrow">
                    <span class="eyebrow-line"></span>
                    WHAT WE DO
                    <span class="eyebrow-line"></span>
                </div>

                <h2>
                    Aviation Services.
                    <span>Without Compromise.</span>
                </h2>

                <p>
                    Delivering specialised aviation solutions through
                    expertise, innovation and an uncompromising commitment
                    to excellence.
                </p>
            </div>

            <!-- Service cards -->
            <div class="services-grid">
                <article
                    v-for="service in services"
                    :key="service.number"
                    class="service-card"
                >
                    <div class="card-top">
                        <span class="service-number">{{ service.number }}</span>

                        <span class="service-icon">
                            <!-- Private Jet -->
                            <svg v-if="service.icon === 'plane'" viewBox="0 0 48 48" fill="none">
                                <path d="M5 26.5L20 22L30 7C31.5 4.8 35 5.5 35 8L29 20L42 23C45 24 45 27 42 28L27 28L19 40L15 40L18 28L7 30L5 26.5Z"
                                    stroke="currentColor" stroke-width="1.7"
                                    stroke-linejoin="round"/>
                            </svg>

                            <!-- Cargo -->
                            <svg v-else-if="service.icon === 'cargo'" viewBox="0 0 48 48" fill="none">
                                <path d="M7 14L24 5L41 14V34L24 43L7 34V14Z"
                                    stroke="currentColor" stroke-width="1.7"
                                    stroke-linejoin="round"/>
                                <path d="M7 14L24 23L41 14M24 23V43M15.5 9.5L32.5 18.5"
                                    stroke="currentColor" stroke-width="1.7"
                                    stroke-linejoin="round"/>
                            </svg>

                            <!-- Drones -->
                            <svg v-else-if="service.icon === 'drone'" viewBox="0 0 48 48" fill="none">
                                <rect x="19" y="19" width="10" height="10" rx="2"
                                    stroke="currentColor" stroke-width="1.7"/>
                                <path d="M19 21L10 12M29 21L38 12M19 27L10 36M29 27L38 36"
                                    stroke="currentColor" stroke-width="1.7"/>
                                <circle cx="8" cy="10" r="5" stroke="currentColor" stroke-width="1.7"/>
                                <circle cx="40" cy="10" r="5" stroke="currentColor" stroke-width="1.7"/>
                                <circle cx="8" cy="38" r="5" stroke="currentColor" stroke-width="1.7"/>
                                <circle cx="40" cy="38" r="5" stroke="currentColor" stroke-width="1.7"/>
                            </svg>

                            <!-- MedEvac -->
                            <svg v-else-if="service.icon === 'medical'" viewBox="0 0 48 48" fill="none">
                                <path d="M24 42S6 31 6 18C6 8 19 5 24 15C29 5 42 8 42 18C42 31 24 42 24 42Z"
                                    stroke="currentColor" stroke-width="1.7"
                                    stroke-linejoin="round"/>
                                <path d="M24 17V29M18 23H30"
                                    stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round"/>
                            </svg>

                            <!-- Academy -->
                            <svg v-else viewBox="0 0 48 48" fill="none">
                                <path d="M4 17L24 7L44 17L24 27L4 17Z"
                                    stroke="currentColor" stroke-width="1.7"
                                    stroke-linejoin="round"/>
                                <path d="M12 21V31C19 37 29 37 36 31V21M44 17V31"
                                    stroke="currentColor" stroke-width="1.7"
                                    stroke-linejoin="round"/>
                                <circle cx="44" cy="34" r="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="card-content">
                        <span class="service-subtitle">
                            {{ service.subtitle }}
                        </span>

                        <h3>{{ service.title }}</h3>

                        <p>{{ service.description }}</p>
                    </div>

                    <a :href="service.link" class="service-link">
                        <span>Explore Service</span>
                        <span class="arrow-icon">
                            <ArrowUpOutlined :size="17" />
                        </span>
                    </a>

                    <span class="card-decoration"></span>
                </article>
            </div>

            <!-- Bottom statement -->
            <div class="services-bottom">
                <span class="bottom-line"></span>
                <p>Excellence in every aspect of aviation.</p>
                <span class="bottom-line"></span>
            </div>
        </div>
    </section>
</template>

<style scoped>
.services-section {
    position: relative;
    overflow: hidden;
    padding: 105px 6%;
    background: #ffffff;
    color: #071a35;
}

.services-container {
    max-width: 1400px;
    margin: 0 auto;
}

/* Heading */
.section-heading {
    max-width: 760px;
    margin: 0 auto 58px;
    text-align: center;
}

.eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    margin-bottom: 19px;
    color: #a98235;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.eyebrow-line {
    width: 32px;
    height: 1px;
    background: #b89550;
}

.section-heading h2 {
    margin: 0;
    color: #071a35;
    font-size: clamp(32px, 4.2vw, 52px);
    font-weight: 800;
    line-height: 1.13;
    letter-spacing: -1.8px;
}

.section-heading h2 span {
    display: block;
    color: #a98235;
}

.section-heading p {
    max-width: 620px;
    margin: 19px auto 0;
    color: #697587;
    font-size: 15px;
    line-height: 1.8;
}

/* Cards grid */
.services-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 22px;
}

.service-card {
    position: relative;
    display: flex;
    flex-direction: column;
    grid-column: span 2;
    min-height: 340px;
    overflow: hidden;
    padding: 29px 27px 25px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 5px;
    background: #071a35;
    color: #ffffff;
    transition:
        transform 0.45s ease,
        border-color 0.45s ease,
        box-shadow 0.45s ease;
}

.service-card:nth-child(4) {
    grid-column: 2 / span 2;
}

.service-card:nth-child(5) {
    grid-column: 4 / span 2;
}

.service-card:hover {
    transform: translateY(-9px);
    border-color: #b89550;
    box-shadow: 0 22px 45px rgba(7, 26, 53, 0.17);
}

/* Gold top accent */
.service-card::before {
    position: absolute;
    top: 0;
    left: 0;
    width: 0;
    height: 3px;
    background: #c5a15a;
    content: "";
    transition: width 0.45s ease;
}

.service-card:hover::before {
    width: 100%;
}

.card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
}

.service-number {
    color: rgba(255, 255, 255, 0.38);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
}

.service-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    border: 1px solid rgba(197, 161, 90, 0.45);
    border-radius: 50%;
    color: #c5a15a;
    transition:
        background 0.4s ease,
        color 0.4s ease,
        transform 0.4s ease;
}

.service-icon svg {
    width: 32px;
    height: 32px;
}

.service-card:hover .service-icon {
    transform: rotate(-8deg);
    background: #c5a15a;
    color: #071a35;
}

.card-content {
    position: relative;
    z-index: 1;
    margin-top: 30px;
}

.service-subtitle {
    color: #c5a15a;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.card-content h3 {
    margin: 10px 0 12px;
    color: #ffffff;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.card-content p {
    max-width: 340px;
    margin: 0;
    color: #b5bfce;
    font-size: 13px;
    line-height: 1.8;
}

/* Link */
.service-link {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: auto;
    padding-top: 25px;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.arrow-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: 1px solid rgba(197, 161, 90, 0.6);
    border-radius: 50%;
    color: #c5a15a;
    transition: all 0.35s ease;
}

.service-link:hover .arrow-icon {
    transform: translate(3px, -3px);
    background: #c5a15a;
    color: #071a35;
}

.card-decoration {
    position: absolute;
    right: -65px;
    bottom: -85px;
    width: 180px;
    height: 180px;
    border: 1px solid rgba(197, 161, 90, 0.09);
    border-radius: 50%;
    pointer-events: none;
}

.card-decoration::after {
    position: absolute;
    inset: 18px;
    border: 1px solid rgba(197, 161, 90, 0.07);
    border-radius: 50%;
    content: "";
}

/* Bottom statement */
.services-bottom {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    margin-top: 53px;
}

.services-bottom p {
    margin: 0;
    color: #778294;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1.2px;
    text-align: center;
}

.bottom-line {
    width: 48px;
    height: 1px;
    background: #c5a15a;
}

/* Responsive */
@media (max-width: 1000px) {
    .services-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .service-card,
    .service-card:nth-child(4),
    .service-card:nth-child(5) {
        grid-column: auto;
    }

    .service-card:last-child {
        grid-column: 1 / -1;
    }
}

@media (max-width: 640px) {
    .services-section {
        padding: 75px 5%;
    }

    .section-heading {
        margin-bottom: 38px;
    }

    .section-heading h2 {
        font-size: 34px;
    }

    .section-heading p {
        font-size: 13px;
    }

    .services-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .service-card,
    .service-card:nth-child(4),
    .service-card:nth-child(5),
    .service-card:last-child {
        grid-column: auto;
        min-height: 315px;
    }

    .services-bottom {
        gap: 10px;
    }

    .bottom-line {
        width: 25px;
    }

    .services-bottom p {
        font-size: 10px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .service-card,
    .service-icon,
    .arrow-icon {
        transition: none;
    }
}
</style>
