
<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

import {
    MenuOutlined,
    CloseOutlined,
    MailOutlined,
    PhoneOutlined,
    LockOutlined,
    UserAddOutlined,
    DownOutlined,
} from "@ant-design/icons-vue";

/* =====================================================
   AUTHENTICATION
===================================================== */

const page = usePage();
const user = computed(() => page.props.auth?.user);

/* =====================================================
   MOBILE SIDEBAR STATE
===================================================== */

const mobileMenuOpen = ref(false);
const activeDropdown = ref(null);

/* =====================================================
   MOBILE MENU FUNCTIONS
===================================================== */

const openMobileMenu = () => {
    mobileMenuOpen.value = true;
    activeDropdown.value = null;
};

const closeMobileMenu = () => {
    mobileMenuOpen.value = false;
    activeDropdown.value = null;
};

const toggleMobileMenu = () => {
    mobileMenuOpen.value ? closeMobileMenu() : openMobileMenu();
};

/* =====================================================
   DROPDOWN FUNCTIONS
===================================================== */

const toggleDropdown = (name) => {
    activeDropdown.value =
        activeDropdown.value === name ? null : name;
};

const closeDropdown = () => {
    activeDropdown.value = null;
};

/* =====================================================
   KEYBOARD ACCESSIBILITY
===================================================== */

const handleEscape = (event) => {
    if (event.key === "Escape") {
        closeMobileMenu();
        closeDropdown();
    }
};

/* =====================================================
   EVENT LISTENERS
===================================================== */

onMounted(() => {
    document.addEventListener("keydown", handleEscape);
});

onBeforeUnmount(() => {
    document.removeEventListener("keydown", handleEscape);
});
</script>

