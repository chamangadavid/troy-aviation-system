
<!-- resources/js/Pages/MyTroy-Aviation/Gallery/Edit.vue -->

<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import { ref, computed, onBeforeUnmount } from 'vue'
import Swal from 'sweetalert2'

import {
    ArrowLeftOutlined,
    SaveOutlined,
    PictureOutlined,
    DeleteOutlined,
    CloudUploadOutlined,
    CloseOutlined,
    ReloadOutlined,
    CameraOutlined,
    SafetyCertificateOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    collection: {
        type: Object,
        required: true,
    },
})

const submitting = ref(false)
const fileInput = ref(null)
const previewUrls = ref([])

const form = useForm({
    title: props.collection.title || '',
    description: props.collection.description || '',
    is_published: Boolean(props.collection.is_published),
    images: [],
    remove_image_ids: [],
    _method: 'put',
})

const existingImages = computed(() => {
    return (props.collection.images || []).filter(
        image => !form.remove_image_ids.includes(image.id)
    )
})

const removedImages = computed(() => {
    return (props.collection.images || []).filter(
        image => form.remove_image_ids.includes(image.id)
    )
})

const totalImages = computed(() =>
    existingImages.value.length + form.images.length
)

const formatFileSize = (size) => {
    return size ? (size / 1024).toFixed(1) + ' KB' : '0 KB'
}

const clearPreviews = () => {
    previewUrls.value.forEach(url => URL.revokeObjectURL(url))
    previewUrls.value = []
}

onBeforeUnmount(clearPreviews)

/*
|--------------------------------------------------------------------------
| ADD NEW PHOTOGRAPHS
|--------------------------------------------------------------------------
*/

const addImages = (event) => {
    const files = Array.from(event.target.files || [])

    files.forEach(file => {

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            Swal.fire({
                icon: 'warning',
                title: 'Unsupported Image',
                text: `${file.name} is not a supported image.`,
                confirmButtonColor: '#142B4A',
            })
            return
        }

        if (file.size > 10 * 1024 * 1024) {
            Swal.fire({
                icon: 'warning',
                title: 'File Too Large',
                text: `${file.name} exceeds the 10MB limit.`,
                confirmButtonColor: '#142B4A',
            })
            return
        }

        if (totalImages.value >= 30) {
            Swal.fire({
                icon: 'warning',
                title: 'Upload Limit Reached',
                text: 'A collection can contain a maximum of 30 photographs.',
                confirmButtonColor: '#142B4A',
            })
            return
        }

        const duplicate = form.images.some(existing =>
            existing.name === file.name &&
            existing.size === file.size &&
            existing.lastModified === file.lastModified
        )

        if (duplicate) return

        form.images.push(file)
        previewUrls.value.push(URL.createObjectURL(file))
    })

    // Allow selecting the same file again after removal.
    if (fileInput.value) {
        fileInput.value.value = ''
    }
}

/*
|--------------------------------------------------------------------------
| REMOVE NEW PHOTOGRAPH
|--------------------------------------------------------------------------
*/

const removeNewImage = (index) => {
    if (previewUrls.value[index]) {
        URL.revokeObjectURL(previewUrls.value[index])
    }

    form.images.splice(index, 1)
    previewUrls.value.splice(index, 1)
}

/*
|--------------------------------------------------------------------------
| REMOVE EXISTING PHOTOGRAPH
|--------------------------------------------------------------------------
*/

const removeExistingImage = async (image) => {

    const result = await Swal.fire({
        icon: 'warning',
        title: 'Remove Photograph?',
        text: 'This photograph will be removed when you save the collection.',
        showCancelButton: true,
        confirmButtonText: 'Remove Photograph',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        cancelButtonColor: '#777',
    })

    if (!result.isConfirmed) return

    form.remove_image_ids.push(image.id)
}

const restoreImage = (image) => {
    form.remove_image_ids = form.remove_image_ids.filter(
        id => id !== image.id
    )
}

/*
|--------------------------------------------------------------------------
| SAVE COLLECTION CHANGES
|--------------------------------------------------------------------------
*/

