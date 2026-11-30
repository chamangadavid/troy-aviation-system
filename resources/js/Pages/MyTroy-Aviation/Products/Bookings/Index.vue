<!-- resources\js\Pages\MyTroy-Aviation\Products\Bookings\Index.vue -->
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, reactive, watch } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
    bookings: {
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
            service_type: '',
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
});

const search = ref(props.filters.search || '');
const serviceFilter = ref(props.filters.service_type || '');
const statusFilter = ref(props.filters.status || '');

const selectedBooking = ref(null);
const showDetails = ref(false);
const showQuotation = ref(false);
const loadingDetails = ref(false);
const savingQuotation = ref(false);

const quotation = reactive({
    quotation_amount: '',
    quotation_currency: 'ZMW',
    quotation_valid_until: '',
    quotation_notes: '',
});

let searchTimer = null;

const applyFilters = () => {
    router.get(
        '/troy-aviation/bookings',
        {
            search: search.value,
            service_type: serviceFilter.value,
            status: statusFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
};

watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 400);
});

watch([serviceFilter, statusFilter], applyFilters);

const openBooking = async (booking) => {
    loadingDetails.value = true;
    showDetails.value = true;
    selectedBooking.value = null;

    try {
        const response = await axios.get(
            `/troy-aviation/bookings/${booking.id}`
        );

        selectedBooking.value = response.data.booking;
    } catch (error) {
        showDetails.value = false;

        Swal.fire({
            icon: 'error',
            title: 'Unable to load booking',
            text: 'Please try again.',
        });
    } finally {
        loadingDetails.value = false;
    }
};

const closeDetails = () => {
    showDetails.value = false;
    selectedBooking.value = null;
};

const openQuotation = (booking) => {
    selectedBooking.value = booking;

    Object.assign(quotation, {
        quotation_amount: booking.quotation_amount || '',
        quotation_currency: booking.quotation_currency || 'ZMW',
        quotation_valid_until: booking.quotation_valid_until
            ? String(booking.quotation_valid_until).substring(0, 10)
            : '',
        quotation_notes: booking.quotation_notes || '',
    });

    showQuotation.value = true;
};

const closeQuotation = () => {
    showQuotation.value = false;
};

const issueQuotation = async () => {
    if (!selectedBooking.value) return;

    const confirmation = await Swal.fire({
        title: 'Issue quotation?',
        text: 'The quotation will be saved and emailed to the customer.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Issue quotation',
        cancelButtonText: 'Review',
        confirmButtonColor: '#D4AF37',
    });

    if (!confirmation.isConfirmed) return;

    savingQuotation.value = true;

    try {
        const response = await axios.post(
            `/troy-aviation/bookings/${selectedBooking.value.id}/quotation`,
            quotation
        );

        showQuotation.value = false;

        await Swal.fire({
            icon: response.data.email_sent ? 'success' : 'warning',
            title: response.data.email_sent
                ? 'Quotation issued'
                : 'Quotation saved',
            text: response.data.message,
            confirmButtonColor: '#0B1F3A',
        });

        router.reload({ preserveScroll: true });
    } catch (error) {
        if (error.response?.status === 422) {
            const messages = Object.values(
                error.response.data.errors || {}
            ).flat();

            Swal.fire({
                icon: 'warning',
                title: 'Check quotation details',
                text: messages.join('\n'),
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Quotation failed',
                text: error.response?.data?.message ||
                    'Unable to issue quotation.',
            });
        }
    } finally {
        savingQuotation.value = false;
    }
};