<template>
    <header class="ta-site-header">

        <!-- TOP CONTACT BAR -->

        <div class="ta-topbar">
            <div class="ta-header-container">

                <div class="ta-topbar-contact">
                    <Link
                        :href="route('contactDetails')"
                        class="ta-contact-item"
                    >
                        <MailOutlined />
                        <span>Contact Troy Aviation</span>
                    </Link>
                </div>

                <div class="ta-topbar-right">
                    <span class="ta-topbar-tag">
                        AVIATION SERVICES & SOLUTIONS
                    </span>

                    <span class="ta-topbar-divider"></span>

                    <Link
                        :href="route('contactDetails')"
                        class="ta-contact-item"
                    >
                        <PhoneOutlined />
                        <span>Contact Us</span>
                    </Link>
                </div>

            </div>
        </div>

        <!-- MAIN HEADER -->

        <div class="ta-main-header">
            <div class="ta-header-container">

                <!-- LOGO -->

                <div class="ta-brand">
                    <Link
                        href="/"
                        class="ta-brand-logo"
                        aria-label="Troy Aviation Home"
                        @click="closeMobileMenu"
                    >
                        <img
                            src="/assets/aaib-01.png"
                            alt="Troy Aviation"
                        />
                    </Link>
                </div>

                <!-- DESKTOP NAVIGATION -->

                <nav
                    class="ta-desktop-navigation"
                    aria-label="Main navigation"
                >

                    <Link href="/" class="ta-nav-link">
                        HOME
                    </Link>

                    <!-- ABOUT US -->

                    <div class="ta-nav-dropdown">

                        <button
                            type="button"
                            class="ta-nav-link ta-dropdown-trigger"
                            @click="toggleDropdown('about')"
                            :aria-expanded="activeDropdown === 'about'"
                        >
                            ABOUT US
                            <DownOutlined />
                        </button>

                        <div
                            class="ta-dropdown-menu"
                            :class="{ 'is-open': activeDropdown === 'about' }"
                        >

                             <Link
                                :href="route('aboutDetails')"
                                class="ta-dropdown-link"
                                @click="closeDropdown"
                            >
                                About Troy Aviation
                            </Link>
                        </div>

                    </div>

                    <!-- PRODUCTS -->

                    <div class="ta-nav-dropdown">

                        <button
                            type="button"
                            class="ta-nav-link ta-dropdown-trigger"
                            @click="toggleDropdown('products')"
                            :aria-expanded="activeDropdown === 'products'"
                        >
                            PRODUCTS
                            <DownOutlined />
                        </button>

                        <div
                            class="ta-dropdown-menu"
                            :class="{ 'is-open': activeDropdown === 'products' }"
                        >
                            <a href="#services" @click="closeDropdown">
                                Our Products
                            </a>

                            <a href="#services" @click="closeDropdown">
                                Private Jet
                            </a>

                            <a href="#services" @click="closeDropdown">
                                Cargo
                            </a>

                            <a href="#services" @click="closeDropdown">
                                Drones
                            </a>
                        </div>

                    </div>

                    <!-- MEDIA -->

                    <div class="ta-nav-dropdown">

                        <button
                            type="button"
                            class="ta-nav-link ta-dropdown-trigger"
                            @click="toggleDropdown('media')"
                            :aria-expanded="activeDropdown === 'media'"
                        >
                            MEDIA
                            <DownOutlined />
                        </button>

                        <div
                            class="ta-dropdown-menu"
                            :class="{ 'is-open': activeDropdown === 'media' }"
                        >
                            <Link
                                :href="route('newsDetails')"
                                class="ta-dropdown-link"
                                @click="closeDropdown"
                            >
                                Latest News
                            </Link>

                            <Link
                                :href="route('eventDetails')"
                                class="ta-dropdown-link"
                                @click="closeDropdown"
                            >
                                Events
                            </Link>

                            <Link
                                 :href="route('publicationDetails')"
                                class="ta-dropdown-link"
                                @click="closeDropdown"
                            >
                                Publications
                            </Link>

                            <Link
                                :href="route('faqDetails')"
                                class="ta-dropdown-link"
                                @click="closeDropdown"
                            >
                                FAQs
                            </Link>
                        </div>

                    </div>

                    <!-- GALLERY -->

                    <Link
                        :href="route('galleryDetails')"
                        class="ta-nav-link"
                    >
                        GALLERY
                    </Link>

                    <!-- DOCUMENTS -->

                    <Link
                        :href="route('documentDetails')"
                        class="ta-nav-link"
                    >
                        DOCUMENTS
                    </Link>

                    <!-- CONTACT -->

                    <Link
                        :href="route('contactDetails')"
                        class="ta-nav-link"
                    >
                        CONTACT
                    </Link>

                    <!-- AUTHENTICATION -->

                    <div class="ta-auth-actions">

                        <template v-if="!user">

                            <Link href="/login" class="ta-login-button">
                                <LockOutlined />
                                <span>LOGIN</span>
                            </Link>

                            <Link href="/register" class="ta-register-button">
                                <UserAddOutlined />
                                <span>REGISTER</span>
                            </Link>

                        </template>

                        <Link
                            v-else
                            href="/dashboard"
                            class="ta-register-button"
                        >
                            MY DASHBOARD
                        </Link>

                    </div>

                </nav>

                <!-- MOBILE MENU BUTTON -->

                <button
                    type="button"
                    class="ta-mobile-menu-button"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Toggle navigation menu"
                    @click="toggleMobileMenu"
                >
                    <CloseOutlined v-if="mobileMenuOpen" />
                    <MenuOutlined v-else />
                </button>

            </div>
        </div>

        <!-- MOBILE OVERLAY -->

        <Transition name="ta-overlay">
            <div
                v-if="mobileMenuOpen"
                class="ta-mobile-overlay"
                @click="closeMobileMenu"
            ></div>
        </Transition>

        <!-- MOBILE SIDEBAR -->

        <Transition name="ta-sidebar">

            <aside
                v-if="mobileMenuOpen"
                class="ta-mobile-sidebar"
                aria-label="Mobile navigation"
            >

                <!-- SIDEBAR HEADER -->

                <div class="ta-sidebar-header">

                    <Link
                        href="/"
                        class="ta-sidebar-logo"
                        @click="closeMobileMenu"
                    >
                        <img
                            src="/assets/aaib-01.png"
                            alt="Troy Aviation"
                        />
                    </Link>

                    <button
                        type="button"
                        class="ta-sidebar-close"
                        aria-label="Close navigation menu"
                        @click="closeMobileMenu"
                    >
                        <CloseOutlined />
                    </button>

                </div>

                <!-- SIDEBAR INTRO -->

                <div class="ta-sidebar-intro">
                    <span>WELCOME TO</span>
                    <h3>TROY AVIATION</h3>
                    <div class="ta-sidebar-gold-line"></div>
                </div>

                <!-- SIDEBAR NAVIGATION -->

                <nav
                    class="ta-sidebar-navigation"
                    aria-label="Mobile main navigation"
                >

                    <!-- HOME -->

                    <Link
                        href="/"
                        class="ta-sidebar-link"
                        @click="closeMobileMenu"
                    >
                        <span>Home</span>
                    </Link>

                    <!-- ABOUT -->

                    <div class="ta-sidebar-dropdown">

                        <button
                            type="button"
                            class="ta-sidebar-link"
                            :aria-expanded="activeDropdown === 'mobile-about'"
                            @click="toggleDropdown('mobile-about')"
                        >
                            <span>About Us</span>

                            <DownOutlined
                                :class="{
                                    'rotate-arrow':
                                        activeDropdown === 'mobile-about'
                                }"
                            />
                        </button>

                        <Transition name="ta-submenu">
                            <div
                                v-if="activeDropdown === 'mobile-about'"
                                class="ta-sidebar-submenu"
                            >

                                 <Link
                                    :href="route('aboutDetails')"
                                    class="ta-submenu-link"
                                    @click="closeMobileMenu"
                                >
                                    About Troy Aviation
                                </Link>

                            </div>
                        </Transition>

                    </div>

                    <!-- PRODUCTS -->

                    <div class="ta-sidebar-dropdown">

                        <button
                            type="button"
                            class="ta-sidebar-link"
                            :aria-expanded="activeDropdown === 'mobile-products'"
                            @click="toggleDropdown('mobile-products')"
                        >
                            <span>Products & Services</span>

                            <DownOutlined
                                :class="{
                                    'rotate-arrow':
                                        activeDropdown === 'mobile-products'
                                }"
                            />
                        </button>

                        <Transition name="ta-submenu">
                            <div
                                v-if="activeDropdown === 'mobile-products'"
                                class="ta-sidebar-submenu"
                            >
                                <a href="#services" @click="closeMobileMenu">
                                    Our Products
                                </a>

                                <a href="#services" @click="closeMobileMenu">
                                    Private Jet
                                </a>

                                <a href="#services" @click="closeMobileMenu">
                                    Cargo
                                </a>

                                <a href="#services" @click="closeMobileMenu">
                                    Drones
                                </a>
                            </div>
                        </Transition>

                    </div>

                    <!-- MEDIA -->

                    <div class="ta-sidebar-dropdown">

                        <button
                            type="button"
                            class="ta-sidebar-link"
                            :aria-expanded="activeDropdown === 'mobile-media'"
                            @click="toggleDropdown('mobile-media')"
                        >
                            <span>Media Services</span>

                            <DownOutlined
                                :class="{
                                    'rotate-arrow':
                                        activeDropdown === 'mobile-media'
                                }"
                            />
                        </button>

                        <Transition name="ta-submenu">
                            <div
                                v-if="activeDropdown === 'mobile-media'"
                                class="ta-sidebar-submenu"
                            >
                                <Link
                                    :href="route('newsDetails')"
                                    class="ta-submenu-link"
                                    @click="closeMobileMenu"
                                >
                                    Latest News
                                </Link>

                                <Link
                                    :href="route('eventDetails')"
                                    class="ta-submenu-link"
                                    @click="closeMobileMenu"
                                >
                                    Events
                                </Link>

                                <Link
                                    :href="route('publicationDetails')"
                                    class="ta-submenu-link"
                                    @click="closeMobileMenu"
                                >
                                    Publications
                                </Link>

                                <Link
                                    :href="route('faqsDetails')"
                                    class="ta-submenu-link"
                                    @click="closeMobileMenu"
                                >
                                    FAQs
                                </Link>
                            </div>
                        </Transition>

                    </div>

                    <!-- GALLERY -->

                    <Link
                        :href="route('galleryDetails')"
                        class="ta-sidebar-link"
                        @click="closeMobileMenu"
                    >
                        <span>Gallery</span>
                    </Link>

                    <!-- DOCUMENTS -->

                    <Link
                        :href="route('documentDetails')"
                        class="ta-sidebar-link"
                        @click="closeMobileMenu"
                    >
                        <span>Documents</span>
                    </Link>

                    <!-- CONTACT -->

                    <Link
                        :href="route('contactDetails')"
                        class="ta-sidebar-link"
                        @click="closeMobileMenu"
                    >
                        <span>Contact Us</span>
                    </Link>

                </nav>

                <!-- SIDEBAR AUTH -->

                <div class="ta-sidebar-auth">

                    <template v-if="!user">

                        <Link
                            href="/login"
                            class="ta-sidebar-login"
                            @click="closeMobileMenu"
                        >
                            <LockOutlined />
                            LOGIN
                        </Link>

                        <Link
                            href="/register"
                            class="ta-sidebar-register"
                            @click="closeMobileMenu"
                        >
                            <UserAddOutlined />
                            CREATE ACCOUNT
                        </Link>

                    </template>

                    <Link
                        v-else
                        href="/dashboard"
                        class="ta-sidebar-register"
                        @click="closeMobileMenu"
                    >
                        MY DASHBOARD
                    </Link>

                </div>

                <!-- SIDEBAR FOOTER -->

                <div class="ta-sidebar-footer">
                    <p>TROY AVIATION</p>
                    <span>
                        Aviation Excellence Without Compromise
                    </span>
                </div>

            </aside>

        </Transition>

    </header>
