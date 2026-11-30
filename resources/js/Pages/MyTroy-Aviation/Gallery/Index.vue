
<!-- resources/js/Pages/MyTroy-Aviation/Gallery/Index.vue -->

<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import { computed, ref, onBeforeUnmount } from 'vue'
import Swal from 'sweetalert2'

import { Upload, Tooltip } from 'ant-design-vue'

import {
    PictureOutlined,
    PlusOutlined,
    SearchOutlined,
    ReloadOutlined,
    DeleteOutlined,
    EyeOutlined,
    EditOutlined,
    CloseOutlined,
    InboxOutlined,
    CameraOutlined,
    CheckCircleOutlined,
    CloudUploadOutlined,
    FolderOpenOutlined,
    SafetyCertificateOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    collections: {
        type: Object,
        default: () => ({
            data: [],
            total: 0,
            current_page: 1,
            last_page: 1,
            links: [],
        }),
    },

    statistics: {
        type: Object,
        default: () => ({
            total: 0,
            is_published: 0,
            draft: 0,
            photographs: 0,
        }),
    },

    filters: {
        type: Object,
        default: () => ({
            search: '',
        }),
    },
})

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const showUploadModal = ref(false)
const search = ref(props.filters.search || '')
const fileList = ref([])
const previewUrls = ref([])
const isDragging = ref(false)
const submitting = ref(false)

const form = useForm({
    title: '',
    description: '',
    is_published: true,
    images: [],
})

/*
|--------------------------------------------------------------------------
| COMPUTED
|--------------------------------------------------------------------------
*/

const galleryList = computed(() => props.collections?.data || [])

const totalCollections = computed(() =>
    props.statistics?.total ?? props.collections?.total ?? 0
)

const totalPhotographs = computed(() =>
    props.statistics?.photographs ?? 0
)

/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

const formatDate = (date) => {
    if (!date) return 'Not available'

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

const formatFileSize = (size) => {
    if (!size) return '0 KB'
    return (size / 1024).toFixed(1) + ' KB'
}

const collectionImage = (collection) => {
    const imagePath =
        collection.cover_url ||
        collection.images?.[0]?.image_url ||
        null

    if (!imagePath) return null

    // Keep relative URLs relative to the current application host.
    if (imagePath.startsWith('/')) {
        return imagePath
    }

    // Handle older absolute localhost URLs.
    try {
        const url = new URL(imagePath)
        return `${url.pathname}${url.search}`
    } catch {
        return imagePath
    }
}

// const collectionImage = (collection) => {
//     return collection.cover_url
//         || collection.cover_image_url
//         || collection.images?.[0]?.image_url
//         || null
// }

const statusClass = (collection) => {
    return collection.is_published ? 'published' : 'draft'
}

const statusLabel = (collection) => {
    return collection.is_published ? 'Published' : 'Draft'
}

/*
|--------------------------------------------------------------------------
| IMAGE PREVIEWS
|--------------------------------------------------------------------------
*/

const clearPreviews = () => {
    previewUrls.value.forEach(url => URL.revokeObjectURL(url))
    previewUrls.value = []
}

onBeforeUnmount(clearPreviews)

/*
|--------------------------------------------------------------------------
| OPEN UPLOAD MODAL
|--------------------------------------------------------------------------
*/

const openUploadModal = () => {
    form.reset()
    form.clearErrors()

    clearPreviews()
    fileList.value = []

    showUploadModal.value = true
}

/*
|--------------------------------------------------------------------------
| VALIDATE FILES
|--------------------------------------------------------------------------
*/

const validateFile = (file) => {
    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ]

    if (!allowedTypes.includes(file.type)) {
        Swal.fire({
            icon: 'warning',
            title: 'Unsupported File',
            text: `${file.name} is not a supported image format.`,
            confirmButtonColor: '#142B4A',
        })

        return false
    }

    if (file.size > 10 * 1024 * 1024) {
        Swal.fire({
            icon: 'warning',
            title: 'File Too Large',
            text: `${file.name} exceeds the 10MB limit.`,
            confirmButtonColor: '#142B4A',
        })

        return false
    }

    if (form.images.length >= 30) {
        Swal.fire({
            icon: 'warning',
            title: 'Upload Limit Reached',
            text: 'You can upload a maximum of 30 photographs.',
            confirmButtonColor: '#142B4A',
        })

        return false
    }

    return true
}

