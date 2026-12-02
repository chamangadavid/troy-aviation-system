<!-- resources\js\Pages\MyTroy-Aviation\SocialMedia\News\Index.vue -->
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import { computed, ref, onBeforeUnmount } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

import {
    PlusOutlined,
    SearchOutlined,
    ReloadOutlined,
    EyeOutlined,
    EditOutlined,
    DeleteOutlined,
    CloseOutlined,
    FileTextOutlined,
    CheckCircleOutlined,
    ClockCircleOutlined,
    CloudUploadOutlined,
    PictureOutlined,
    SendOutlined,
} from '@ant-design/icons-vue'

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    news: {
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
            published: 0,
            drafts: 0,
            archived: 0,
        }),
    },

    filters: {
        type: Object,
        default: () => ({
            search: '',
            status: '',
        }),
    },
})

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const showFormModal = ref(false)
const showDetailsModal = ref(false)

const editingNews = ref(null)
const selectedNews = ref(null)

const search = ref(props.filters.search || '')
const filterStatus = ref(props.filters.status || '')
const filterCategory = ref(props.filters.category || '')
const totalFilteredNews = computed(() => props.news?.total || 0)



const imagePreview = ref(null)
const imageInput = ref(null)
const saving = ref(false)

const newsList = computed(() => props.news?.data || [])

const totalNews = computed(() => props.statistics?.total || 0)
const publishedNews = computed(() => props.statistics?.published || 0)
const draftNews = computed(() => props.statistics?.drafts || 0)

const currentPage = computed(() => props.news?.current_page || 1)
const lastPage = computed(() => props.news?.last_page || 1)

const form = useForm({
    title: '',
    category: '',
    excerpt: '',
    content: '',
    featured_image: null,
    status: 'draft',
    published_at: '',
})

/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

const formatDate = (date) => {
    if (!date) return 'Not published'

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

const imageUrl = (article) => {
    if (!article) return null

    if (article.image_url) {
        return article.image_url
    }

    if (article.featured_image_url) {
        return article.featured_image_url
    }

    if (article.featured_image) {
        return `/storage/${article.featured_image.replace(/^\/+/, '')}`
    }

    return null
}

// const imageUrl = (article) => {
//     if (!article) return null

//     return article.image_url ||
//         article.featured_image_url ||
//         article.featured_image ||
//         null
// }

const statusClass = (status) => {
    return status === 'published' ? 'published' : 'draft'
}

const statusLabel = (status) => {
    return status === 'published' ? 'Published' : 'Draft'
}

const stripHtml = (value) => {
    return (value || '').replace(/<[^>]*>/g, ' ').trim()
}

const clearPreview = () => {
    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value)
    }

    imagePreview.value = null
}

onBeforeUnmount(clearPreview)

/*
|--------------------------------------------------------------------------
| IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

const selectImage = (event) => {
    const file = event.target.files?.[0]

    if (!file) return

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ]

    if (!allowedTypes.includes(file.type)) {
        Swal.fire('Invalid Image', 'Upload JPG, PNG or WEBP images.', 'warning')
        event.target.value = ''
        return
    }

    if (file.size > 5 * 1024 * 1024) {
        Swal.fire('Image Too Large', 'Maximum image size is 5MB.', 'warning')
        event.target.value = ''
        return
    }

    clearPreview()

    form.featured_image = file
    imagePreview.value = URL.createObjectURL(file)
}

const removeSelectedImage = () => {
    clearPreview()
    form.featured_image = null

    if (imageInput.value) {
        imageInput.value.value = ''
    }
}

/*
|--------------------------------------------------------------------------
| RESET FORM
|--------------------------------------------------------------------------
*/

const resetForm = () => {
    clearPreview()

    form.reset()
    form.clearErrors()

    form.status = 'draft'
    form.featured_image = null
    form.published_at = ''

    editingNews.value = null

    if (imageInput.value) {
        imageInput.value.value = ''
    }
}

/*
|--------------------------------------------------------------------------
| CREATE NEWS
|--------------------------------------------------------------------------
*/

const openCreateModal = () => {
    resetForm()
    showFormModal.value = true
}