</template>

<style scoped>

/* =====================================================
   HEADER ROOT
===================================================== */

.ta-site-header {
    position: absolute;
    top: 0;
    left: 0;
    z-index: 1000;
    width: 100%;
    font-family: var(--font-primary);
}

/* =====================================================
   HEADER CONTAINER
===================================================== */

.ta-header-container {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* =====================================================
   TOP CONTACT BAR
===================================================== */

.ta-topbar {
    width: 100%;
    min-height: 40px;
    background: rgba(9, 27, 48, 0.92);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    color: var(--pure-white);
}

.ta-topbar .ta-header-container {
    min-height: 40px;
}

.ta-topbar-contact,
.ta-topbar-right {
    display: flex;
    align-items: center;
    gap: 18px;
}

.ta-contact-item {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 11px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.ta-contact-item:hover {
    color: var(--metallic-gold);
}

.ta-topbar-tag {
    color: rgba(255, 255, 255, 0.8);
    font-size: 10px;
    letter-spacing: 1px;
}

.ta-topbar-divider {
    width: 1px;
    height: 19px;
    background: rgba(255, 255, 255, 0.3);
}

/* =====================================================
   MAIN HEADER
===================================================== */

.ta-main-header {
    width: 100%;
    background: rgba(16, 42, 76, 0.24);
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
}

.ta-main-header .ta-header-container {
    min-height: 88px;
    gap: 25px;
}

/* =====================================================
   LOGO
===================================================== */

.ta-brand {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

.ta-brand-logo {
    display: flex;
    align-items: center;
    text-decoration: none;
}

.ta-brand-logo img {
    display: block;
    width: 175px;
    height: auto;
    max-height: 70px;
    object-fit: contain;
}

/* =====================================================
   DESKTOP NAVIGATION
===================================================== */

.ta-desktop-navigation {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0 23px;
    min-width: 0;
}

.ta-nav-link {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 65px;
    padding: 0;
    border: none;
    background: transparent;
    color: var(--pure-white);
    font-family: var(--font-primary);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.4px;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.3s ease;
}

.ta-nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: 14px;
    height: 2px;
    background: var(--metallic-gold);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}

.ta-nav-link:hover {
    color: var(--metallic-gold);
}

.ta-nav-link:hover::after {
    transform: scaleX(1);
}

.ta-dropdown-trigger :deep(.anticon) {
    font-size: 9px;
}

/* =====================================================
   DESKTOP DROPDOWNS
===================================================== */

.ta-nav-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

/* Dropdown panel */

.ta-dropdown-menu {
    position: absolute;
    top: calc(100% - 5px);
    left: 50%;
    z-index: 2000;
    min-width: 220px;
    padding: 6px 0;
    box-sizing: border-box;
    background: var(--pure-white);
    border-top: 3px solid var(--metallic-gold);
    border-radius: 0 0 6px 6px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translate(-50%, 10px);
    transition: opacity 0.25s ease,
                visibility 0.25s ease,
                transform 0.25s ease;
}

/* Show dropdown */

.ta-nav-dropdown:hover .ta-dropdown-menu,
.ta-nav-dropdown:focus-within .ta-dropdown-menu,
.ta-dropdown-menu.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translate(-50%, 0);
}

/*
   IMPORTANT:
   These rules override the 65px min-height
   and the underline inherited from .ta-nav-link.
*/

.ta-dropdown-menu > a,
.ta-dropdown-menu > .ta-dropdown-link {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    width: 100%;
    height: auto;
    min-height: 0;
    box-sizing: border-box;
    margin: 0;
    padding: 10px 18px;
    border: none;
    background: transparent;
    color: var(--royal-navy);
    font-family: var(--font-primary);
    font-size: 12px;
    font-weight: 500;
    line-height: 1.4;
    letter-spacing: normal;
    text-align: left;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: color 0.2s ease,
                background 0.2s ease,
                padding-left 0.2s ease;
}

/* Remove inherited main-navigation underline */

.ta-dropdown-menu > a::after,
.ta-dropdown-menu > .ta-dropdown-link::after {
    display: none;
    content: none;
}

.ta-dropdown-menu > a:hover,
.ta-dropdown-menu > .ta-dropdown-link:hover {
    padding-left: 24px;
    background: var(--bg-secondary);
    color: var(--gold-hover);
}

/* =====================================================
   DESKTOP AUTHENTICATION
===================================================== */

.ta-auth-actions {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-shrink: 0;
}

.ta-login-button,
.ta-register-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 36px;
    padding: 0 13px;
    border-radius: 4px;
    font-family: var(--font-primary);
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 0.4px;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.3s ease;
}

