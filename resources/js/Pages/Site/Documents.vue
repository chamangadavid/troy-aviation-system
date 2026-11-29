<!-- resources\js\Pages\Site\Documents.vue -->


<script setup>
import { ref, computed, onMounted } from "vue";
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
    FolderOpenOutlined,
    SafetyCertificateOutlined,
    CloudDownloadOutlined,
    ArrowRightOutlined,
} from "@ant-design/icons-vue";

/*
|--------------------------------------------------------------------------
| DOCUMENT REPOSITORY
|--------------------------------------------------------------------------
| Public API endpoints:
| GET  /api/public/documents/folders
| GET  /api/public/documents/folders/{id}
| GET  /api/public/documents/download/{id}
|--------------------------------------------------------------------------
*/

// Documents and folders
const documents = ref([]);
const folders = ref([]);

// Search and category filters
const searchQuery = ref("");
const activeCategory = ref("All Documents");

// Loading and error states
const loading = ref(false);
const errorMessage = ref("");

// Normalize API responses
const getArray = (payload, key) => {
    const result = payload?.[key] ?? payload?.data ?? payload ?? [];

    if (Array.isArray(result)) {
        return result;
    }

    if (Array.isArray(result?.data)) {
        return result.data;
    }

    return [];
};

// Format file size
const formatFileSize = (size) => {
    if (size === null || size === undefined || size === "") {
        return "";
    }

    if (typeof size === "string" && Number.isNaN(Number(size))) {
        return size;
    }

    const bytes = Number(size);

    if (!Number.isFinite(bytes)) {
        return "";
    }

    const units = ["Bytes", "KB", "MB", "GB"];
    let value = bytes;
    let unitIndex = 0;

    while (value >= 1024 && unitIndex < units.length - 1) {
        value /= 1024;
        unitIndex++;
    }

    return `${value.toFixed(1)} ${units[unitIndex]}`;
};

// Get file extension
const getExtension = (document) => {
    const filename =
        document.original_name ||
        document.title ||
        document.name ||
        "";

    if (filename.includes(".")) {
        return filename.split(".").pop().toLowerCase();
    }

    return (
        document.file_type ||
        document.extension ||
        ""
    ).toLowerCase().replace(".", "");
};

// Fetch public folders and documents
const fetchDocuments = async () => {
    loading.value = true;
    errorMessage.value = "";

    documents.value = [];
    folders.value = [];

    try {
        // Fetch public folders
        const folderResponse = await fetch(
            "/api/public/documents/folders",
            {
                headers: {
                    Accept: "application/json",
                },
            }
        );

        if (!folderResponse.ok) {
            throw new Error("Unable to retrieve document folders.");
        }

        const folderPayload = await folderResponse.json();

        const publicFolders = getArray(folderPayload, "folders");

        folders.value = publicFolders;

        // Fetch documents from each folder
        const folderResults = await Promise.all(
            publicFolders.map(async (folder) => {
                const response = await fetch(
                    `/api/public/documents/folders/${folder.id}`,
                    {
                        headers: {
                            Accept: "application/json",
                        },
                    }
                );

                if (!response.ok) {
                    throw new Error(
                        `Unable to retrieve documents from ${folder.name}.`
                    );
                }

                const payload = await response.json();

                const folderDocuments = getArray(
                    payload,
                    "documents"
                );

                // Map API fields to the existing UI structure
                return folderDocuments.map((document) => ({
                    id: document.id,

                    title:
                        document.title ||
                        document.original_name ||
                        document.name ||
                        "Untitled Document",

                    description:
                        document.description || "",

                    category:
                        folder.name || "General",

                    file_type:
                        document.file_type ||
                        getExtension(document),

                    file_size: formatFileSize(
                        document.file_size
                    ),

                    updated_at:
                        document.updated_at ||
                        document.created_at ||
                        null,

                    download_url:
                        document.download_url ||
                        `/api/public/documents/download/${document.id}`,
                }));
            })
        );

        // Combine all folder documents into one list
        documents.value = folderResults.flat();

    } catch (error) {
        console.error(
            "Document repository error:",
            error
        );

        errorMessage.value =
            error.message ||
            "Unable to load documents. Please try again.";

    } finally {
        loading.value = false;
    }
};

// Generate categories from public folders
const categories = computed(() => {
    const uniqueCategories = [
        ...new Set(
            folders.value
                .map((folder) => folder.name)
                .filter(Boolean)
        ),
    ];

    return ["All Documents", ...uniqueCategories];
});

