<!-- resources\js\Pages\Site\Team.vue -->
<script setup>
import { Head } from '@inertiajs/vue3'
import Header from '@/Components/Header.vue'
import AppFooter from '@/Components/AppFooter.vue'
import {
    LinkedinOutlined,
    MailOutlined,
    ArrowRightOutlined,
    SafetyCertificateOutlined,
    TeamOutlined,
    GlobalOutlined,
} from '@ant-design/icons-vue'


/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({

    teamMembers: {
        type: Array,
        default: () => [],
    },

})


/*
|--------------------------------------------------------------------------
| TEAM MEMBER HELPERS
|--------------------------------------------------------------------------
*/

const getInitials = (member) => {

    if (member.initials) {
        return member.initials
    }

    return (member.name || '')
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map(word => word.charAt(0).toUpperCase())
        .join('')

}

// const teamMembers = [
//     {
//         name: 'Name to be added',
//         position: 'Chief Executive Officer',
//         department: 'Executive Leadership',
//         initials: 'CEO',
//         image: null,
//         email: '',
//         linkedin: '',
//     },
//     {
//         name: 'Name to be added',
//         position: 'Director of Operations',
//         department: 'Operations',
//         initials: 'DO',
//         image: null,
//         email: '',
//         linkedin: '',
//     },
//     {
//         name: 'Name to be added',
//         position: 'Finance Director',
//         department: 'Finance',
//         initials: 'FD',
//         image: null,
//         email: '',
//         linkedin: '',
//     },
//     {
//         name: 'Name to be added',
//         position: 'Commercial Director',
//         department: 'Commercial',
//         initials: 'CD',
//         image: null,
//         email: '',
//         linkedin: '',
//     },
// ]

const values = [
    {
        icon: SafetyCertificateOutlined,
        title: 'Safety First',
        description: 'We place safety, responsibility and professionalism at the centre of our aviation operations.',
    },
    {
        icon: TeamOutlined,
        title: 'People & Teamwork',
        description: 'We believe in collaboration, shared responsibility and the strength of our people.',
    },
    {
        icon: GlobalOutlined,
        title: 'Excellence',
        description: 'We pursue high standards in service delivery, operational performance and customer experience.',
    },
]
</script>

<template>
    <Head title="Our Team | Troy Aviation" />

    <div class="team-page">
        <Header />

        <!-- HERO -->
        <section class="team-hero">
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <span class="hero-eyebrow">
                    TROY AVIATION / OUR PEOPLE
                </span>

                <h1>
                    The people behind
                    <span>every journey.</span>
                </h1>

                <div class="gold-divider"></div>

                <p>
                    Meet the people whose leadership, expertise and dedication
                    help drive Troy Aviation forward. Our team is committed to
                    delivering professional aviation solutions with excellence
                    and integrity.
                </p>

                <a href="#leadership" class="hero-button">
                    Meet Our Team
                    <ArrowRightOutlined />
                </a>
            </div>

            <div class="hero-bottom">
                <span>OUR PEOPLE</span>
                <span class="hero-line"></span>
                <span>OUR STRENGTH</span>
            </div>
        </section>

        <!-- INTRODUCTION -->
        <section class="team-intro">
            <div class="intro-container">
                <div class="intro-label">
                    <span class="section-eyebrow">THE PEOPLE OF TROY AVIATION</span>
                    <h2>
                        Driven by people.
                        <span>United by aviation.</span>
                    </h2>
                </div>

                <div class="intro-text">
                    <p>
                        Behind every successful aviation operation is a team
                        of dedicated professionals. At Troy Aviation, our people
                        bring together leadership, knowledge and a shared
                        commitment to providing dependable aviation services.
                    </p>
                </div>
            </div>
        </section>

        <!-- LEADERSHIP TEAM -->
         <!-- =====================================================
     LEADERSHIP TEAM
====================================================== -->

