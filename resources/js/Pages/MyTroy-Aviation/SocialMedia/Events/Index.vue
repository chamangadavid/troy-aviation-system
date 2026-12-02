
<!-- resources/js/Pages/MyTroy-Aviation/SocialMedia/Events/Index.vue -->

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
    CalendarOutlined,
    CheckCircleOutlined,
    ClockCircleOutlined,
    CloudUploadOutlined,
    PictureOutlined,
    StarOutlined,
    EnvironmentOutlined,
} from '@ant-design/icons-vue'

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    events: {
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
            featured: 0,
        }),
    },

    filters: {
        type: Object,
        default: () => ({
            search: '',
            category: '',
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

const editingEvent = ref(null)
const selectedEvent = ref(null)

const search = ref(props.filters.search || '')
const filterCategory = ref(props.filters.category || '')
const filterStatus = ref(props.filters.status || '')

const imagePreview = ref(null)
const imageInput = ref(null)

const saving = ref(false)

const eventList = computed(() => props.events?.data || [])

const totalEvents = computed(() => props.statistics?.total || 0)
const publishedEvents = computed(() => props.statistics?.published || 0)
const draftEvents = computed(() => props.statistics?.drafts || 0)
const archivedEvents = computed(() => props.statistics?.archived || 0)
const featuredEvents = computed(() => props.statistics?.featured || 0)

const currentPage = computed(() => props.events?.current_page || 1)
const lastPage = computed(() => props.events?.last_page || 1)

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

const form = useForm({
    title: '',
    category: '',
    description: '',
    featured_image: null,

    start_date: '',
    end_date: '',

    start_time: '',
    end_time: '',

    venue: '',
    registration_url: '',
    action_label: 'Register Now',

    status: 'draft',
    featured: false,

    published_at: '',
    sort_order: 0,
})

/*
|--------------------------------------------------------------------------
| CATEGORIES
|--------------------------------------------------------------------------
*/

const categories = [
    'Conference',
    'Safety',
    'Technology',
    'Stakeholder Engagement',
    'Celebration',
    'Aviation Security',
    'Training',
    'Airport Operations',
    'Workshop',
    'Other',
]

/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

const formatDate = (date) => {
    if (!date) return 'Not specified'

    return new Date(`${date.substring(0, 10)}T00:00:00`)
        .toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        })
}

const formatDateRange = (event) => {
    if (!event.start_date) return 'Date not specified'

    if (
        !event.end_date ||
        event.start_date === event.end_date
    ) {
        return formatDate(event.start_date)
    }

    return `${formatDate(event.start_date)} – ${formatDate(event.end_date)}`
}

const imageUrl = (event) => {
    if (!event) return null

    if (event.featured_image) {
        return `/storage/${event.featured_image.replace(/^\/+/, '')}`
    }

    return event.image_url || event.featured_image_url || null
}

const statusClass = (status) => {
    return {
        published: 'published',
        draft: 'draft',
        archived: 'archived',
    }[status] || 'draft'
}

const statusLabel = (status) => {
    return {
        published: 'Published',
        draft: 'Draft',
        archived: 'Archived',
    }[status] || status
}

const stripHtml = (value) => {
    return (value || '').replace(/<[^>]*>/g, ' ').trim()
}

const getEventStatus = (event) => {
    if (event.status !== 'published') return event.status

    const today = new Date()
    today.setHours(0, 0, 0, 0)

    const start = new Date(`${event.start_date}T00:00:00`)
    const end = new Date(`${event.end_date || event.start_date}T23:59:59`)

    if (today < start) return 'upcoming'
    if (today > end) return 'past'

    return 'ongoing'
}

/*
|--------------------------------------------------------------------------
| IMAGE HANDLING
|--------------------------------------------------------------------------
*/

const clearPreview = () => {
    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value)
    }

    imagePreview.value = null
}

const selectImage = (event) => {
    const file = event.target.files?.[0]

    if (!file) return

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ]

    if (!allowedTypes.includes(file.type)) {
        Swal.fire(
            'Invalid Image',
            'Please upload JPG, PNG or WEBP images.',
            'warning'
        )

        event.target.value = ''
        return
    }

    if (file.size > 5 * 1024 * 1024) {
        Swal.fire(
            'Image Too Large',
            'Maximum image size is 5MB.',
            'warning'
        )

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
    form.featured = false
    form.action_label = 'Register Now'
    form.sort_order = 0

    editingEvent.value = null

    if (imageInput.value) {
        imageInput.value.value = ''
    }
}

onBeforeUnmount(clearPreview)

/*
|--------------------------------------------------------------------------
| CREATE EVENT
|--------------------------------------------------------------------------
*/

