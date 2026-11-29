
<template>
    <section class="experience-section">
        <div class="experience-overlay"></div>

        <div class="experience-content">
            <span class="section-label">EXCELLENCE IN AVIATION</span>

            <div class="gold-divider"></div>

            <h2>
                Experience. Expertise.
                <span>Excellence.</span>
            </h2>

            <p>
                With 20 years of expertise, our dedicated team brings
                together highly skilled pilots, engineers, and operational
                leaders, united by a shared commitment to excellence,
                safety, and exceptional service.
            </p>

            <a
                href="https://www.baraviationug.com/#"
                target="_blank"
                rel="noopener noreferrer"
                class="contact-button"
            >
                Contact Us Now
                <span class="arrow">→</span>
            </a>
        </div>

        <div class="experience-badge">
            <strong>20</strong>
            <span>YEARS OF EXPERIENCE</span>
        </div>
    </section>
</template>

<style scoped>
.experience-section {
    position: relative;
    min-height: 520px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding: 80px 24px;
    color: #fff;
    background:
        url('/assets/bg-00.png') center/cover no-repeat;
}

.experience-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(0, 0, 0, 0.94),
        rgba(0, 0, 0, 0.76),
        rgba(0, 0, 0, 0.88)
    );
}

.experience-content {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 850px;
    text-align: center;
    animation: fadeUp 1s ease both;
}

.section-label {
    color: #D4AF37;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 4px;
}

.gold-divider {
    width: 65px;
    height: 3px;
    margin: 22px auto;
    background: #D4AF37;
}

.experience-content h2 {
    margin-bottom: 24px;
    font-size: clamp(32px, 5vw, 56px);
    line-height: 1.15;
    font-weight: 700;
    color: #FFF7EB;
}

.experience-content h2 span {
    color: #D4AF37;
    font-style: italic;
}

.experience-content p {
    max-width: 760px;
    margin: 0 auto 34px;
    color: #e5e5e5;
    font-size: 16px;
    line-height: 1.9;
}

.contact-button {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    padding: 15px 28px;
    border: 1px solid #D4AF37;
    border-radius: 4px;
    background: #D4AF37;
    color: #17130a;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.contact-button:hover {
    background: transparent;
    color: #D4AF37;
    transform: translateY(-3px);
}

.arrow {
    font-size: 20px;
    transition: transform 0.3s ease;
}

.contact-button:hover .arrow {
    transform: translateX(5px);
}

.experience-badge {
    position: absolute;
    right: 5%;
    bottom: 30px;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #D4AF37;
}

.experience-badge strong {
    font-size: 42px;
    line-height: 1;
}

.experience-badge span {
    margin-top: 6px;
    font-size: 9px;
    letter-spacing: 2px;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 640px) {
    .experience-section {
        min-height: 480px;
        padding: 65px 20px 100px;
    }

    .experience-content p {
        font-size: 14px;
        line-height: 1.8;
    }

    .experience-badge {
        right: 50%;
        bottom: 18px;
        transform: translateX(50%);
    }

    .experience-badge strong {
        font-size: 30px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .experience-content {
        animation: none;
    }

    .contact-button,
    .arrow {
        transition: none;
    }
}
</style>
