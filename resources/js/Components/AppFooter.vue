
<script setup>
import { Link } from "@inertiajs/vue3";
</script>

<template>
    <footer class="site-footer">
        <!-- Main Footer -->
        <div class="footer-main">
            <div class="footer-container">

                <!-- Company Branding -->
                <div class="footer-brand">
                    <Link href="/" class="brand-logo">
                        <img
                            src="/assets/aaib.png"
                            alt="Troy Aviation Logo"
                        />
                    </Link>

                    <h2 class="brand-name">
                        TROY <span>AVIATION</span>
                    </h2>

                    <div class="gold-line"></div>

                    <p class="brand-description">
                        Delivering excellence in aviation through
                        professional services, innovation, safety
                        and operational integrity.
                    </p>

                    <div class="brand-tagline">
                        <span class="tagline-dot"></span>
                        Excellence in Aviation
                    </div>
                </div>

                <!-- Navigation -->
                <div class="footer-column">
                    <h3 class="footer-heading">Navigation</h3>

                    <div class="footer-links">
                        <Link href="/all-bookings">Commercial Aircraft</Link>
                        <Link href="/all-bookings">Bookings</Link>
                        <Link href="/cargo">Cargo Delivery</Link>
                        <Link href="/all-charter">Charter Request</Link>
                    </div>
                </div>

                <!-- Company -->
                <div class="footer-column">
                    <h3 class="footer-heading">Company</h3>

                    <div class="footer-links">
                        <Link href="/about-us">About Us</Link>
                        <a href="mailto:info@troyaviation.com">
                            Mail Us
                        </a>
                        <Link href="/contact">Contact</Link>
                    </div>
                </div>

                <!-- Contact -->
                <div class="footer-column contact-column">
                    <h3 class="footer-heading">Contact</h3>

                    <div class="contact-item">
                        <span class="contact-icon">☎</span>
                        <div>
                            <strong>Call Us</strong>
                            <a href="tel:+260970000000">
                                +260 970 000 000
                            </a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">✉</span>
                        <div>
                            <strong>Email Us</strong>
                            <a href="mailto:info@troyaviation.com">
                                info@troyaviation.com
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="footer-column socials-column">
                    <h3 class="footer-heading">Social</h3>

                    <div class="social-links">
                        <a
                            href="#"
                            aria-label="Facebook"
                            title="Facebook"
                        >f</a>

                        <a
                            href="#"
                            aria-label="Instagram"
                            title="Instagram"
                        >◎</a>

                        <a
                            href="#"
                            aria-label="LinkedIn"
                            title="LinkedIn"
                        >in</a>

                        <a
                            href="#"
                            aria-label="X"
                            title="X"
                        >𝕏</a>
                    </div>

                    <p class="social-caption">
                        Connect with Troy Aviation.
                    </p>
                </div>

            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <span>
                    © {{ new Date().getFullYear() }} Troy Aviation.
                    All rights reserved.
                </span>

                <span class="footer-bottom-divider">|</span>

                <span>
                    Designed & Developed by Chamanga David.
                </span>
            </div>
        </div>
    </footer>
</template>

<style scoped>
/* =========================================
   BRAND VARIABLES
========================================= */
.site-footer {
    --navy: #0B1F3A;
    --navy-light: #142E50;
    --gold: #C8A24D;
    --white: #FFFFFF;
    --muted: #B8C3D1;

    width: 100%;
    background: var(--navy);
    color: var(--white);
    border-top: 4px solid var(--gold);
}

/* =========================================
   MAIN FOOTER
========================================= */
.footer-main {
    padding: 65px 0 55px;
    background:
        radial-gradient(
            circle at 15% 20%,
            rgba(200, 162, 77, 0.08),
            transparent 32%
        ),
        var(--navy);
}

.footer-container {
    width: min(1200px, calc(100% - 60px));
    margin: 0 auto;

    display: grid;
    grid-template-columns: 1.6fr 0.8fr 0.9fr 1.1fr 0.7fr;
    gap: 42px;
    align-items: start;
}

/* =========================================
   BRAND
========================================= */
.footer-brand {
    max-width: 290px;
}

.brand-logo {
    display: inline-flex;
    align-items: center;
    margin-bottom: 17px;
}

.brand-logo img {
    width: 95px;
    height: 75px;
    object-fit: contain;
}

.brand-name {
    margin: 0;
    color: var(--white);
    font-size: 23px;
    font-weight: 800;
    letter-spacing: 2px;
}

.brand-name span {
    color: var(--gold);
}

