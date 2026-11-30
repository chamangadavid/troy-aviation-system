
<!-- resources/js/Pages/MyTroy-Aviation/Gallery/View.vue -->

<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { computed, ref, onMounted, onBeforeUnmount } from 'vue'
import Swal from 'sweetalert2'

import {
    ArrowLeftOutlined,
    PictureOutlined,
    CameraOutlined,
    CalendarOutlined,
    CheckCircleOutlined,
    EyeOutlined,
    DownloadOutlined,
    EditOutlined,
    DeleteOutlined,
    CloseOutlined,
    LeftOutlined,
    RightOutlined,
    ExpandOutlined,
    FolderOpenOutlined,
    CloudDownloadOutlined,
    ShareAltOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    collection: {
        type: Object,
        required: true,
    },
})

const activeImageIndex = ref(null)

// const images = computed(() => props.collection.images || [])
const images = computed(() => {
    return (props.collection.images || []).map(image => ({
        ...image,
        image_url: image.image_url || image.url || null,
    }));
});

const activeImage = computed(() => {
    if (activeImageIndex.value === null) return null
    return images.value[activeImageIndex.value] || null
})

const coverImage = computed(() => {
    if (props.collection?.cover_url) {
        return props.collection.cover_url
    }

    if (props.collection?.cover_image) {
        return `/storage/${props.collection.cover_image.replace(/^\/+/, '')}`
    }

    return images.value[0]?.image_url || null
})

// const coverImage = computed(() => {
//     return props.collection.cover_url
//         || props.collection.cover_image_url
//         || props.collection.images?.[0]?.image_url
//         || null
// })

const published = computed(() => {
    return Boolean(props.collection.is_published)
})

const formatDate = (date) => {
    if (!date) return 'Not available'

    const parsed = new Date(date)

    if (Number.isNaN(parsed.getTime())) return 'Not available'

    return parsed.toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    })
}

const formatFileSize = (size) => {
    if (!size) return 'Unknown size'

    return (size / 1024).toFixed(1) + ' KB'
}

const openPreview = (index) => {
    activeImageIndex.value = index
    document.body.style.overflow = 'hidden'
}

const closePreview = () => {
    activeImageIndex.value = null
    document.body.style.overflow = ''
}

const nextImage = () => {
    if (activeImageIndex.value === null || !images.value.length) return

    activeImageIndex.value =
        (activeImageIndex.value + 1) % images.value.length
}

const previousImage = () => {
    if (activeImageIndex.value === null || !images.value.length) return

    activeImageIndex.value =
        (activeImageIndex.value - 1 + images.value.length) % images.value.length
}

const handleKeyboard = (event) => {
    if (activeImageIndex.value === null) return

    if (event.key === 'Escape') closePreview()
    if (event.key === 'ArrowRight') nextImage()
    if (event.key === 'ArrowLeft') previousImage()
}

onMounted(() => {

     console.log('COLLECTION:', props.collection)

    console.log('COLLECTION IMAGES:', props.collection.images)

    console.log(
        'IMAGE URLS:',
        props.collection.images?.map(image => ({
            id: image.id,
            path: image.image_path,
            url: image.image_url
        }))
    )

    window.addEventListener('keydown', handleKeyboard)
})

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeyboard)
    document.body.style.overflow = ''
})

const downloadImage = (image) => {
    if (!image?.image_url) return

    const link = document.createElement('a')
    link.href = image.image_url
    link.download = image.original_name || image.title || 'troy-aviation-photo'
    link.target = '_blank'
    link.rel = 'noopener noreferrer'
    link.click()
}

const editCollection = () => {
    router.get(`/troy-aviation/gallery/${props.collection.id}/edit`)
}

const goBack = () => {
    router.get('/troy-aviation/all-gallery')
}