const openCreateModal = () => {
    resetForm()
    showFormModal.value = true
}

/*
|--------------------------------------------------------------------------
| EDIT EVENT
|--------------------------------------------------------------------------
*/

const openEditModal = async (event) => {
    try {
        const response = await axios.get(
            `/troy-aviation/events/${event.id}/edit`
        )

        const item = response.data.event || response.data

        editingEvent.value = item

        clearPreview()

        form.title = item.title || ''
        form.category = item.category || ''
        form.description = item.description || ''

        form.start_date = item.start_date?.substring(0, 10) || ''
        form.end_date = item.end_date?.substring(0, 10) || ''

        form.start_time = formatTime(item.start_time)
        form.end_time = formatTime(item.end_time)

        form.venue = item.venue || ''
        form.registration_url = item.registration_url || ''
        form.action_label = item.action_label || 'Register Now'

        form.status = item.status || 'draft'
        form.featured = Boolean(item.featured)

        form.published_at = item.published_at?.substring(0, 10) || ''
        form.sort_order = item.sort_order || 0

        form.featured_image = null

        imagePreview.value = imageUrl(item)

        form.clearErrors()

        showFormModal.value = true

    } catch (error) {
        console.error('Event retrieval error:', error.response?.data || error)

        Swal.fire(
            'Error',
            'Unable to retrieve event information.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| CLOSE MODALS
|--------------------------------------------------------------------------
*/

const closeFormModal = () => {
    if (saving.value) return

    showFormModal.value = false
    resetForm()
}

const closeDetailsModal = () => {
    showDetailsModal.value = false
    selectedEvent.value = null
}

const formatTime = (time) => {
    if (!time) return ''

    return String(time).substring(0, 5)
}

/*
|--------------------------------------------------------------------------
| SAVE EVENT
|--------------------------------------------------------------------------
*/

const saveEvent = async () => {
    if (saving.value) return

    if (!form.title.trim()) {
        Swal.fire('Required', 'Please enter the event title.', 'warning')
        return
    }

    if (!form.category) {
        Swal.fire('Required', 'Please select an event category.', 'warning')
        return
    }

    if (!form.start_date || !form.end_date) {
        Swal.fire('Required', 'Please provide the event dates.', 'warning')
        return
    }

    if (form.end_date < form.start_date) {
        Swal.fire(
            'Invalid Dates',
            'The end date cannot be earlier than the start date.',
            'warning'
        )
        return
    }

    if (!editingEvent.value && !form.featured_image) {
        Swal.fire(
            'Required',
            'Please upload a featured event image.',
            'warning'
        )
        return
    }

    saving.value = true

    const isEditing = !!editingEvent.value

    const url = isEditing
        ? `/troy-aviation/events/${editingEvent.value.id}`
        : '/troy-aviation/events'

const payload = new FormData()

Object.entries(form.data()).forEach(([key, value]) => {
    if (value !== null && value !== undefined) {

        if (key === 'featured') {
            payload.append('featured', value ? '1' : '0')
        } else {
            payload.append(key, value)
        }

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
            title: isEditing ? 'Event Updated' : 'Event Created',
            text: isEditing
                ? 'The event has been updated successfully.'
                : 'The event has been created successfully.',
            confirmButtonColor: '#142B4A',
        })

        router.reload({
            only: ['events', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        console.error('Event save error:', error.response?.data || error)

        if (error.response?.status === 422) {
            form.setError(error.response.data.errors || {})

            Swal.fire(
                'Validation Error',
                'Please review the highlighted fields.',
                'warning'
            )
        } else {
            Swal.fire(
                'Error',
                error.response?.data?.message || 'Unable to save the event.',
                'error'
            )
        }
    } finally {
        saving.value = false
    }
}

/*
|--------------------------------------------------------------------------
| VIEW EVENT
|--------------------------------------------------------------------------
*/

const viewEvent = async (event) => {
    try {
        const response = await axios.get(
            `/troy-aviation/events/${event.id}`
        )

        selectedEvent.value = response.data.event || response.data

        showDetailsModal.value = true

    } catch (error) {
        console.error('Event details error:', error.response?.data || error)

        Swal.fire(
            'Error',
            'Unable to retrieve event details.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| DELETE EVENT
|--------------------------------------------------------------------------
*/

const deleteEvent = async (event) => {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Delete Event?',
        html: `
            Are you sure you want to delete
            <strong>${event.title}</strong>?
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
            `/troy-aviation/events/${event.id}`
        )

        await Swal.fire({
            icon: 'success',
            title: 'Event Deleted',
            text: 'The event was deleted successfully.',
            confirmButtonColor: '#142B4A',
        })

        router.reload({
            only: ['events', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        Swal.fire(
            'Delete Failed',
            error.response?.data?.message || 'Unable to delete this event.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| STATUS MANAGEMENT
|--------------------------------------------------------------------------
*/

const toggleStatus = async (event, newStatus) => {
    const labels = {
        published: 'Publish',
        draft: 'Return to Draft',
        archived: 'Archive',
    }

    const result = await Swal.fire({
        icon: 'question',
        title: `${labels[newStatus]} Event?`,
        text: `Are you sure you want to ${labels[newStatus].toLowerCase()} this event?`,
        showCancelButton: true,
        confirmButtonText: 'Continue',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#142B4A',
    })

    if (!result.isConfirmed) return

    try {
        await axios.patch(
            `/troy-aviation/events/${event.id}/status`,
            { status: newStatus }
        )

        await Swal.fire({
            icon: 'success',
            title: 'Status Updated',
            text: `Event is now ${newStatus}.`,
            timer: 1500,
            showConfirmButton: false,
        })

        router.reload({
            only: ['events', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        Swal.fire(
            'Error',
            error.response?.data?.message || 'Unable to update event status.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| FEATURED EVENT MANAGEMENT
|--------------------------------------------------------------------------
*/

const toggleFeatured = async (event) => {
    try {
        await axios.patch(
            `/troy-aviation/events/${event.id}/status`,
            {
                featured: !Boolean(event.featured),
            }
        )

        Swal.fire({
            icon: 'success',
            title: event.featured ? 'Feature Removed' : 'Event Featured',
            text: event.featured
                ? 'The event is no longer featured.'
                : 'The event is now featured.',
            timer: 1500,
            showConfirmButton: false,
        })

        router.reload({
            only: ['events', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        Swal.fire(
            'Error',
            error.response?.data?.message || 'Unable to update featured event.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| SEARCH AND FILTER
|--------------------------------------------------------------------------
*/

let searchTimer = null

const applyFilters = () => {
    router.get('/troy-aviation/latest-events', {
        search: search.value,
        category: filterCategory.value,
        status: filterStatus.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

const scheduleSearch = () => {
    clearTimeout(searchTimer)
    searchTimer = setTimeout(applyFilters, 400)
}

const clearFilters = () => {
    search.value = ''
    filterCategory.value = ''
    filterStatus.value = ''

    applyFilters()
}

const refreshEvents = () => {
    router.reload({
        only: ['events', 'statistics'],
        preserveScroll: true,
    })
}

/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

const changePage = (url) => {
    if (!url) return

    router.visit(url, {
        preserveScroll: true,
        preserveState: true,
    })
}

</script>

<template>
    <Head title="Events Management | Troy Aviation" />

    <MyTroyAviationLayout>
        <div class="events-page">

            <!-- HEADER -->

            <div class="page-header">
                <div>
                    <span class="page-eyebrow">
                        TROY AVIATION / MEDIA MANAGEMENT
                    </span>

                    <h1>Events Management</h1>

                    <p>
                        Create, publish and manage events displayed on your public website.
                    </p>
                </div>

                <div class="header-actions">
                    <button class="refresh-btn" @click="refreshEvents">
                        <ReloadOutlined />
                        Refresh
                    </button>

                    <button class="create-btn" @click="openCreateModal">
                        <PlusOutlined />
                        Create Event
                    </button>
                </div>
            </div>

            <!-- STATISTICS -->

            <div class="statistics-grid">

                <div class="stat-card">
                    <div class="stat-icon navy">
                        <CalendarOutlined />
                    </div>
                    <div>
                        <span>Total Events</span>
                        <h2>{{ totalEvents }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <CheckCircleOutlined />
                    </div>
                    <div>
                        <span>Published</span>
                        <h2>{{ publishedEvents }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <ClockCircleOutlined />
                    </div>
                    <div>
                        <span>Drafts</span>
                        <h2>{{ draftEvents }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">
                        <CalendarOutlined />
                    </div>
                    <div>
                        <span>Archived</span>
                        <h2>{{ archivedEvents }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon gold">
                        <StarOutlined />
                    </div>
                    <div>
                        <span>Featured</span>
                        <h2>{{ featuredEvents }}</h2>
                    </div>
                </div>

            </div>

            <!-- TABLE CARD -->

            <div class="table-card">

                <div class="table-heading">
                    <div>
                        <h2>All Events</h2>
                        <p>Manage your aviation events and activities.</p>
                    </div>

                    <span class="record-count">
                        {{ props.events?.total || 0 }} Records
                    </span>
                </div>

                <!-- FILTERS -->

                <div class="filters">

                    <div class="search-box">
                        <SearchOutlined />

                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search events..."
                            @input="scheduleSearch"
                            @keyup.enter="applyFilters"
                        />
                    </div>

                    <select
                        v-model="filterCategory"
                        @change="applyFilters"
                    >
                        <option value="">All Categories</option>
                        <option
                            v-for="category in categories"
                            :key="category"
                            :value="category"
                        >
                            {{ category }}
                        </option>
                    </select>

                    <select
                        v-model="filterStatus"
                        @change="applyFilters"
                    >
                        <option value="">All Statuses</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>

                    <button class="clear-btn" @click="clearFilters">
                        Clear
                    </button>

                </div>

                <!-- TABLE -->

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Category</th>
                                <th>Event Dates</th>
                                <th>Venue</th>
                                <th>Status</th>
                                <th>Featured</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr v-if="!eventList.length">
                                <td colspan="7" class="empty-state">
                                    <CalendarOutlined />
                                    <h3>No Events Found</h3>
                                    <p>Create your first event to get started.</p>

                                    <button class="create-btn" @click="openCreateModal">
                                        <PlusOutlined />
                                        Create Event
                                    </button>
                                </td>
                            </tr>

                            <tr
                                v-for="event in eventList"
                                :key="event.id"
                            >
                                <td>
                                    <div class="event-info">
                                        <div class="event-thumbnail">
                                            <img
                                                v-if="imageUrl(event)"
                                                :src="imageUrl(event)"
                                                :alt="event.title"
                                                @error="(e) => e.target.style.display = 'none'"
                                            />
                                            <PictureOutlined v-else />
                                        </div>

                                        <div>
                                            <strong>{{ event.title }}</strong>
                                            <small>
                                                {{ stripHtml(event.description).slice(0, 75) }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ event.category }}
                                    </span>
                                </td>

                                <td>
                                    <strong class="date-value">
                                        {{ formatDateRange(event) }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="venue-value">
                                        <EnvironmentOutlined />
                                        {{ event.venue || 'Not specified' }}
                                    </span>
                                </td>

                                <td>
                                    <span
                                        class="status-badge"
                                        :class="statusClass(event.status)"
                                    >
                                        {{ statusLabel(event.status) }}
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="featured-toggle"
                                        :class="{ active: event.featured }"
                                        @click="toggleFeatured(event)"
                                        :title="event.featured ? 'Remove Featured' : 'Feature Event'"
                                    >
                                        <StarOutlined />
                                    </button>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <button
                                            class="action-btn view"
                                            title="View"
                                            @click="viewEvent(event)"
                                        >
                                            <EyeOutlined />
                                        </button>

                                        <button
                                            class="action-btn edit"
                                            title="Edit"
                                            @click="openEditModal(event)"
                                        >
                                            <EditOutlined />
                                        </button>

                                        <button
                                            v-if="event.status !== 'published'"
                                            class="action-btn publish"
                                            title="Publish"
                                            @click="toggleStatus(event, 'published')"
                                        >
                                            <CheckCircleOutlined />
                                        </button>

                                        <button
                                            v-if="event.status === 'published'"
                                            class="action-btn draft"
                                            title="Return to Draft"
                                            @click="toggleStatus(event, 'draft')"
                                        >
                                            <ClockCircleOutlined />
                                        </button>

                                        <button
                                            v-if="event.status !== 'archived'"
                                            class="action-btn archive"
                                            title="Archive"
                                            @click="toggleStatus(event, 'archived')"
                                        >
                                            <CalendarOutlined />
                                        </button>

                                        <button
                                            class="action-btn delete"
                                            title="Delete"
                                            @click="deleteEvent(event)"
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

                <div
                    v-if="props.events?.links?.length > 3"
                    class="pagination"
                >
                    <button
                        v-for="(link, index) in props.events.links"
                        :key="index"
                        :disabled="!link.url"
                        :class="{ active: link.active }"
                        @click="changePage(link.url)"
                        v-html="link.label"
                    />
                </div>

            </div>

            <!-- =====================================================
                 CREATE / EDIT MODAL
            ====================================================== -->

            <div
                v-if="showFormModal"
                class="modal-overlay"
                @click.self="closeFormModal"
            >
                <div class="modal-container">

                    <div class="modal-header">
                        <div>
                            <h2>
                                {{ editingEvent ? 'Edit Event' : 'Create New Event' }}
                            </h2>

                            <p>
                                Provide the information for this event.
                            </p>
                        </div>

                        <button
                            class="close-btn"
                            @click="closeFormModal"
                            :disabled="saving"
                        >
                            <CloseOutlined />
                        </button>
                    </div>

                    <form @submit.prevent="saveEvent">

                        <div class="modal-body">

                            <!-- IMAGE -->

                            <div class="form-section">
                                <h3>Featured Image</h3>

                                <div class="image-upload-area">

                                    <div
                                        v-if="imagePreview"
                                        class="image-preview"
                                    >
                                        <img :src="imagePreview" alt="Event preview" />

                                        <button
                                            type="button"
                                            class="remove-image"
                                            @click="removeSelectedImage"
                                        >
                                            <CloseOutlined />
                                        </button>
                                    </div>

                                    <label
                                        v-else
                                        class="upload-placeholder"
                                        for="event-image"
                                    >
                                        <CloudUploadOutlined />
                                        <strong>Upload Event Image</strong>
                                        <span>JPG, PNG or WEBP (Maximum 5MB)</span>
                                    </label>

                                    <input
                                        id="event-image"
                                        ref="imageInput"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        @change="selectImage"
                                        hidden
                                    />

                                    <button
                                        v-if="imagePreview"
                                        type="button"
                                        class="change-image"
                                        @click="imageInput?.click()"
                                    >
                                        Change Image
                                    </button>
                                </div>

                                <small class="error-text">
                                    {{ form.errors.featured_image }}
                                </small>
                            </div>

                            <!-- BASIC INFORMATION -->

                            <div class="form-section">
                                <h3>Event Information</h3>

                                <div class="form-grid">

                                    <div class="form-group full">
                                        <label>Event Title *</label>
                                        <input
                                            v-model="form.title"
                                            type="text"
                                            placeholder="Enter event title"
                                        />
                                        <small class="error-text">
                                            {{ form.errors.title }}
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label>Category *</label>
                                        <select v-model="form.category">
                                            <option value="">Select Category</option>
                                            <option
                                                v-for="category in categories"
                                                :key="category"
                                                :value="category"
                                            >
                                                {{ category }}
                                            </option>
                                        </select>
                                        <small class="error-text">
                                            {{ form.errors.category }}
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label>Venue *</label>
                                        <input
                                            v-model="form.venue"
                                            type="text"
                                            placeholder="e.g. Lusaka, Zambia"
                                        />
                                        <small class="error-text">
                                            {{ form.errors.venue }}
                                        </small>
                                    </div>

                                    <div class="form-group full">
                                        <label>Event Description *</label>
                                        <textarea
                                            v-model="form.description"
                                            rows="5"
                                            placeholder="Describe the event..."
                                        />
                                        <small class="error-text">
                                            {{ form.errors.description }}
                                        </small>
                                    </div>

                                </div>
                            </div>

                            <!-- DATE AND TIME -->

                            <div class="form-section">
                                <h3>Event Schedule</h3>

                                <div class="form-grid">

                                    <div class="form-group">
                                        <label>Start Date *</label>
                                        <input
                                            v-model="form.start_date"
                                            type="date"
                                        />
                                        <small class="error-text">
                                            {{ form.errors.start_date }}
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label>End Date *</label>
                                        <input
                                            v-model="form.end_date"
                                            type="date"
                                            :min="form.start_date"
                                        />
                                        <small class="error-text">
                                            {{ form.errors.end_date }}
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label>Start Time</label>
                                        <input
                                            v-model="form.start_time"
                                            type="time"
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label>End Time</label>
                                        <input
                                            v-model="form.end_time"
                                            type="time"
                                        />
                                    </div>

                                </div>
                            </div>

                            <!-- REGISTRATION -->

                            <div class="form-section">
                                <h3>Registration Information</h3>

                                <div class="form-grid">

                                    <div class="form-group full">
                                        <label>Registration URL</label>
                                        <input
                                            v-model="form.registration_url"
                                            type="url"
                                            placeholder="https://example.com/register"
                                        />
                                        <small class="error-text">
                                            {{ form.errors.registration_url }}
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label>Action Button Label</label>
                                        <input
                                            v-model="form.action_label"
                                            type="text"
                                            placeholder="Register Now"
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label>Display Order</label>
                                        <input
                                            v-model.number="form.sort_order"
                                            type="number"
                                            min="0"
                                        />
                                    </div>

                                </div>
                            </div>

                            <!-- PUBLICATION -->

                            <div class="form-section">
                                <h3>Publication Settings</h3>

                                <div class="form-grid">

                                    <div class="form-group">
                                        <label>Event Status</label>

                                        <select v-model="form.status">
                                            <option value="draft">Draft</option>
                                            <option value="published">Published</option>
                                            <option value="archived">Archived</option>
                                        </select>

                                        <small class="error-text">
                                            {{ form.errors.status }}
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label>Publication Date</label>

                                        <input
                                            v-model="form.published_at"
                                            type="date"
                                        />
                                    </div>

                                    <div class="form-group full checkbox-group">
                                        <label>
                                            <input
                                                v-model="form.featured"
                                                type="checkbox"
                                            />
                                            <span>
                                                Feature this event on the website
                                            </span>
                                        </label>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <!-- FOOTER -->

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
                                {{ saving
                                    ? 'Saving...'
                                    : editingEvent
                                        ? 'Update Event'
                                        : 'Create Event'
                                }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- =====================================================
                 VIEW EVENT MODAL
            ====================================================== -->

            <div
                v-if="showDetailsModal && selectedEvent"
                class="modal-overlay"
                @click.self="closeDetailsModal"
            >
                <div class="modal-container details-modal">

                    <div class="modal-header">
                        <div>
                            <h2>Event Details</h2>
                            <p>Complete event information.</p>
                        </div>

                        <button class="close-btn" @click="closeDetailsModal">
                            <CloseOutlined />
                        </button>
                    </div>

                    <div class="details-body">

                        <img
                            v-if="imageUrl(selectedEvent)"
                            :src="imageUrl(selectedEvent)"
                            class="details-image"
                            :alt="selectedEvent.title"
                        />

                        <div class="details-title">
                            <span class="category-badge">
                                {{ selectedEvent.category }}
                            </span>

                            <span
                                class="status-badge"
                                :class="statusClass(selectedEvent.status)"
                            >
                                {{ statusLabel(selectedEvent.status) }}
                            </span>

                            <span v-if="selectedEvent.featured" class="featured-label">
                                <StarOutlined /> Featured
                            </span>

                            <h2>{{ selectedEvent.title }}</h2>
                            <p>{{ selectedEvent.description }}</p>
                        </div>

                        <div class="details-grid">

                            <div>
                                <span>Event Dates</span>
                                <strong>
                                    {{ formatDateRange(selectedEvent) }}
                                </strong>
                            </div>

                            <div>
                                <span>Event Status</span>
                                <strong>
                                    {{ getEventStatus(selectedEvent) }}
                                </strong>
                            </div>

                            <div>
                                <span>Start Time</span>
                                <strong>{{ selectedEvent.start_time || 'Not specified' }}</strong>
                            </div>

                            <div>
                                <span>End Time</span>
                                <strong>{{ selectedEvent.end_time || 'Not specified' }}</strong>
                            </div>

                            <div>
                                <span>Venue</span>
                                <strong>{{ selectedEvent.venue || 'Not specified' }}</strong>
                            </div>

                            <div>
                                <span>Published Date</span>
                                <strong>
                                    {{ formatDate(selectedEvent.published_at) }}
                                </strong>
                            </div>

                        </div>

                        <div class="registration-detail">
                            <span>Registration URL</span>
                            <a
                                v-if="selectedEvent.registration_url"
                                :href="selectedEvent.registration_url"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ selectedEvent.registration_url }}
                            </a>
                            <strong v-else>Not provided</strong>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="cancel-btn" @click="closeDetailsModal">
                            Close
                        </button>

                        <button
                            class="submit-btn"
                            @click="closeDetailsModal(); openEditModal(selectedEvent)"
                        >
                            <EditOutlined />
                            Edit Event
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.events-page {
    padding: 10px;
    width: 100%;
    color: #142B4A;
}

/* HEADER */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 27px;
}

.page-eyebrow {
    color: #A98435;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.page-header h1 {
    margin: 8px 0 5px;
    font-size: 27px;
    font-weight: 750;
    color: #142B4A;
}

.page-header p {
    margin: 0;
    color: #7A8493;
    font-size: 13px;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.create-btn,
.refresh-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 17px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.create-btn {
    color: white;
    background: #142B4A;
    border: 1px solid #142B4A;
}

.refresh-btn {
    color: #142B4A;
    background: white;
    border: 1px solid #DCE2E9;
}

/* STATISTICS */

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px 16px;
    background: white;
    border: 1px solid #E9EDF2;
    border-radius: 8px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.stat-icon.navy { background: #EAF0F8; color: #142B4A; }
.stat-icon.green { background: #E7F7ED; color: #159451; }
.stat-icon.orange { background: #FFF3E4; color: #D98524; }
.stat-icon.red { background: #FCEAEA; color: #C84C4C; }
.stat-icon.gold { background: #FBF4E3; color: #B38B35; }

.stat-card span {
    color: #7C8796;
    font-size: 11px;
}

.stat-card h2 {
    margin: 5px 0 0;
    color: #142B4A;
    font-size: 23px;
    font-weight: 750;
}

/* TABLE */

.table-card {
    background: white;
    border: 1px solid #E8EDF2;
    border-radius: 9px;
    overflow: hidden;
}

.table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 21px 23px;
    border-bottom: 1px solid #EDF0F4;
}

.table-heading h2 {
    margin: 0;
    font-size: 16px;
}

.table-heading p {
    margin: 5px 0 0;
    color: #84909E;
    font-size: 12px;
}

.record-count {
    color: #64748B;
    font-size: 11px;
    background: #F1F4F8;
    padding: 7px 11px;
    border-radius: 20px;
}

.filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding: 17px 22px;
    border-bottom: 1px solid #EDF0F4;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 9px;
    flex: 1;
    min-width: 180px;
    padding: 0 12px;
    border: 1px solid #E0E5EB;
    border-radius: 5px;
    color: #8993A0;
}

.search-box input {
    width: 100%;
    padding: 10px 0;
    border: 0;
    outline: none;
    font-size: 12px;
}

.filters select {
    min-width: 145px;
    padding: 10px;
    border: 1px solid #E0E5EB;
    border-radius: 5px;
    background: white;
    color: #465368;
    font-size: 12px;
}

.clear-btn {
    padding: 9px 14px;
    background: #F4F6F8;
    border: 1px solid #E0E5EB;
    border-radius: 5px;
    color: #536174;
    cursor: pointer;
    font-size: 11px;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
    text-align: left;
}

thead {
    background: #F8FAFC;
}

th {
    padding: 14px 13px;
    color: #64748B;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .6px;
    white-space: nowrap;
}

td {
    padding: 13px;
    border-top: 1px solid #EDF0F4;
    color: #465368;
    font-size: 12px;
}

.event-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 240px;
}

.event-info strong {
    display: block;
    color: #25364E;
    font-size: 12px;
    max-width: 230px;
}

.event-info small {
    display: block;
    margin-top: 5px;
    color: #8A95A3;
    font-size: 10px;
    max-width: 230px;
}

.event-thumbnail {
    width: 58px;
    height: 48px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #EDF1F5;
    border-radius: 5px;
    color: #8794A4;
    font-size: 20px;
}

.event-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.category-badge {
    display: inline-block;
    padding: 6px 9px;
    background: #EEF3F9;
    color: #385474;
    border-radius: 4px;
    font-size: 10px;
}

.date-value {
    white-space: nowrap;
    font-size: 11px;
}

.venue-value {
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.status-badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
}

.status-badge.published {
    background: #E7F7ED;
    color: #16844B;
}

.status-badge.draft {
    background: #FFF4E5;
    color: #B7791F;
}

.status-badge.archived {
    background: #F0F1F3;
    color: #667085;
}

.featured-toggle {
    border: 0;
    background: transparent;
    color: #B8C0CA;
    font-size: 18px;
    cursor: pointer;
}

.featured-toggle.active {
    color: #C49A3A;
}

.action-buttons {
    display: flex;
    gap: 5px;
}

.action-btn {
    width: 29px;
    height: 29px;
    border: 0;
    border-radius: 4px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    font-size: 13px;
}

.action-btn.view { background: #EAF1FB; color: #3165A4; }
.action-btn.edit { background: #FFF4E5; color: #B7791F; }
.action-btn.publish { background: #E7F7ED; color: #16844B; }
.action-btn.draft { background: #FFF4E5; color: #B7791F; }
.action-btn.archive { background: #F0F1F3; color: #667085; }
.action-btn.delete { background: #FCEAEA; color: #C33C3C; }

.empty-state {
    text-align: center;
    padding: 65px 20px;
    color: #8994A3;
}

.empty-state > span {
    font-size: 32px;
}

.empty-state h3 {
    color: #26364D;
    margin: 12px 0 5px;
}

.empty-state p {
    margin-bottom: 18px;
}

/* PAGINATION */

.pagination {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 5px;
    padding: 17px 22px;
    border-top: 1px solid #EDF0F4;
}

.pagination button {
    min-width: 33px;
    padding: 8px;
    border: 1px solid #E1E6EC;
    background: white;
    border-radius: 4px;
    color: #536174;
    cursor: pointer;
    font-size: 11px;
}

.pagination button.active {
    background: #142B4A;
    color: white;
    border-color: #142B4A;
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
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(5, 18, 35, .67);
    backdrop-filter: blur(3px);
}

.modal-container {
    width: min(800px, 100%);
    max-height: 92vh;
    overflow-y: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 20px 70px rgba(0,0,0,.2);
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 21px 25px;
    border-bottom: 1px solid #E9EDF2;
}

.modal-header h2 {
    margin: 0;
    color: #142B4A;
    font-size: 18px;
}

.modal-header p {
    margin: 5px 0 0;
    color: #84909E;
    font-size: 11px;
}

.close-btn {
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 5px;
    background: #F2F4F7;
    color: #526174;
    cursor: pointer;
}

.modal-body {
    padding: 22px 25px;
}

.form-section {
    margin-bottom: 27px;
}

.form-section h3 {
    margin: 0 0 17px;
    padding-bottom: 10px;
    border-bottom: 1px solid #EDF0F4;
    color: #243750;
    font-size: 13px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group > label {
    color: #465368;
    font-size: 11px;
    font-weight: 700;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #DDE3EA;
    border-radius: 5px;
    outline: none;
    color: #344054;
    background: white;
    font-family: inherit;
    font-size: 12px;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #42658E;
    box-shadow: 0 0 0 2px rgba(66,101,142,.08);
}

.form-group textarea {
    resize: vertical;
}

.error-text {
    color: #D04444;
    font-size: 10px;
}

.checkbox-group label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    color: #465368;
    font-size: 12px;
}

.checkbox-group input {
    width: 16px;
    height: 16px;
}

/* IMAGE UPLOAD */

.image-upload-area {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
}

.upload-placeholder {
    width: 100%;
    min-height: 130px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 9px;
    border: 2px dashed #D7DFE8;
    border-radius: 7px;
    background: #F9FBFD;
    color: #758397;
    cursor: pointer;
}

.upload-placeholder > span {
    font-size: 10px;
}

.upload-placeholder > strong {
    color: #344760;
    font-size: 12px;
}

.upload-placeholder > span:first-child {
    font-size: 25px;
}

.image-preview {
    position: relative;
    width: 220px;
    height: 125px;
    overflow: hidden;
    border-radius: 7px;
    background: #F0F2F5;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-image {
    position: absolute;
    top: 7px;
    right: 7px;
    width: 27px;
    height: 27px;
    border: 0;
    border-radius: 50%;
    background: #B42318;
    color: white;
    cursor: pointer;
}

.change-image {
    padding: 8px 12px;
    border: 1px solid #DDE3EA;
    background: white;
    border-radius: 4px;
    color: #344760;
    cursor: pointer;
    font-size: 11px;
}

/* MODAL FOOTER */

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 17px 25px;
    border-top: 1px solid #E9EDF2;
    background: #FBFCFD;
}

.cancel-btn,
.submit-btn {
    padding: 10px 17px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.cancel-btn {
    background: white;
    border: 1px solid #DDE3EA;
    color: #526174;
}

.submit-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #142B4A;
    border: 1px solid #142B4A;
    color: white;
}

.submit-btn:disabled,
.cancel-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

/* DETAILS */

.details-modal {
    width: min(720px, 100%);
}

.details-body {
    padding: 23px 25px;
}

.details-image {
    width: 100%;
    max-height: 270px;
    object-fit: cover;
    border-radius: 7px;
    margin-bottom: 20px;
}

.details-title h2 {
    margin: 15px 0 9px;
    color: #142B4A;
    font-size: 21px;
}

.details-title p {
    color: #667085;
    font-size: 12px;
    line-height: 1.8;
    white-space: pre-line;
}

.featured-label {
    margin-left: 10px;
    color: #B38B35;
    font-size: 11px;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
    padding: 20px 0;
    margin-top: 15px;
    border-top: 1px solid #E9EDF2;
    border-bottom: 1px solid #E9EDF2;
}

.details-grid div,
.registration-detail {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.details-grid span,
.registration-detail span {
    color: #84909E;
    font-size: 10px;
}

.details-grid strong,
.registration-detail strong {
    color: #344760;
    font-size: 12px;
}

.registration-detail {
    margin-top: 18px;
}

.registration-detail a {
    color: #3165A4;
    font-size: 12px;
    overflow-wrap: anywhere;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .statistics-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 700px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions {
        width: 100%;
    }

    .statistics-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .filters {
        flex-direction: column;
    }

    .search-box,
    .filters select {
        width: 100%;
        box-sizing: border-box;
    }

    .modal-overlay {
        padding: 8px;
    }

    .modal-container {
        max-height: 96vh;
    }

    .modal-header,
    .modal-body,
    .details-body,
    .modal-footer {
        padding-left: 16px;
        padding-right: 16px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }
}

@media (max-width: 420px) {
    .statistics-grid {
        grid-template-columns: 1fr;
    }

    .details-grid {
        grid-template-columns: 1fr;
    }

    .header-actions {
        flex-direction: column;
    }
}
</style>