/*
|--------------------------------------------------------------------------
| ADD FILES
|--------------------------------------------------------------------------
*/

const addFiles = (files) => {
    Array.from(files).forEach(file => {
        if (!validateFile(file)) return

        const duplicate = form.images.some(existing =>
            existing.name === file.name &&
            existing.size === file.size &&
            existing.lastModified === file.lastModified
        )

        if (duplicate) return

        form.images.push(file)

        previewUrls.value.push(URL.createObjectURL(file))

        fileList.value.push({
            uid: `${file.name}-${file.lastModified}`,
            name: file.name,
            status: 'done',
            originFileObj: file,
        })
    })
}

const beforeUpload = (file) => {
    addFiles([file])
    return false
}

const handleUploadChange = ({ fileList: files }) => {
    fileList.value = files
}

const handleDrop = (event) => {
    isDragging.value = false

    if (event.dataTransfer?.files?.length) {
        addFiles(event.dataTransfer.files)
    }
}

/*
|--------------------------------------------------------------------------
| REMOVE IMAGE
|--------------------------------------------------------------------------
*/

const removeImage = (index) => {
    const file = form.images[index]

    if (previewUrls.value[index]) {
        URL.revokeObjectURL(previewUrls.value[index])
    }

    form.images.splice(index, 1)
    previewUrls.value.splice(index, 1)

    fileList.value = fileList.value.filter(
        item => item.originFileObj !== file
    )
}

const removeAllImages = () => {
    clearPreviews()
    form.images = []
    fileList.value = []
}

/*
|--------------------------------------------------------------------------
| CLOSE MODAL
|--------------------------------------------------------------------------
*/

const closeUploadModal = () => {
    if (submitting.value || form.processing) return

    showUploadModal.value = false

    form.reset()
    form.clearErrors()

    removeAllImages()
}

/*
|--------------------------------------------------------------------------
| CREATE COLLECTION AND UPLOAD PHOTOGRAPHS
|--------------------------------------------------------------------------
*/

const submitGallery = async () => {
    if (submitting.value || form.processing) return

    if (!form.title.trim()) {
        Swal.fire({
            icon: 'warning',
            title: 'Collection Title Required',
            text: 'Please enter a collection title.',
            confirmButtonColor: '#142B4A',
        })

        return
    }

    if (!form.images.length) {
        Swal.fire({
            icon: 'warning',
            title: 'Photographs Required',
            text: 'Please upload at least one photograph.',
            confirmButtonColor: '#142B4A',
        })

        return
    }

    const confirmation = await Swal.fire({
        icon: 'question',
        title: 'Create Gallery Collection?',
        text: `Save "${form.title}" with ${form.images.length} photographs?`,
        showCancelButton: true,
        confirmButtonText: 'Yes, Save Collection',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#142B4A',
        cancelButtonColor: '#777777',
        reverseButtons: true,
    })

    if (!confirmation.isConfirmed) return

    submitting.value = true

    form.post('/troy-aviation/gallery/collections', {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            // Close the correct modal.
            showUploadModal.value = false

            // Clear the previous form and previews.
            form.reset()
            form.clearErrors()
            removeAllImages()

            Swal.fire({
                icon: 'success',
                title: 'Collection Created!',
                text: 'Your collection and photographs have been saved successfully.',
                confirmButtonColor: '#142B4A',
                zIndex: 100000,
            })

            // Inertia receives the updated props through the redirect.
        },

        onError: (errors) => {
            console.error('Gallery submission errors:', errors)

            Swal.fire({
                icon: 'error',
                title: 'Unable to Save Collection',
                text: 'Please check the highlighted fields and try again.',
                confirmButtonColor: '#142B4A',
            })
        },

        onFinish: () => {
            submitting.value = false
        },
    })
}

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