const deleteCollection = async () => {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Delete Collection?',
        html: `
            <p>You are about to delete
            <strong>${props.collection.title}</strong>.</p>
            <p>This action will also remove all photographs in this collection.</p>
        `,
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete Collection',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        cancelButtonColor: '#667085',
        reverseButtons: true,
    })

    if (!result.isConfirmed) return

    router.delete(
        `/troy-aviation/gallery/collections/${props.collection.id}`,
        {
            preserveScroll: true,

            onSuccess: () => {
                Swal.fire({
                    icon: 'success',
                    title: 'Collection Deleted',
                    text: 'The gallery collection was deleted successfully.',
                    confirmButtonColor: '#142B4A',
                })

                goBack()
            },

            onError: () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Delete Failed',
                    text: 'Unable to delete this collection.',
                    confirmButtonColor: '#142B4A',
                })
            },
        }
    )
}

const shareCollection = async () => {
    const url = window.location.href

    if (navigator.share) {
        try {
            await navigator.share({
                title: props.collection.title,
                text: props.collection.description || 'Troy Aviation Gallery',
                url,
            })
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error)
            }
        }
    } else {
        await navigator.clipboard.writeText(url)

        Swal.fire({
            icon: 'success',
            title: 'Link Copied',
            text: 'Collection link copied successfully.',
            confirmButtonColor: '#142B4A',
        })
    }
}
</script>