/*
|--------------------------------------------------------------------------
| EDIT NEWS
|--------------------------------------------------------------------------
*/
const openEditModal = async (article) => {
    try {
        const response = await axios.get(
            `/troy-aviation/news/${article.id}/edit`
        )

        const item = response.data.article

        editingNews.value = item

        clearPreview()

        form.title = item.title || ''
        form.category = item.category || ''
        form.excerpt = item.excerpt || ''
        form.content = item.content || ''
        form.status = item.status || 'draft'

        form.published_at = item.published_at
            ? item.published_at.substring(0, 10)
            : ''

        form.featured_image = null
        imagePreview.value = imageUrl(item)

        form.clearErrors()

        showFormModal.value = true

    } catch (error) {
        console.error('News edit error:', error.response || error)

        Swal.fire(
            'Error',
            error.response?.data?.message ||
            'Unable to retrieve the article information.',
            'error'
        )
    }
}

// const openEditModal = async (article) => {
//     try {
//         const response = await axios.get(
//             `/troy-aviation/news/${article.id}/edit`
//         )

//        const item = response.data.article

//         editingNews.value = item

//         clearPreview()

//         form.title = item.title || ''
//         form.category = item.category || ''
//         form.excerpt = item.excerpt || ''
//         form.content = item.content || ''
//         form.status = item.status || 'draft'
//         form.published_at = item.published_at
//             ? item.published_at.substring(0, 10)
//             : ''

//         form.featured_image = null

//         imagePreview.value = imageUrl(item)

//         form.clearErrors()

//         showFormModal.value = true

//     } catch (error) {
//         Swal.fire(
//             'Error',
//             'Unable to retrieve the article information.',
//             'error'
//         )
//     }
// }

/*
|--------------------------------------------------------------------------
| CLOSE FORM
|--------------------------------------------------------------------------
*/

const closeFormModal = () => {
    if (saving.value) return

    showFormModal.value = false
    resetForm()
}

/*
|--------------------------------------------------------------------------
| SAVE NEWS
|--------------------------------------------------------------------------
*/