const searchCollections = () => {
    router.get('/troy-aviation/all-gallery', {
        search: search.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

const clearSearch = () => {
    search.value = ''
    searchCollections()
}

/*
|--------------------------------------------------------------------------
| VIEW COLLECTION
|--------------------------------------------------------------------------
*/

const viewCollection = (collection) => {
    router.get(`/troy-aviation/gallery/${collection.id}`)
}

/*
|--------------------------------------------------------------------------
| EDIT COLLECTION
|--------------------------------------------------------------------------
*/

const editCollection = (collection) => {
    router.get(`/troy-aviation/gallery/${collection.id}/edit`)
}

/*
|--------------------------------------------------------------------------
| DELETE COLLECTION
|--------------------------------------------------------------------------
*/

const deleteCollection = async (collection) => {
    const confirmation = await Swal.fire({
        icon: 'warning',
        title: 'Delete Gallery Collection?',
        html: `
            <p>Are you sure you want to delete
            <strong>${collection.title}</strong>?</p>
            <p style="color:#b42318">
                This will also remove its photographs.
            </p>
        `,
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        cancelButtonColor: '#777777',
        reverseButtons: true,
    })

    if (!confirmation.isConfirmed) return

    router.delete(`/troy-aviation/gallery/collections/${collection.id}`, {
        preserveScroll: true,

        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: 'Gallery Deleted',
                text: 'The collection was deleted successfully.',
                confirmButtonColor: '#142B4A',
            })
        },

        onError: () => {
            Swal.fire({
                icon: 'error',
                title: 'Delete Failed',
                text: 'Unable to delete this collection.',
                confirmButtonColor: '#142B4A',
            })
        },
    })
}

/*
|--------------------------------------------------------------------------
| REFRESH
|--------------------------------------------------------------------------
*/

const refreshGallery = () => {
    router.reload({
        only: ['collections', 'statistics'],
        preserveScroll: true,
    })
}
</script>

