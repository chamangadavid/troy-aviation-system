
<!-- resources/js/Pages/MyTroy-Aviation/Products/Charter/Index.vue -->
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { computed, reactive, ref, watch, onBeforeUnmount } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

import {
    ReloadOutlined,
    SearchOutlined,
    EyeOutlined,
    DeleteOutlined,
    CloseOutlined,
    FileTextOutlined,
    UserOutlined,
    InboxOutlined,
    CheckCircleOutlined,
    ClockCircleOutlined,
    DollarOutlined,
    SendOutlined,
    CalendarOutlined,
    EnvironmentOutlined,
    PhoneOutlined,
    MailOutlined,
    EditOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    charters: {
        type: Object,
        default: () => ({
            data: [],
            links: [],
            current_page: 1,
            last_page: 1,
            total: 0,
        }),
    },

    filters: {
        type: Object,
        default: () => ({
            search: '',
            charter_type: '',
            status: '',
        }),
    },

    statistics: {
        type: Object,
        default: () => ({
            total: 0,
            pending: 0,
            reviewing: 0,
            quoted: 0,
            confirmed: 0,
            rejected: 0,
        }),
    },
})

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const search = ref(props.filters.search || '')
const typeFilter = ref(props.filters.charter_type || '')
const statusFilter = ref(props.filters.status || '')

const selectedCharter = ref(null)

const showDetails = ref(false)
const showQuotation = ref(false)

const loadingDetails = ref(false)
const savingQuotation = ref(false)

const quotation = reactive({
    quotation_amount: '',
    quotation_currency: 'ZMW',
    quotation_valid_until: '',
    quotation_notes: '',
})

let searchTimer = null

const charterList = computed(() => props.charters?.data || [])

const totalCharters = computed(() =>
    props.statistics?.total ?? props.charters?.total ?? 0
)

/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/

const applyFilters = () => {
    router.get('/troy-aviation/charters', {
        search: search.value,
        charter_type: typeFilter.value,
        status: statusFilter.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

watch(search, () => {
    clearTimeout(searchTimer)
    searchTimer = setTimeout(applyFilters, 400)
})

watch([typeFilter, statusFilter], applyFilters)

onBeforeUnmount(() => {
    clearTimeout(searchTimer)
})

const clearFilters = () => {
    search.value = ''
    typeFilter.value = ''
    statusFilter.value = ''
}

const refreshCharters = () => {
    router.reload({
        only: ['charters', 'statistics'],
        preserveScroll: true,
    })
}

/*
|--------------------------------------------------------------------------
| FORMATTERS
|--------------------------------------------------------------------------
*/

const formatDate = (date) => {
    if (!date) return '—'

    return new Date(String(date).substring(0, 10) + 'T00:00:00')
        .toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        })
}

const formatDateTime = (date) => {
    if (!date) return '—'

    return new Date(date).toLocaleString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}

const formatAmount = (charter) => {
    if (!charter?.quotation_amount) return 'Not quoted'

    return `${charter.quotation_currency || 'ZMW'} ${
        Number(charter.quotation_amount).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        })
    }`
}

const typeLabel = (charter) => {
    return charter.charter_type === 'cargo'
        ? 'Cargo Charter'
        : 'Passenger Charter'
}

const statusLabel = (status) => ({
    pending: 'Pending',
    reviewing: 'Under Review',
    quoted: 'Quoted',
    confirmed: 'Confirmed',
    rejected: 'Rejected',
    cancelled: 'Cancelled',
}[status] || status)

const statusClass = (status) => ({
    pending: 'status-pending',
    reviewing: 'status-reviewing',
    quoted: 'status-quoted',
    confirmed: 'status-confirmed',
    rejected: 'status-rejected',
    cancelled: 'status-cancelled',
}[status] || 'status-pending')

/*
|--------------------------------------------------------------------------
| VIEW CHARTER DETAILS
|--------------------------------------------------------------------------
*/

const openCharter = async (charter) => {
    showDetails.value = true
    loadingDetails.value = true
    selectedCharter.value = null

    try {
        const response = await axios.get(
            `/troy-aviation/charters/${charter.id}`
        )

        selectedCharter.value = response.data.charter
    } catch (error) {
        showDetails.value = false

        Swal.fire({
            icon: 'error',
            title: 'Unable to Load Request',
            text: error.response?.data?.message ||
                'Unable to retrieve charter details.',
            confirmButtonColor: '#142B4A',
        })
    } finally {
        loadingDetails.value = false
    }
}

const closeDetails = () => {
    showDetails.value = false
    selectedCharter.value = null
}

/*
|--------------------------------------------------------------------------
| STATUS MANAGEMENT
|--------------------------------------------------------------------------
*/

const updateStatus = async (charter, newStatus) => {
    const labels = {
        pending: 'Pending',
        reviewing: 'Under Review',
        confirmed: 'Confirmed',
        rejected: 'Rejected',
        cancelled: 'Cancelled',
    }

    if (!labels[newStatus]) return

    const confirmation = await Swal.fire({
        icon: newStatus === 'rejected' ? 'warning' : 'question',
        title: 'Update Charter Status?',
        html: `
            <p>Update request</p>
            <strong>${charter.request_reference}</strong>
            <p>New status: <strong>${labels[newStatus]}</strong></p>
        `,
        showCancelButton: true,
        confirmButtonText: 'Yes, Update',
        cancelButtonText: 'Cancel',
        confirmButtonColor:
            newStatus === 'rejected' ? '#dc2626' : '#142B4A',
        reverseButtons: true,
    })

    if (!confirmation.isConfirmed) return

    try {
        const response = await axios.put(
            `/troy-aviation/charters/${charter.id}/status`,
            { status: newStatus }
        )

        const updated = response.data.charter

        if (selectedCharter.value?.id === charter.id && updated) {
            selectedCharter.value = updated
        }

        await Swal.fire({
            icon: 'success',
            title: 'Status Updated',
            text: response.data.message ||
                `Charter request is now ${labels[newStatus]}.`,
            confirmButtonColor: '#142B4A',
        })

        refreshCharters()
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Update Failed',
            text: error.response?.data?.message ||
                'Unable to update charter status.',
            confirmButtonColor: '#142B4A',
        })
    }
}