const submitUpdate = async () => {

    if (submitting.value || form.processing) return

    if (!form.title.trim()) {
        Swal.fire({
            icon: 'warning',
            title: 'Title Required',
            text: 'Please enter a collection title.',
            confirmButtonColor: '#142B4A',
        })
        return
    }

    if (totalImages.value < 1) {
        Swal.fire({
            icon: 'warning',
            title: 'Photograph Required',
            text: 'A gallery collection must contain at least one photograph.',
            confirmButtonColor: '#142B4A',
        })
        return
    }

    const confirmation = await Swal.fire({
        icon: 'question',
        title: 'Save Gallery Changes?',
        text: `Update "${form.title}" with ${totalImages.value} photographs?`,
        showCancelButton: true,
        confirmButtonText: 'Yes, Update Collection',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#142B4A',
        cancelButtonColor: '#777',
        reverseButtons: true,
    })

    if (!confirmation.isConfirmed) return

    submitting.value = true

    form.post(
        `/troy-aviation/gallery/collections/${props.collection.id}`,
        {
            forceFormData: true,
            preserveScroll: true,

            onSuccess: () => {
                clearPreviews()

                Swal.fire({
                    icon: 'success',
                    title: 'Collection Updated!',
                    text: 'Your gallery collection has been updated successfully.',
                    confirmButtonColor: '#142B4A',
                })
            },

            onError: (errors) => {
                console.error('Gallery update errors:', errors)

                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: errors.update ||
                        errors.title ||
                        errors.images ||
                        'Please check the form and try again.',
                    confirmButtonColor: '#142B4A',
                })
            },

            onFinish: () => {
                submitting.value = false
            },
        }
    )
}

/*
|--------------------------------------------------------------------------
| NAVIGATION
|--------------------------------------------------------------------------
*/

const goBack = () => {
    router.visit('/troy-aviation/all-gallery')
}

const refreshPage = () => {
    router.reload({
        preserveScroll: true,
    })
}
</script>