.ta-login-button {
    color: var(--pure-white);
    background: transparent;
    border: 1px solid var(--metallic-gold);
}

.ta-login-button:hover {
    color: var(--royal-navy);
    background: var(--metallic-gold);
}

.ta-register-button {
    color: var(--royal-navy);
    background: var(--metallic-gold);
    border: 1px solid var(--metallic-gold);
}

.ta-register-button:hover {
    color: var(--royal-navy);
    background: var(--pure-white);
    border-color: var(--pure-white);
}

/* =====================================================
   MOBILE MENU BUTTON
===================================================== */

.ta-mobile-menu-button {
    display: none;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    border: 1px solid var(--metallic-gold);
    border-radius: 5px;
    color: var(--metallic-gold);
    background: rgba(9, 27, 48, 0.6);
    font-size: 21px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.ta-mobile-menu-button:hover {
    color: var(--royal-navy);
    background: var(--metallic-gold);
}

/* =====================================================
   MOBILE OVERLAY
===================================================== */

.ta-mobile-overlay {
    position: fixed;
    inset: 0;
    z-index: 1998;
    background: rgba(0, 0, 0, 0.65);
    backdrop-filter: blur(3px);
}

/* =====================================================
   MOBILE SIDEBAR
===================================================== */

.ta-mobile-sidebar {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    z-index: 1999;
    display: flex;
    flex-direction: column;
    width: 340px;
    max-width: 88vw;
    height: 100dvh;
    padding: 0;
    overflow-x: hidden;
    overflow-y: auto;
    background: var(--royal-navy);
    box-shadow: -10px 0 40px rgba(0, 0, 0, 0.3);
}

/* =====================================================
   SIDEBAR TRANSITIONS
===================================================== */

.ta-sidebar-enter-active,
.ta-sidebar-leave-active {
    transition: transform 0.35s ease;
}

.ta-sidebar-enter-from,
.ta-sidebar-leave-to {
    transform: translateX(100%);
}

.ta-sidebar-enter-to,
.ta-sidebar-leave-from {
    transform: translateX(0);
}

.ta-overlay-enter-active,
.ta-overlay-leave-active {
    transition: opacity 0.3s ease;
}

.ta-overlay-enter-from,
.ta-overlay-leave-to {
    opacity: 0;
}

.ta-overlay-enter-to,
.ta-overlay-leave-from {
    opacity: 1;
}

/* =====================================================
   SIDEBAR HEADER
===================================================== */

.ta-sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 85px;
    padding: 15px 22px;
    background: var(--deep-navy);
    border-bottom: 1px solid rgba(197, 161, 91, 0.25);
}