<template>
    <Head title="Gallery Management | Troy Aviation" />

    <MyTroyAviationLayout>
        <div class="gallery-page">

            <!-- PAGE HEADER -->

            <div class="page-header">
                <div>
                    <span class="page-eyebrow">
                        TROY AVIATION / MEDIA LIBRARY
                    </span>

                    <h1>Gallery Management</h1>

                    <p>
                        Manage your aviation photographs and public gallery collections.
                    </p>
                </div>

                <div class="header-actions">
                    <button class="refresh-button" @click="refreshGallery">
                        <ReloadOutlined />
                        Refresh
                    </button>

                    <button class="create-button" @click="openUploadModal">
                        <PlusOutlined />
                        Create Collection
                    </button>
                </div>
            </div>

            <!-- STATISTICS -->

            <div class="statistics-grid">

                <div class="stat-card">
                    <div class="stat-icon navy">
                        <FolderOpenOutlined />
                    </div>

                    <div>
                        <span>Total Collections</span>
                        <h2>{{ totalCollections }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon gold">
                        <PictureOutlined />
                    </div>

                    <div>
                        <span>Total Photographs</span>
                        <h2>{{ totalPhotographs }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <CheckCircleOutlined />
                    </div>

                    <div>
                        <span>Published</span>
                        {{ statistics.is_published || 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon grey">
                        <InboxOutlined />
                    </div>

                    <div>
                        <span>Draft Collections</span>
                        <h2>{{ statistics.draft || 0 }}</h2>
                    </div>
                </div>

            </div>

            <!-- GALLERY CONTENT -->

            <div class="content-card">

                <div class="content-heading">
                    <div>
                        <h2>Gallery Collections</h2>
                        <p>
                            All photographs organised into collections.
                        </p>
                    </div>

                    <span class="collection-count">
                        {{ totalCollections }} Collections
                    </span>
                </div>

                <!-- SEARCH -->

                <form class="search-area" @submit.prevent="searchCollections">
                    <div class="search-input">
                        <SearchOutlined />

                        <input
                            v-model="search"
                            placeholder="Search gallery collections..."
                        />
                    </div>

                    <button type="submit" class="search-button">
                        Search
                    </button>

                    <button
                        v-if="search"
                        type="button"
                        class="clear-button"
                        @click="clearSearch"
                    >
                        Clear
                    </button>
                </form>

                <!-- COLLECTION GRID -->

                <div v-if="galleryList.length" class="collection-grid">

                    <div
                        v-for="collection in galleryList"
                        :key="collection.id"
                        class="collection-card"
                    >
                      <div class="collection-cover">

    <img
        v-if="collectionImage(collection)"
        :src="collectionImage(collection)"
        :alt="collection.title"
        loading="lazy"
        @error="(event) => {
            event.target.style.display = 'none'
        }"
    />

    <div
        v-if="!collectionImage(collection)"
        class="image-placeholder"
    >
        <PictureOutlined />
        <span>No Photograph Available</span>
    </div>

    <span
        class="collection-status"
        :class="statusClass(collection)"
    >
        {{ statusLabel(collection) }}
    </span>

    <div class="image-count">
        <PictureOutlined />
        {{ collection.images_count ?? collection.images?.length ?? 0 }}
        Photos
    </div>

</div>

                        <div class="collection-details">

                            <div class="collection-meta">
                                <span>
                                    <CameraOutlined />
                                    GALLERY COLLECTION
                                </span>

                                <small>
                                    {{ formatDate(collection.created_at) }}
                                </small>
                            </div>

                            <h3>{{ collection.title }}</h3>

                            <p>
                                {{ collection.description || 'No collection description provided.' }}
                            </p>

                            <div class="collection-footer">

                                <span class="photo-total">
                                    <PictureOutlined />
                                    {{ collection.images_count ?? collection.images?.length ?? 0 }}
                                    Photographs
                                </span>

                                <div class="collection-actions">

                                    <Tooltip title="View collection">
                                        <button
                                            class="icon-button view"
                                            @click="viewCollection(collection)"
                                        >
                                            <EyeOutlined />
                                        </button>
                                    </Tooltip>

                                    <Tooltip title="Edit collection">
                                        <button
                                            class="icon-button edit"
                                            @click="editCollection(collection)"
                                        >
                                            <EditOutlined />
                                        </button>
                                    </Tooltip>

                                    <Tooltip title="Delete collection">
                                        <button
                                            class="icon-button delete"
                                            @click="deleteCollection(collection)"
                                        >
                                            <DeleteOutlined />
                                        </button>
                                    </Tooltip>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- EMPTY STATE -->

                <div v-else class="empty-state">
                    <div class="empty-icon">
                        <PictureOutlined />
                    </div>

                    <h3>No Gallery Collections Yet</h3>

                    <p>
                        Start building your aviation photo library by creating
                        your first gallery collection.
                    </p>

                    <button class="create-button" @click="openUploadModal">
                        <PlusOutlined />
                        Create Your First Collection
                    </button>
                </div>

            </div>

            <!-- UPLOAD MODAL -->

            <div
                v-if="showUploadModal"
                class="modal-overlay"
                @click.self="closeUploadModal"
            >
                <div class="upload-modal">

                    <!-- MODAL HEADER -->

                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="modal-icon">
                                <PictureOutlined />
                            </div>

                            <div>
                                <span>TROY AVIATION / MEDIA</span>
                                <h2>Create Gallery Collection</h2>
                                <p>
                                    Add a new collection and upload photographs.
                                </p>
                            </div>
                        </div>

                        <button
                            class="modal-close"
                            @click="closeUploadModal"
                            :disabled="submitting"
                        >
                            <CloseOutlined />
                        </button>
                    </div>

                    <!-- MODAL BODY -->

                    <div class="modal-body">

                        <!-- COLLECTION INFORMATION -->

                        <div class="form-section">
                            <div class="section-heading">
                                <span>01</span>
                                <div>
                                    <h3>Collection Information</h3>
                                    <p>
                                        Provide details about this collection.
                                    </p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>
                                    Collection Title
                                    <span>*</span>
                                </label>

                                <input
                                    v-model="form.title"
                                    type="text"
                                    placeholder="e.g. Our Fleet"
                                    maxlength="255"
                                />

                                <small v-if="form.errors.title" class="error">
                                    {{ form.errors.title }}
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Collection Description</label>

                                <textarea
                                    v-model="form.description"
                                    rows="3"
                                    placeholder="Describe the photographs in this collection..."
                                ></textarea>

                                <small v-if="form.errors.description" class="error">
                                    {{ form.errors.description }}
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Publishing Status</label>

                               <select v-model="form.is_published">
    <option :value="false">Save as Draft</option>
    <option :value="true">Publish Collection</option>
</select>
                            </div>
                        </div>

                        <!-- PHOTOGRAPH UPLOAD -->

                        <div class="form-section">
                            <div class="section-heading">
                                <span>02</span>
                                <div>
                                    <h3>Upload Photographs</h3>
                                    <p>
                                        Select or drag photographs into the upload area.
                                    </p>
                                </div>
                            </div>

                            <Upload.Dragger
                                name="images"
                                accept=".jpg,.jpeg,.png,.webp"
                                :multiple="true"
                                :showUploadList="false"
                                :beforeUpload="beforeUpload"
                                :fileList="fileList"
                                @change="handleUploadChange"
                                class="gallery-uploader"
                            >
                                <div
                                    class="upload-dropzone"
                                    :class="{ dragging: isDragging }"
                                    @dragover.prevent="isDragging = true"
                                    @dragleave="isDragging = false"
                                    @drop.prevent="handleDrop"
                                >
                                    <div class="upload-icon">
                                        <CloudUploadOutlined />
                                    </div>

                                    <h3>
                                        Drag and drop your photographs here
                                    </h3>

                                    <p>
                                        Or click to browse photographs from your computer.
                                    </p>

                                    <span class="browse-button">
                                        Browse Photographs
                                    </span>

                                    <small>
                                        JPG, JPEG, PNG, WEBP · Maximum 10MB per photograph · 30 images
                                    </small>
                                </div>
                            </Upload.Dragger>

                            <small v-if="form.errors.images" class="error">
                                {{ form.errors.images }}
                            </small>

                            <small v-if="form.errors['images.0']" class="error">
                                {{ form.errors['images.0'] }}
                            </small>

                            <!-- SELECTED PHOTOGRAPHS -->

                            <div v-if="form.images.length" class="selected-images">

                                <div class="selected-heading">
                                    <div>
                                        <h4>Selected Photographs</h4>
                                        <span>
                                            {{ form.images.length }} / 30 photographs
                                        </span>
                                    </div>

                                    <button
                                        type="button"
                                        class="remove-all"
                                        @click="form.images.forEach((_, i) => removeImage(i))"
                                    >
                                        Remove All
                                    </button>
                                </div>

                                <div class="image-preview-grid">

                                    <div
                                        v-for="(file, index) in form.images"
                                        :key="`${file.name}-${file.lastModified}`"
                                        class="preview-card"
                                    >
                                        <div class="preview-image">
                                            <img
                                                :src="previewUrls[index]"
                                                :alt="file.name"
                                            />

                                            <button
                                                type="button"
                                                class="remove-image"
                                                @click="removeImage(index)"
                                            >
                                                <CloseOutlined />
                                            </button>
                                        </div>

                                        <div class="preview-info">
                                            <strong>{{ file.name }}</strong>
                                            <span>
                                                {{ formatFileSize(file.size) }}
                                            </span>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div v-else class="no-images">
                                <PictureOutlined />
                                No photographs selected yet.
                            </div>

                        </div>

                    </div>

                    <!-- MODAL FOOTER -->

                    <div class="modal-footer">

                        <div class="footer-info">
                            <SafetyCertificateOutlined />
                            Your photographs will be stored securely.
                        </div>

                        <div class="footer-actions">
                            <button
                                type="button"
                                class="cancel-button"
                                @click="closeUploadModal"
                                :disabled="submitting"
                            >
                                Cancel
                            </button>

                            <button
                                type="button"
                                class="save-button"
                                @click="submitGallery"
                                :disabled="submitting || form.processing"
                            >
                                <CloudUploadOutlined />

                                {{
                                    submitting || form.processing
                                        ? 'Saving Collection...'
                                        : 'Save Collection'
                                }}
                            </button>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>

/* PAGE */

.gallery-page {
    width: 100%;
    padding: 12px;
    color: #142B4A;
}

/* HEADER */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}

.page-eyebrow {
    color: #B18A43;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.page-header h1 {
    margin: 8px 0;
    font-size: 29px;
    font-weight: 750;
    color: #142B4A;
}

.page-header p {
    margin: 0;
    font-size: 13px;
    color: #7B8492;
}

.header-actions {
    display: flex;
    gap: 10px;
}

/* BUTTONS */

.create-button,
.save-button {
    background: #142B4A;
    color: #fff;
    border: none;
    padding: 12px 19px;
    border-radius: 7px;
    font-weight: 650;
    font-size: 12px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    transition: .2s;
}

.create-button:hover,
.save-button:hover {
    background: #203D63;
}

.refresh-button {
    background: #fff;
    color: #142B4A;
    border: 1px solid #E2E7ED;
    padding: 11px 15px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

/* STATISTICS */

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
    margin-bottom: 25px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 21px;
    background: #fff;
    border: 1px solid #E9EDF2;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(20, 43, 74, .025);
}

.stat-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    font-size: 21px;
}

.stat-icon.navy {
    background: #EAF0F8;
    color: #142B4A;
}

.stat-icon.gold {
    background: #F8F0DF;
    color: #B18A43;
}

.stat-icon.green {
    background: #E6F5EC;
    color: #219653;
}

.stat-icon.grey {
    background: #F0F2F5;
    color: #7B8492;
}

.stat-card span {
    display: block;
    color: #89919E;
    font-size: 11px;
}

.stat-card h2 {
    margin: 5px 0 0;
    font-size: 25px;
    color: #142B4A;
    font-weight: 750;
}

/* CONTENT */

.content-card {
    background: #fff;
    border: 1px solid #E8ECF1;
    border-radius: 11px;
    padding: 24px;
}

.content-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.content-heading h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 750;
    color: #142B4A;
}