// Search and category filtering
const filteredDocuments = computed(() => {
    const query = searchQuery.value
        .toLowerCase()
        .trim();

    return documents.value.filter((document) => {
        const matchesCategory =
            activeCategory.value === "All Documents" ||
            document.category === activeCategory.value;

        const matchesSearch =
            !query ||
            document.title?.toLowerCase().includes(query) ||
            document.description?.toLowerCase().includes(query) ||
            document.category?.toLowerCase().includes(query);

        return matchesCategory && matchesSearch;
    });
});

// Get appropriate file icon
const getFileIcon = (type) => {
    const extension = (type || "")
        .toLowerCase()
        .replace(".", "");

    if (extension === "pdf") {
        return FilePdfOutlined;
    }

    if (["doc", "docx"].includes(extension)) {
        return FileWordOutlined;
    }

    if (["xls", "xlsx", "csv"].includes(extension)) {
        return FileExcelOutlined;
    }

    if (["ppt", "pptx"].includes(extension)) {
        return FilePptOutlined;
    }

    return FileTextOutlined;
};

// Get file type label
const getFileLabel = (document) => {
    const type = document.file_type || "Document";

    return type.toUpperCase().replace(".", "");
};

// Format document date
const formatDate = (date) => {
    if (!date) {
        return "Date unavailable";
    }

    const parsedDate = new Date(date);

    if (Number.isNaN(parsedDate.getTime())) {
        return date;
    }

    return parsedDate.toLocaleDateString("en-GB", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
};


// Download a document
const downloadDocument = (document) => {
    if (!document || !document.download_url) {
        console.error("Document download URL is missing.");
        return;
    }

    // Open the download endpoint
    window.location.href = document.download_url;
};


// Load documents when the page opens
onMounted(() => {
    fetchDocuments();
});
</script>

<template>
    <Head title="Document Repository | Troy Aviation" />

    <div class="documents-page">
        <Header />

        <!-- HERO SECTION -->
        <section class="documents-hero">
            <div class="documents-hero-overlay"></div>

            <div class="documents-hero-content">
                <span class="documents-eyebrow">
                    <span></span>
                    TROY AVIATION RESOURCE CENTRE
                </span>

                <h1>
                    Document
                    <span>Repository</span>
                </h1>

                <p>
                    Access important aviation resources, company documents,
                    publications and reference materials in one convenient
                    location.
                </p>

                <div class="documents-hero-line"></div>

                <div class="documents-hero-caption">
                    <FolderOpenOutlined />
                    <span>Knowledge. Resources. Aviation Excellence.</span>
                </div>
            </div>

            <div class="documents-hero-bottom">
                <span>DOCUMENT CENTRE</span>
                <span>EXPLORE OUR RESOURCES</span>
            </div>
        </section>

        <!-- MAIN CONTENT -->
        <main class="documents-main">
            <div class="documents-container">

                <!-- SECTION INTRODUCTION -->
                <div class="documents-heading">
                    <div>
                        <span class="section-eyebrow">
                            RESOURCE LIBRARY
                        </span>

                        <h2>
                            Your Aviation
                            <span>Knowledge Hub</span>
                        </h2>
                    </div>

                    <p>
                        Browse and access available documents and resources.
                        Use the search and category filters to find the
                        information you need.
                    </p>
                </div>

                <!-- TWO COLUMN LAYOUT -->
                <div class="documents-layout">

                    <!-- LEFT INFORMATION PANEL -->
                    <aside class="documents-information">

                        <div class="documents-image">
                            <img
                                src="/assets/doc.jpg"
                                alt="Troy Aviation document repository"
                            />

                            <div class="documents-image-overlay">
                                <span>THE TROY AVIATION RESOURCE CENTRE</span>
                                <h3>
                                    Information at
                                    Your Fingertips.
                                </h3>
                            </div>
                        </div>

                        <div class="documents-info-content">
                            <div class="info-icon">
                                <SafetyCertificateOutlined />
                            </div>

                            <h3>
                                Reliable Information.
                                Easy Access.
                            </h3>

                            <p>
                                Our document repository provides a central
                                place to access important resources and
                                reference materials relating to Troy Aviation.
                            </p>

                            <div class="documents-info-divider"></div>

                            <div class="documents-info-feature">
                                <div class="feature-icon">
                                    <CloudDownloadOutlined />
                                </div>

                                <div>
                                    <h4>Convenient Access</h4>
                                    <p>
                                        Access available documents from
                                        anywhere.
                                    </p>
                                </div>
                            </div>

                            <div class="documents-info-feature">
                                <div class="feature-icon">
                                    <SafetyCertificateOutlined />
                                </div>

                                <div>
                                    <h4>Organised Resources</h4>
                                    <p>
                                        Find resources through organised
                                        document categories.
                                    </p>
                                </div>
                            </div>

                            <div class="documents-info-note">
                                <span class="note-line"></span>
                                <p>
                                    Troy Aviation — Aviation Excellence
                                    Without Compromise.
                                </p>
                            </div>
                        </div>
                    </aside>

                    <!-- RIGHT DOCUMENT REPOSITORY -->
                    <section class="repository-panel">

                        <div class="repository-top">
                            <div>
                                <span class="repository-label">
                                    EXPLORE OUR LIBRARY
                                </span>

                                <h3>Available Documents</h3>

                                <p>
                                    Search through our available resources
                                    below.
                                </p>
                            </div>

                            <div class="repository-count">
                                <FolderOpenOutlined />
                                <div>
                                    <strong>{{ filteredDocuments.length }}</strong>
                                    <span>Documents</span>
                                </div>
                            </div>
                        </div>

                        <!-- SEARCH -->
                        <div class="document-search">
                            <SearchOutlined />

                            <input
                                v-model="searchQuery"
                                type="search"
                                placeholder="Search documents by title, category..."
                                aria-label="Search documents"
                            />

                            <span class="search-shortcut">SEARCH</span>
                        </div>

                        <!-- CATEGORY FILTERS -->
                        <div class="document-categories">
                            <span class="category-heading">
                                CATEGORIES
                            </span>

                            <div class="category-list">
                                <button
                                    v-for="category in categories"
                                    :key="category"
                                    type="button"
                                    :class="{
                                        active: activeCategory === category
                                    }"
                                    @click="activeCategory = category"
                                >
                                    {{ category }}
                                </button>
                            </div>
                        </div>

                        <!-- DOCUMENT LIST -->
                        <div class="repository-results">

                            <div class="results-heading">
                                <span>DOCUMENT LIBRARY</span>

                                <span>
                                    {{ filteredDocuments.length }}
                                    {{ filteredDocuments.length === 1 ? "RESULT" : "RESULTS" }}
                                </span>
                            </div>

                            <div
    v-if="loading"
    class="documents-empty"