<template>
    <Head :title="`${collection.title} | Troy Aviation Gallery`" />

    <MyTroyAviationLayout>
        <div class="gallery-view-page">

            <!-- BREADCRUMB -->

            <div class="breadcrumb">
                <button @click="goBack">
                    <ArrowLeftOutlined />
                    Back to Gallery
                </button>

                <span>/</span>
                <span>Gallery Collections</span>
                <span>/</span>
                <strong>{{ collection.title }}</strong>
            </div>

            <!-- PAGE HEADER -->

            <div class="page-header">
                <div>
                    <span class="eyebrow">
                        TROY AVIATION / MEDIA LIBRARY
                    </span>

                    <h1>Collection Details</h1>

                    <p>
                        Explore and manage photographs in this gallery collection.
                    </p>
                </div>

                <div class="header-actions">
                    <button class="share-button" @click="shareCollection">
                        <ShareAltOutlined />
                        Share
                    </button>

                    <button class="edit-button" @click="editCollection">
                        <EditOutlined />
                        Edit Collection
                    </button>
                </div>
            </div>

            <!-- COLLECTION HERO -->

            <section class="collection-hero">

                <div class="hero-image">
                    <img
                        v-if="coverImage"
                        :src="coverImage"
                        :alt="collection.title"
                    />

                    <div v-else class="cover-placeholder">
                        <PictureOutlined />
                        <span>No Cover Photograph</span>
                    </div>

                    <div class="hero-overlay"></div>

                    <div class="hero-content">
                        <span
                            class="status-badge"
                            :class="published ? 'published' : 'draft'"
                        >
                            <CheckCircleOutlined v-if="published" />
                            <FolderOpenOutlined v-else />
                            {{ published ? 'Published Collection' : 'Draft Collection' }}
                        </span>

                        <h2>{{ collection.title }}</h2>

                        <p>
                            {{
                                collection.description ||
                                'Discover photographs from Troy Aviation.'
                            }}
                        </p>

                        <div class="hero-meta">
                            <span>
                                <PictureOutlined />
                                {{ images.length }} Photographs
                            </span>

                            <span>
                                <CalendarOutlined />
                                Created {{ formatDate(collection.created_at) }}
                            </span>
                        </div>
                    </div>
                </div>

            </section>

            <!-- STATISTICS -->

            <section class="statistics-grid">

                <div class="stat-card">
                    <div class="stat-icon navy">
                        <FolderOpenOutlined />
                    </div>

                    <div>
                        <span>Collection</span>
                        <h3>{{ collection.title }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon gold">
                        <PictureOutlined />
                    </div>

                    <div>
                        <span>Total Photographs</span>
                        <h3>{{ images.length }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <CheckCircleOutlined />
                    </div>

                    <div>
                        <span>Publishing Status</span>
                        <h3>{{ published ? 'Published' : 'Draft' }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon grey">
                        <CalendarOutlined />
                    </div>

                    <div>
                        <span>Date Created</span>
                        <h3>{{ formatDate(collection.created_at) }}</h3>
                    </div>
                </div>

            </section>

            <!-- PHOTOGRAPH GALLERY -->

            <section class="photographs-section">

                <div class="section-header">
                    <div>
                        <span class="section-eyebrow">
                            TROY AVIATION / PHOTOGRAPH ARCHIVE
                        </span>

                        <h2>Collection Photographs</h2>

                        <p>
                            Browse photographs saved in this collection.
                            Select an image to view it in full screen.
                        </p>
                    </div>

                    <div class="photo-counter">
                        <CameraOutlined />
                        {{ images.length }} Photos
                    </div>
                </div>

                <!-- IMAGE GRID -->

                <div v-if="images.length" class="photograph-grid">

                    <article
                        v-for="(image, index) in images"
                        :key="image.id"
                        class="photograph-card"
                    >
                        <div
                            class="photograph-image"
                            @click="openPreview(index)"
                        >
                            <img
                                v-if="image.image_url"
                                :src="image.image_url"
                                :alt="image.title || collection.title"
                                loading="lazy"
                            />

                            <div v-else class="image-error">
                                <PictureOutlined />
                                Image unavailable
                            </div>

                            <div class="image-hover">
                                <span>
                                    <ExpandOutlined />
                                    View Photograph
                                </span>
                            </div>

                            <span class="image-number">
                                {{ String(index + 1).padStart(2, '0') }}
                            </span>
                        </div>

                        <div class="photograph-info">
                            <div>
                                <h3>
                                    {{ image.title || `Photograph ${index + 1}` }}
                                </h3>

                                <p>
                                    {{ image.description || 'Troy Aviation photograph' }}
                                </p>
                            </div>

                            <button
                                title="Download photograph"
                                @click="downloadImage(image)"
                            >
                                <DownloadOutlined />
                            </button>
                        </div>
                    </article>

                </div>

                <!-- EMPTY STATE -->

                <div v-else class="empty-state">
                    <div class="empty-icon">
                        <PictureOutlined />
                    </div>

                    <h3>No Photographs Available</h3>

                    <p>
                        This collection does not have any photographs yet.
                        Edit the collection to add photographs.
                    </p>

                    <button class="edit-button" @click="editCollection">
                        <EditOutlined />
                        Edit Collection
                    </button>
                </div>

            </section>

            <!-- COLLECTION INFORMATION -->

            <section class="information-card">
                <div class="information-heading">
                    <div class="information-icon">
                        <FolderOpenOutlined />
                    </div>

                    <div>
                        <h2>Collection Information</h2>
                        <p>Additional information about this collection.</p>
                    </div>
                </div>

                <div class="information-grid">

                    <div class="information-item">
                        <span>Collection Name</span>
                        <strong>{{ collection.title }}</strong>
                    </div>

                    <div class="information-item">
                        <span>Collection Slug</span>
                        <strong>{{ collection.slug || 'Not available' }}</strong>
                    </div>

                    <div class="information-item">
                        <span>Created On</span>
                        <strong>{{ formatDate(collection.created_at) }}</strong>
                    </div>

                    <div class="information-item">
                        <span>Last Updated</span>
                        <strong>{{ formatDate(collection.updated_at) }}</strong>
                    </div>

                    <div class="information-item">
                        <span>Photograph Count</span>
                        <strong>{{ images.length }} Photographs</strong>
                    </div>

                    <div class="information-item">
                        <span>Publishing Status</span>
                        <strong :class="published ? 'text-green' : 'text-grey'">
                            {{ published ? 'Published' : 'Draft' }}
                        </strong>
                    </div>

                </div>
            </section>

            <!-- BOTTOM ACTIONS -->

            <div class="bottom-actions">
                <button class="back-button" @click="goBack">
                    <ArrowLeftOutlined />
                    Back to Gallery
                </button>

                <div>
                    <button class="delete-button" @click="deleteCollection">
                        <DeleteOutlined />
                        Delete Collection
                    </button>

                    <button class="edit-button" @click="editCollection">
                        <EditOutlined />
                        Edit Collection
                    </button>
                </div>
            </div>

            <!-- FULL SCREEN IMAGE PREVIEW -->

            <Teleport to="body">
                <div
                    v-if="activeImage"
                    class="lightbox"
                    @click.self="closePreview"
                >
                    <button
                        class="lightbox-close"
                        @click="closePreview"
                    >
                        <CloseOutlined />
                    </button>

                    <button
                        v-if="images.length > 1"
                        class="lightbox-nav previous"
                        @click="previousImage"
                    >
                        <LeftOutlined />
                    </button>

                    <div class="lightbox-content">

                        <img
                            :src="activeImage.image_url"
                            :alt="activeImage.title || collection.title"
                        />

                        <div class="lightbox-caption">
                            <div>
                                <h3>
                                    {{ activeImage.title || 'Troy Aviation Photograph' }}
                                </h3>

                                <p>
                                    {{ activeImage.description || collection.title }}
                                </p>

                                <span>
                                    Photograph {{ activeImageIndex + 1 }}
                                    of {{ images.length }}
                                </span>
                            </div>

                            <button
                                class="lightbox-download"
                                @click="downloadImage(activeImage)"
                            >
                                <DownloadOutlined />
                                Download
                            </button>
                        </div>

                    </div>

                    <button
                        v-if="images.length > 1"
                        class="lightbox-nav next"
                        @click="nextImage"
                    >
                        <RightOutlined />
                    </button>
                </div>
            </Teleport>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>

/* PAGE */

.gallery-view-page {
    padding: 15px;
    width: 100%;
    color: #142B4A;
}

/* BREADCRUMB */

.breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 27px;
    font-size: 11px;
    color: #89919E;
}

.breadcrumb button {
    display: flex;
    align-items: center;
    gap: 7px;
    border: none;
    background: transparent;
    color: #142B4A;
    font-weight: 650;
    cursor: pointer;
}

.breadcrumb strong {
    color: #142B4A;
}

/* HEADER */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.eyebrow,
.section-eyebrow {
    color: #B18A43;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.page-header h1 {
    margin: 8px 0;
    font-size: 27px;
    font-weight: 750;
}

.page-header p {
    color: #89919E;
    font-size: 12px;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 10px;
}

/* BUTTONS */

.edit-button,
.share-button,
.delete-button,
.back-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 16px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
    transition: .2s;
}

.edit-button {
    background: #142B4A;
    color: white;
    border: 1px solid #142B4A;
}

.edit-button:hover {
    background: #203D63;
}

.share-button,
.back-button {
    background: white;
    color: #142B4A;
    border: 1px solid #E1E6EC;
}

.share-button:hover,
.back-button:hover {
    background: #F3F5F8;
}

.delete-button {
    color: #C0392B;
    background: white;
    border: 1px solid #F0DADA;
}

.delete-button:hover {
    background: #FFF4F3;
}

/* HERO */

.collection-hero {
    margin-bottom: 22px;
}

.hero-image {
    height: 340px;
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    background: #142B4A;
}

.hero-image > img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(9, 23, 41, .94) 0%,
        rgba(9, 23, 41, .65) 45%,
        rgba(9, 23, 41, .08) 100%
    );
}

