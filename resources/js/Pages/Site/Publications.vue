<script setup>
import { ref, computed } from "vue";
import { Head } from "@inertiajs/vue3";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

import {
    SearchOutlined,
    DownloadOutlined,
    FilePdfOutlined,
    FileWordOutlined,
    FileExcelOutlined,
    FilePptOutlined,
    FileTextOutlined,
    FileZipOutlined,
    FolderOpenOutlined,
    SafetyCertificateOutlined,
    CloudDownloadOutlined,
    ArrowRightOutlined,
    AppstoreOutlined,
    CalendarOutlined,
    InfoCircleOutlined,
} from "@ant-design/icons-vue";

/*
|--------------------------------------------------------------------------
| PUBLICATIONS
|--------------------------------------------------------------------------
| Expected fields per publication:
|   id, title, description, category,
|   file_type, file_size, updated_at, download_url
|
| The page accepts them via props (backend-driven) OR falls back to
| the demo data below so it can be previewed immediately.
*/

const props = defineProps({
    publications: {
        type: Array,
        default: () => [],
    },
});

const demoPublications = [
    {
        id: 1,
        title: "Troy Aviation Company Profile 2025",
        description:
            "An overview of Troy Aviation — our services, fleet, leadership and operational capabilities.",
        category: "Company",
        file_type: "pdf",
        file_size: "4.2 MB",
        updated_at: "2025-03-01",
        download_url: "#",
    },
    {
        id: 2,
        title: "Charter Services Brochure",
        description:
            "A detailed guide to our private charter services, aircraft classes and route capabilities.",
        category: "Services",
        file_type: "pdf",
        file_size: "2.8 MB",
        updated_at: "2025-02-20",
        download_url: "#",
    },
    {
        id: 3,
        title: "Safety & Compliance Policy",
        description:
            "Our complete safety management policy, certifications and regulatory compliance framework.",
        category: "Safety",
        file_type: "pdf",
        file_size: "1.1 MB",
        updated_at: "2025-02-10",
        download_url: "#",
    },
    {
        id: 4,
        title: "Aircraft Management Overview",
        description:
            "How Troy Aviation manages owner aircraft — crew, maintenance, scheduling and reporting.",
        category: "Services",
        file_type: "docx",
        file_size: "860 KB",
        updated_at: "2025-01-28",
        download_url: "#",
    },
    {
        id: 5,
        title: "Fleet Specification Sheet",
        description:
            "Full technical specifications for every aircraft in the Troy Aviation fleet.",
        category: "Fleet",
        file_type: "xlsx",
        file_size: "540 KB",
        updated_at: "2025-01-15",
        download_url: "#",
    },
    {
        id: 6,
        title: "Annual Report 2024",
        description:
            "Financial and operational highlights from the 2024 financial year.",
        category: "Company",
        file_type: "pdf",
        file_size: "6.4 MB",
        updated_at: "2024-12-20",
        download_url: "#",
    },
    {
        id: 7,
        title: "Maintenance Procedures Manual",
        description:
            "Standard operating procedures for scheduled and unscheduled maintenance activity.",
        category: "Operations",
        file_type: "pdf",
        file_size: "3.7 MB",
        updated_at: "2024-11-30",
        download_url: "#",
    },
    {
        id: 8,
        title: "Catering & Concierge Menu",
        description:
            "Premium catering options and concierge service details available on every charter.",
        category: "Services",
        file_type: "docx",
        file_size: "1.2 MB",
        updated_at: "2024-11-12",
        download_url: "#",
    },
    {
        id: 9,
        title: "Press Kit & Brand Assets",
        description:
            "Official logos, photography and approved brand assets for media use.",
        category: "Media",
        file_type: "zip",
        file_size: "18.5 MB",
        updated_at: "2024-10-05",
        download_url: "#",
    },
    {
        id: 10,
        title: "Investor Presentation 2024",
        description:
            "Investor overview of Troy Aviation strategy, growth and market positioning.",
        category: "Company",
        file_type: "pptx",
        file_size: "7.3 MB",
        updated_at: "2024-09-18",
        download_url: "#",
    },
    {
        id: 11,
        title: "Emergency Response Plan",
        description:
            "Detailed emergency procedures and response protocols maintained across the fleet.",
        category: "Safety",
        file_type: "pdf",
        file_size: "2.1 MB",
        updated_at: "2024-08-22",
        download_url: "#",
    },
    {
        id: 12,
        title: "Ground Handling Procedures",
        description:
            "Guidelines and operational standards for ground handling at all Troy Aviation bases.",
        category: "Operations",
        file_type: "docx",
        file_size: "980 KB",
        updated_at: "2024-07-14",
        download_url: "#",
    },
];