const updateStatus = async (booking, newStatus) => {
    const labels = {
        pending: 'Pending',
        reviewing: 'Under Review',
        quoted: 'Quoted',
        confirmed: 'Confirmed',
        rejected: 'Rejected',
        cancelled: 'Cancelled',
    };

    const confirmation = await Swal.fire({
        title: 'Update booking status?',
        text: `Change ${booking.booking_reference} to ${labels[newStatus]}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, update',
        cancelButtonText: 'Cancel',
        confirmButtonColor:
            newStatus === 'rejected' ? '#dc2626' : '#0B1F3A',
    });

    if (!confirmation.isConfirmed) return;

    try {
        // Capture the backend response
        const response = await axios.put(
            `/troy-aviation/bookings/${booking.id}/status`,
            {
                status: newStatus,
            }
        );

        // Update the selected booking details immediately
        if (selectedBooking.value?.id === booking.id) {
            selectedBooking.value = response.data.booking;
        }

        await Swal.fire({
            icon: 'success',
            title: 'Status updated',
            text: response.data.message ||
                `Booking is now ${labels[newStatus]}.`,
            confirmButtonColor: '#0B1F3A',
        });

        // Refresh dashboard data
        router.reload({
            preserveScroll: true,
        });

    } catch (error) {
        console.error('Booking status update error:', error);

        const message =
            error.response?.data?.message ||
            error.message ||
            'Unable to update booking status.';

        Swal.fire({
            icon: 'error',
            title: 'Update failed',
            text: message,
        });
    }
};


const statusClass = (status) => {
    return {
        pending: 'status-pending',
        reviewing: 'status-reviewing',
        quoted: 'status-quoted',
        confirmed: 'status-confirmed',
        rejected: 'status-rejected',
        cancelled: 'status-cancelled',
    }[status] || 'status-pending';
};

const statusLabel = (status) => {
    return {
        pending: 'Pending',
        reviewing: 'Under Review',
        quoted: 'Quoted',
        confirmed: 'Confirmed',
        rejected: 'Rejected',
        cancelled: 'Cancelled',
    }[status] || status;
};

const serviceLabel = (booking) => {
    if (booking.service_type === 'cargo') {
        return 'Air Freight / Cargo';
    }

    return booking.flight_scope
        ? `Passenger - ${booking.flight_scope}`
        : 'Passenger Flight';
};

const formatDate = (date) => {
    if (!date) return '—';

    return new Date(`${String(date).substring(0, 10)}T00:00:00`)
        .toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        });
};

const formatAmount = (booking) => {
    if (!booking.quotation_amount) return 'Not quoted';

    return `${booking.quotation_currency || 'ZMW'} ${Number(booking.quotation_amount).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })
        }`;
};

const clearFilters = () => {
    search.value = '';
    serviceFilter.value = '';
    statusFilter.value = '';
};

const pageLink = (url) => {
    if (url) {
        router.visit(url, {
            preserveScroll: true,
            preserveState: true,
        });
    }
};

const quoteFromDetails = () => {
    const booking = selectedBooking.value;

    if (!booking) return;

    showDetails.value = false;
    openQuotation(booking);
};

const exportUrl = (format) => {
    const params = new URLSearchParams();

    if (search.value) {
        params.append('search', search.value);
    }

    if (serviceFilter.value) {
        params.append('service_type', serviceFilter.value);
    }

    if (statusFilter.value) {
        params.append('status', statusFilter.value);
    }

    const query = params.toString();

    return `/troy-aviation/bookings/export/${format}${query ? `?${query}` : ''
        }`;
};

/*
|--------------------------------------------------------------------------
| DELETE BOOKING
|--------------------------------------------------------------------------
*/

const deleteBooking = async (booking) => {

    const confirmation = await Swal.fire({

        icon: 'warning',

        title: 'Delete Booking?',

        html: `
            <p>
                Are you sure you want to permanently delete
                <strong>${booking.booking_reference}</strong>?
            </p>

            <p style="color:#dc2626; margin-top:10px;">
                This action cannot be undone.
            </p>
        `,

        showCancelButton: true,

        confirmButtonText: 'Yes, Delete Booking',

        cancelButtonText: 'Cancel',

        confirmButtonColor: '#dc2626',

        cancelButtonColor: '#64748b',

        reverseButtons: true,

    });

    if (!confirmation.isConfirmed) return;

    router.delete(
        `/troy-aviation/bookings/${booking.id}`,
        {
            preserveScroll: true,

            onSuccess: async () => {

                // Close details modal if this booking is open.
                if (selectedBooking.value?.id === booking.id) {
                    closeDetails();
                }

                await Swal.fire({

                    icon: 'success',

                    title: 'Booking Deleted',

                    text: 'The booking has been deleted successfully.',

                    confirmButtonColor: '#0B1F3A',

                });

            },

            onError: () => {

                Swal.fire({

                    icon: 'error',

                    title: 'Delete Failed',

                    text: 'Unable to delete this booking. Please try again.',

                    confirmButtonColor: '#0B1F3A',

                });

            },
        }
    );
};

</script>

<template>

    <Head title="Bookings Management" />

    <MyTroyAviationLayout>
        <div class="troy-page">

            <!-- PAGE HEADER -->
            <div class="page-header">
                <div>
                    <h1>Bookings Management</h1>
                    <p>Manage all bookings detail information</p>
                </div>

                <div class="export-actions">
                    <a :href="exportUrl('pdf')" class="export-btn pdf-btn">
                        <i class="fas fa-file-pdf"></i>
                        Export PDF
                    </a>

                    <a :href="exportUrl('excel')" class="export-btn excel-btn">
                        <i class="fas fa-file-excel"></i>
                        Export Excel
                    </a>
                </div>
            </div>

            <!-- <div class="page-header">
                <div>
                    <h1>Bookings Management</h1>
                    <p>Manage passenger flight and air cargo booking requests.</p>
                </div>

                <div class="header-reference">
                    <span class="reference-dot"></span>
                    TROY AVIATION OPERATIONS
                </div>
            </div> -->

            <!-- STATISTICS -->
            <div class="statistics-grid">

                <div class="stat-card">
                    <div class="stat-icon navy">▤</div>
                    <div>
                        <span>Total Bookings</span>
                        <h2>{{ statistics.total }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon amber">◷</div>
                    <div>
                        <span>Pending</span>
                        <h2>{{ statistics.pending }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon blue">◉</div>
                    <div>
                        <span>Under Review</span>
                        <h2>{{ statistics.reviewing }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">▣</div>
                    <div>
                        <span>Quoted</span>
                        <h2>{{ statistics.quoted }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <div>
                        <span>Confirmed</span>
                        <h2>{{ statistics.confirmed }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">×</div>
                    <div>
                        <span>Rejected</span>
                        <h2>{{ statistics.rejected }}</h2>
                    </div>
                </div>

            </div>

            <!-- TABLE CARD -->
            <div class="table-card">

                <div class="table-card-header">
                    <div>
                        <h2>All Booking Requests</h2>
                        <p>Review and process customer booking requests.</p>
                    </div>

                    <span class="record-count">
                        {{ bookings.total || 0 }} RECORDS
                    </span>
                </div>

                <!-- FILTERS -->
                <div class="filters">

                    <div class="search-box">
                        <span>⌕</span>
                        <input v-model="search" type="search"
                            placeholder="Search reference, customer, email or route..." />
                    </div>

                    <select v-model="serviceFilter">
                        <option value="">All Services</option>
                        <option value="passenger">Passenger Flights</option>
                        <option value="cargo">Air Freight / Cargo</option>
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

                    <button type="button" class="clear-filter" @click="clearFilters">
                        Clear
                    </button>

                </div>

                <!-- BOOKINGS TABLE -->
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>BOOKING REFERENCE</th>
                                <th>CUSTOMER</th>
                                <th>SERVICE</th>
                                <th>ROUTE</th>
                                <th>DATE</th>
                                <th>QUOTATION</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="booking in bookings.data" :key="booking.id">
                                <td>
                                    <strong class="booking-ref">
                                        {{ booking.booking_reference }}
                                    </strong>
                                    <small>#{{ booking.id }}</small>
                                </td>

                                <td>
                                    <strong>{{ booking.full_name }}</strong>
                                    <small>{{ booking.email }}</small>
                                </td>

                                <td>
                                    <span class="service-badge" :class="booking.service_type">
                                        {{ serviceLabel(booking) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="route">
                                        {{ booking.departure_location }}
                                        <span>→</span>
                                        {{ booking.destination_location }}
                                    </div>
                                </td>

                                <td>{{ formatDate(booking.departure_date) }}</td>

                                <td>
                                    <strong class="quotation-amount">
                                        {{ formatAmount(booking) }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="status-badge" :class="statusClass(booking.status)">
                                        {{ statusLabel(booking.status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="view-button" title="View booking"
                                            @click="openBooking(booking)">
                                            View
                                        </button>

                                        <button type="button" class="quote-button" title="Issue quotation"
                                            @click="openQuotation(booking)"
                                            :disabled="['confirmed', 'rejected', 'cancelled'].includes(booking.status)">
                                            Quote
                                        </button>

                                        <button type="button" class="action-btn delete-btn"
                                            @click.stop="deleteBooking(booking)" title="Delete Booking">
                                            <i class="fas fa-trash-alt"></i>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="!bookings.data?.length">
                                <td colspan="8" class="empty-state">
                                    <div class="empty-icon">▤</div>
                                    <h3>No booking requests found</h3>
                                    <p>New customer booking requests will appear here.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="pagination">
                    <span>
                        Showing {{ bookings.from || 0 }} -
                        {{ bookings.to || 0 }} of {{ bookings.total || 0 }}
                    </span>

                    <div class="pagination-links">
                        <button v-for="(link, index) in bookings.links" :key="index" type="button" :disabled="!link.url"
                            :class="{ active: link.active }" @click="pageLink(link.url)" v-html="link.label"></button>
                    </div>
                </div>

            </div>

            <!-- BOOKING DETAILS MODAL -->
            <div v-if="showDetails" class="modal-backdrop" @click.self="closeDetails">
                <div class="modal-card details-modal">

                    <div class="modal-header">
                        <div>
                            <span>BOOKING INFORMATION</span>
                            <h2>Booking Details</h2>
                        </div>

                        <button type="button" class="close-button" @click="closeDetails">×</button>
                    </div>

                    <div v-if="loadingDetails" class="modal-loading">
                        Loading booking information...
                    </div>

                    <div v-else-if="selectedBooking" class="modal-body">

                        <div class="detail-reference">
                            <div>
                                <small>BOOKING REFERENCE</small>
                                <strong>{{ selectedBooking.booking_reference }}</strong>
                            </div>

                            <span class="status-badge" :class="statusClass(selectedBooking.status)">
                                {{ statusLabel(selectedBooking.status) }}
                            </span>
                        </div>

                        <h3 class="detail-heading">Customer Information</h3>

                        <div class="details-grid">
                            <div>
                                <small>Full Name</small>
                                <strong>{{ selectedBooking.full_name }}</strong>
                            </div>

                            <div>
                                <small>Company / Organisation</small>
                                <strong>{{ selectedBooking.company || '—' }}</strong>
                            </div>

                            <div>
                                <small>Email Address</small>
                                <strong>{{ selectedBooking.email }}</strong>
                            </div>

                            <div>
                                <small>Phone / WhatsApp</small>
                                <strong>{{ selectedBooking.phone }}</strong>
                            </div>
                        </div>

                        <h3 class="detail-heading">Booking Information</h3>

                        <div class="details-grid">
                            <div>
                                <small>Service</small>
                                <strong>{{ serviceLabel(selectedBooking) }}</strong>
                            </div>

                            <div v-if="selectedBooking.service_type === 'passenger'">
                                <small>Trip Type</small>
                                <strong>{{ selectedBooking.trip_type || '—' }}</strong>
                            </div>

                            <div>
                                <small>Departure</small>
                                <strong>{{ selectedBooking.departure_location }}</strong>
                            </div>

                            <div>
                                <small>Destination</small>
                                <strong>{{ selectedBooking.destination_location }}</strong>
                            </div>

                            <div>
                                <small>Departure Date</small>
                                <strong>{{ formatDate(selectedBooking.departure_date) }}</strong>
                            </div>

                            <div v-if="selectedBooking.return_date">
                                <small>Return Date</small>
                                <strong>{{ formatDate(selectedBooking.return_date) }}</strong>
                            </div>

                            <div v-if="selectedBooking.service_type === 'passenger'">
                                <small>Passengers</small>
                                <strong>{{ selectedBooking.passenger_count }}</strong>
                            </div>

                            <div v-if="selectedBooking.service_type === 'cargo'">
                                <small>Cargo Weight</small>
                                <strong>{{ selectedBooking.cargo_weight_kg }} KG</strong>
                            </div>

                            <div v-if="selectedBooking.service_type === 'cargo'">
                                <small>Number of Packages</small>
                                <strong>{{ selectedBooking.cargo_package_count || '—' }}</strong>
                            </div>

                            <div v-if="selectedBooking.service_type === 'cargo'">
                                <small>Cargo Dimensions</small>
                                <strong>{{ selectedBooking.cargo_dimensions || '—' }}</strong>
                            </div>

                            <div>
                                <small>Preferred Aircraft</small>
                                <strong>{{ selectedBooking.preferred_aircraft || 'No preference' }}</strong>
                            </div>
                        </div>

                        <template v-if="selectedBooking.service_type === 'cargo'">
                            <h3 class="detail-heading">Cargo Description</h3>
                            <p class="detail-notes">
                                {{ selectedBooking.cargo_description || '—' }}
                            </p>
                        </template>

                        <h3 class="detail-heading">Additional Notes</h3>
                        <p class="detail-notes">
                            {{ selectedBooking.notes || 'No additional notes provided.' }}
                        </p>

                        <template v-if="selectedBooking.quotation_amount">
                            <h3 class="detail-heading">Quotation</h3>

                            <div class="quotation-summary">
                                <strong>{{ formatAmount(selectedBooking) }}</strong>
                                <span>
                                    Valid until
                                    {{ formatDate(selectedBooking.quotation_valid_until) }}
                                </span>
                                <p>{{ selectedBooking.quotation_notes || 'No quotation notes.' }}</p>
                            </div>
                        </template>

                        <h3 class="detail-heading">Update Booking Status</h3>

                        <div class="status-actions">
                            <button type="button" @click="updateStatus(selectedBooking, 'reviewing')"
                                :disabled="selectedBooking.status === 'reviewing'">
                                Under Review
                            </button>

                            <button type="button" class="confirm-action"
                                @click="updateStatus(selectedBooking, 'confirmed')"
                                :disabled="selectedBooking.status === 'confirmed'">
                                Confirm
                            </button>

                            <button type="button" class="reject-action"
                                @click="updateStatus(selectedBooking, 'rejected')"
                                :disabled="selectedBooking.status === 'rejected'">
                                Reject
                            </button>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="quote-modal-button"
                                :disabled="['confirmed', 'rejected', 'cancelled'].includes(selectedBooking.status)"
                                @click="quoteFromDetails">
                                Issue Quotation
                            </button>

                            <button type="button" class="close-modal-button" @click="closeDetails">
                                Close
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- QUOTATION MODAL -->
            <div v-if="showQuotation" class="modal-backdrop" @click.self="closeQuotation">
                <div class="modal-card quotation-modal">

                    <div class="modal-header">
                        <div>
                            <span>FINANCIAL MANAGEMENT</span>
                            <h2>Issue Booking Quotation</h2>
                        </div>

                        <button type="button" class="close-button" @click="closeQuotation">×</button>
                    </div>

                    <div v-if="selectedBooking" class="modal-body">

                        <div class="quotation-customer">
                            <strong>{{ selectedBooking.full_name }}</strong>
                            <span>{{ selectedBooking.booking_reference }}</span>
                            <small>{{ selectedBooking.email }}</small>
                        </div>

                        <form @submit.prevent="issueQuotation">

                            <div class="quotation-form-grid">

                                <div class="form-group">
                                    <label>Quotation Amount *</label>
                                    <input v-model="quotation.quotation_amount" type="number" min="0.01" step="0.01"
                                        placeholder="Enter amount" required />
                                </div>

                                <div class="form-group">
                                    <label>Currency *</label>
                                    <select v-model="quotation.quotation_currency" required>
                                        <option value="ZMW">ZMW - Zambian Kwacha</option>
                                        <option value="USD">USD - US Dollar</option>
                                        <option value="EUR">EUR - Euro</option>
                                        <option value="GBP">GBP - British Pound</option>
                                    </select>
                                </div>

                                <div class="form-group full-width">
                                    <label>Quotation Valid Until *</label>
                                    <input v-model="quotation.quotation_valid_until" type="date"
                                        :min="new Date().toISOString().slice(0, 10)" required />
                                </div>

                                <div class="form-group full-width">
                                    <label>Quotation Notes / Terms</label>
                                    <textarea v-model="quotation.quotation_notes" rows="5"
                                        placeholder="Enter quotation terms, inclusions, exclusions and payment instructions..."></textarea>
                                </div>

                            </div>

                            <div class="quotation-notice">
                                The quotation will be saved against this booking
                                and sent to the customer's registered email address.
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="close-modal-button" @click="closeQuotation">
                                    Cancel
                                </button>

                                <button type="submit" class="quote-modal-button" :disabled="savingQuotation">
                                    {{ savingQuotation ? 'ISSUING...' : 'ISSUE & EMAIL QUOTATION' }}
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.troy-page {
    width: 100%;
    padding: 10px;
    color: #263445;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.page-header h1 {
    margin: 0;
    color: #111827;
    font-size: 28px;
    font-weight: 800;
}

.page-header p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 14px;
}

.header-reference {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.reference-dot {
    width: 8px;
    height: 8px;
    background: #D4AF37;
    border-radius: 50%;
}

/* STATISTICS */
.statistics-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 18px 13px;
    background: #fff;
    border: 1px solid #e8edf2;
    border-radius: 7px;
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 7px;
    font-size: 19px;
    font-weight: 800;
}

.stat-icon.navy {
    color: #0B1F3A;
    background: #e8edf4;
}

.stat-icon.amber {
    color: #a16b00;
    background: #fff5dc;
}

.stat-icon.blue {
    color: #2563eb;
    background: #eaf1ff;
}

.stat-icon.purple {
    color: #7c3aed;
    background: #f2eaff;
}

.stat-icon.green {
    color: #15803d;
    background: #e8f8ed;
}

.stat-icon.red {
    color: #dc2626;
    background: #feecec;
}

.stat-card span {
    display: block;
    color: #718096;
    font-size: 10px;
    font-weight: 600;
}

.stat-card h2 {
    margin: 5px 0 0;
    color: #0B1F3A;
    font-size: 22px;
    font-weight: 800;
}

/* TABLE */
.table-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid #e8edf2;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(11, 31, 58, .035);
}

.table-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 22px;
    border-bottom: 1px solid #edf0f3;
}

.table-card-header h2 {
    margin: 0;
    color: #0B1F3A;
    font-size: 17px;
    font-weight: 800;
}

.table-card-header p {
    margin: 5px 0 0;
    color: #8a96a5;
    font-size: 12px;
}

.record-count {
    padding: 8px 11px;
    color: #8a6b14;
    background: #fff9e8;
    border: 1px solid #f1e3b5;
    border-radius: 4px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 17px 22px;
    background: #fafbfd;
    border-bottom: 1px solid #edf0f3;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 9px;
    flex: 1;
    min-width: 230px;
    padding: 0 12px;
    background: #fff;
    border: 1px solid #e1e7ee;
    border-radius: 5px;
}

.search-box span {
    color: #8a96a5;
    font-size: 20px;
}

.search-box input {
    width: 100%;
    height: 39px;
    border: 0;
    outline: 0;
    color: #334155;
    font-size: 12px;
}

.filters select {
    min-width: 145px;
    height: 41px;
    padding: 0 11px;
    color: #475569;
    background: #fff;
    border: 1px solid #e1e7ee;
    border-radius: 5px;
    font-size: 12px;
}

.clear-filter {
    height: 40px;
    padding: 0 13px;
    color: #64748b;
    background: #fff;
    border: 1px solid #e1e7ee;
    border-radius: 5px;
    cursor: pointer;
    font-size: 11px;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
}

thead {
    background: #f7f9fc;
}

th {
    padding: 15px 13px;
    color: #718096;
    text-align: left;
    white-space: nowrap;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .8px;
}

td {
    padding: 15px 13px;
    color: #475569;
    border-top: 1px solid #edf0f3;
    vertical-align: middle;
    font-size: 11px;
}

td strong {
    display: block;
    color: #263445;
    font-size: 11px;
    font-weight: 800;
}

td small {
    display: block;
    margin-top: 5px;
    color: #8a96a5;
    font-size: 10px;
}

.booking-ref {
    color: #0B1F3A !important;
}

.route {
    max-width: 180px;
    line-height: 1.6;
}

.route span {
    margin: 0 4px;
    color: #D4AF37;
    font-weight: 900;
}

.service-badge,
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 9px;
    border-radius: 4px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.service-badge.passenger {
    color: #1d4ed8;
    background: #eaf1ff;
}

.service-badge.cargo {
    color: #7c3aed;
    background: #f2eaff;
}

.status-pending {
    color: #a16207;
    background: #fff7df;
}

.status-reviewing {
    color: #1d4ed8;
    background: #eaf1ff;
}

.status-quoted {
    color: #7c3aed;
    background: #f2eaff;
}

.status-confirmed {
    color: #15803d;
    background: #e8f8ed;
}

.status-rejected {
    color: #b91c1c;
    background: #feecec;
}

.status-cancelled {
    color: #64748b;
    background: #edf0f3;
}

.quotation-amount {
    white-space: nowrap;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
}

.action-buttons button {
    padding: 7px 10px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 10px;
    font-weight: 800;
}

.view-button {
    color: #0B1F3A;
    background: #edf2f7;
    border: 1px solid #dbe3ec;
}

.quote-button {
    color: #8a6b14;
    background: #fff9e8;
    border: 1px solid #f1e3b5;
}

.action-buttons button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.empty-state {
    padding: 65px 20px;
    text-align: center;
}

.empty-icon {
    color: #cbd5e1;
    font-size: 35px;
}

.empty-state h3 {
    margin: 10px 0 5px;
    color: #334155;
    font-size: 15px;
}

.empty-state p {
    color: #94a3b8;
    font-size: 12px;
}

/* PAGINATION */
.pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding: 17px 22px;
    border-top: 1px solid #edf0f3;
}

.pagination>span {
    color: #8a96a5;
    font-size: 11px;
}

.pagination-links {
    display: flex;
    gap: 5px;
}

.pagination-links button {
    min-width: 31px;
    height: 31px;
    padding: 0 8px;
    color: #64748b;
    background: #fff;
    border: 1px solid #e1e7ee;
    border-radius: 4px;
    cursor: pointer;
    font-size: 11px;
}

.pagination-links button.active {
    color: #fff;
    background: #0B1F3A;
    border-color: #0B1F3A;
}

.pagination-links button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.export-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.export-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 16px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
}

.pdf-btn {
    background: #dc2626;
    color: #fff;
}

.pdf-btn:hover {
    background: #b91c1c;
    color: #fff;
}

.excel-btn {
    background: #15803d;
    color: #fff;
}

.excel-btn:hover {
    background: #166534;
    color: #fff;
}

@media (max-width: 640px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .export-actions {
        width: 100%;
    }

    .export-btn {
        flex: 1;
    }
}

/* MODALS */
.modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(9, 27, 48, .68);
    backdrop-filter: blur(3px);
}

.modal-card {
    width: 100%;
    max-width: 980px;
    max-height: 90vh;
    overflow-y: auto;
    background: #fff;
    border-radius: 9px;
    box-shadow: 0 25px 80px rgba(0, 0, 0, .2);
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
    background: #0B1F3A;
}

.modal-header span {
    color: #D4AF37;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.modal-header h2 {
    margin: 6px 0 0;
    color: #fff;
    font-size: 20px;
    font-weight: 800;
}

.close-button {
    width: 34px;
    height: 34px;
    color: #fff;
    background: rgba(255, 255, 255, .1);
    border: 1px solid rgba(255, 255, 255, .2);
    border-radius: 50%;
    cursor: pointer;
    font-size: 22px;
}

.modal-body {
    padding: 25px;
}

.modal-loading {
    padding: 60px;
    color: #64748b;
    text-align: center;
    font-size: 13px;
}

.detail-reference {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px;
    background: #f7f9fc;
    border: 1px solid #edf0f3;
    border-radius: 6px;
}

.detail-reference small,
.details-grid small {
    display: block;
    margin-bottom: 6px;
    color: #8a96a5;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .8px;
}

.detail-reference strong {
    color: #0B1F3A;
    font-size: 14px;
}

.detail-heading {
    margin: 25px 0 15px;
    padding-bottom: 10px;
    color: #0B1F3A;
    border-bottom: 1px solid #edf0f3;
    font-size: 13px;
    font-weight: 800;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}

.details-grid strong {
    display: block;
    color: #334155;
    overflow-wrap: anywhere;
    font-size: 12px;
    font-weight: 700;
}

.detail-notes {
    margin: 0;
    padding: 14px;
    color: #64748b;
    background: #f7f9fc;
    border-radius: 5px;
    font-size: 12px;
    line-height: 1.8;
    white-space: pre-wrap;
}

.quotation-summary {
    padding: 17px;
    background: #fff9e8;
    border: 1px solid #f1e3b5;
    border-radius: 5px;
}

.quotation-summary strong {
    display: block;
    color: #0B1F3A;
    font-size: 20px;
}

.quotation-summary span {
    display: block;
    margin-top: 5px;
    color: #8a6b14;
    font-size: 11px;
}

.quotation-summary p {
    margin: 10px 0 0;
    color: #64748b;
    font-size: 12px;
}

.status-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.status-actions button {
    padding: 9px 12px;
    color: #334155;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 4px;
    cursor: pointer;
    font-size: 10px;
    font-weight: 800;
}

.status-actions .confirm-action {
    color: #15803d;
    background: #e8f8ed;
    border-color: #bbebca;
}

.status-actions .reject-action {
    color: #b91c1c;
    background: #feecec;
    border-color: #fecaca;
}

.status-actions button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 25px;
    padding-top: 18px;
    border-top: 1px solid #edf0f3;
}

.modal-footer button {
    min-height: 40px;
    padding: 10px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
}

.quote-modal-button {
    color: #0B1F3A;
    background: #D4AF37;
    border: 1px solid #D4AF37;
}

.close-modal-button {
    color: #475569;
    background: #fff;
    border: 1px solid #dfe5eb;
}

.quotation-customer {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-bottom: 22px;
    padding: 15px;
    background: #f7f9fc;
    border-radius: 5px;
}

.quotation-customer strong {
    color: #0B1F3A;
    font-size: 14px;
}

.quotation-customer span {
    color: #8a6b14;
    font-size: 11px;
    font-weight: 800;
}

.quotation-customer small {
    color: #718096;
    font-size: 11px;
}

.quotation-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.form-group {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 8px;
    color: #475569;
    font-size: 11px;
    font-weight: 800;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    min-height: 43px;
    padding: 10px 12px;
    color: #334155;
    background: #fff;
    border: 1px solid #dfe5eb;
    border-radius: 5px;
    outline: none;
    font-family: inherit;
    font-size: 12px;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #D4AF37;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, .1);
}

.quotation-notice {
    margin-top: 18px;
    padding: 13px;
    color: #64748b;
    background: #f7f9fc;
    border-left: 3px solid #D4AF37;
    font-size: 11px;
    line-height: 1.7;
}

@media (max-width: 1100px) {
    .statistics-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .statistics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filters {
        align-items: stretch;
        flex-direction: column;
    }

    .search-box {
        min-width: 0;
    }

    .filters select,
    .clear-filter {
        width: 100%;
    }

    .details-grid,
    .quotation-form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full-width {
        grid-column: auto;
    }

    .modal-backdrop {
        padding: 10px;
    }

    .modal-body {
        padding: 17px;
    }
}

@media (max-width: 420px) {
    .statistics-grid {
        grid-template-columns: 1fr;
    }

    .pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}

/* DELETE BUTTON */

.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    padding: 7px 12px;

    color: #dc2626;

    background: #fef2f2;

    border: 1px solid #fecaca;

    border-radius: 6px;

    font-size: 12px;
    font-weight: 600;

    cursor: pointer;

    transition: all 0.3s ease;
}

.delete-btn:hover {
    color: #ffffff;

    background: #dc2626;

    border-color: #dc2626;
}
</style>