<section id="leadership" class="leadership-section">

    <div class="section-heading">

        <span class="section-eyebrow">
            MEET THE PEOPLE
        </span>

        <h2>
            Our Leadership & Management
        </h2>

        <p>
            The individuals guiding our strategy, operations and
            commitment to aviation excellence.
        </p>

    </div>


    <!-- TEAM MEMBERS -->

    <div v-if="teamMembers.length" class="team-grid">

        <article
            v-for="(member, index) in teamMembers"
            :key="member.id"
            class="team-card"
        >

            <!-- PROFILE IMAGE -->

            <div class="member-photo">

                <img
                    v-if="member.image_url"
                    :src="member.image_url"
                    :alt="member.name"
                    loading="lazy"
                />

                <div v-else class="photo-placeholder">

                    <span>
                        {{ getInitials(member) }}
                    </span>

                </div>


                <!-- NUMBER -->

                <div class="photo-number">
                    {{ String(index + 1).padStart(2, '0') }}
                </div>


                <!-- SOCIAL LINKS -->

                <div class="member-overlay">

                    <a
                        v-if="member.linkedin"
                        :href="member.linkedin"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="LinkedIn profile"
                    >
                        <LinkedinOutlined />
                    </a>


                    <a
                        v-if="member.email"
                        :href="`mailto:${member.email}`"
                        aria-label="Email team member"
                    >
                        <MailOutlined />
                    </a>

                </div>

            </div>


            <!-- MEMBER INFORMATION -->

            <div class="member-details">

                <span class="member-department">
                    {{ member.department || 'Troy Aviation' }}
                </span>

                <h3>
                    {{ member.name }}
                </h3>

                <p>
                    {{ member.position }}
                </p>

                <div class="member-divider"></div>

            </div>

        </article>

    </div>


    <!-- EMPTY STATE -->

    <div v-else class="empty-team">

        <div class="empty-team-icon">
            <TeamOutlined />
        </div>

        <h3>
            Our team is growing
        </h3>

        <p>
            Our team profiles will be available here soon.
            Please check back for updates.
        </p>

    </div>

</section>

        <!-- <section id="leadership" class="leadership-section">
            <div class="section-heading">
                <span class="section-eyebrow">MEET THE PEOPLE</span>
                <h2>Our Leadership & Management</h2>
                <p>
                    The individuals guiding our strategy, operations and
                    commitment to aviation excellence.
                </p>
            </div>

            <div class="team-grid">
                <article
                    v-for="(member, index) in teamMembers"
                    :key="index"
                    class="team-card"
                >
                    <div class="member-photo">
                        <img
                            v-if="member.image"
                            :src="member.image"
                            :alt="member.name"
                        />

                        <div v-else class="photo-placeholder">
                            <span>{{ member.initials }}</span>
                        </div>

                        <div class="photo-number">
                            {{ String(index + 1).padStart(2, '0') }}
                        </div>

                        <div class="member-overlay">
                            <a
                                v-if="member.linkedin"
                                :href="member.linkedin"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="LinkedIn profile"
                            >
                                <LinkedinOutlined />
                            </a>

                            <a
                                v-if="member.email"
                                :href="`mailto:${member.email}`"
                                aria-label="Email team member"
                            >
                                <MailOutlined />
                            </a>
                        </div>
                    </div>

                    <div class="member-details">
                        <span class="member-department">
                            {{ member.department }}
                        </span>

                        <h3>{{ member.name }}</h3>

                        <p>{{ member.position }}</p>

                        <div class="member-divider"></div>
                    </div>
                </article>
            </div>
        </section> -->


        <!-- CTA -->
        <section class="team-cta">
            <div class="cta-overlay"></div>

            <div class="cta-content">
                <span class="section-eyebrow">TROY AVIATION</span>

                <h2>
                    Together, we move
                    <span>aviation forward.</span>
                </h2>

                <p>
                    Our people are at the heart of everything we do.
                    Discover our services and learn more about what
                    makes Troy Aviation different.
                </p>

                <a href="/commercial" class="cta-button">
                    Explore Our Services
                    <ArrowRightOutlined />
                </a>
            </div>
        </section>

        <AppFooter />
    </div>