.hero-content {
    position: absolute;
    left: 38px;
    bottom: 34px;
    max-width: 600px;
    color: white;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    border-radius: 5px;
    font-size: 9px;
    font-weight: 750;
    text-transform: uppercase;
}

.status-badge.published {
    background: #E5F5EA;
    color: #197443;
}

.status-badge.draft {
    background: #FFF2D9;
    color: #946B20;
}

.hero-content h2 {
    margin: 17px 0 8px;
    color: white;
    font-size: 34px;
    font-weight: 800;
}

.hero-content > p {
    color: rgba(255,255,255,.85);
    font-size: 12px;
    line-height: 1.8;
}

.hero-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 18px;
}

.hero-meta span {
    display: flex;
    align-items: center;
    gap: 8px;
    color: white;
    font-size: 10px;
}

.cover-placeholder {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: white;
    gap: 12px;
    font-size: 35px;
}

/* STATISTICS */

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 27px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px;
    background: white;
    border: 1px solid #E8ECF1;
    border-radius: 9px;
    min-width: 0;
}

.stat-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 19px;
}

.stat-icon.navy {
    color: #142B4A;
    background: #EAF0F8;
}

.stat-icon.gold {
    color: #B18A43;
    background: #F8F0DF;
}

.stat-icon.green {
    color: #219653;
    background: #E6F5EC;
}