/*
|--------------------------------------------------------------------------
| QUOTATION
|--------------------------------------------------------------------------
*/

const openQuotation = (charter) => {
    selectedCharter.value = charter

    Object.assign(quotation, {
        quotation_amount: charter.quotation_amount || '',
        quotation_currency: charter.quotation_currency || 'ZMW',
        quotation_valid_until: charter.quotation_valid_until
            ? String(charter.quotation_valid_until).substring(0, 10)
            : '',
        quotation_notes: charter.quotation_notes || '',
    })

    showDetails.value = false
    showQuotation.value = true
}

const closeQuotation = () => {
    if (savingQuotation.value) return
    showQuotation.value = false
}

const issueQuotation = async () => {
    if (!selectedCharter.value || savingQuotation.value) return

    if (
        !quotation.quotation_amount ||
        Number(quotation.quotation_amount) <= 0
    ) {
        Swal.fire({
            icon: 'warning',
            title: 'Quotation Amount Required',
            text: 'Enter a valid quotation amount.',
            confirmButtonColor: '#142B4A',
        })
        return
    }

    if (!quotation.quotation_valid_until) {
        Swal.fire({
            icon: 'warning',
            title: 'Validity Date Required',
            text: 'Please select a quotation expiry date.',
            confirmButtonColor: '#142B4A',
        })
        return
    }

    const confirmation = await Swal.fire({
        icon: 'question',
        title: 'Issue Charter Quotation?',
        html: `
            <p>Quotation for</p>
            <strong>${selectedCharter.value.request_reference}</strong>
            <h3 style="margin-top:15px">
                ${quotation.quotation_currency}
                ${Number(quotation.quotation_amount).toLocaleString()}
            </h3>
            <p>The quotation will be saved and sent to the customer by email.</p>
        `,
        showCancelButton: true,
        confirmButtonText: 'Issue Quotation',
        cancelButtonText: 'Review',
        confirmButtonColor: '#142B4A',
    })

    if (!confirmation.isConfirmed) return

    savingQuotation.value = true

    try {
        const response = await axios.post(
            `/troy-aviation/charters/${selectedCharter.value.id}/quotation`,
            quotation
        )

        const updated = response.data.charter

        if (updated) {
            selectedCharter.value = updated
        }

        showQuotation.value = false

        await Swal.fire({
            icon: response.data.email_sent ? 'success' : 'warning',
            title: response.data.email_sent
                ? 'Quotation Issued'
                : 'Quotation Saved',
            text: response.data.message ||
                'Quotation processing completed.',
            confirmButtonColor: '#142B4A',
        })

        refreshCharters()
    } catch (error) {
        if (error.response?.status === 422) {
            const messages = Object.values(
                error.response.data.errors || {}
            ).flat()

            Swal.fire({
                icon: 'warning',
                title: 'Check Quotation Details',
                text: messages.join('\n'),
                confirmButtonColor: '#142B4A',
            })
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Quotation Failed',
                text: error.response?.data?.message ||
                    'Unable to issue quotation.',
                confirmButtonColor: '#142B4A',
            })
        }
    } finally {
        savingQuotation.value = false
    }
}