/* =========================================================
   FILTERS
========================================================= */
const searchQuery = ref("");
const activeCategory = ref("All Publications");
const activeFileType = ref("All Types");

const allPublications = computed(() =>
    props.publications.length ? props.publications : demoPublications
);

const categories = computed(() => {
    const unique = [
        ...new Set(
            allPublications.value.map((p) => p.category).filter(Boolean)
        ),
    ];
    return ["All Publications", ...unique];
});

const fileTypes = computed(() => {
    const unique = [
        ...new Set(
            allPublications.value
                .map((p) => (p.file_type || "").toLowerCase().replace(".", ""))
                .filter(Boolean)
        ),
    ];
    return ["All Types", ...unique];
});

const filteredPublications = computed(() => {
    const query = searchQuery.value.toLowerCase().trim();
    const typeFilter = activeFileType.value.toLowerCase();

    return allPublications.value.filter((p) => {
        const matchesCategory =
            activeCategory.value === "All Publications" ||
            p.category === activeCategory.value;

        const extension = (p.file_type || "").toLowerCase().replace(".", "");
        const matchesType =
            activeFileType.value === "All Types" || extension === typeFilter;

        const matchesSearch =
            !query ||
            p.title?.toLowerCase().includes(query) ||
            p.description?.toLowerCase().includes(query) ||
            p.category?.toLowerCase().includes(query);

        return matchesCategory && matchesType && matchesSearch;
    });
});

const totalPublications = computed(() => allPublications.value.length);

/* =========================================================
   HELPERS
========================================================= */
const getFileIcon = (type) => {
    const extension = (type || "").toLowerCase().replace(".", "");

    if (extension === "pdf") return FilePdfOutlined;
    if (["doc", "docx"].includes(extension)) return FileWordOutlined;
    if (["xls", "xlsx", "csv"].includes(extension)) return FileExcelOutlined;
    if (["ppt", "pptx"].includes(extension)) return FilePptOutlined;
    if (["zip", "rar", "7z"].includes(extension)) return FileZipOutlined;

    return FileTextOutlined;
};

const getFileLabel = (publication) => {
    const type = publication.file_type || "Document";
    return type.toUpperCase().replace(".", "");
};

const getFileColorClass = (type) => {
    const extension = (type || "").toLowerCase().replace(".", "");
    if (extension === "pdf") return "file-pdf";
    if (["doc", "docx"].includes(extension)) return "file-word";
    if (["xls", "xlsx", "csv"].includes(extension)) return "file-excel";
    if (["ppt", "pptx"].includes(extension)) return "file-ppt";
    if (["zip", "rar", "7z"].includes(extension)) return "file-zip";
    return "file-default";
};