const saveNews = async () => {
    if (saving.value) return

    if (!form.title.trim()) {
        Swal.fire('Required', 'Please enter the article title.', 'warning')
        return
    }

    if (!form.category.trim()) {
        Swal.fire('Required', 'Please select an article category.', 'warning')
        return
    }

    if (!form.excerpt.trim()) {
        Swal.fire('Required', 'Please enter the article summary.', 'warning')
        return
    }

    if (!editingNews.value && !form.featured_image) {
        Swal.fire('Required', 'Please upload a featured image.', 'warning')
        return
    }

    saving.value = true

    const isEditing = !!editingNews.value

    const url = isEditing
        ? `/troy-aviation/news/${editingNews.value.id}`
        : '/troy-aviation/news'

    const payload = new FormData()

    Object.entries(form.data()).forEach(([key, value]) => {
        if (value !== null && value !== undefined) {
            payload.append(key, value)
        }
    })

    if (isEditing) {
        payload.append('_method', 'PUT')
    }

    try {
        await axios.post(url, payload, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        })

        showFormModal.value = false
        resetForm()

        await Swal.fire({
            icon: 'success',
            title: isEditing ? 'Article Updated' : 'Article Created',
            text: isEditing
                ? 'The news article has been updated successfully.'
                : 'The news article has been created successfully.',
            confirmButtonColor: '#142B4A',
        })

        router.reload({
            only: ['news', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        if (error.response?.status === 422) {
            form.setError(error.response.data.errors || {})

            Swal.fire(
                'Validation Error',
                'Please review the highlighted form fields.',
                'warning'
            )
        } else {
            Swal.fire(
                'Error',
                error.response?.data?.message || 'Unable to save the news article.',
                'error'
            )
        }
    } finally {
        saving.value = false
    }
}

/*
|--------------------------------------------------------------------------
| VIEW NEWS
|--------------------------------------------------------------------------
*/
const viewNews = async (article) => {
    try {
        const response = await axios.get(
            `/troy-aviation/news/${article.id}/details`
        )

        // Controller returns the article under response.data.article
        selectedNews.value = response.data.article

        showDetailsModal.value = true

    } catch (error) {
        console.error('News details error:', error.response || error)

        Swal.fire(
            'Error',
            error.response?.data?.message ||
            'Unable to retrieve article details.',
            'error'
        )
    }
}

// const viewNews = async (article) => {
//     try {
//         const response = await axios.get(
//             `/troy-aviation/news/${article.id}`
//         )

//         selectedNews.value = response.data.news || response.data

//         showDetailsModal.value = true

//     } catch (error) {
//         Swal.fire(
//             'Error',
//             'Unable to retrieve article details.',
//             'error'
//         )
//     }
// }

/*
|--------------------------------------------------------------------------
| DELETE NEWS
|--------------------------------------------------------------------------
*/

const deleteNews = async (article) => {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Delete News Article?',
        html: `
            Are you sure you want to delete
            <strong>${article.title}</strong>?
            <p style="color:#b42318;margin-top:12px">
                This action cannot be undone.
            </p>
        `,
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        cancelButtonColor: '#777777',
        reverseButtons: true,
    })

    if (!result.isConfirmed) return

    try {
        await axios.delete(
            `/troy-aviation/news/${article.id}`
        )

        await Swal.fire({
            icon: 'success',
            title: 'Article Deleted',
            text: 'The news article was deleted successfully.',
            confirmButtonColor: '#142B4A',
        })

        router.reload({
            only: ['news', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        Swal.fire(
            'Delete Failed',
            error.response?.data?.message || 'Unable to delete this article.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| PUBLISH / UNPUBLISH
|--------------------------------------------------------------------------
*/

const toggleStatus = async (article) => {
    const newStatus = article.status === 'published'
        ? 'draft'
        : 'published'

    const result = await Swal.fire({
        icon: 'question',
        title: newStatus === 'published'
            ? 'Publish Article?'
            : 'Unpublish Article?',
        text: newStatus === 'published'
            ? 'This article will become available on the public website.'
            : 'This article will no longer appear on the public website.',
        showCancelButton: true,
        confirmButtonText: newStatus === 'published'
            ? 'Yes, Publish'
            : 'Yes, Unpublish',
        confirmButtonColor: '#142B4A',
    })

    if (!result.isConfirmed) return

    try {
        await axios.patch(
            `/troy-aviation/news/${article.id}/status`,
            { status: newStatus }
        )

        Swal.fire({
            icon: 'success',
            title: 'Status Updated',
            text: `Article is now ${newStatus}.`,
            timer: 1600,
            showConfirmButton: false,
        })

        router.reload({
            only: ['news', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        Swal.fire(
            'Error',
            'Unable to update article status.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| SEARCH AND FILTER
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| SEARCH AND FILTER
|--------------------------------------------------------------------------
*/

const applyFilters = () => {
    router.get('/troy-aviation/latest-news', {
        search: search.value.trim(),
        category: filterCategory.value,
        status: filterStatus.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

const clearFilters = () => {
    search.value = ''
    filterCategory.value = ''
    filterStatus.value = ''

    router.get('/troy-aviation/latest-news', {}, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

const changePage = (page) => {
    if (page < 1 || page > lastPage.value) return

    router.get('/troy-aviation/latest-news', {
        search: search.value.trim(),
        category: filterCategory.value,
        status: filterStatus.value,
        page: page,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

/*
|--------------------------------------------------------------------------
| REFRESH
|--------------------------------------------------------------------------
*/

const refreshNews = () => {
    router.reload({
        only: ['news', 'statistics'],
        preserveScroll: true,
    })
}
</script>

<template>
    <Head title="News Management | Troy Aviation" />

    <MyTroyAviationLayout>
        <div class="news-admin-page">

            <!-- HEADER -->

            <div class="page-header">
                <div>
                    <span class="page-eyebrow">
                        TROY AVIATION / MEDIA MANAGEMENT
                    </span>

                    <h1>News Management</h1>

                    <p>
                        Create, manage and publish news articles and aviation updates.
                    </p>
                </div>

                <div class="header-actions">
                    <button class="refresh-btn" @click="refreshNews">
                        <ReloadOutlined />
                        Refresh
                    </button>

                    <button class="create-btn" @click="openCreateModal">
                        <PlusOutlined />
                        Create News
                    </button>
                </div>
            </div>

            <!-- STATISTICS -->

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon navy">
                        <FileTextOutlined />
                    </div>
                    <div>
                        <span>Total News</span>
                        <h2>{{ totalNews }}</h2>
                        <small>All registered articles</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <CheckCircleOutlined />
                    </div>
                    <div>
                        <span>Published</span>
                        <h2>{{ publishedNews }}</h2>
                        <small>Visible on public website</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon gold">
                        <ClockCircleOutlined />
                    </div>
                    <div>
                        <span>Draft Articles</span>
                        <h2>{{ draftNews }}</h2>
                        <small>Awaiting publication</small>
                    </div>
                </div>

            </div>

            <!-- NEWS TABLE -->

            <div class="content-card">

                <div class="content-heading">
                    <div>
                        <h2>News Articles</h2>
                        <p>Manage your aviation news and announcements.</p>
                    </div>

                    <span class="total-badge">
                        {{ totalNews }} Articles
                    </span>
                </div>

            <!-- SEARCH AND FILTERS -->

<form class="filter-bar" @submit.prevent="applyFilters">

    <!-- SEARCH -->
    <div class="search-box">
        <SearchOutlined />

        <input
            v-model="search"
            type="search"
            placeholder="Search by title, category or summary..."
        />
    </div>

    <!-- CATEGORY FILTER -->
    <select v-model="filterCategory">
        <option value="">All Categories</option>
        <option value="Aviation">Aviation</option>
        <option value="Operations">Operations</option>
        <option value="Technology">Technology</option>
        <option value="Safety">Safety</option>
        <option value="Private Aviation">Private Aviation</option>
        <option value="Cargo">Cargo</option>
        <option value="Training">Training</option>
        <option value="Innovation">Innovation</option>
        <option value="Company Updates">Company Updates</option>
        <option value="Other">Other</option>
    </select>

    <!-- STATUS FILTER -->
    <select v-model="filterStatus">
        <option value="">All Statuses</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
        <option value="archived">Archived</option>
    </select>

    <!-- SEARCH BUTTON -->
    <button
        type="submit"
        class="filter-btn"
    >
        <SearchOutlined />
        Search
    </button>

    <!-- RESET BUTTON -->
    <button
        type="button"
        class="reset-btn"
        @click="clearFilters"
    >
        <ReloadOutlined />
        Reset
    </button>

</form>

                <!-- TABLE -->

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Featured Image</th>
                                <th>Article Information</th>
                                <th>Category</th>
                                <th>Published Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr v-if="!newsList.length">
                                <td colspan="6" class="empty-state">
                                    <FileTextOutlined />
                                    <h3>No News Articles Found</h3>
                                    <p>Create your first news article to get started.</p>
                                    <button class="create-btn" @click="openCreateModal">
                                        <PlusOutlined />
                                        Create News
                                    </button>
                                </td>
                            </tr>

                            <tr
                                v-for="article in newsList"
                                :key="article.id"
                            >
                                <td>
                                    <div class="article-thumbnail">
                                        <img
                                            v-if="imageUrl(article)"
                                            :src="imageUrl(article)"
                                            :alt="article.title"
                                            @error="(event) => event.target.style.display = 'none'"
                                        />
                                        <PictureOutlined v-else />
                                    </div>
                                </td>

                                <td class="article-info">
                                    <strong>{{ article.title }}</strong>
                                    <p>{{ article.excerpt || 'No summary available.' }}</p>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ article.category }}
                                    </span>
                                </td>

                                <td>
                                    {{ formatDate(article.published_at || article.created_at) }}
                                </td>

                                <td>
                                    <span
                                        class="status-badge"
                                        :class="statusClass(article.status)"
                                    >
                                        {{ statusLabel(article.status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <button
                                            class="action-btn view"
                                            title="View"
                                            @click="viewNews(article)"
                                        >
                                            <EyeOutlined />
                                        </button>

                                        <button
                                            class="action-btn edit"
                                            title="Edit"
                                            @click="openEditModal(article)"
                                        >
                                            <EditOutlined />
                                        </button>

                                        <button
                                            class="action-btn publish"
                                            :title="article.status === 'published' ? 'Unpublish' : 'Publish'"
                                            @click="toggleStatus(article)"
                                        >
                                            <SendOutlined />
                                        </button>

                                        <button
                                            class="action-btn delete"
                                            title="Delete"
                                            @click="deleteNews(article)"
                                        >
                                            <DeleteOutlined />
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->

                <div class="pagination">
                   <span>
                        Showing {{ newsList.length }} of {{ totalFilteredNews }} matching articles
                        — Page {{ currentPage }} of {{ lastPage }}
                    </span>

                    <!-- <span>
                        Showing {{ newsList.length }} articles —
                        Page {{ currentPage }} of {{ lastPage }}
                    </span> -->

                    <div>
                        <button
                            :disabled="currentPage <= 1"
                            @click="changePage(currentPage - 1)"
                        >
                            Previous
                        </button>

                        <button
                            :disabled="currentPage >= lastPage"
                            @click="changePage(currentPage + 1)"
                        >
                            Next
                        </button>
                    </div>
                </div>

            </div>

            <!-- CREATE / EDIT MODAL -->

            <div
                v-if="showFormModal"
                class="modal-overlay"
                @click.self="closeFormModal"
            >
                <div class="modal-container">

                    <div class="modal-header">
                        <div>
                            <span class="modal-eyebrow">TROY AVIATION / EDITORIAL</span>

                            <h2>
                                {{ editingNews ? 'Edit News Article' : 'Create News Article' }}
                            </h2>

                            <p>Enter the information for your news publication.</p>
                        </div>

                        <button class="close-btn" @click="closeFormModal">
                            <CloseOutlined />
                        </button>
                    </div>

                    <form @submit.prevent="saveNews">

                        <div class="modal-body">

                            <h3 class="form-section-title">
                                01. Article Information
                            </h3>

                            <div class="form-grid">

                                <div class="full-width">
                                    <label>Article Title *</label>

                                    <input
                                        v-model="form.title"
                                        placeholder="Enter news article title"
                                        maxlength="255"
                                        required
                                    />

                                    <small class="error">{{ form.errors.title }}</small>
                                </div>

                                <div>
                                    <label>Category *</label>

                                    <select v-model="form.category" required>
                                        <option value="" disabled>Select Category</option>
                                        <option>Aviation</option>
                                        <option>Operations</option>
                                        <option>Technology</option>
                                        <option>Safety</option>
                                        <option>Private Aviation</option>
                                        <option>Cargo</option>
                                        <option>Training</option>
                                        <option>Innovation</option>
                                        <option>Company Updates</option>
                                        <option>Other</option>
                                    </select>

                                    <small class="error">{{ form.errors.category }}</small>
                                </div>

                                <div>
                                    <label>Publication Status *</label>

                                    <select v-model="form.status">
                                        <option value="draft">Save as Draft</option>
                                        <option value="published">Publish Article</option>
                                    </select>
                                </div>

                                <div>
                                    <label>Publication Date</label>

                                    <input
                                        v-model="form.published_at"
                                        type="date"
                                    />

                                    <small class="error">{{ form.errors.published_at }}</small>
                                </div>

                                <div class="full-width">
                                    <label>Article Summary / Excerpt *</label>

                                    <textarea
                                        v-model="form.excerpt"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Write a short description for the news card..."
                                        required
                                    ></textarea>

                                    <small class="error">{{ form.errors.excerpt }}</small>
                                </div>

                                <div class="full-width">
                                    <label>Full Article Content</label>

                                    <textarea
                                        v-model="form.content"
                                        rows="10"
                                        placeholder="Write the complete news article..."
                                    ></textarea>

                                    <small class="error">{{ form.errors.content }}</small>
                                </div>

                            </div>

                            <h3 class="form-section-title">
                                02. Featured Image
                            </h3>

                            <div
                                class="image-upload-area"
                                @click="imageInput?.click()"
                            >
                                <input
                                    ref="imageInput"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    hidden
                                    @change="selectImage"
                                />

                                <template v-if="imagePreview">
                                    <img :src="imagePreview" class="preview-image" />

                                    <button
                                        type="button"
                                        class="remove-image"
                                        @click.stop="removeSelectedImage"
                                    >
                                        <CloseOutlined />
                                        Remove / Replace Image
                                    </button>
                                </template>

                                <template v-else>
                                    <CloudUploadOutlined class="upload-icon" />

                                    <h3>Upload Featured Image</h3>

                                    <p>
                                        Click to browse an image from your computer.
                                    </p>

                                    <span>JPG, PNG or WEBP · Maximum 5MB</span>
                                </template>
                            </div>

                            <small class="error">
                                {{ form.errors.featured_image }}
                            </small>

                            <div class="form-note">
                                <strong>Publishing information</strong>
                                <p>
                                    Draft articles remain in the administration
                                    dashboard and are not displayed publicly.
                                </p>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="cancel-btn"
                                @click="closeFormModal"
                                :disabled="saving"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="submit-btn"
                                :disabled="saving"
                            >
                                {{ saving ? 'Saving...' : editingNews ? 'Update Article' : 'Save Article' }}
                            </button>

                        </div>

                    </form>

                </div>
            </div>

            <!-- VIEW DETAILS MODAL -->

            <div
                v-if="showDetailsModal && selectedNews"
                class="modal-overlay"
                @click.self="showDetailsModal = false"
            >
                <div class="modal-container details-modal">

                    <div class="modal-header">
                        <div>
                            <span class="modal-eyebrow">NEWS ARTICLE DETAILS</span>
                            <h2>{{ selectedNews.title }}</h2>
                        </div>

                        <button
                            class="close-btn"
                            @click="showDetailsModal = false"
                        >
                            <CloseOutlined />
                        </button>
                    </div>

                    <div class="modal-body">

                        <img
                            v-if="imageUrl(selectedNews)"
                            :src="imageUrl(selectedNews)"
                            class="details-image"
                        />

                        <div class="details-meta">
                            <span class="category-badge">
                                {{ selectedNews.category }}
                            </span>

                            <span
                                class="status-badge"
                                :class="statusClass(selectedNews.status)"
                            >
                                {{ statusLabel(selectedNews.status) }}
                            </span>

                            <span>
                                {{ formatDate(selectedNews.published_at || selectedNews.created_at) }}
                            </span>
                        </div>

                        <h2>{{ selectedNews.title }}</h2>

                        <h4>Article Summary</h4>
                        <p>{{ selectedNews.excerpt }}</p>

                        <h4>Full Article</h4>

                        <div
                            class="article-content"
                            v-html="selectedNews.content || 'No full article content provided.'"
                        ></div>

                    </div>

                    <div class="modal-footer">
                        <button
                            class="cancel-btn"
                            @click="showDetailsModal = false"
                        >
                            Close
                        </button>

                        <button
                            class="submit-btn"
                            @click="showDetailsModal = false; openEditModal(selectedNews)"
                        >
                            <EditOutlined />
                            Edit Article
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.news-admin-page {
    padding: 12px;
    width: 100%;
    color: #263445;
}

/* HEADER */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}

.page-eyebrow,
.modal-eyebrow {
    color: #b18b3d;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.page-header h1 {
    margin: 8px 0;
    color: #142b4a;
    font-size: 29px;
    font-weight: 800;
}

.page-header p,
.content-heading p {
    color: #7b8796;
    font-size: 13px;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.create-btn,
.refresh-btn,
.filter-btn,
.reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 17px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
}

.create-btn,
.filter-btn {
    background: #142b4a;
    border: 1px solid #142b4a;
    color: white;
}

.create-btn:hover,
.filter-btn:hover,
.submit-btn:hover {
    background: #25466e;
}

.refresh-btn,
.reset-btn {
    background: white;
    color: #142b4a;
    border: 1px solid #dce2e9;
}

/* STATISTICS */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border: 1px solid #e9edf2;
    border-radius: 8px;
    padding: 21px;
    display: flex;
    align-items: center;
    gap: 17px;
    box-shadow: 0 3px 12px rgba(20, 43, 74, .035);
}

.stat-icon {
    width: 49px;
    height: 49px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 8px;
    font-size: 21px;
}

.stat-icon.navy {
    background: #e9eff7;
    color: #142b4a;
}

.stat-icon.green {
    background: #e8f6ee;
    color: #219653;
}

.stat-icon.gold {
    background: #fbf3df;
    color: #b18b3d;
}

.stat-card span {
    color: #718096;
    font-size: 12px;
}

.stat-card h2 {
    margin: 4px 0;
    color: #142b4a;
    font-size: 27px;
    font-weight: 800;
}

.stat-card small {
    color: #a0a9b5;
    font-size: 10px;
}

/* CONTENT */

.content-card {
    background: white;
    border: 1px solid #e8edf2;
    border-radius: 8px;
    padding: 23px;
    box-shadow: 0 3px 12px rgba(20, 43, 74, .035);
}

.content-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 23px;
}

.content-heading h2 {
    color: #142b4a;
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 5px;
}

.total-badge,
.category-badge {
    background: #f0f3f7;
    color: #42536b;
    border-radius: 4px;
    padding: 7px 11px;
    font-size: 10px;
    font-weight: 700;
}

/* FILTERS */

.filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.search-box {
    flex: 1;
    min-width: 210px;
    height: 41px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 12px;
    border: 1px solid #dfe5ec;
    border-radius: 5px;
    color: #8895a5;
}

.search-box input {
    border: 0;
    outline: none;
    width: 100%;
    font-size: 12px;
}

.filter-bar select {
    min-width: 145px;
    padding: 0 12px;
    border: 1px solid #dfe5ec;
    border-radius: 5px;
    color: #45556b;
    background: white;
    font-size: 12px;
}

.filter-btn,
.reset-btn {
    min-width: 80px;
    height: 41px;
}

/* TABLE */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

thead {
    background: #f5f7fa;
}

th {
    padding: 14px 12px;
    text-align: left;
    color: #65758b;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .6px;
    white-space: nowrap;
}

td {
    padding: 13px 12px;
    border-bottom: 1px solid #edf0f4;
    font-size: 12px;
    color: #667487;
}

tbody tr:hover {
    background: #fafbfd;
}

.article-thumbnail {
    width: 83px;
    height: 58px;
    display: grid;
    place-items: center;
    overflow: hidden;
    background: #edf1f5;
    border-radius: 5px;
    color: #8c9aab;
}

.article-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.article-info {
    max-width: 260px;
}

.article-info strong {
    display: block;
    color: #142b4a;
    font-size: 12px;
}

.article-info p {
    margin: 5px 0 0;
    font-size: 11px;
    color: #8793a3;
    line-height: 1.5;
}

.status-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.status-badge.published {
    background: #e8f6ee;
    color: #20844b;
}

.status-badge.draft {
    background: #fff4df;
    color: #a87920;
}

.action-buttons {
    display: flex;
    gap: 6px;
}

.action-btn {
    width: 30px;
    height: 30px;
    display: grid;
    place-items: center;
    border: 0;
    border-radius: 4px;
    cursor: pointer;
}

.action-btn.view {
    background: #eaf1fb;
    color: #2862a4;
}

.action-btn.edit {
    background: #fff3df;
    color: #ad7a20;
}

.action-btn.publish {
    background: #e8f6ee;
    color: #21874e;
}

.action-btn.delete {
    background: #fdecec;
    color: #c43d3d;
}

.empty-state {
    padding: 55px 20px;
    text-align: center;
    color: #8290a1;
}

.empty-state > * {
    margin-bottom: 10px;
}

.empty-state h3 {
    color: #142b4a;
}

.empty-state .create-btn {
    margin-top: 12px;
}

/* PAGINATION */

.pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding-top: 20px;
    color: #8491a1;
    font-size: 11px;
}

.pagination div {
    display: flex;
    gap: 8px;
}

.pagination button {
    padding: 9px 14px;
    background: white;
    border: 1px solid #dce2e9;
    color: #142b4a;
    border-radius: 4px;
    cursor: pointer;
}

.pagination button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

/* MODALS */

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(4, 17, 34, .68);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}

.modal-container {
    width: min(850px, 100%);
    max-height: 94vh;
    overflow-y: auto;
    background: white;
    border-radius: 9px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
}

.details-modal {
    width: min(760px, 100%);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    padding: 23px 27px;
    border-bottom: 1px solid #edf0f4;
}

.modal-header h2 {
    color: #142b4a;
    font-size: 21px;
    margin: 7px 0;
}

.modal-header p {
    color: #8491a1;
    font-size: 12px;
    margin: 0;
}

.close-btn {
    width: 34px;
    height: 34px;
    border: 0;
    background: #f0f3f6;
    color: #526176;
    border-radius: 5px;
    cursor: pointer;
}

.modal-body {
    padding: 25px 27px;
}

.form-section-title {
    color: #142b4a;
    font-size: 13px;
    font-weight: 800;
    padding-bottom: 11px;
    border-bottom: 1px solid #edf0f4;
    margin: 0 0 20px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
    margin-bottom: 30px;
}

.form-grid > div {
    min-width: 0;
}

.form-grid .full-width {
    grid-column: 1 / -1;
}

.form-grid label {
    display: block;
    margin-bottom: 8px;
    color: #42536b;
    font-size: 11px;
    font-weight: 700;
}

.form-grid input,
.form-grid select,
.form-grid textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 11px 12px;
    border: 1px solid #dfe5ec;
    border-radius: 5px;
    outline: none;
    font-size: 12px;
    color: #34445a;
    background: white;
}

.form-grid input:focus,
.form-grid select:focus,
.form-grid textarea:focus {
    border-color: #b18b3d;
    box-shadow: 0 0 0 2px rgba(177, 139, 61, .08);
}

.form-grid textarea {
    resize: vertical;
    line-height: 1.7;
}

.error {
    display: block;
    margin-top: 5px;
    color: #d43838;
    font-size: 10px;
}

/* IMAGE UPLOAD */

.image-upload-area {
    min-height: 190px;
    border: 2px dashed #d7dfe8;
    border-radius: 7px;
    background: #fafbfd;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    cursor: pointer;
    overflow: hidden;
    padding: 15px;
}

.image-upload-area:hover {
    border-color: #b18b3d;
}

.upload-icon {
    font-size: 35px;
    color: #b18b3d;
}

.image-upload-area h3 {
    margin: 0;
    color: #142b4a;
    font-size: 14px;
}

.image-upload-area p,
.image-upload-area span {
    margin: 0;
    color: #8491a1;
    font-size: 11px;
}

.preview-image {
    max-width: 100%;
    max-height: 230px;
    object-fit: contain;
    border-radius: 5px;
}

.remove-image {
    padding: 8px 12px;
    background: #fdecec;
    border: 0;
    border-radius: 4px;
    color: #bd3737;
    font-size: 11px;
    cursor: pointer;
}

.form-note {
    margin-top: 20px;
    padding: 14px;
    border-left: 3px solid #b18b3d;
    background: #faf8f2;
}

.form-note strong {
    color: #142b4a;
    font-size: 11px;
}

.form-note p {
    color: #758194;
    font-size: 11px;
    margin-bottom: 0;
    line-height: 1.6;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 17px 27px;
    border-top: 1px solid #edf0f4;
}

.cancel-btn,
.submit-btn {
    padding: 11px 18px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
}

.cancel-btn {
    background: white;
    border: 1px solid #dce2e9;
    color: #667487;
}

.submit-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #142b4a;
    color: white;
    border: 0;
}

.submit-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

/* DETAILS */

.details-image {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 18px;
}

.details-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
    color: #8290a1;
    font-size: 11px;
}

.details-modal .modal-body > h2 {
    color: #142b4a;
    font-family: Georgia, serif;
    font-size: 27px;
}

.details-modal .modal-body > h4 {
    color: #142b4a;
    font-size: 13px;
    margin-top: 22px;
}

.details-modal .modal-body > p,
.article-content {
    color: #657184;
    font-size: 13px;
    line-height: 1.9;
}

.article-content {
    overflow-wrap: anywhere;
}

/* RESPONSIVE */

@media(max-width: 900px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .news-admin-page {
        padding: 5px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions {
        width: 100%;
    }

    .header-actions button {
        flex: 1;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .content-card {
        padding: 14px;
    }

    .content-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .filter-bar {
        flex-direction: column;
    }

    .filter-bar > * {
        width: 100%;
        box-sizing: border-box;
        min-height: 41px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-grid .full-width {
        grid-column: auto;
    }

    .modal-overlay {
        padding: 8px;
    }

    .modal-header,
    .modal-body,
    .modal-footer {
        padding: 17px;
    }

    .pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