/*
|--------------------------------------------------------------------------
| DELETE CHARTER REQUEST
|--------------------------------------------------------------------------
*/

const deleteCharter = async (charter) => {
    const confirmation = await Swal.fire({
        icon: 'warning',
        title: 'Delete Charter Request?',
        html: `
            <p>Are you sure you want to delete:</p>
            <strong>${charter.request_reference}</strong>
            <p style="color:#b42318;margin-top:10px">
                This action cannot be undone.
            </p>
        `,
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        reverseButtons: true,
    })

    if (!confirmation.isConfirmed) return

    router.delete(
        `/troy-aviation/charters/${charter.id}`,
        {
            preserveScroll: true,

            onSuccess: () => {
                if (selectedCharter.value?.id === charter.id) {
                    closeDetails()
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Request Deleted',
                    text: 'The charter request was deleted successfully.',
                    confirmButtonColor: '#142B4A',
                })
            },

            onError: () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Delete Failed',
                    text: 'Unable to delete the charter request.',
                    confirmButtonColor: '#142B4A',
                })
            },
        }
    )
}

/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

const pageLink = (url) => {
    if (!url) return

    router.visit(url, {
        preserveScroll: true,
        preserveState: true,
    })
}

</script>

<template>
    <Head title="Charter Management | Troy Aviation" />

    <MyTroyAviationLayout>
        <div class="charter-page">

            <!-- PAGE HEADER -->

            <div class="page-header">
                <div>
                    <span class="page-eyebrow">
                        TROY AVIATION / OPERATIONS
                    </span>

                    <h1>Charter Management</h1>

                    <p>
                        Manage passenger and cargo charter requests,
                        quotations and customer bookings.
                    </p>
                </div>

                <button class="refresh-button" @click="refreshCharters">
                    <ReloadOutlined />
                    Refresh
                </button>
            </div>

            <!-- STATISTICS -->

            <div class="statistics-grid">
                <div class="stat-card">
                    <div class="stat-icon navy">
                        <FileTextOutlined />
                    </div>
                    <div>
                        <span>Total Requests</span>
                        <h2>{{ totalCharters }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <ClockCircleOutlined />
                    </div>
                    <div>
                        <span>Pending</span>
                        <h2>{{ statistics.pending || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon blue">
                        <EditOutlined />
                    </div>
                    <div>
                        <span>Under Review</span>
                        <h2>{{ statistics.reviewing || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon gold">
                        <DollarOutlined />
                    </div>
                    <div>
                        <span>Quoted</span>
                        <h2>{{ statistics.quoted || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <CheckCircleOutlined />
                    </div>
                    <div>
                        <span>Confirmed</span>
                        <h2>{{ statistics.confirmed || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">
                        <CloseOutlined />
                    </div>
                    <div>
                        <span>Rejected</span>
                        <h2>{{ statistics.rejected || 0 }}</h2>
                    </div>
                </div>
            </div>

            <!-- MAIN CONTENT -->

            <div class="content-card">

                <div class="content-heading">
                    <div>
                        <h2>Charter Requests</h2>
                        <p>Review and process incoming charter requests.</p>
                    </div>

                    <span class="total-badge">
                        {{ totalCharters }} Requests
                    </span>
                </div>

                <!-- FILTERS -->

                <div class="filter-area">
                    <div class="search-input">
                        <SearchOutlined />
                        <input
                            v-model="search"
                            placeholder="Search reference, customer, email..."
                        />
                    </div>

                    <select v-model="typeFilter">
                        <option value="">All Charter Types</option>
                        <option value="passenger">Passenger Charter</option>
                        <option value="cargo">Cargo Charter</option>
                    </select>

                    <select v-model="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="reviewing">Under Review</option>
                        <option value="quoted">Quoted</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="rejected">Rejected</option>
                        <option value="cancelled">Cancelled</option>
                    </select>

                    <button class="clear-button" @click="clearFilters">
                        Clear
                    </button>
                </div>

                <!-- TABLE -->

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>REFERENCE</th>
                                <th>CHARTER TYPE</th>
                                <th>CUSTOMER</th>
                                <th>ROUTE</th>
                                <th>DEPARTURE</th>
                                <th>QUOTATION</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="charter in charterList"
                                :key="charter.id"
                            >
                                <td>
                                    <strong class="reference">
                                        {{ charter.request_reference }}
                                    </strong>
                                    <small>
                                        {{ formatDate(charter.created_at) }}
                                    </small>
                                </td>

                                <td>
                                    <span
                                        class="type-badge"
                                        :class="charter.charter_type"
                                    >
                                        <UserOutlined
                                            v-if="charter.charter_type === 'passenger'"
                                        />
                                        <InboxOutlined v-else />
                                        {{ typeLabel(charter) }}
                                    </span>
                                </td>

                                <td>
                                    <strong>{{ charter.full_name }}</strong>
                                    <small>{{ charter.email }}</small>
                                </td>

                                <td>
                                    <div class="route-cell">
                                        <span>{{ charter.departure_location }}</span>
                                        <span class="route-arrow">↓</span>
                                        <span>{{ charter.destination_location }}</span>
                                    </div>
                                </td>

                                <td>
                                    {{ formatDate(charter.departure_date) }}
                                </td>

                                <td>
                                    <strong>
                                        {{ formatAmount(charter) }}
                                    </strong>
                                </td>

                                <td>
                                    <span
                                        class="status-badge"
                                        :class="statusClass(charter.status)"
                                    >
                                        {{ statusLabel(charter.status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <button
                                            class="action-button view"
                                            title="View details"
                                            @click="openCharter(charter)"
                                        >
                                            <EyeOutlined />
                                        </button>

                                        <button
                                            class="action-button quote"
                                            title="Issue quotation"
                                            @click="openQuotation(charter)"
                                        >
                                            <DollarOutlined />
                                        </button>

                                        <button
                                            class="action-button delete"
                                            title="Delete request"
                                            @click="deleteCharter(charter)"
                                        >
                                            <DeleteOutlined />
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="!charterList.length">
                                <td colspan="8">
                                    <div class="empty-state">
                                        <InboxOutlined />
                                        <h3>No Charter Requests Found</h3>
                                        <p>
                                            There are currently no requests
                                            matching your filters.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->

                <div class="pagination-area" v-if="charters.links?.length">
                    <span>
                        Showing {{ charters.from || 0 }} -
                        {{ charters.to || 0 }} of {{ charters.total || 0 }}
                    </span>

                    <div class="pagination-buttons">
                        <button
                            v-for="(link, index) in charters.links"
                            :key="index"
                            :disabled="!link.url"
                            :class="{ active: link.active }"
                            @click="pageLink(link.url)"
                            v-html="link.label"
                        />
                    </div>
                </div>

            </div>

            <!-- DETAILS MODAL -->

            <div
                v-if="showDetails"
                class="modal-overlay"
                @click.self="closeDetails"
            >
                <div class="details-modal">

                    <div class="modal-header">
                        <div>
                            <span class="page-eyebrow">
                                CHARTER REQUEST DETAILS
                            </span>
                            <h2>
                                {{ selectedCharter?.request_reference || 'Loading...' }}
                            </h2>
                        </div>

                        <button class="close-button" @click="closeDetails">
                            <CloseOutlined />
                        </button>
                    </div>

                    <div v-if="loadingDetails" class="loading-state">
                        Loading charter details...
                    </div>

                    <div v-else-if="selectedCharter" class="modal-body">

                        <!-- REQUEST SUMMARY -->

                        <div class="detail-summary">
                            <div>
                                <span>Charter Type</span>
                                <strong>
                                    {{ typeLabel(selectedCharter) }}
                                </strong>
                            </div>

                            <div>
                                <span>Request Status</span>
                                <span
                                    class="status-badge"
                                    :class="statusClass(selectedCharter.status)"
                                >
                                    {{ statusLabel(selectedCharter.status) }}
                                </span>
                            </div>

                            <div>
                                <span>Submitted</span>
                                <strong>
                                    {{ formatDateTime(selectedCharter.created_at) }}
                                </strong>
                            </div>
                        </div>

                        <!-- ROUTE INFORMATION -->

                        <div class="detail-section">
                            <h3>
                                <EnvironmentOutlined />
                                Flight / Movement Information
                            </h3>

                            <div class="detail-grid">
                                <div>
                                    <label>Departure Location</label>
                                    <strong>{{ selectedCharter.departure_location }}</strong>
                                </div>

                                <div>
                                    <label>Destination</label>
                                    <strong>{{ selectedCharter.destination_location }}</strong>
                                </div>

                                <div>
                                    <label>Departure Date</label>
                                    <strong>{{ formatDate(selectedCharter.departure_date) }}</strong>
                                </div>

                                <div>
                                    <label>Return Date</label>
                                    <strong>{{ formatDate(selectedCharter.return_date) }}</strong>
                                </div>

                                <div>
                                    <label>Trip Type</label>
                                    <strong>{{ selectedCharter.trip_type || '—' }}</strong>
                                </div>

                                <div>
                                    <label>Preferred Aircraft</label>
                                    <strong>{{ selectedCharter.preferred_aircraft || 'Not specified' }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- PASSENGER DETAILS -->

                        <div
                            v-if="selectedCharter.charter_type === 'passenger'"
                            class="detail-section"
                        >
                            <h3>
                                <UserOutlined />
                                Passenger Information
                            </h3>

                            <div class="detail-grid">
                                <div>
                                    <label>Number of Passengers</label>
                                    <strong>
                                        {{ selectedCharter.passenger_count || 0 }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        <!-- CARGO DETAILS -->

                        <div
                            v-if="selectedCharter.charter_type === 'cargo'"
                            class="detail-section"
                        >
                            <h3>
                                <InboxOutlined />
                                Cargo Information
                            </h3>

                            <div class="detail-grid">
                                <div>
                                    <label>Cargo Description</label>
                                    <strong>
                                        {{ selectedCharter.cargo_description || '—' }}
                                    </strong>
                                </div>

                                <div>
                                    <label>Weight</label>
                                    <strong>
                                        {{ selectedCharter.cargo_weight_kg || '—' }} KG
                                    </strong>
                                </div>

                                <div>
                                    <label>Dimensions</label>
                                    <strong>
                                        {{ selectedCharter.cargo_dimensions || '—' }}
                                    </strong>
                                </div>

                                <div>
                                    <label>Number of Packages</label>
                                    <strong>
                                        {{ selectedCharter.cargo_package_count || '—' }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        <!-- CUSTOMER DETAILS -->

                        <div class="detail-section">
                            <h3>
                                <UserOutlined />
                                Customer Information
                            </h3>

                            <div class="detail-grid">
                                <div>
                                    <label>Full Name</label>
                                    <strong>{{ selectedCharter.full_name }}</strong>
                                </div>

                                <div>
                                    <label>Company / Organisation</label>
                                    <strong>{{ selectedCharter.company || '—' }}</strong>
                                </div>

                                <div>
                                    <label>Email Address</label>
                                    <strong>{{ selectedCharter.email }}</strong>
                                </div>

                                <div>
                                    <label>Phone / WhatsApp</label>
                                    <strong>{{ selectedCharter.phone }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- NOTES -->

                        <div class="detail-section">
                            <h3>Additional Operational Notes</h3>
                            <p class="notes-content">
                                {{ selectedCharter.notes || 'No additional notes provided.' }}
                            </p>
                        </div>

                        <!-- QUOTATION -->

                        <div class="detail-section quotation-summary">
                            <h3>
                                <DollarOutlined />
                                Quotation Information
                            </h3>

                            <div class="detail-grid">
                                <div>
                                    <label>Quotation Amount</label>
                                    <strong>
                                        {{ formatAmount(selectedCharter) }}
                                    </strong>
                                </div>

                                <div>
                                    <label>Valid Until</label>
                                    <strong>
                                        {{ formatDate(selectedCharter.quotation_valid_until) }}
                                    </strong>
                                </div>

                                <div>
                                    <label>Quoted On</label>
                                    <strong>
                                        {{ formatDateTime(selectedCharter.quoted_at) }}
                                    </strong>
                                </div>
                            </div>

                            <p class="notes-content">
                                {{ selectedCharter.quotation_notes || 'No quotation notes.' }}
                            </p>
                        </div>

                        <!-- STATUS ACTIONS -->

                        <div class="detail-section">
                            <h3>Manage Request Status</h3>

                            <div class="status-actions">
                                <button
                                    class="status-action reviewing"
                                    @click="updateStatus(selectedCharter, 'reviewing')"
                                >
                                    Under Review
                                </button>

                                <button
                                    class="status-action confirmed"
                                    @click="updateStatus(selectedCharter, 'confirmed')"
                                >
                                    <CheckCircleOutlined />
                                    Confirm
                                </button>

                                <button
                                    class="status-action rejected"
                                    @click="updateStatus(selectedCharter, 'rejected')"
                                >
                                    Reject
                                </button>

                                <button
                                    class="status-action cancelled"
                                    @click="updateStatus(selectedCharter, 'cancelled')"
                                >
                                    Cancel
                                </button>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button
                                class="secondary-button"
                                @click="closeDetails"
                            >
                                Close
                            </button>

                            <button
                                class="primary-button"
                                @click="openQuotation(selectedCharter)"
                            >
                                <DollarOutlined />
                                {{ selectedCharter.quotation_amount
                                    ? 'Update Quotation'
                                    : 'Issue Quotation' }}
                            </button>

                            <button
                                class="delete-button"
                                @click="deleteCharter(selectedCharter)"
                            >
                                <DeleteOutlined />
                                Delete
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- QUOTATION MODAL -->

            <div
                v-if="showQuotation"
                class="modal-overlay"
                @click.self="closeQuotation"
            >
                <div class="quotation-modal">

                    <div class="modal-header">
                        <div>
                            <span class="page-eyebrow">
                                TROY AVIATION / FINANCE
                            </span>

                            <h2>Charter Quotation</h2>

                            <p>
                                {{ selectedCharter?.request_reference }}
                            </p>
                        </div>

                        <button
                            class="close-button"
                            @click="closeQuotation"
                            :disabled="savingQuotation"
                        >
                            <CloseOutlined />
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="quotation-customer">
                            <strong>{{ selectedCharter?.full_name }}</strong>
                            <span>{{ selectedCharter?.email }}</span>
                            <span>
                                {{ selectedCharter?.departure_location }}
                                →
                                {{ selectedCharter?.destination_location }}
                            </span>
                        </div>

                        <div class="form-group">
                            <label>Quotation Amount *</label>

                            <input
                                v-model="quotation.quotation_amount"
                                type="number"
                                min="0.01"
                                step="0.01"
                                placeholder="Enter quotation amount"
                            />
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Currency *</label>

                                <select v-model="quotation.quotation_currency">
                                    <option value="ZMW">ZMW - Kwacha</option>
                                    <option value="USD">USD - US Dollar</option>
                                    <option value="EUR">EUR - Euro</option>
                                    <option value="GBP">GBP - Pound</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Valid Until *</label>

                                <input
                                    v-model="quotation.quotation_valid_until"
                                    type="date"
                                    :min="new Date().toISOString().substring(0, 10)"
                                />
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Quotation Notes</label>

                            <textarea
                                v-model="quotation.quotation_notes"
                                rows="5"
                                maxlength="5000"
                                placeholder="Include terms, conditions, inclusions, exclusions and payment instructions..."
                            ></textarea>
                        </div>

                        <div class="quotation-notice">
                            <MailOutlined />
                            <span>
                                The quotation will be saved and sent to the
                                customer's registered email address.
                            </span>
                        </div>

                        <div class="modal-footer">
                            <button
                                class="secondary-button"
                                @click="closeQuotation"
                                :disabled="savingQuotation"
                            >
                                Cancel
                            </button>

                            <button
                                class="primary-button"
                                @click="issueQuotation"
                                :disabled="savingQuotation"
                            >
                                <SendOutlined />
                                {{ savingQuotation ? 'Processing...' : 'Issue Quotation' }}
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.charter-page {
    width: 100%;
    padding: 12px;
    color: #142b4a;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 26px;
}

.page-eyebrow {
    display: block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    color: #b28b32;
    margin-bottom: 8px;
}

.page-header h1 {
    font-size: 28px;
    font-weight: 800;
    margin: 0;
    color: #142b4a;
}

.page-header p,
.content-heading p {
    font-size: 13px;
    color: #7b8491;
    margin: 7px 0 0;
}

.refresh-button,
.primary-button,
.create-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 18px;
    background: #142b4a;
    border: 1px solid #142b4a;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    font-weight: 700;
    transition: .2s;
}

.refresh-button:hover,
.primary-button:hover {
    background: #b28b32;
    border-color: #b28b32;
}

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.stat-card {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 19px 14px;
    background: #fff;
    border: 1px solid #e9edf2;
    border-radius: 9px;
    box-shadow: 0 3px 12px rgba(20,43,74,.035);
}

.stat-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 8px;
    font-size: 18px;
}

.stat-icon.navy { background: #e8eef6; color: #142b4a; }
.stat-icon.orange { background: #fff1df; color: #d97706; }
.stat-icon.blue { background: #e6f1ff; color: #2563eb; }
.stat-icon.gold { background: #fff7df; color: #b28b32; }
.stat-icon.green { background: #e6f7ed; color: #16834b; }
.stat-icon.red { background: #feecec; color: #dc2626; }

.stat-card span {
    display: block;
    font-size: 11px;
    color: #7b8491;
    margin-bottom: 5px;
}

.stat-card h2 {
    font-size: 23px;
    line-height: 1;
    margin: 0;
    font-weight: 800;
    color: #142b4a;
}

.content-card {
    background: #fff;
    border: 1px solid #e9edf2;
    border-radius: 9px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(20,43,74,.035);
}

.content-heading {
    padding: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #edf0f4;
}

.content-heading h2 {
    font-size: 18px;
    margin: 0;
    font-weight: 800;
}

.total-badge {
    padding: 8px 12px;
    border-radius: 5px;
    background: #edf2f8;
    color: #142b4a;
    font-size: 12px;
    font-weight: 700;
}

.filter-area {
    display: flex;
    gap: 12px;
    padding: 18px 22px;
    flex-wrap: wrap;
    border-bottom: 1px solid #edf0f4;
}

.search-input {
    flex: 1;
    min-width: 230px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 13px;
    height: 42px;
    border: 1px solid #dfe4eb;
    border-radius: 5px;
    color: #8893a2;
}

.search-input input {
    flex: 1;
    min-width: 0;
    height: 100%;
    outline: none;
    border: none;
    color: #142b4a;
}

.filter-area select {
    min-width: 155px;
    padding: 0 12px;
    height: 42px;
    border: 1px solid #dfe4eb;
    border-radius: 5px;
    outline: none;
    background: white;
    color: #142b4a;
}

.clear-button,
.secondary-button {
    border: 1px solid #dfe4eb;
    background: white;
    color: #526174;
    padding: 10px 16px;
    border-radius: 5px;
    cursor: pointer;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

thead {
    background: #f7f9fc;
}

th {
    padding: 15px 13px;
    color: #778395;
    font-size: 10px;
    letter-spacing: .7px;
    text-align: left;
    font-weight: 800;
}

td {
    padding: 15px 13px;
    border-top: 1px solid #edf0f4;
    color: #344256;
    font-size: 12px;
    vertical-align: middle;
}

td strong {
    color: #142b4a;
    font-weight: 700;
}

td small {
    display: block;
    margin-top: 5px;
    color: #8b95a3;
    font-size: 10px;
}

.reference {
    color: #142b4a;
}

.type-badge,
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.type-badge.passenger {
    background: #eaf2ff;
    color: #2563a6;
}

.type-badge.cargo {
    background: #fff3e5;
    color: #b46a17;
}

.status-pending { background: #fff4df; color: #a66a09; }
.status-reviewing { background: #e8f1ff; color: #2563a6; }
.status-quoted { background: #f2eaff; color: #7843b5; }
.status-confirmed { background: #e6f7ed; color: #16834b; }
.status-rejected { background: #feecec; color: #c62828; }
.status-cancelled { background: #edf0f4; color: #647184; }

.route-cell {
    display: flex;
    flex-direction: column;
    gap: 3px;
    font-size: 11px;
    font-weight: 600;
}

.route-arrow {
    color: #b28b32;
    font-size: 13px;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
}

.action-button {
    width: 31px;
    height: 31px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.action-button.view { background: #e8f1ff; color: #2563a6; }
.action-button.quote { background: #fff5dc; color: #a7791d; }
.action-button.delete { background: #feecec; color: #c62828; }

.empty-state {
    text-align: center;
    padding: 55px 20px;
    color: #8b95a3;
}

.empty-state > span {
    font-size: 34px;
}

.empty-state h3 {
    color: #142b4a;
    margin: 15px 0 5px;
}

.empty-state p {
    font-size: 12px;
}

.pagination-area {
    padding: 18px 22px;
    border-top: 1px solid #edf0f4;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    font-size: 12px;
    color: #7b8491;
}

.pagination-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.pagination-buttons button {
    min-width: 32px;
    height: 32px;
    border: 1px solid #e1e6ed;
    background: white;
    color: #526174;
    border-radius: 4px;
    cursor: pointer;
}

.pagination-buttons button.active {
    background: #142b4a;
    border-color: #142b4a;
    color: white;
}

.pagination-buttons button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

/* MODALS */

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(8,20,38,.68);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}

.details-modal,
.quotation-modal {
    width: 100%;
    max-width: 850px;
    max-height: 92vh;
    overflow-y: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
}

.quotation-modal {
    max-width: 620px;
}

.modal-header {
    position: sticky;
    top: 0;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 25px;
    background: white;
    border-bottom: 1px solid #edf0f4;
}

.modal-header h2 {
    font-size: 21px;
    margin: 0;
    font-weight: 800;
    color: #142b4a;
}

.modal-header p {
    margin: 5px 0 0;
    color: #8893a2;
    font-size: 12px;
}

.close-button {
    width: 35px;
    height: 35px;
    border: none;
    border-radius: 50%;
    background: #f0f2f5;
    color: #526174;
    cursor: pointer;
}

.modal-body {
    padding: 24px;
}

.loading-state {
    padding: 60px;
    text-align: center;
    color: #8893a2;
}

.detail-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    background: #f7f9fc;
    border: 1px solid #edf0f4;
    border-radius: 7px;
    padding: 17px;
    margin-bottom: 22px;
}

.detail-summary > div {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.detail-summary span:first-child {
    color: #8490a0;
    font-size: 11px;
}

.detail-summary strong {
    color: #142b4a;
    font-size: 12px;
}

.detail-section {
    padding: 20px 0;
    border-bottom: 1px solid #edf0f4;
}

.detail-section h3 {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #142b4a;
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 17px;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.detail-grid > div {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.detail-grid label {
    color: #8b95a3;
    font-size: 11px;
}

.detail-grid strong {
    color: #344256;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.notes-content {
    padding: 13px;
    background: #f7f9fc;
    border-radius: 5px;
    color: #526174;
    font-size: 12px;
    line-height: 1.8;
    white-space: pre-wrap;
}

.status-actions {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
}

.status-action {
    border: none;
    border-radius: 5px;
    padding: 10px 14px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
}

.status-action.reviewing { background: #e8f1ff; color: #2563a6; }
.status-action.confirmed { background: #e6f7ed; color: #16834b; }
.status-action.rejected { background: #feecec; color: #c62828; }
.status-action.cancelled { background: #edf0f4; color: #647184; }

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    flex-wrap: wrap;
}

.primary-button {
    background: #142b4a;
}

.delete-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 16px;
    background: #feecec;
    color: #c62828;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 700;
}

/* QUOTATION FORM */

.quotation-customer {
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding: 15px;
    background: #f7f9fc;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 12px;
    color: #7b8491;
}

.quotation-customer strong {
    font-size: 14px;
    color: #142b4a;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 17px;
}

.form-group label {
    color: #344256;
    font-size: 12px;
    font-weight: 700;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #dfe4eb;
    border-radius: 5px;
    outline: none;
    font-size: 13px;
    color: #142b4a;
    background: white;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #b28b32;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.quotation-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px;
    background: #edf3fa;
    color: #345575;
    border-radius: 5px;
    font-size: 11px;
    line-height: 1.7;
}

/* RESPONSIVE */

@media (max-width: 1200px) {
    .statistics-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .charter-page {
        padding: 5px;
    }

    .page-header {
        align-items: flex-start;
    }

    .page-header h1 {
        font-size: 23px;
    }

    .statistics-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .filter-area {
        flex-direction: column;
    }

    .search-input,
    .filter-area select {
        width: 100%;
    }

    .detail-summary {
        grid-template-columns: 1fr;
    }

    .modal-overlay {
        padding: 8px;
    }

    .modal-body {
        padding: 17px;
    }
}

@media (max-width: 480px) {
    .page-header {
        flex-direction: column;
    }

    .statistics-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .stat-card {
        padding: 12px 9px;
        gap: 8px;
    }

    .stat-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .stat-card h2 {
        font-size: 19px;
    }

    .stat-card span {
        font-size: 10px;
    }

    .detail-grid,
    .form-row {
        grid-template-columns: 1fr;
    }

    .modal-footer {
        flex-direction: column;
    }

    .modal-footer button {
        width: 100%;
        justify-content: center;
    }
}
</style>