.ta-sidebar-logo img {
    display: block;
    width: 155px;
    max-height: 60px;
    object-fit: contain;
}

.ta-sidebar-close {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border: 1px solid rgba(197, 161, 91, 0.5);
    border-radius: 5px;
    color: var(--metallic-gold);
    background: transparent;
    font-size: 19px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.ta-sidebar-close:hover {
    color: var(--royal-navy);
    background: var(--metallic-gold);
}

/* =====================================================
   SIDEBAR INTRO
===================================================== */

.ta-sidebar-intro {
    padding: 27px 24px 20px;
}

.ta-sidebar-intro span {
    color: var(--metallic-gold);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 2px;
}

.ta-sidebar-intro h3 {
    margin: 8px 0;
    color: var(--pure-white) !important;
    font-size: 21px;
    font-weight: 700;
    letter-spacing: 1px;
}

.ta-sidebar-gold-line {
    width: 45px;
    height: 3px;
    margin-top: 12px;
    background: var(--metallic-gold);
}

/* =====================================================
   SIDEBAR NAVIGATION
===================================================== */

.ta-sidebar-navigation {
    padding: 5px 20px;
}

.ta-sidebar-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    min-height: 49px;
    box-sizing: border-box;
    padding: 12px 5px;
    border: none;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    color: var(--pure-white);
    background: transparent;
    font-family: var(--font-primary);
    font-size: 13px;
    font-weight: 500;
    text-align: left;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.ta-sidebar-link:hover,
.ta-sidebar-link:focus-visible {
    color: var(--metallic-gold);
    padding-left: 12px;
}

.ta-sidebar-link :deep(.anticon) {
    font-size: 11px;
    transition: transform 0.25s ease;
}

.rotate-arrow {
    transform: rotate(180deg);
}

/* =====================================================
   SIDEBAR SUBMENUS
===================================================== */

.ta-sidebar-submenu {
    display: flex;
    flex-direction: column;
    padding: 5px 0 8px 15px;
    background: rgba(9, 27, 48, 0.55);
    border-left: 2px solid var(--metallic-gold);
}

/* Both native anchors and Inertia Links */

.ta-sidebar-submenu > a,
.ta-sidebar-submenu > .ta-submenu-link {
    display: flex;
    align-items: center;
    width: 100%;
    min-height: 0;
    height: auto;
    box-sizing: border-box;
    margin: 0;
    padding: 10px 12px;
    border: none;
    color: rgba(255, 255, 255, 0.85);
    background: transparent;
    font-family: var(--font-primary);
    font-size: 12px;
    font-weight: 400;
    line-height: 1.5;
    text-decoration: none;
    white-space: normal;
    transition: all 0.25s ease;
}

.ta-sidebar-submenu > a:hover,
.ta-sidebar-submenu > .ta-submenu-link:hover {
    color: var(--metallic-gold);
    padding-left: 19px;
}

.ta-submenu-enter-active,
.ta-submenu-leave-active {
    transition: all 0.2s ease;
    overflow: hidden;
}

.ta-submenu-enter-from,
.ta-submenu-leave-to {
    opacity: 0;
    max-height: 0;
}

.ta-submenu-enter-to,
.ta-submenu-leave-from {
    opacity: 1;
    max-height: 250px;
}

/* =====================================================
   SIDEBAR AUTHENTICATION
===================================================== */

.ta-sidebar-auth {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 25px 24px;
}

.ta-sidebar-login,
.ta-sidebar-register {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    min-height: 45px;
    border-radius: 5px;
    font-family: var(--font-primary);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.ta-sidebar-login {
    color: var(--pure-white);
    background: transparent;
    border: 1px solid var(--metallic-gold);
}

.ta-sidebar-login:hover {
    color: var(--royal-navy);
    background: var(--metallic-gold);
}

.ta-sidebar-register {
    color: var(--royal-navy);
    background: var(--metallic-gold);
    border: 1px solid var(--metallic-gold);
}

.ta-sidebar-register:hover {
    color: var(--royal-navy);
    background: var(--pure-white);
    border-color: var(--pure-white);
}

/* =====================================================
   SIDEBAR FOOTER
===================================================== */

.ta-sidebar-footer {
    margin-top: auto;
    padding: 22px 24px;
    background: var(--deep-navy);
    border-top: 1px solid rgba(197, 161, 91, 0.25);
}

.ta-sidebar-footer p {
    margin: 0 0 5px;
    color: var(--metallic-gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
}

.ta-sidebar-footer span {
    color: rgba(255, 255, 255, 0.7);
    font-size: 10px;
}

/* =====================================================
   TABLETS
===================================================== */

@media (max-width: 1100px) {

    .ta-header-container {
        padding: 0 4%;
    }

    .ta-desktop-navigation {
        gap: 0 15px;
    }

    .ta-brand-logo img {
        width: 145px;
    }

    .ta-nav-link {
        font-size: 9px;
    }

    .ta-login-button,
    .ta-register-button {
        padding: 0 10px;
        font-size: 8px;
    }
}

/* =====================================================
   MOBILE NAVIGATION
===================================================== */

@media (max-width: 768px) {

    .ta-topbar {
        min-height: 35px;
    }

    .ta-topbar .ta-header-container {
        min-height: 35px;
        padding: 0 18px;
    }

    .ta-topbar-tag {
        display: none;
    }

    .ta-topbar-contact {
        gap: 8px;
    }

    .ta-contact-item {
        font-size: 10px;
    }

    .ta-topbar-right {
        gap: 8px;
    }

    .ta-topbar-divider {
        height: 15px;
    }

    .ta-main-header .ta-header-container {
        min-height: 75px;
        padding: 0 20px;
        gap: 15px;
    }

    .ta-brand-logo img {
        width: 145px;
        max-height: 58px;
    }

    .ta-desktop-navigation {
        display: none;
    }

    .ta-mobile-menu-button {
        display: flex;
        flex-shrink: 0;
    }
}

/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 420px) {

    .ta-topbar .ta-header-container {
        padding: 0 13px;
    }

    .ta-contact-item {
        font-size: 9px;
    }

    .ta-main-header .ta-header-container {
        padding: 0 15px;
    }

    .ta-brand-logo img {
        width: 125px;
    }

    .ta-mobile-menu-button {
        width: 40px;
        height: 40px;
    }

    .ta-mobile-sidebar {
        width: 320px;
    }
}

</style>