<template>
    <Head :title="`Edit ${collection.title} | Troy Aviation`" />

    <MyTroyAviationLayout>
        <div class="edit-gallery-page">

            <!-- HEADER -->

            <div class="page-header">
                <div>
                    <span class="eyebrow">
                        TROY AVIATION / MEDIA LIBRARY
                    </span>

                    <h1>Edit Gallery Collection</h1>

                    <p>
                        Update collection information and manage photographs.
                    </p>
                </div>

                <div class="header-actions">
                    <button class="back-button" @click="goBack">
                        <ArrowLeftOutlined />
                        Back to Gallery
                    </button>

                    <button class="refresh-button" @click="refreshPage">
                        <ReloadOutlined />
                    </button>
                </div>
            </div>

            <!-- COLLECTION SUMMARY -->

            <div class="collection-summary">
                <div class="summary-icon">
                    <PictureOutlined />
                </div>

                <div class="summary-info">
                    <h2>{{ collection.title }}</h2>
                    <span>
                        Collection #{{ collection.id }}
                        · {{ totalImages }} Photographs
                    </span>
                </div>

                <span
                    class="status-badge"
                    :class="form.is_published ? 'published' : 'draft'"
                >
                    {{ form.is_published ? 'Published' : 'Draft' }}
                </span>
            </div>

            <!-- FORM -->

            <form @submit.prevent="submitUpdate">

                <!-- COLLECTION INFORMATION -->

                <div class="content-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <CameraOutlined />
                        </div>

                        <div>
                            <h3>Collection Information</h3>
                            <p>
                                Edit the title, description and publishing status.
                            </p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="form-group full">
                            <label>
                                Collection Title <span>*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                maxlength="255"
                                placeholder="Enter collection title"
                            />

                            <small v-if="form.errors.title" class="error">
                                {{ form.errors.title }}
                            </small>
                        </div>

                        <div class="form-group full">
                            <label>Collection Description</label>

                            <textarea
                                v-model="form.description"
                                rows="4"
                                maxlength="2000"
                                placeholder="Describe this gallery collection..."
                            ></textarea>

                            <small v-if="form.errors.description" class="error">
                                {{ form.errors.description }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Publishing Status</label>

                            <select v-model="form.is_published">
                                <option :value="true">
                                    Published
                                </option>

                                <option :value="false">
                                    Save as Draft
                                </option>
                            </select>
                        </div>

                    </div>
                </div>

                <!-- EXISTING PHOTOGRAPHS -->

                <div class="content-card">

                    <div class="section-header">
                        <div class="section-icon">
                            <PictureOutlined />
                        </div>

                        <div>
                            <h3>Existing Photographs</h3>
                            <p>
                                Manage photographs currently saved in this collection.
                            </p>
                        </div>

                        <span class="photo-count">
                            {{ existingImages.length }} Photos
                        </span>
                    </div>

                    <div
                        v-if="existingImages.length"
                        class="image-grid"
                    >
                        <div
                            v-for="image in existingImages"
                            :key="image.id"
                            class="image-card"
                        >
                            <div class="image-wrapper">
                                <img
                                    :src="image.image_url"
                                    :alt="image.title || 'Gallery photograph'"
                                />

                                <span
                                    v-if="collection.cover_image === image.image_path"
                                    class="cover-label"
                                >
                                    COVER IMAGE
                                </span>

                                <button
                                    type="button"
                                    class="remove-image"
                                    @click="removeExistingImage(image)"
                                    title="Remove photograph"
                                >
                                    <DeleteOutlined />
                                </button>
                            </div>

                            <div class="image-details">
                                <strong>
                                    {{ image.title || image.original_name }}
                                </strong>

                                <small>
                                    {{ image.original_name }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <div v-else class="empty-images">
                        <PictureOutlined />
                        <p>No existing photographs remaining.</p>
                    </div>

                    <!-- REMOVED PHOTOGRAPHS / RESTORE -->

                    <div v-if="removedImages.length" class="removed-section">
                        <h4>Photographs Marked for Removal</h4>

                        <div
                            v-for="image in removedImages"
                            :key="image.id"
                            class="removed-item"
                        >
                            <span>{{ image.original_name }}</span>

                            <button
                                type="button"
                                @click="restoreImage(image)"
                            >
                                Restore
                            </button>
                        </div>
                    </div>

                </div>

                <!-- ADD PHOTOGRAPHS -->

                <div class="content-card">

                    <div class="section-header">
                        <div class="section-icon">
                            <CloudUploadOutlined />
                        </div>

                        <div>
                            <h3>Add More Photographs</h3>
                            <p>
                                Upload additional photographs without replacing existing ones.
                            </p>
                        </div>
                    </div>

                    <div
                        class="upload-area"
                        @click="$refs.fileInput.click()"
                    >
                        <CloudUploadOutlined />

                        <h3>Click to select photographs</h3>

                        <p>
                            JPG, JPEG, PNG or WEBP · Maximum 10MB per image
                        </p>

                        <span>
                            {{ totalImages }} / 30 photographs
                        </span>

                        <input
                            ref="fileInput"
                            type="file"
                            multiple
                            accept=".jpg,.jpeg,.png,.webp"
                            @change="addImages"
                            hidden
                        />
                    </div>

                    <small v-if="form.errors.images" class="error">
                        {{ form.errors.images }}
                    </small>

                    <div v-if="form.images.length" class="new-images">
                        <h4>New Photographs</h4>

                        <div class="image-grid">
                            <div
                                v-for="(file, index) in form.images"
                                :key="`${file.name}-${file.lastModified}`"
                                class="image-card"
                            >
                                <div class="image-wrapper">
                                    <img
                                        :src="previewUrls[index]"
                                        :alt="file.name"
                                    />

                                    <button
                                        type="button"
                                        class="remove-image"
                                        @click="removeNewImage(index)"
                                    >
                                        <CloseOutlined />
                                    </button>
                                </div>

                                <div class="image-details">
                                    <strong>{{ file.name }}</strong>
                                    <small>
                                        {{ formatFileSize(file.size) }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- FOOTER ACTIONS -->

                <div class="form-footer">
                    <div class="security-info">
                        <SafetyCertificateOutlined />
                        Your changes will be saved securely.
                    </div>

                    <div class="footer-buttons">
                        <button
                            type="button"
                            class="cancel-button"
                            @click="goBack"
                            :disabled="submitting"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="save-button"
                            :disabled="submitting || form.processing"
                        >
                            <SaveOutlined />

                            {{
                                submitting || form.processing
                                    ? 'Saving Changes...'
                                    : 'Save Changes'
                            }}
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.edit-gallery-page {
    padding: 18px;
    width: 100%;
    color: #142B4A;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.eyebrow {
    font-size: 10px;
    color: #B18A43;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.page-header h1 {
    font-size: 27px;
    font-weight: 750;
    margin: 7px 0;
}

.page-header p {
    font-size: 12px;
    color: #89919E;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 9px;
}

.back-button,
.refresh-button {
    display: flex;
    align-items: center;
    gap: 8px;
    background: white;
    border: 1px solid #E2E7ED;
    padding: 11px 15px;
    border-radius: 7px;
    color: #142B4A;
    cursor: pointer;
}

.collection-summary {
    display: flex;
    align-items: center;
    gap: 15px;
    background: white;
    border: 1px solid #E8ECF1;
    padding: 19px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.summary-icon,
.section-icon {
    width: 43px;
    height: 43px;
    border-radius: 8px;
    background: #F7F0E2;
    color: #B18A43;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.summary-info {
    flex: 1;
}

.summary-info h2 {
    margin: 0 0 5px;
    font-size: 16px;
}

.summary-info span {
    color: #89919E;
    font-size: 11px;
}

.status-badge {
    padding: 7px 11px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 750;
}

.status-badge.published {
    background: #E4F5EA;
    color: #197443;
}

.status-badge.draft {
    background: #FFF2D9;
    color: #946B20;
}

.content-card {
    background: white;
    border: 1px solid #E8ECF1;
    border-radius: 10px;
    padding: 24px;
    margin-bottom: 20px;
}

.section-header {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 23px;
}

.section-header h3 {
    margin: 0 0 5px;
    font-size: 15px;
    font-weight: 750;
}

.section-header p {
    margin: 0;
    font-size: 11px;
    color: #89919E;
}

.photo-count {
    margin-left: auto;
    font-size: 10px;
    padding: 7px 11px;
    background: #F1F4F8;
    border-radius: 5px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 11px;
    font-weight: 700;
    color: #344054;
}

.form-group label span {
    color: #C0392B;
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
    background: white;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #B18A43;
}

.form-group textarea {
    resize: vertical;
}

.image-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
}

.image-card {
    border: 1px solid #E8ECF1;
    border-radius: 8px;
    overflow: hidden;
    min-width: 0;
}

.image-wrapper {
    height: 145px;
    position: relative;
    background: #EDF1F5;
}

.image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cover-label {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #142B4A;
    color: white;
    padding: 5px 7px;
    border-radius: 4px;
    font-size: 8px;
    font-weight: 750;
}

.remove-image {
    position: absolute;
    right: 8px;
    top: 8px;
    background: white;
    color: #C0392B;
    border: none;
    width: 29px;
    height: 29px;
    border-radius: 5px;
    cursor: pointer;
}

.image-details {
    padding: 10px;
}

.image-details strong,
.image-details small {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.image-details strong {
    font-size: 10px;
    color: #344054;
}

.image-details small {
    font-size: 9px;
    color: #89919E;
    margin-top: 5px;
}

.empty-images {
    text-align: center;
    padding: 35px;
    background: #F8F9FB;
    color: #89919E;
}

.empty-images .anticon {
    font-size: 30px;
}

.removed-section {
    margin-top: 20px;
    padding: 15px;
    background: #FFF8F6;
    border: 1px solid #F3D7D2;
    border-radius: 7px;
}

.removed-section h4,
.new-images h4 {
    font-size: 12px;
    margin: 0 0 12px;
    color: #142B4A;
}

.removed-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid #F3D7D2;
    font-size: 11px;
}

.removed-item button {
    border: none;
    background: transparent;
    color: #197443;
    font-weight: 700;
    cursor: pointer;
}

.upload-area {
    padding: 35px 15px;
    border: 1.5px dashed #CBD4DF;
    border-radius: 9px;
    background: #FAFBFC;
    text-align: center;
    cursor: pointer;
}

.upload-area > .anticon {
    font-size: 34px;
    color: #B18A43;
}

.upload-area h3 {
    font-size: 13px;
    margin: 12px 0 6px;
}

.upload-area p {
    font-size: 11px;
    color: #89919E;
}

.upload-area span {
    font-size: 10px;
    color: #B18A43;
    font-weight: 700;
}

.upload-area:hover {
    border-color: #B18A43;
    background: #FCF9F2;
}

.new-images {
    margin-top: 22px;
}

.form-footer {
    background: white;
    border: 1px solid #E8ECF1;
    border-radius: 10px;
    padding: 17px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.security-info {
    font-size: 10px;
    color: #89919E;
    display: flex;
    gap: 8px;
    align-items: center;
}

.security-info .anticon {
    color: #B18A43;
}

.footer-buttons {
    display: flex;
    gap: 10px;
}

.cancel-button,
.save-button {
    padding: 11px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 650;
}

.cancel-button {
    background: white;
    border: 1px solid #DFE4EA;
    color: #647080;
}

.save-button {
    background: #142B4A;
    color: white;
    border: none;
    display: flex;
    align-items: center;
    gap: 8px;
}

.save-button:hover {
    background: #203D63;
}

.save-button:disabled,
.cancel-button:disabled {
    opacity: .55;
    cursor: not-allowed;
}

.error {
    display: block;
    color: #C0392B;
    font-size: 11px;
    margin-top: 6px;
}

@media(max-width: 900px) {
    .image-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .edit-gallery-page {
        padding: 12px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .image-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .form-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .footer-buttons {
        width: 100%;
    }

    .footer-buttons button {
        flex: 1;
        justify-content: center;
    }

    .collection-summary {
        flex-wrap: wrap;
    }

    .content-card {
        padding: 16px;
    }
}
</style>