</template>

<style scoped>
.team-page {
    background: #f7f9fc;
    color: #263445;
    font-family: var(--font-primary, Arial, sans-serif);
    overflow: hidden;
}

.section-eyebrow {
    color: #b28b1e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.5px;
}

/* HERO */
.team-hero {
    position: relative;
    min-height: 620px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(90deg, rgba(7,24,43,.95), rgba(16,42,76,.72), rgba(16,42,76,.2)),
        url('/assets/bg-001.png') center/cover no-repeat;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(5,19,34,.45), transparent);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 1250px;
    width: 100%;
    margin: auto;
    padding: 110px 6%;
    color: white;
}

.hero-eyebrow {
    color: #d4af37;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.hero-content h1 {
    max-width: 800px;
    margin: 25px 0;
    color: white;
    font-size: clamp(44px, 6vw, 72px);
    font-weight: 850;
    line-height: 1.1;
}

.hero-content h1 span {
    display: block;
    color: #d4af37;
}

.gold-divider {
    width: 75px;
    height: 4px;
    margin: 25px 0;
    background: #d4af37;
}

.hero-content p {
    max-width: 620px;
    color: rgba(255,255,255,.85);
    font-size: 15px;
    line-height: 1.9;
}

.hero-button,
.cta-button {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    margin-top: 25px;
    padding: 16px 26px;
    border-radius: 3px;
    background: #d4af37;
    color: #102a4c;
    font-size: 11px;
    font-weight: 850;
    text-decoration: none;
    transition: .3s ease;
}

.hero-button:hover,
.cta-button:hover {
    background: #e7c65d;
    color: #102a4c;
    transform: translateY(-3px);
}

.hero-bottom {
    position: absolute;
    right: 6%;
    bottom: 30px;
    display: flex;
    align-items: center;
    gap: 14px;
    color: rgba(255,255,255,.7);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.hero-line {
    width: 45px;
    height: 1px;
    background: #d4af37;
}

/* INTRO */
.team-intro {
    padding: 90px 25px;
    background: white;
}

.intro-container {
    max-width: 1150px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 80px;
}

.intro-label h2 {
    margin: 18px 0 0;
    color: #102a4c;
    font-size: clamp(32px, 4vw, 44px);
    font-weight: 850;
    line-height: 1.2;
}

.intro-label h2 span {
    display: block;
    color: #b28b1e;
}

.intro-text p {
    color: #718096;
    font-size: 14px;
    line-height: 1.95;
}

/* TEAM */
.leadership-section {
    max-width: 1200px;
    margin: auto;
    padding: 100px 25px;
}

.section-heading {
    max-width: 720px;
    margin: 0 auto 55px;
    text-align: center;
}

.section-heading h2 {
    margin: 15px 0;
    color: #102a4c;
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 850;
}

.section-heading p {
    color: #718096;
    font-size: 14px;
    line-height: 1.8;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 23px;
}

.team-card {
    overflow: hidden;
    border: 1px solid #e5eaf1;
    border-radius: 7px;
    background: white;
    transition: .3s ease;
}

.team-card:hover {
    border-color: #d4af37;
    box-shadow: 0 16px 40px rgba(16,42,76,.1);
    transform: translateY(-5px);
}

.member-photo {
    position: relative;
    height: 300px;
    overflow: hidden;
    background: #e8edf3;
}

.member-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}

.team-card:hover .member-photo img {
    transform: scale(1.06);
}