.gold-line {
    width: 48px;
    height: 3px;
    margin: 17px 0;
    background: var(--gold);
    border-radius: 5px;
}

.brand-description {
    margin: 0;
    color: var(--muted);
    font-size: 13px;
    line-height: 1.9;
}

.brand-tagline {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 20px;
    color: var(--gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.tagline-dot {
    width: 7px;
    height: 7px;
    background: var(--gold);
    border-radius: 50%;
}

/* =========================================
   FOOTER COLUMNS
========================================= */
.footer-column {
    min-height: 175px;
    padding-left: 25px;
    border-left: 1px solid rgba(200, 162, 77, 0.3);
}

.footer-heading {
    position: relative;
    margin: 5px 0 27px;
    padding-bottom: 13px;

    color: var(--white);
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1.3px;
    text-transform: uppercase;
}

.footer-heading::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;

    width: 30px;
    height: 2px;
    background: var(--gold);
}

/* =========================================
   NAVIGATION LINKS
========================================= */
.footer-links {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.footer-links a {
    width: fit-content;
    color: var(--muted);
    font-size: 13px;
    text-decoration: none;
    transition: color 0.25s ease, transform 0.25s ease;
}

.footer-links a:hover {
    color: var(--gold);
    transform: translateX(5px);
}

/* =========================================
   CONTACT
========================================= */
.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 22px;
}

.contact-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;
    flex: 0 0 32px;

    border: 1px solid rgba(200, 162, 77, 0.5);
    border-radius: 50%;

    color: var(--gold);
    font-size: 15px;
}

.contact-item div {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.contact-item strong {
    color: var(--white);
    font-size: 12px;
}

.contact-item a {
    color: var(--muted);
    font-size: 11px;
    text-decoration: none;
    overflow-wrap: anywhere;
    transition: color 0.2s ease;
}

.contact-item a:hover {
    color: var(--gold);
}

/* =========================================
   SOCIAL LINKS
========================================= */
.social-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.social-links a {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 34px;
    height: 34px;

    border: 1px solid rgba(200, 162, 77, 0.45);
    border-radius: 50%;

    color: var(--white);
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;

    transition: all 0.25s ease;
}

.social-links a:hover {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--navy);
    transform: translateY(-3px);
}

.social-caption {
    margin-top: 17px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.6;
}

/* =========================================
   COPYRIGHT
========================================= */
.footer-bottom {
    padding: 20px 20px;
    background: #07172B;
    border-top: 1px solid rgba(200, 162, 77, 0.25);
}

.footer-bottom-content {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;

    color: var(--muted);
    font-size: 11px;
    text-align: center;
}

.footer-bottom-divider {
    color: var(--gold);
}

/* =========================================
   TABLET
========================================= */
@media (max-width: 1050px) {
    .footer-container {
        grid-template-columns: 1.4fr 1fr 1fr;
        gap: 35px;
    }

    .footer-brand {
        grid-row: span 2;
    }

    .footer-column {
        padding-left: 20px;
    }

    .socials-column {
        min-height: auto;
    }

    .social-links {
        flex-direction: row;
        flex-wrap: wrap;
    }
}

/* =========================================
   MOBILE
========================================= */
@media (max-width: 650px) {
    .footer-main {
        padding: 45px 0 35px;
    }

    .footer-container {
        width: calc(100% - 40px);
        grid-template-columns: 1fr 1fr;
        gap: 35px 20px;
    }

    .footer-brand {
        grid-column: 1 / -1;
        grid-row: auto;
        max-width: 100%;
        padding-bottom: 25px;
        border-bottom: 1px solid rgba(200, 162, 77, 0.3);
    }

    .footer-column {
        min-height: auto;
        padding-left: 15px;
    }

    .contact-column {
        grid-column: 1 / -1;
    }

    .socials-column {
        grid-column: 1 / -1;
    }

    .social-links {
        flex-direction: row;
        gap: 12px;
    }

    .footer-heading {
        margin-bottom: 20px;
        font-size: 12px;
    }

    .footer-links {
        gap: 13px;
    }

    .footer-links a {
        font-size: 12px;
    }

    .footer-bottom-content {
        flex-direction: column;
        gap: 7px;
        line-height: 1.6;
    }

    .footer-bottom-divider {
        display: none;
    }
}

@media (max-width: 380px) {
    .footer-container {
        grid-template-columns: 1fr;
    }

    .footer-brand,
    .contact-column,
    .socials-column {
        grid-column: auto;
    }
}
</style>
