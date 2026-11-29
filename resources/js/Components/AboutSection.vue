
<template>
    <section id="about" class="about-section">
        <div class="about-container">

            <!-- LEFT: IMAGE -->
            <div class="about-image-wrapper">
                <div class="image-frame">
                    <img
                        src="/assets/bg-00.png"
                        alt="Troy Aviation aircraft and aviation operations"
                        class="about-image"
                    />

                    <div class="image-overlay"></div>

                    <div class="image-caption">
                        <span class="caption-line"></span>
                        <span>EXCELLENCE IN AVIATION</span>
                    </div>
                </div>

                <div class="gold-decoration"></div>
            </div>

            <!-- RIGHT: CONTENT -->
            <div class="about-content">
                <div class="section-label">
                    <span></span>
                    ABOUT TROY AVIATION
                </div>

                <h2>
                    Driven by
                    <span>Excellence.</span>
                    Defined by Safety.
                </h2>

                <p class="about-intro">
                    At Troy Aviation, we are committed to delivering
                    exceptional aviation services through professionalism,
                    innovation and an uncompromising dedication to safety.
                </p>

                <p class="about-description">
                    With 20 years of expertise, our dedicated team brings
                    together highly skilled pilots, engineers and operational
                    leaders. We combine experience, precision and passion
                    to provide reliable aviation solutions tailored to
                    the needs of our clients.
                </p>

                <div class="about-divider"></div>

                <div class="about-values">
                    <div class="value-item">
                        <span class="value-number">01</span>
                        <div>
                            <h3>Safety First</h3>
                            <p>Uncompromising operational standards.</p>
                        </div>
                    </div>

                    <div class="value-item">
                        <span class="value-number">02</span>
                        <div>
                            <h3>Professional Excellence</h3>
                            <p>Expertise in every aviation operation.</p>
                        </div>
                    </div>
                </div>

                <a href="#contact" class="about-button">
                    Discover More
                    <span>→</span>
                </a>
            </div>

        </div>
    </section>
</template>

<style scoped>
.about-section {
    position: relative;
    overflow: hidden;
    padding: 100px 7%;
    background: #ffffff;
    color: #071b35;
}

.about-container {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 85px;
}

/* IMAGE */

.about-image-wrapper {
    position: relative;
    padding: 0 18px 18px 0;
}

.image-frame {
    position: relative;
    height: 540px;
    overflow: hidden;
    background: #071b35;
}

.about-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.2s ease;
}

.image-frame:hover .about-image {
    transform: scale(1.045);
}

.image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        transparent 45%,
        rgba(4, 19, 39, 0.82) 100%
    );
}

.image-caption {
    position: absolute;
    bottom: 30px;
    left: 30px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

.caption-line {
    width: 35px;
    height: 2px;
    background: #c9a45c;
}

.gold-decoration {
    position: absolute;
    width: 65%;
    height: 65%;
    right: 0;
    bottom: 0;
    border-right: 3px solid #c9a45c;
    border-bottom: 3px solid #c9a45c;
    z-index: -1;
}

/* CONTENT */

.about-content {
    padding: 15px 0;
}

.section-label {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
    color: #a98745;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.section-label span {
    width: 35px;
    height: 2px;
    background: #c9a45c;
}

.about-content h2 {
    max-width: 580px;
    margin: 0 0 25px;
    color: #071b35;
    font-size: clamp(34px, 4vw, 53px);
    font-weight: 800;
    line-height: 1.13;
    letter-spacing: -1.8px;
}

.about-content h2 span {
    color: #b18b45;
}

.about-intro {
    margin-bottom: 17px;
    color: #263b53;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.8;
}

.about-description {
    margin-bottom: 25px;
    color: #68778a;
    font-size: 14px;
    line-height: 1.9;
}

.about-divider {
    width: 100%;
    height: 1px;
    margin: 28px 0;
    background: #e7eaf0;
}

.about-values {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 35px;
}

.value-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.value-number {
    color: #b18b45;
    font-size: 13px;
    font-weight: 800;
}

.value-item h3 {
    margin: 0 0 6px;
    color: #071b35;
    font-size: 13px;
    font-weight: 800;
}

.value-item p {
    margin: 0;
    color: #788697;
    font-size: 11px;
    line-height: 1.6;
}

.about-button {
    display: inline-flex;
    align-items: center;
    gap: 25px;
    padding: 15px 24px;
    background: #071b35;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.about-button span {
    color: #d0ad68;
    font-size: 20px;
    transition: transform 0.3s ease;
}

.about-button:hover {
    background: #b18b45;
    color: #071b35;
}

.about-button:hover span {
    color: #071b35;
    transform: translateX(5px);
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .about-section {
        padding: 75px 6%;
    }

    .about-container {
        grid-template-columns: 1fr;
        gap: 45px;
    }

    .image-frame {
        height: 430px;
    }

    .about-content {
        max-width: 700px;
    }
}

@media (max-width: 600px) {
    .about-section {
        padding: 60px 5%;
    }

    .image-frame {
        height: 320px;
    }

    .about-content h2 {
        font-size: 36px;
    }

    .about-values {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .about-intro {
        font-size: 15px;
    }
}
</style>