.content-heading p {
    margin: 6px 0 0;
    font-size: 12px;
    color: #89919E;
}

.collection-count {
    background: #F2F5F8;
    color: #142B4A;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}

/* SEARCH */

.search-area {
    display: flex;
    gap: 10px;
    margin: 23px 0;
}

.search-input {
    flex: 1;
    height: 42px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 13px;
    border: 1px solid #E1E6EC;
    border-radius: 7px;
    color: #929BA8;
}

.search-input input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 12px;
    color: #142B4A;
    background: transparent;
}

.search-button {
    background: #142B4A;
    color: #fff;
    border: none;
    border-radius: 7px;
    padding: 0 22px;
    cursor: pointer;
    font-size: 12px;
}

.clear-button {
    border: 1px solid #E1E6EC;
    background: #fff;
    border-radius: 7px;
    padding: 0 15px;
    cursor: pointer;
}

/* COLLECTION GRID */

.collection-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.collection-card {
    overflow: hidden;
    border: 1px solid #E8ECF1;
    border-radius: 10px;
    background: #fff;
    transition: .2s;
}

.collection-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 25px rgba(20,43,74,.09);
}

.collection-cover {
    position: relative;
    height: 190px;
    background: #EDF1F5;
    overflow: hidden;
}

.collection-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s;
}

