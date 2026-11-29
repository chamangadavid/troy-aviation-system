
<!-- resources/js/Pages/Welcome.vue -->
<script setup>
import { Head } from "@inertiajs/vue3";
import Header from "@/Components/Header.vue";
import AnimatedHero from "@/Components/AnimatedHero.vue";
import PartnersSection from "@/Components/PartnersSection.vue";
import GallerySection from "@/Components/GallerySection.vue";
import Services from "@/Components/Services.vue";
import NewsSection from "@/Components/NewsSection.vue";
import AboutSection from '@/Components/AboutSection.vue'
import ExperienceSection from "@/Components/ExperienceSection.vue";

import AppFooter from "@/Components/AppFooter.vue";
</script>

<template>
    <Head title="Troy Aviation" />

    <div class="min-h-screen bg-white text-gray-800">
        <Header />

        <AnimatedHero />

        <main>
            <!-- Homepage components go here -->
              <AboutSection />

            <!-- News -->
            <NewsSection />

             <!-- Services -->
              <Services />


             <!-- Gallery -->
              <GallerySection />

                <!-- Our Partners -->
                <PartnersSection />

               <!-- Experience -->
                 <ExperienceSection />

        </main>

        <section>
            <AppFooter />
        </section>
    </div>
</template>

<style>
html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: var(--font-primary, Arial, Helvetica, sans-serif);
}
</style>