.stat-icon.grey {
    color: #7B8492;
    background: #F0F2F5;
}

.stat-card span {
    color: #89919E;
    font-size: 10px;
}

.stat-card h3 {
    margin: 5px 0 0;
    color: #142B4A;
    font-size: 15px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

/* PHOTOGRAPHS */

.photographs-section {
    padding: 24px;
    background: white;
    border: 1px solid #E8ECF1;
    border-radius: 11px;
    margin-bottom: 22px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 23px;
}

.section-header h2 {
    font-size: 19px;
    font-weight: 750;
    margin: 8px 0;
}

.section-header p {
    color: #89919E;
    font-size: 11px;
    margin: 0;
}

.photo-counter {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #F1F4F8;
    color: #142B4A;
    border-radius: 6px;
    padding: 10px 13px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.photograph-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 19px;
}

.photograph-card {
    overflow: hidden;
    border: 1px solid #E9EDF2;
    border-radius: 9px;
    background: white;
    transition: .2s;
}

.photograph-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(20,43,74,.08);
}

.photograph-image {
    height: 215px;
    position: relative;
    overflow: hidden;
    background: #EDF1F5;
    cursor: pointer;
}

.photograph-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s;
}

.photograph-card:hover .photograph-image img {
    transform: scale(1.05);
}

.image-hover {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(15,32,53,.55);
    opacity: 0;
    transition: .2s;
}

.image-hover span {
    color: white;
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 5px;
    padding: 10px 14px;
    font-size: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.photograph-card:hover .image-hover {
    opacity: 1;
}

.image-number {
    position: absolute;
    top: 11px;
    left: 11px;
    padding: 6px 9px;
    background: rgba(20,43,74,.85);
    color: white;
    font-size: 10px;
    border-radius: 4px;
}

.image-error {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 9px;
    color: #89919E;
    font-size: 12px;
}

.photograph-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 14px;
}

.photograph-info h3 {
    color: #142B4A;
    font-size: 12px;
    font-weight: 750;
    margin: 0 0 6px;
    overflow-wrap: anywhere;
}

.photograph-info p {
    color: #89919E;
    font-size: 10px;
    margin: 0;
}

.photograph-info button {
    flex-shrink: 0;
    width: 33px;
    height: 33px;
    border: 1px solid #E6EAF0;
    background: white;
    color: #142B4A;
    border-radius: 6px;
    cursor: pointer;
}

.photograph-info button:hover {
    background: #F1F4F8;
}

/* EMPTY STATE */

.empty-state {
    padding: 60px 15px;
    text-align: center;
}

.empty-icon {
    width: 65px;
    height: 65px;
    margin: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    background: #F1F4F8;
    color: #B18A43;
    font-size: 27px;
}