.collection-card:hover .collection-cover img {
    transform: scale(1.04);
}

.collection-status {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 6px 10px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 750;
    text-transform: uppercase;
}

.collection-status.published {
    color: #197443;
    background: #E4F5EA;
}

.collection-status.draft {
    color: #946B20;
    background: #FFF2D9;
}

.image-count {
    position: absolute;
    right: 12px;
    bottom: 12px;
    background: rgba(20,43,74,.88);
    color: #fff;
    padding: 7px 10px;
    border-radius: 5px;
    font-size: 10px;
    display: flex;
    align-items: center;
    gap: 7px;
}

.collection-details {
    padding: 17px;
}

.collection-meta {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    align-items: center;
}

.collection-meta span {
    color: #B18A43;
    font-size: 9px;
    letter-spacing: 1px;
    font-weight: 800;
}

.collection-meta small {
    font-size: 10px;
    color: #929BA8;
}

.collection-details h3 {
    color: #142B4A;
    font-size: 16px;
    font-weight: 750;
    margin: 12px 0 7px;
}

.collection-details > p {
    font-size: 11px;
    line-height: 1.7;
    color: #7B8492;
    min-height: 38px;
    margin: 0;
}

.collection-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid #EEF0F3;
    margin-top: 16px;
    padding-top: 13px;
}