>
    <div class="empty-icon">
        <FolderOpenOutlined />
    </div>

    <h4>Loading Documents</h4>

    <p>
        Please wait while we retrieve available documents.
    </p>
</div>

<div
    v-else-if="filteredDocuments.length"
    class="document-list"
>
                                <article
                                    v-for="document in filteredDocuments"
                                    :key="document.id"
                                    class="document-card"
                                >
                                    <div class="document-file-icon">
                                        <component
                                            :is="getFileIcon(document.file_type)"
                                        />
                                    </div>

                                    <div class="document-details">
                                        <div class="document-meta">
                                            <span class="document-type">
                                                {{ getFileLabel(document) }}
                                            </span>

                                            <span
                                                v-if="document.category"
                                                class="document-category"
                                            >
                                                {{ document.category }}
                                            </span>
                                        </div>

                                        <h4>{{ document.title }}</h4>

                                        <p>
                                            {{
                                                document.description ||
                                                "Access this resource from the Troy Aviation document repository."
                                            }}
                                        </p>

                                        <div class="document-footer">
                                            <span>
                                                <span class="footer-dot"></span>
                                                Updated:
                                                {{ formatDate(document.updated_at) }}
                                            </span>

                                            <span v-if="document.file_size">
                                                {{ document.file_size }}
                                            </span>
                                        </div>
                                    </div>

                                    <button
    v-if="document.download_url"
    type="button"
    class="document-download"
    @click="downloadDocument(document)"
    :aria-label="`Download ${document.title}`"
>
    <DownloadOutlined />
    <span>DOWNLOAD</span>