.empty-state h3 {
    margin: 17px 0 8px;
    font-size: 17px;
}

.empty-state p {
    font-size: 11px;
    color: #89919E;
    margin-bottom: 19px;
}

/* INFORMATION */

.information-card {
    padding: 23px;
    background: white;
    border: 1px solid #E8ECF1;
    border-radius: 10px;
}

.information-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 23px;
}

.information-icon {
    width: 42px;
    height: 42px;
    background: #EAF0F8;
    color: #142B4A;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.information-heading h2 {
    font-size: 15px;
    margin: 0 0 5px;
}

.information-heading p {
    color: #89919E;
    font-size: 10px;
    margin: 0;
}

.information-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.information-item {
    padding: 14px;
    background: #F8F9FB;
    border-radius: 7px;
    min-width: 0;
}

.information-item span {
    display: block;
    color: #89919E;
    font-size: 10px;
    margin-bottom: 8px;
}

.information-item strong {
    display: block;
    color: #142B4A;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.text-green {
    color: #219653 !important;
}

.text-grey {
    color: #946B20 !important;
}

/* BOTTOM ACTIONS */

.bottom-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-top: 22px;
}

.bottom-actions > div {
    display: flex;
    gap: 10px;
}

/* LIGHTBOX */

:global(.lightbox) {
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(5, 13, 24, .96);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 65px 90px;
}

:global(.lightbox-content) {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 0;
}

:global(.lightbox-content > img) {
    max-width: 100%;
    max-height: calc(100% - 90px);
    object-fit: contain;
    border-radius: 5px;
}

:global(.lightbox-caption) {
    width: 100%;
    max-width: 950px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding-top: 15px;
    color: white;
}

:global(.lightbox-caption h3) {
    color: white;
    font-size: 13px;
    margin: 0 0 5px;
}

:global(.lightbox-caption p),
:global(.lightbox-caption span) {
    color: #AAB4C1;
    font-size: 10px;
    margin: 0 0 5px;
}

:global(.lightbox-close),
:global(.lightbox-nav) {
    position: absolute;
    border: none;
    color: white;
    background: rgba(255,255,255,.13);
    border-radius: 50%;
    width: 43px;
    height: 43px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

:global(.lightbox-close) {
    top: 22px;
    right: 25px;
}

:global(.lightbox-nav.previous) {
    left: 23px;
}

:global(.lightbox-nav.next) {
    right: 23px;
}

:global(.lightbox-download) {
    padding: 10px 15px;
    background: #B18A43;
    color: white;
    border: none;
    border-radius: 6px;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 10px;
}

/* RESPONSIVE */

@media(max-width: 1100px) {
    .statistics-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .photograph-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .gallery-view-page {
        padding: 10px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions {
        width: 100%;
    }

    .hero-image {
        height: 320px;
    }

    .hero-content {
        left: 20px;
        right: 20px;
        bottom: 20px;
    }

    .hero-content h2 {
        font-size: 25px;
    }

    .statistics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .stat-card {
        padding: 11px;
        gap: 8px;
    }

    .stat-icon {
        width: 35px;
        height: 35px;
        font-size: 15px;
    }

    .stat-card h3 {
        font-size: 11px;
    }

    .photographs-section,
    .information-card {
        padding: 15px;
    }

    .section-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .photograph-grid {
        grid-template-columns: 1fr;
    }

    .photograph-image {
        height: 230px;
    }

    .information-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .bottom-actions {
        align-items: stretch;
        flex-direction: column;
    }

    .bottom-actions > div {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    :global(.lightbox) {
        padding: 65px 15px;
    }

    :global(.lightbox-nav.previous) {
        left: 5px;
    }

    :global(.lightbox-nav.next) {
        right: 5px;
    }

    :global(.lightbox-caption) {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width: 380px) {
    .statistics-grid,
    .information-grid {
        grid-template-columns: 1fr;
    }
}

</style>