.photo-total {
    font-size: 10px;
    color: #7B8492;
    display: flex;
    align-items: center;
    gap: 6px;
}

.collection-actions {
    display: flex;
    gap: 7px;
}

.icon-button {
    width: 31px;
    height: 31px;
    border-radius: 6px;
    border: 1px solid #E8ECF1;
    background: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}

.icon-button.view {
    color: #142B4A;
}

.icon-button.edit {
    color: #B18A43;
}

.icon-button.delete {
    color: #C0392B;
}

.icon-button:hover {
    background: #F4F6F9;
}

/* EMPTY STATE */

.empty-state {
    padding: 65px 20px;
    text-align: center;
}

.empty-icon {
    width: 70px;
    height: 70px;
    margin: auto;
    border-radius: 50%;
    background: #F1F4F8;
    color: #B18A43;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 29px;
}

.empty-state h3 {
    color: #142B4A;
    margin: 18px 0 8px;
    font-size: 17px;
}

.empty-state p {
    color: #89919E;
    font-size: 12px;
    margin-bottom: 20px;
}

/* MODAL */

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2000;
    background: rgba(10, 22, 39, .68);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.upload-modal {
    background: #fff;
    width: 100%;
    max-width: 850px;
    max-height: 92vh;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 20px 70px rgba(0,0,0,.25);
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 23px 26px;
    border-bottom: 1px solid #E9EDF2;
}

.modal-title {
    display: flex;
    align-items: center;
    gap: 15px;
}

.modal-icon {
    width: 48px;
    height: 48px;
    background: #F7F0E2;
    color: #B18A43;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    border-radius: 9px;
}

.modal-title span {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #B18A43;
}

.modal-title h2 {
    font-size: 19px;
    color: #142B4A;
    font-weight: 750;
    margin: 4px 0;
}

.modal-title p {
    font-size: 11px;
    color: #89919E;
    margin: 0;
}

.modal-close {
    border: none;
    background: #F2F4F7;
    color: #647080;
    width: 34px;
    height: 34px;
    border-radius: 6px;
    cursor: pointer;
}

.modal-body {
    padding: 25px 27px;
    overflow-y: auto;
}

.form-section {
    margin-bottom: 28px;
}

.section-heading {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 19px;
}

.section-heading > span {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: #142B4A;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-heading h3 {
    font-size: 14px;
    font-weight: 750;
    color: #142B4A;
    margin: 0 0 4px;
}

.section-heading p {
    font-size: 11px;
    color: #89919E;
    margin: 0;
}

/* FORM */

.form-group {
    margin-bottom: 16px;
}

.form-group label {
    display: block;
    color: #344054;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 8px;
}

.form-group label span {
    color: #D04444;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    border: 1px solid #DFE4EA;
    border-radius: 7px;
    padding: 12px;
    font-size: 12px;
    color: #142B4A;
    outline: none;
    background: #fff;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #B18A43;
    box-shadow: 0 0 0 3px rgba(177,138,67,.09);
}

.form-group textarea {
    resize: vertical;
}

.error {
    display: block;
    color: #C0392B;
    margin-top: 6px;
    font-size: 11px;
}

/* UPLOADER */

.gallery-uploader {
    width: 100%;
}

.upload-dropzone {
    padding: 33px 15px;
    border: 1.5px dashed #CBD4DF;
    border-radius: 9px;
    background: #FAFBFC;
    text-align: center;
    transition: .2s;
}

.upload-dropzone.dragging {
    border-color: #B18A43;
    background: #FCF8EF;
}