</button>
                                    <span
                                        v-else
                                        class="document-unavailable"
                                        title="Download link is not available"
                                    >
                                        <DownloadOutlined />
                                    </span>
                                </article>
                            </div>

                            <!-- EMPTY STATE -->
                            <div
                                v-else
                                class="documents-empty"
                            >
                                <div class="empty-icon">
                                    <FolderOpenOutlined />
                                </div>

                                <h4>No Documents Found</h4>

                                <p v-if="documents.length">
                                    We could not find any documents matching
                                    your search. Try another search term or
                                    select a different category.
                                </p>

                                <p v-else>
                                    Documents will appear here once they have
                                    been added to the repository.
                                </p>

                                <button
                                    v-if="searchQuery || activeCategory !== 'All Documents'"
                                    type="button"
                                    @click="
                                        searchQuery = '';
                                        activeCategory = 'All Documents';
                                    "
                                >
                                    Clear Filters
                                    <ArrowRightOutlined />
                                </button>
                            </div>
                        </div>

                        <!-- REPOSITORY FOOTER -->
                        <div class="repository-footer">
                            <div class="repository-footer-icon">
                                <SafetyCertificateOutlined />
                            </div>

                            <div>
                                <strong>Need assistance?</strong>
                                <p>
                                    Contact our team if you need help accessing
                                    a particular resource.
                                </p>
                            </div>

                            <a href="/contact-us">
                                CONTACT US
                                <ArrowRightOutlined />
                            </a>
                        </div>
                    </section>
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