.photo-placeholder {
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    background:
        linear-gradient(145deg, #102a4c, #294c70);
}

.photo-placeholder span {
    color: rgba(255,255,255,.85);
    font-size: 65px;
    font-weight: 850;
    letter-spacing: -3px;
}

.photo-number {
    position: absolute;
    top: 15px;
    left: 15px;
    padding: 7px 11px;
    background: #d4af37;
    color: #102a4c;
    font-size: 10px;
    font-weight: 850;
}

.member-overlay {
    position: absolute;
    right: 15px;
    bottom: 15px;
    display: flex;
    gap: 8px;
    opacity: 0;
    transform: translateY(10px);
    transition: .3s ease;
}

.team-card:hover .member-overlay {
    opacity: 1;
    transform: translateY(0);
}

.member-overlay a {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    border-radius: 3px;
    background: #d4af37;
    color: #102a4c;
    text-decoration: none;
}

.member-details {
    padding: 23px 20px;
}

.member-department {
    color: #b28b1e;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.member-details h3 {
    margin: 12px 0 5px;
    color: #102a4c;
    font-size: 17px;
    font-weight: 850;
}

.member-details p {
    margin: 0;
    color: #718096;
    font-size: 12px;
}

.member-divider {
    width: 40px;
    height: 3px;
    margin-top: 18px;
    background: #d4af37;
}

/* VALUES */
.team-values {
    padding: 100px 25px;
    background: #eef3f8;
}

.values-grid {
    max-width: 1150px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.value-card {
    padding: 35px 30px;
    border: 1px solid #e1e8f0;
    border-radius: 7px;
    background: white;
    transition: .3s ease;
}

.value-card:hover {
    border-color: #d4af37;
    transform: translateY(-4px);
}

.value-icon {
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    border-radius: 6px;
    background: #102a4c;
    color: #d4af37;
    font-size: 23px;
}

.value-card h3 {
    margin: 22px 0 10px;
    color: #102a4c;
    font-size: 18px;
    font-weight: 850;
}

.value-card p {
    margin: 0;
    color: #718096;
    font-size: 13px;
    line-height: 1.8;
}


/*
|--------------------------------------------------------------------------
| EMPTY TEAM STATE
|--------------------------------------------------------------------------
*/

.empty-team {
    max-width: 550px;
    margin: 0 auto;
    padding: 65px 25px;
    text-align: center;
    background: white;
    border: 1px solid #e5eaf1;
    border-radius: 8px;
}

.empty-team-icon {
    width: 75px;
    height: 75px;
    display: grid;
    place-items: center;
    margin: 0 auto 22px;
    border-radius: 50%;
    background: #102a4c;
    color: #d4af37;
    font-size: 30px;
}

.empty-team h3 {
    margin-bottom: 10px;
    color: #102a4c;
    font-size: 22px;
    font-weight: 800;
}

.empty-team p {
    margin: 0;
    color: #718096;
    font-size: 14px;
    line-height: 1.8;
}
/* CTA */
.team-cta {
    position: relative;
    padding: 100px 25px;
    background:
        linear-gradient(90deg, rgba(7,24,43,.96), rgba(16,42,76,.85)),
        url('/assets/bg-001.png') center/cover no-repeat;
    text-align: center;
}

.cta-content {
    position: relative;
    z-index: 1;
    max-width: 750px;
    margin: auto;
}

.cta-content h2 {
    margin: 17px 0;
    color: white;
    font-size: clamp(34px, 5vw, 50px);
    font-weight: 850;
    line-height: 1.2;
}

.cta-content h2 span {
    display: block;
    color: #d4af37;
}

.cta-content p {
    color: rgba(255,255,255,.8);
    font-size: 14px;
    line-height: 1.9;
}

@media(max-width: 1000px) {
    .team-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .member-photo {
        height: 340px;
    }
}

@media(max-width: 768px) {
    .team-hero {
        min-height: 570px;
    }

    .intro-container {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .team-intro,
    .leadership-section,
    .team-values {
        padding-top: 70px;
        padding-bottom: 70px;
    }

    .values-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 520px) {
    .team-grid {
        grid-template-columns: 1fr;
    }

    .member-photo {
        height: 360px;
    }

    .hero-content h1 {
        font-size: 43px;
    }

    .hero-content p {
        font-size: 13px;
    }

    .team-cta {
        padding: 75px 22px;
    }
}

@media(prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>