.upload-icon {
    color: #B18A43;
    font-size: 35px;
    margin-bottom: 12px;
}

.upload-dropzone h3 {
    font-size: 13px;
    font-weight: 750;
    color: #142B4A;
    margin: 0 0 7px;
}

.upload-dropzone p {
    font-size: 11px;
    color: #89919E;
}

.browse-button {
    display: inline-block;
    margin: 7px 0 13px;
    padding: 9px 15px;
    background: #142B4A;
    color: #fff;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 650;
}

.upload-dropzone small {
    display: block;
    font-size: 10px;
    color: #9AA2AD;
}

/* SELECTED IMAGES */

.selected-images {
    margin-top: 22px;
}

.selected-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 13px;
}

.selected-heading h4 {
    margin: 0;
    color: #142B4A;
    font-size: 13px;
}

.selected-heading span {
    display: block;
    color: #89919E;
    font-size: 10px;
    margin-top: 4px;
}

.remove-all {
    color: #C0392B;
    background: transparent;
    border: none;
    cursor: pointer;
    font-size: 10px;
}

.image-preview-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 12px;
}

.preview-card {
    border: 1px solid #E9EDF2;
    border-radius: 7px;
    overflow: hidden;
}

.preview-image {
    height: 105px;
    position: relative;
    background: #F0F2F5;
}

.preview-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-image {
    position: absolute;
    right: 6px;
    top: 6px;
    width: 23px;
    height: 23px;
    border: none;
    border-radius: 50%;
    background: #fff;
    color: #C0392B;
    cursor: pointer;
}

.preview-info {
    padding: 8px;
}

.preview-info strong {
    display: block;
    font-size: 9px;
    color: #344054;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.preview-info span {
    display: block;
    font-size: 9px;
    color: #89919E;
    margin-top: 5px;
}

.no-images {
    margin-top: 14px;
    padding: 16px;
    background: #F8F9FB;
    border-radius: 7px;
    color: #89919E;
    text-align: center;
    font-size: 11px;
}

.image-placeholder {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: #89919E;
    background: #EDF1F5;
    font-size: 12px;
}

.image-placeholder .anticon {
    font-size: 35px;
}
/* FOOTER */

.modal-footer {
    padding: 17px 26px;
    border-top: 1px solid #E9EDF2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.footer-info {
    color: #89919E;
    font-size: 10px;
    display: flex;
    align-items: center;
    gap: 7px;
}

.footer-info .anticon {
    color: #B18A43;
}

.footer-actions {
    display: flex;
    gap: 9px;
}

.cancel-button {
    background: #fff;
    border: 1px solid #DDE3E9;
    padding: 11px 18px;
    border-radius: 6px;
    color: #647080;
    cursor: pointer;
    font-size: 11px;
}

.save-button {
    font-size: 11px;
}

.save-button:disabled {
    opacity: .55;
    cursor: not-allowed;
}

/* RESPONSIVE */

@media(max-width: 1100px) {
    .statistics-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .collection-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions {
        width: 100%;
    }

    .statistics-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .stat-card {
        padding: 13px;
    }

    .collection-grid {
        grid-template-columns: 1fr;
    }

    .content-card {
        padding: 15px;
    }

    .search-area {
        flex-wrap: wrap;
    }

    .search-input {
        flex-basis: 100%;
    }

    .upload-modal {
        max-height: 96vh;
    }

    .modal-header,
    .modal-body {
        padding: 17px;
    }

    .modal-footer {
        align-items: flex-start;
        flex-direction: column;
        padding: 15px 17px;
    }

    .footer-actions {
        width: 100%;
    }

    .footer-actions button {
        flex: 1;
        justify-content: center;
    }

    .image-preview-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}


/* Keep SweetAlert above Ant Design modals */
:global(.swal2-container) {
    z-index: 100000 !important;
}

:global(.swal2-popup) {
    z-index: 100001 !important;
}

/* Ant Design modal should remain below SweetAlert */
:global(.ant-modal-root),
:global(.ant-modal-wrap) {
    z-index: 1000;
}

</style>