.documents-page {
    min-height: 100vh;
    background: var(--pure-white, #ffffff);
    color: var(--deep-navy, #10243a);
    font-family: var(--font-primary, Arial, sans-serif);
}

/* =====================================================
   HERO
===================================================== */

.documents-hero {
    position: relative;
    min-height: 540px;
    padding: 190px 8% 100px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background-image: url("/assets/doc.jpg");
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

.documents-hero-overlay {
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

.documents-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 850px;
    color: white;
}

.documents-eyebrow,
.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--metallic-gold, #c5a15b);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.documents-eyebrow span {
    width: 32px;
    height: 2px;
    background: var(--metallic-gold, #c5a15b);
}

.documents-hero h1 {
    max-width: 750px;
    margin: 24px 0 18px;
    color: #ffffff;
    font-size: clamp(48px, 6vw, 78px);
    line-height: 1.04;
    font-weight: 800;
    letter-spacing: -2px;
}

.documents-hero h1 span {
    display: block;
    color: var(--metallic-gold, #c5a15b);
}

.documents-hero-content > p {
    max-width: 590px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 16px;
    line-height: 1.9;
}

.documents-hero-line {
    width: 75px;
    height: 3px;
    margin: 30px 0 22px;
    background: var(--metallic-gold, #c5a15b);
}

.documents-hero-caption {
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.documents-hero-caption :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 19px;
}

.documents-hero-bottom {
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
   MAIN SECTION
===================================================== */

.documents-main {
    padding: 100px 6%;
    background: var(--pure-white, #ffffff);
}

.documents-container {
    max-width: 1400px;
    margin: 0 auto;
}

.documents-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 40px;
    margin-bottom: 48px;
}

.documents-heading h2 {
    margin: 15px 0 0;
    color: var(--royal-navy, #102b48);
    font-size: clamp(30px, 4vw, 43px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.documents-heading h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.documents-heading > p {
    max-width: 450px;
    margin: 0 0 4px;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

/* =====================================================
   TWO COLUMN LAYOUT
===================================================== */

.documents-layout {
    display: grid;
    grid-template-columns: minmax(280px, 0.78fr) minmax(0, 1.5fr);
    align-items: start;
    gap: 35px;
}

/* =====================================================
   LEFT INFORMATION PANEL
===================================================== */

.documents-information {
    overflow: hidden;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
    border-radius: 5px;
}

.documents-image {
    position: relative;
    height: 310px;
    overflow: hidden;
    background: var(--deep-navy, #10243a);
}

.documents-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.documents-information:hover .documents-image img {
    transform: scale(1.04);
}

.documents-image::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        0deg,
        rgba(7, 24, 43, 0.95),
        rgba(7, 24, 43, 0.08) 85%
    );
}

.documents-image-overlay {
    position: absolute;
    z-index: 2;
    left: 28px;
    right: 25px;
    bottom: 27px;
}

.documents-image-overlay span {
    color: var(--metallic-gold, #c5a15b);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.documents-image-overlay h3 {
    max-width: 270px;
    margin: 12px 0 0;
    color: #ffffff;
    font-size: 27px;
    font-weight: 800;
    line-height: 1.2;
}

.documents-info-content {
    padding: 30px;
}

.info-icon {
    width: 43px;
    height: 43px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 20px;
}

.documents-info-content > h3 {
    margin: 20px 0 12px;
    color: var(--royal-navy, #102b48);
    font-size: 23px;
    line-height: 1.35;
    font-weight: 800;
}

.documents-info-content > p {
    margin: 0;
    color: #75808d;
    font-size: 13px;
    line-height: 1.9;
}

.documents-info-divider {
    height: 1px;
    margin: 25px 0;
    background: #e2e7ed;
}

.documents-info-feature {
    display: flex;
    gap: 15px;
    margin-bottom: 23px;
}

.feature-icon {
    flex-shrink: 0;
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #edf1f5;
    color: var(--royal-navy, #102b48);
    font-size: 17px;
}

.documents-info-feature h4 {
    margin: 0 0 5px;
    color: var(--royal-navy, #102b48);
    font-size: 13px;
    font-weight: 800;
}

.documents-info-feature p {
    margin: 0;
    color: #7a8490;
    font-size: 11px;
    line-height: 1.7;
}

.documents-info-note {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    margin-top: 28px;
    padding-top: 20px;
    border-top: 1px solid #e2e7ed;
}

.note-line {
    flex-shrink: 0;
    width: 3px;
    height: 35px;
    background: var(--metallic-gold, #c5a15b);
}

.documents-info-note p {
    margin: 0;
    color: #687482;
    font-size: 11px;
    line-height: 1.8;
    font-style: italic;
}

/* =====================================================
   REPOSITORY PANEL
===================================================== */

.repository-panel {
    min-width: 0;
    padding: 35px;
    background: #ffffff;
    border: 1px solid #e7ebef;
    border-radius: 5px;
    box-shadow: 0 12px 40px rgba(13, 35, 58, 0.045);
}

.repository-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}

.repository-label {
    color: var(--metallic-gold, #c5a15b);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.repository-top h3 {
    margin: 10px 0 7px;
    color: var(--royal-navy, #102b48);
    font-size: 25px;
    font-weight: 800;
}

.repository-top p {
    margin: 0;
    color: #84909b;
    font-size: 12px;
    line-height: 1.7;
}

.repository-count {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 16px;
    background: #f5f7f9;
    border: 1px solid #e9edf1;
}

.repository-count > :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 22px;
}

.repository-count strong {
    display: block;
    color: var(--royal-navy, #102b48);
    font-size: 18px;
    line-height: 1.1;
}

.repository-count span {
    display: block;
    margin-top: 4px;
    color: #87919c;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
}

/* =====================================================
   SEARCH
===================================================== */

.document-search {
    min-height: 54px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 17px;
    border: 1px solid #e2e7ec;
    background: #fbfcfd;
    transition: border-color 0.2s ease;
}

.document-search:focus-within {
    border-color: var(--metallic-gold, #c5a15b);
}

.document-search > :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 17px;
}

.document-search input {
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

.document-search input::placeholder {
    color: #a3acb5;
}

.document-search input::-webkit-search-cancel-button {
    cursor: pointer;
}

.search-shortcut {
    flex-shrink: 0;
    color: #a1aab3;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* =====================================================
   CATEGORY FILTERS
===================================================== */

.document-categories {
    margin-top: 27px;
}

.category-heading {
    display: block;
    margin-bottom: 13px;
    color: #87919c;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.category-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.category-list button {
    padding: 9px 13px;
    border: 1px solid #e5e9ed;
    background: #ffffff;
    color: #788491;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.category-list button:hover {
    border-color: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
}

.category-list button.active {
    border-color: var(--royal-navy, #102b48);
    background: var(--royal-navy, #102b48);
    color: #ffffff;
}

/* =====================================================
   DOCUMENT RESULTS
===================================================== */

.repository-results {
    margin-top: 35px;
}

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
}

.results-heading span:last-child {
    color: #a0a9b2;
}

.document-list {
    display: flex;
    flex-direction: column;
}

.document-card {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 23px 0;
    border-bottom: 1px solid #edf0f3;
    transition: background 0.2s ease;
}

.document-card:last-child {
    border-bottom: none;
}

.document-file-icon {
    flex-shrink: 0;
    width: 52px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f5f7;
    color: var(--royal-navy, #102b48);
    font-size: 25px;
}

.document-details {
    flex: 1;
    min-width: 0;
}

.document-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 9px;
    margin-bottom: 7px;
}

.document-type {
    color: #a17e3e;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1px;
}

.document-category {
    padding: 4px 8px;
    background: #f3f5f7;
    color: #7b8793;
    font-size: 9px;
    font-weight: 700;
}

.document-details h4 {
    margin: 0 0 6px;
    color: var(--royal-navy, #102b48);
    font-size: 14px;
    font-weight: 800;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.document-details > p {
    margin: 0;
    color: #84909b;
    font-size: 11px;
    line-height: 1.7;
}

.document-footer {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 12px;
    color: #a0a9b2;
    font-size: 9px;
}

.document-footer > span:first-child {
    display: flex;
    align-items: center;
    gap: 6px;
}

.footer-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: var(--metallic-gold, #c5a15b);
}

.document-download {
    flex-shrink: 0;
    min-width: 104px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 12px;
    background: var(--royal-navy, #102b48);
    color: #ffffff;
    text-decoration: none;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.8px;
    transition: all 0.25s ease;
}

.document-download:hover {
    background: var(--metallic-gold, #c5a15b);
    color: #ffffff;
}

.document-unavailable {
    flex-shrink: 0;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f5f7;
    color: #b0b8c0;
    font-size: 15px;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.documents-empty {
    padding: 65px 20px;
    text-align: center;
}

.empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f5f7;
    color: var(--metallic-gold, #c5a15b);
    font-size: 27px;
}

.documents-empty h4 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    font-weight: 800;
}

.documents-empty p {
    max-width: 380px;
    margin: 0 auto;
    color: #84909b;
    font-size: 12px;
    line-height: 1.8;
}

.documents-empty button {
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
   REPOSITORY FOOTER
===================================================== */

.repository-footer {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 25px;
    padding: 20px;
    background: #f7f8fa;
    border-left: 3px solid var(--metallic-gold, #c5a15b);
}

.repository-footer-icon {
    flex-shrink: 0;
    color: var(--metallic-gold, #c5a15b);
    font-size: 23px;
}

.repository-footer > div:nth-child(2) {
    flex: 1;
    min-width: 0;
}

.repository-footer strong {
    display: block;
    margin-bottom: 4px;
    color: var(--royal-navy, #102b48);
    font-size: 11px;
    font-weight: 800;
}

.repository-footer p {
    margin: 0;
    color: #84909b;
    font-size: 10px;
    line-height: 1.6;
}

.repository-footer > a {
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

.repository-footer > a:hover {
    color: var(--metallic-gold, #c5a15b);
}

/* =====================================================
   RESPONSIVE DESIGN
===================================================== */

@media (max-width: 1050px) {
    .documents-main {
        padding: 75px 5%;
    }

    .documents-layout {
        grid-template-columns: minmax(240px, 0.75fr) minmax(0, 1.25fr);
        gap: 22px;
    }

    .repository-panel {
        padding: 25px;
    }

    .documents-info-content {
        padding: 23px;
    }
}

@media (max-width: 800px) {
    .documents-hero {
        min-height: 480px;
        padding: 160px 6% 85px;
    }

    .documents-hero-bottom {
        left: 6%;
        right: 6%;
    }

    .documents-heading {
        display: block;
    }

    .documents-heading > p {
        margin-top: 18px;
    }

    .documents-layout {
        grid-template-columns: 1fr;
    }

    .documents-information {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .documents-image {
        height: 100%;
        min-height: 350px;
    }
}

@media (max-width: 580px) {
    .documents-hero {
        min-height: 440px;
        padding: 145px 6% 85px;
        background-position: 60% center;
    }

    .documents-hero h1 {
        font-size: 47px;
        letter-spacing: -1.5px;
    }

    .documents-hero-content > p {
        font-size: 13px;
    }

    .documents-hero-bottom {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .documents-main {
        padding: 60px 5%;
    }

    .documents-heading {
        margin-bottom: 30px;
    }

    .documents-heading h2 {
        font-size: 31px;
    }

    .documents-information {
        display: block;
    }

    .documents-image {
        height: 260px;
        min-height: 0;
    }

    .repository-panel {
        padding: 20px 16px;
    }

    .repository-top {
        align-items: flex-start;
    }

    .repository-top h3 {
        font-size: 21px;
    }

    .repository-count {
        gap: 8px;
        padding: 10px;
    }

    .repository-count > :deep(.anticon) {
        font-size: 17px;
    }

    .document-card {
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
    }

    .document-file-icon {
        width: 43px;
        height: 48px;
        font-size: 21px;
    }

    .document-details {
        width: calc(100% - 60px);
        flex: 1;
    }

    .document-download {
        margin-left: 55px;
    }

    .repository-footer {
        flex-wrap: wrap;
    }

    .repository-footer > a {
        margin-left: 37px;
    }
}

@media (max-width: 380px) {
    .documents-hero h1 {
        font-size: 39px;
    }

    .repository-top {
        flex-direction: column;
    }

    .search-shortcut {
        display: none;
    }
}
</style>