const formatDate = (date) => {
    if (!date) return "Date unavailable";

    const parsed = new Date(date);
    if (Number.isNaN(parsed.getTime())) return date;

    return parsed.toLocaleDateString("en-GB", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
};

function resetFilters() {
    searchQuery.value = "";
    activeCategory.value = "All Publications";
    activeFileType.value = "All Types";
}
</script>

<template>
    <Head title="Publications | Troy Aviation" />

    <div class="publications-page">
        <Header />

        <!-- =========================================================
             HERO
        ========================================================= -->
        <section class="publications-hero">
            <div class="publications-hero-overlay"></div>

            <div class="publications-hero-content">
                <span class="publications-eyebrow">
                    <span></span>
                    TROY AVIATION RESOURCE CENTRE
                </span>

                <h1>
                    Our
                    <span>Publications</span>
                </h1>

                <p>
                    Access official Troy Aviation publications —
                    company profiles, service brochures, safety
                    policies, fleet specifications and more. All
                    documents are available for immediate download.
                </p>

                <div class="publications-hero-line"></div>

                <div class="publications-hero-caption">
                    <FolderOpenOutlined />
                    <span>Knowledge. Resources. Aviation Excellence.</span>
                </div>
            </div>

            <div class="publications-hero-bottom">
                <span>PUBLICATION CENTRE</span>
                <span>DOWNLOAD OUR DOCUMENTS</span>
            </div>
        </section>

        <!-- =========================================================
             MAIN
        ========================================================= -->
        <main class="publications-main">
            <div class="publications-container">

                <!-- INTRO -->
                <div class="publications-heading">
                    <div>
                        <span class="section-eyebrow">
                            DOCUMENT LIBRARY
                        </span>

                        <h2>
                            Download Official
                            <span>Publications</span>
                        </h2>
                    </div>

                    <p>
                        All documents are provided in PDF, Word, Excel
                        or PowerPoint format. Filter by category or
                        file type, or search by keyword to find the
                        publication you need.
                    </p>
                </div>

                <!-- STATS -->
                <div class="publications-stats">
                    <div class="publications-stat">
                        <div class="stat-icon">
                            <FolderOpenOutlined />
                        </div>
                        <div>
                            <strong>{{ totalPublications }}</strong>
                            <span>Publications</span>
                        </div>
                    </div>

                    <div class="publications-stat">
                        <div class="stat-icon">
                            <AppstoreOutlined />
                        </div>
                        <div>
                            <strong>{{ categories.length - 1 }}</strong>
                            <span>Categories</span>
                        </div>
                    </div>

                    <div class="publications-stat">
                        <div class="stat-icon">
                            <CloudDownloadOutlined />
                        </div>
                        <div>
                            <strong>Instant</strong>
                            <span>Downloads</span>
                        </div>
                    </div>
                </div>

                <!-- SEARCH -->
                <div class="publications-search">
                    <SearchOutlined />

                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Search publications by title, category..."
                        aria-label="Search publications"
                    />

                    <span class="search-shortcut">SEARCH</span>
                </div>

                <!-- FILTERS -->
                <div class="publications-filters">
                    <div class="filter-block">
                        <span class="filter-label">CATEGORIES</span>
                        <div class="filter-pills">
                            <button
                                v-for="category in categories"
                                :key="category"
                                type="button"
                                :class="{
                                    active: activeCategory === category,
                                }"
                                @click="activeCategory = category"
                            >
                                {{ category }}
                            </button>
                        </div>
                    </div>

                    <div class="filter-block">
                        <span class="filter-label">FILE TYPE</span>
                        <div class="filter-pills">
                            <button
                                v-for="type in fileTypes"
                                :key="type"
                                type="button"
                                :class="{
                                    active:
                                        activeFileType.toLowerCase() ===
                                        type.toLowerCase(),
                                }"
                                @click="activeFileType = type"
                            >
                                {{ type }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- RESULTS HEADER -->
                <div class="results-heading">
                    <span>AVAILABLE PUBLICATIONS</span>
                    <span>
                        {{ filteredPublications.length }}
                        {{ filteredPublications.length === 1 ? "RESULT" : "RESULTS" }}
                    </span>
                </div>

                <!-- GRID -->
                <div
                    v-if="filteredPublications.length"
                    class="publications-grid"
                >
                    <article
                        v-for="publication in filteredPublications"
                        :key="publication.id"
                        class="publication-card"
                    >
                        <div
                            class="publication-file-badge"
                            :class="getFileColorClass(publication.file_type)"
                        >
                            <component
                                :is="getFileIcon(publication.file_type)"
                            />
                            <span class="file-label">
                                {{ getFileLabel(publication) }}
                            </span>
                        </div>

                        <div class="publication-body">
                            <div class="publication-meta">
                                <span
                                    v-if="publication.category"
                                    class="publication-category"
                                >
                                    {{ publication.category }}
                                </span>
                            </div>

                            <h3>{{ publication.title }}</h3>

                            <p>
                                {{
                                    publication.description ||
                                    "Access this publication from the Troy Aviation library."
                                }}
                            </p>

                            <div class="publication-footer">
                                <div class="publication-details">
                                    <span>
                                        <CalendarOutlined />
                                        {{ formatDate(publication.updated_at) }}
                                    </span>
                                    <span v-if="publication.file_size">
                                        {{ publication.file_size }}
                                    </span>
                                </div>

                                <a
                                    v-if="publication.download_url"
                                    :href="publication.download_url"
                                    class="publication-download"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :aria-label="`Download ${publication.title}`"
                                >
                                    <DownloadOutlined />
                                    DOWNLOAD
                                </a>

                                <span
                                    v-else
                                    class="publication-unavailable"
                                >
                                    <DownloadOutlined />
                                </span>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- EMPTY STATE -->
                <div v-else class="publications-empty">
                    <div class="empty-icon">
                        <FolderOpenOutlined />
                    </div>

                    <h4>No Publications Found</h4>

                    <p v-if="allPublications.length">
                        We couldn't find any publications matching your
                        filters. Try another keyword, category or file
                        type.
                    </p>

                    <p v-else>
                        Publications will appear here once they have
                        been added to the library.
                    </p>

                    <button
                        v-if="
                            searchQuery ||
                            activeCategory !== 'All Publications' ||
                            activeFileType !== 'All Types'
                        "
                        type="button"
                        @click="resetFilters"
                    >
                        Clear Filters
                        <ArrowRightOutlined />
                    </button>
                </div>

                <!-- FOOTER CTA -->
                <div class="publications-footer-cta">
                    <div class="publications-footer-cta-icon">
                        <InfoCircleOutlined />
                    </div>

                    <div>
                        <strong>Need a specific document?</strong>
                        <p>
                            Contact our team if you require a
                            publication that isn't listed here.
                        </p>
                    </div>

                    <a href="/contact-us">
                        CONTACT US
                        <ArrowRightOutlined />
                    </a>
                </div>

                <!-- ACCREDITATION NOTE -->
                <div class="publications-note">
                    <div class="publications-note-icon">
                        <SafetyCertificateOutlined />
                    </div>
                    <div>
                        <strong>
                            Official Troy Aviation Publications
                        </strong>
                        <p>
                            All documents are approved, version-controlled
                            and maintained by the Troy Aviation
                            operations team. Always confirm the version
                            date before relying on a document.
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <AppFooter />
    </div>
</template>

<style scoped>
/* =====================================================
   PAGE
===================================================== */

.publications-page {
    min-height: 100vh;
    background: var(--pure-white, #ffffff);
    color: var(--deep-navy, #10243a);
    font-family: var(--font-primary, Arial, sans-serif);
}

/* =====================================================
   HERO
===================================================== */

.publications-hero {
    position: relative;
    min-height: 540px;
    padding: 190px 8% 100px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background-image: url("/assets/news/news-01.png");
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

.publications-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(
            90deg,
            rgba(7, 24, 43, 0.96) 0%,
            rgba(7, 24, 43, 0.85) 48%,
            rgba(7, 24, 43, 0.42) 100%
        );
}

.publications-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 850px;
    color: #ffffff;
}

.publications-eyebrow,
.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--metallic-gold, #c5a15b);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.publications-eyebrow span {
    width: 32px;
    height: 2px;
    background: var(--metallic-gold, #c5a15b);
}

.publications-hero h1 {
    max-width: 750px;
    margin: 24px 0 18px;
    color: #ffffff;
    font-size: clamp(48px, 6vw, 78px);
    line-height: 1.04;
    font-weight: 800;
    letter-spacing: -2px;
}

.publications-hero h1 span {
    display: block;
    color: var(--metallic-gold, #c5a15b);
}

.publications-hero-content > p {
    max-width: 590px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 16px;
    line-height: 1.9;
}

.publications-hero-line {
    width: 75px;
    height: 3px;
    margin: 30px 0 22px;
    background: var(--metallic-gold, #c5a15b);
}

.publications-hero-caption {
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.publications-hero-caption :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 19px;
}

.publications-hero-bottom {
    position: absolute;
    z-index: 2;
    bottom: 0;
    left: 8%;
    right: 8%;
    min-height: 54px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    color: rgba(255, 255, 255, 0.75);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

/* =====================================================
   MAIN
===================================================== */

.publications-main {
    padding: 100px 6%;
    background: var(--pure-white, #ffffff);
}

.publications-container {
    max-width: 1400px;
    margin: 0 auto;
}

.publications-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 40px;
    margin-bottom: 42px;
}

.publications-heading h2 {
    margin: 15px 0 0;
    color: var(--royal-navy, #102b48);
    font-size: clamp(30px, 4vw, 43px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.publications-heading h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.publications-heading > p {
    max-width: 470px;
    margin: 0 0 4px;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

/* =====================================================
   STATS
===================================================== */

.publications-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 32px;
}

.publications-stat {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
}

.stat-icon {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 20px;
}

.publications-stat strong {
    display: block;
    color: var(--royal-navy, #102b48);
    font-size: 18px;
    line-height: 1.1;
}

.publications-stat span {
    display: block;
    margin-top: 4px;
    color: #87919c;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

/* =====================================================
   SEARCH
===================================================== */

.publications-search {
    min-height: 54px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 17px;
    border: 1px solid #e2e7ec;
    background: #fbfcfd;
    transition: border-color 0.2s ease;
    margin-bottom: 26px;
}

.publications-search:focus-within {
    border-color: var(--metallic-gold, #c5a15b);
}

.publications-search > :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 17px;
}

.publications-search input {
    width: 100%;
    min-width: 0;
    height: 52px;
    border: none;
    outline: none;
    background: transparent;
    color: var(--royal-navy, #102b48);
    font-family: inherit;
    font-size: 12px;
}

.publications-search input::placeholder {
    color: #a3acb5;
}

.search-shortcut {
    flex-shrink: 0;
    color: #a1aab3;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* =====================================================
   FILTERS
===================================================== */

.publications-filters {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 34px;
}

.filter-label {
    display: block;
    margin-bottom: 12px;
    color: #87919c;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.filter-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.filter-pills button {
    padding: 9px 13px;
    border: 1px solid #e5e9ed;
    background: #ffffff;
    color: #788491;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-pills button:hover {
    border-color: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
}

.filter-pills button.active {
    border-color: var(--royal-navy, #102b48);
    background: var(--royal-navy, #102b48);
    color: #ffffff;
}

/* =====================================================
   RESULTS HEADER
===================================================== */

.results-heading {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e7ebef;
    color: var(--royal-navy, #102b48);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.4px;
    margin-bottom: 26px;
}

.results-heading span:last-child {
    color: #a0a9b2;
}

/* =====================================================
   GRID
===================================================== */

.publications-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 22px;
}

.publication-card {
    display: flex;
    align-items: stretch;
    gap: 0;
    background: #ffffff;
    border: 1px solid #e9edf1;
    border-radius: 5px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.publication-card:hover {
    transform: translateY(-3px);
    border-color: rgba(197, 161, 91, 0.4);
    box-shadow: 0 16px 40px rgba(13, 35, 58, 0.08);
}

.publication-file-badge {
    flex-shrink: 0;
    width: 96px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 18px 8px;
    background: #f3f5f7;
    color: var(--royal-navy, #102b48);
    font-size: 30px;
    border-right: 1px solid #e9edf1;
}

.publication-file-badge.file-pdf {
    background: rgba(220, 53, 69, 0.08);
    color: #c0282c;
}

.publication-file-badge.file-word {
    background: rgba(43, 87, 154, 0.08);
    color: #2b579a;
}

.publication-file-badge.file-excel {
    background: rgba(33, 115, 70, 0.08);
    color: #217346;
}

.publication-file-badge.file-ppt {
    background: rgba(208, 79, 37, 0.08);
    color: #d04f25;
}

.publication-file-badge.file-zip {
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
}

.file-label {
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1px;
    color: inherit;
    opacity: 0.85;
}

.publication-body {
    flex: 1;
    min-width: 0;
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
}

.publication-meta {
    margin-bottom: 8px;
}

.publication-category {
    display: inline-block;
    padding: 4px 9px;
    background: #f3f5f7;
    color: #7b8793;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.8px;
    text-transform: uppercase;
}

.publication-body h3 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 14px;
    font-weight: 800;
    line-height: 1.45;
    overflow-wrap: anywhere;
}

.publication-body > p {
    margin: 0 0 16px;
    color: #84909b;
    font-size: 12px;
    line-height: 1.75;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.publication-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-top: 14px;
    border-top: 1px solid #edf0f3;
}

.publication-details {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    color: #a0a9b2;
    font-size: 10px;
    font-weight: 600;
}

.publication-details > span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.publication-details :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 11px;
}

.publication-download {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 13px;
    background: var(--royal-navy, #102b48);
    color: #ffffff;
    text-decoration: none;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1px;
    transition: all 0.25s ease;
}

.publication-download:hover {
    background: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
}

.publication-download :deep(.anticon) {
    font-size: 11px;
}

.publication-unavailable {
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f5f7;
    color: #b0b8c0;
    font-size: 13px;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.publications-empty {
    padding: 65px 20px;
    text-align: center;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
    border-radius: 5px;
}

.empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    color: var(--metallic-gold, #c5a15b);
    font-size: 27px;
}

.publications-empty h4 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    font-weight: 800;
}

.publications-empty p {
    max-width: 380px;
    margin: 0 auto;
    color: #84909b;
    font-size: 12px;
    line-height: 1.8;
}

.publications-empty button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 22px;
    padding: 11px 17px;
    border: none;
    background: var(--royal-navy, #102b48);
    color: #ffffff;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

/* =====================================================
   FOOTER CTA
===================================================== */

.publications-footer-cta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 40px;
    padding: 20px;
    background: #f7f8fa;
    border-left: 3px solid var(--metallic-gold, #c5a15b);
}

.publications-footer-cta-icon {
    flex-shrink: 0;
    color: var(--metallic-gold, #c5a15b);
    font-size: 23px;
}

.publications-footer-cta > div:nth-child(2) {
    flex: 1;
    min-width: 0;
}

.publications-footer-cta strong {
    display: block;
    margin-bottom: 4px;
    color: var(--royal-navy, #102b48);
    font-size: 11px;
    font-weight: 800;
}

.publications-footer-cta p {
    margin: 0;
    color: #84909b;
    font-size: 10px;
    line-height: 1.6;
}

.publications-footer-cta > a {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--royal-navy, #102b48);
    text-decoration: none;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 0.8px;
}

.publications-footer-cta > a:hover {
    color: var(--metallic-gold, #c5a15b);
}

/* =====================================================
   NOTE
===================================================== */

.publications-note {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    margin-top: 24px;
    padding: 20px 22px;
    background: #ffffff;
    border: 1px solid #e9edf1;
    border-left: 3px solid var(--royal-navy, #102b48);
    border-radius: 5px;
}

.publications-note-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 18px;
}

.publications-note strong {
    display: block;
    margin-bottom: 6px;
    color: var(--royal-navy, #102b48);
    font-size: 12px;
    font-weight: 800;
}

.publications-note p {
    margin: 0;
    color: #84909b;
    font-size: 11px;
    line-height: 1.75;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1050px) {
    .publications-main {
        padding: 75px 5%;
    }

    .publications-grid {
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 18px;
    }
}

@media (max-width: 800px) {
    .publications-hero {
        min-height: 480px;
        padding: 160px 6% 85px;
    }

    .publications-hero-bottom {
        left: 6%;
        right: 6%;
    }

    .publications-heading {
        display: block;
    }

    .publications-heading > p {
        margin-top: 18px;
    }

    .publications-stats {
        grid-template-columns: 1fr;
    }

    .publications-filters {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}

@media (max-width: 600px) {
    .publications-hero {
        min-height: 440px;
        padding: 145px 6% 85px;
        background-position: 60% center;
    }

    .publications-hero h1 {
        font-size: 44px;
        letter-spacing: -1.5px;
    }

    .publications-hero-content > p {
        font-size: 13px;
    }

    .publications-hero-bottom {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .publications-main {
        padding: 60px 5%;
    }

    .publications-heading {
        margin-bottom: 30px;
    }

    .publications-heading h2 {
        font-size: 31px;
    }

    .publications-grid {
        grid-template-columns: 1fr;
    }

    .publication-card {
        flex-direction: column;
    }

    .publication-file-badge {
        width: 100%;
        flex-direction: row;
        justify-content: flex-start;
        gap: 12px;
        padding: 14px 20px;
        border-right: none;
        border-bottom: 1px solid #e9edf1;
        font-size: 22px;
    }

    .publication-body {
        padding: 18px 20px;
    }

    .publication-footer {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }

    .publication-download {
        justify-content: center;
    }

    .publications-footer-cta {
        flex-wrap: wrap;
    }

    .publications-footer-cta > a {
        margin-left: 37px;
    }

    .publications-note {
        flex-direction: column;
    }
}

@media (max-width: 380px) {
    .publications-hero h1 {
        font-size: 37px;
    }

    .search-shortcut {
        display: none;
    }
}

/* =====================================================
   ACCESSIBILITY
===================================================== */

@media (prefers-reduced-motion: reduce) {
    .publication-card,
    .publication-download,
    .filter-pills button {
        transition: none !important;
    }
}
</style>