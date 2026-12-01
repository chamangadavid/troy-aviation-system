<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, reactive, computed, onMounted } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const schedules = ref([])
const statistics = ref({
    total: 0,
    recurring: 0,
    dated: 0,
    published: 0,
    draft: 0,
})

const loading = ref(false)
const saving = ref(false)

const showFormModal = ref(false)
const showDetailsModal = ref(false)
const editingSchedule = ref(null)
const selectedSchedule = ref(null)

const search = ref('')
const filterType = ref('')
const filterStatus = ref('')
const currentPage = ref(1)
const lastPage = ref(1)
const perPage = ref(10)

const errors = ref({})

const weekdays = [
    'Monday',
    'Tuesday',
    'Wednesday',
    'Thursday',
    'Friday',
    'Saturday',
    'Sunday',
]

const statuses = [
    { label: 'Draft', value: 'draft' },
    { label: 'Published', value: 'published' },
    { label: 'Inactive', value: 'inactive' },
    { label: 'Cancelled', value: 'cancelled' },
]

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

const emptyForm = () => ({
    schedule_type: 'recurring',

    flight_number: '',
    aircraft_type: '',

    departure_airport: '',
    departure_airport_code: '',

    destination_airport: '',
    destination_airport_code: '',

    departure_time: '',
    arrival_time: '',
    arrival_day_offset: 0,

    timezone: 'Africa/Lusaka',

    days_of_week: [],

    effective_from: '',
    effective_until: '',

    flight_date: '',

    flight_duration_minutes: '',
    total_seats: '',

    description: '',

    status: 'draft',
})

const form = reactive(emptyForm())

/*
|--------------------------------------------------------------------------
| COMPUTED
|--------------------------------------------------------------------------
*/

const isRecurring = computed(
    () => form.schedule_type === 'recurring'
)

const isDated = computed(
    () => form.schedule_type === 'dated'
)

/*
|--------------------------------------------------------------------------
| LOAD SCHEDULES
|--------------------------------------------------------------------------
*/

const loadSchedules = async () => {
    loading.value = true

    try {
        const response = await axios.get(
            '/troy-aviation/schedules/data',
            {
                params: {
                    search: search.value,
                    schedule_type: filterType.value,
                    status: filterStatus.value,
                    page: currentPage.value,
                    per_page: perPage.value,
                },
            }
        )

        const result = response.data

        schedules.value = result.schedules.data

        statistics.value = result.statistics

        currentPage.value = result.schedules.current_page
        lastPage.value = result.schedules.last_page
    } catch (error) {
        console.error(error)

        Swal.fire(
            'Error',
            'Unable to load flight schedules.',
            'error'
        )
    } finally {
        loading.value = false
    }
}

/*
|--------------------------------------------------------------------------
| SEARCH AND FILTERS
|--------------------------------------------------------------------------
*/

const applyFilters = () => {
    currentPage.value = 1
    loadSchedules()
}

const clearFilters = () => {
    search.value = ''
    filterType.value = ''
    filterStatus.value = ''
    currentPage.value = 1

    loadSchedules()
}

const changePage = (page) => {
    if (page < 1 || page > lastPage.value) return

    currentPage.value = page
    loadSchedules()
}

/*
|--------------------------------------------------------------------------
| CREATE SCHEDULE
|--------------------------------------------------------------------------
*/

const openCreateModal = () => {
    editingSchedule.value = null
    Object.assign(form, emptyForm())
    errors.value = {}

    showFormModal.value = true
}

/*
|--------------------------------------------------------------------------
| EDIT SCHEDULE
|--------------------------------------------------------------------------
*/

const openEditModal = (schedule) => {
    editingSchedule.value = schedule

    Object.assign(form, {
        ...emptyForm(),
        ...schedule,

        departure_time: schedule.departure_time?.substring(0, 5) || '',
        arrival_time: schedule.arrival_time?.substring(0, 5) || '',

        effective_from: schedule.effective_from?.substring(0, 10) || '',
        effective_until: schedule.effective_until?.substring(0, 10) || '',
        flight_date: schedule.flight_date?.substring(0, 10) || '',

        days_of_week: schedule.days_of_week || [],
    })

    errors.value = {}
    showFormModal.value = true
}

/*
|--------------------------------------------------------------------------
| CLOSE FORM
|--------------------------------------------------------------------------
*/

const closeFormModal = () => {
    showFormModal.value = false
    editingSchedule.value = null
    errors.value = {}
}

/*
|--------------------------------------------------------------------------
| SAVE SCHEDULE
|--------------------------------------------------------------------------
*/


const saveSchedule = async () => {
    saving.value = true
    errors.value = {}

    // Frontend validation for recurring schedules.
    if (form.schedule_type === 'recurring') {

        if (!form.days_of_week || form.days_of_week.length === 0) {
            errors.value.days_of_week = [
                'Please select at least one operating day.'
            ]

            saving.value = false

            Swal.fire(
                'Operating Days Required',
                'Please select at least one operating day.',
                'warning'
            )

            return
        }

        if (!form.effective_from) {
            errors.value.effective_from = [
                'Effective from date is required.'
            ]

            saving.value = false

            Swal.fire(
                'Effective Date Required',
                'Please select the effective from date.',
                'warning'
            )

            return
        }
    }

    // Frontend validation for individual dated flights.
    if (form.schedule_type === 'dated' && !form.flight_date) {

        errors.value.flight_date = [
            'Flight date is required.'
        ]

        saving.value = false

        Swal.fire(
            'Flight Date Required',
            'Please select the individual flight date.',
            'warning'
        )

        return
    }

    try {

        const payload = {
            ...form,

            // Only send recurring fields for recurring schedules.
            days_of_week: form.schedule_type === 'recurring'
                ? [...form.days_of_week]
                : null,

            effective_from: form.schedule_type === 'recurring'
                ? form.effective_from
                : null,

            effective_until: form.schedule_type === 'recurring'
                ? (form.effective_until || null)
                : null,

            // Only send flight_date for dated schedules.
            flight_date: form.schedule_type === 'dated'
                ? form.flight_date
                : null,

            flight_duration_minutes:
                form.flight_duration_minutes || null,

            total_seats:
                form.total_seats || null,

            arrival_day_offset:
                Number(form.arrival_day_offset),
        }

        let response

        if (editingSchedule.value) {

            response = await axios.put(
                `/troy-aviation/schedules/${editingSchedule.value.id}`,
                payload
            )

        } else {

            response = await axios.post(
                '/troy-aviation/schedules',
                payload
            )

        }


        await Swal.fire({
            icon: 'success',
            title: 'Schedule Saved Successfully!',
            html: `
        <div style="font-size: 15px; color: #4b5563;">
            ${response.data.message}
        </div>
    `,
            confirmButtonText: 'Continue',
            confirmButtonColor: '#075b9a',

            allowOutsideClick: false,
            allowEscapeKey: false,

            showConfirmButton: true,
            timer: undefined,

            heightAuto: false,
            backdrop: true,

            customClass: {
                popup: 'flight-success-popup',
                title: 'flight-success-title',
                confirmButton: 'flight-success-button'
            }
        });
        closeFormModal()
        loadSchedules()

    } catch (error) {

        if (error.response?.status === 422) {

            errors.value = error.response.data.errors || {}

            Swal.fire(
                'Validation Error',
                'Please check the required schedule information.',
                'warning'
            )

        } else {

            Swal.fire(
                'Error',
                error.response?.data?.message ||
                'Unable to save flight schedule.',
                'error'
            )

        }

    } finally {

        saving.value = false

    }
}


/*
|--------------------------------------------------------------------------
| VIEW DETAILS
|--------------------------------------------------------------------------
*/

const viewSchedule = async (schedule) => {
    try {
        const response = await axios.get(
            `/troy-aviation/schedules/${schedule.id}`
        )

        selectedSchedule.value = response.data.schedule
        showDetailsModal.value = true
    } catch (error) {
        Swal.fire(
            'Error',
            'Unable to load schedule details.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| UPDATE STATUS
|--------------------------------------------------------------------------
*/

const changeStatus = async (schedule, status) => {
    const labels = {
        draft: 'save as draft',
        published: 'publish',
        inactive: 'deactivate',
        cancelled: 'cancel',
    }

    const result = await Swal.fire({
        title: 'Change schedule status?',
        text: `Are you sure you want to ${labels[status]} this flight schedule?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, continue',
        cancelButtonText: 'Cancel',
    })

    if (!result.isConfirmed) return

    try {
        await axios.put(
            `/troy-aviation/schedules/${schedule.id}/status`,
            { status }
        )

        Swal.fire(
            'Updated',
            'Flight schedule status updated.',
            'success'
        )

        if (selectedSchedule.value?.id === schedule.id) {
            selectedSchedule.value.status = status
        }

        loadSchedules()
    } catch (error) {
        Swal.fire(
            'Error',
            error.response?.data?.message ||
            'Unable to update schedule status.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| DELETE SCHEDULE
|--------------------------------------------------------------------------
*/

const deleteSchedule = async (schedule) => {
    const result = await Swal.fire({
        title: 'Delete flight schedule?',
        html: `
            You are about to delete
            <strong>${schedule.flight_number}</strong>.
            <br>This action cannot be undone.
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
    })

    if (!result.isConfirmed) return

    try {
        await axios.delete(
            `/troy-aviation/schedules/${schedule.id}`
        )

        showDetailsModal.value = false

        Swal.fire(
            'Deleted',
            'Flight schedule deleted successfully.',
            'success'
        )

        loadSchedules()
    } catch (error) {
        Swal.fire(
            'Error',
            'Unable to delete flight schedule.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

const formatDate = (date) => {
    if (!date) return '—'

    return new Date(`${date.substring(0, 10)}T00:00:00`)
        .toLocaleDateString()
}

const formatDays = (days) => {
    if (!days?.length) return '—'

    return days.map(day => day.substring(0, 3)).join(', ')
}

const formatTime = (time) => {
    if (!time) return '—'

    return time.substring(0, 5)
}

const statusClass = (status) => {
    return {
        draft: 'status-draft',
        published: 'status-published',
        inactive: 'status-inactive',
        cancelled: 'status-cancelled',
    }[status] || 'status-draft'
}

/*
|--------------------------------------------------------------------------
| EXPORT SCHEDULES
|--------------------------------------------------------------------------
*/

const exportSchedules = (format) => {
    const params = new URLSearchParams({
        search: search.value || '',
        schedule_type: filterType.value || '',
        status: filterStatus.value || '',
    });

    const url = format === 'excel'
        ? '/troy-aviation/schedules/export/excel'
        : '/troy-aviation/schedules/export/pdf';

    window.location.href = `${url}?${params.toString()}`;
};

onMounted(loadSchedules)
</script>

<template>

    <Head title="Flight Schedule Management" />

    <MyTroyAviationLayout>
        <div class="troy-page">

            <!-- HEADER -->
            <div class="page-header">

                <div>
                    <h1>Flight Schedule Management</h1>

                    <p>
                        Create, manage and publish Troy Aviation
                        recurring and individual flight schedules.
                    </p>
                </div>

                <div class="header-actions">

                    <button class="export-btn excel-btn" @click="exportSchedules('excel')">
                        <span>📊</span>
                        Export Excel
                    </button>

                    <button class="export-btn pdf-btn" @click="exportSchedules('pdf')">
                        <span>📄</span>
                        Export PDF
                    </button>

                    <button class="primary-btn" @click="openCreateModal">
                        <span>＋</span>
                        Add Flight Schedule
                    </button>

                </div>

            </div>
            
            <!-- STATISTICS -->

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">✈</div>
                    <div>
                        <span>Total Schedules</span>
                        <h2>{{ statistics.total }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">↻</div>
                    <div>
                        <span>Recurring</span>
                        <h2>{{ statistics.recurring }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">▣</div>
                    <div>
                        <span>Dated Flights</span>
                        <h2>{{ statistics.dated }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <div>
                        <span>Published</span>
                        <h2>{{ statistics.published }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon gray">◷</div>
                    <div>
                        <span>Draft</span>
                        <h2>{{ statistics.draft }}</h2>
                    </div>
                </div>

            </div>

            <!-- FILTERS -->

            <div class="filter-card">

                <div class="filter-heading">
                    <div>
                        <h3>Flight Schedules</h3>
                        <p>Search and manage all registered flights.</p>
                    </div>
                </div>

                <div class="filter-grid">

                    <div class="filter-search">
                        <label>Search flights</label>

                        <input v-model="search" type="text" placeholder="Flight number, route or code..."
                            @keyup.enter="applyFilters" />
                    </div>

                    <div>
                        <label>Schedule Type</label>

                        <select v-model="filterType">
                            <option value="">All Types</option>
                            <option value="recurring">Recurring</option>
                            <option value="dated">Dated Flight</option>
                        </select>
                    </div>

                    <div>
                        <label>Status</label>

                        <select v-model="filterStatus">
                            <option value="">All Statuses</option>
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="inactive">Inactive</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button class="primary-btn" @click="applyFilters">
                            Search
                        </button>

                        <button class="light-btn" @click="clearFilters">
                            Reset
                        </button>
                    </div>

                </div>

                <!-- TABLE -->

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>Flight</th>
                                <th>Route</th>
                                <th>Schedule Type</th>
                                <th>Departure</th>
                                <th>Arrival</th>
                                <th>Operating Days / Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr v-if="loading">
                                <td colspan="8" class="empty-state">
                                    Loading flight schedules...
                                </td>
                            </tr>

                            <tr v-else-if="schedules.length === 0">
                                <td colspan="8" class="empty-state">
                                    No flight schedules found.
                                </td>
                            </tr>

                            <tr v-for="schedule in schedules" :key="schedule.id">
                                <td>
                                    <strong>
                                        {{ schedule.flight_number }}
                                    </strong>

                                    <small>
                                        {{ schedule.schedule_code }}
                                    </small>
                                </td>

                                <td>
                                    <strong>
                                        {{ schedule.departure_airport_code || schedule.departure_airport }}
                                    </strong>

                                    <small>
                                        to
                                        {{ schedule.destination_airport_code || schedule.destination_airport }}
                                    </small>
                                </td>

                                <td>
                                    <span class="type-badge" :class="schedule.schedule_type">
                                        {{
                                            schedule.schedule_type === 'recurring'
                                                ? 'Recurring'
                                                : 'Dated'
                                        }}
                                    </span>
                                </td>

                                <td>
                                    {{ formatTime(schedule.departure_time) }}
                                </td>

                                <td>
                                    {{ formatTime(schedule.arrival_time) }}

                                    <small v-if="schedule.arrival_day_offset > 0">
                                        +{{ schedule.arrival_day_offset }} day(s)
                                    </small>
                                </td>

                                <td>
                                    <span v-if="schedule.schedule_type === 'recurring'">
                                        {{ formatDays(schedule.days_of_week) }}
                                    </span>

                                    <span v-else>
                                        {{ formatDate(schedule.flight_date) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status-badge" :class="statusClass(schedule.status)">
                                        {{ schedule.status }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <button class="action-btn view" title="View" @click="viewSchedule(schedule)">
                                            View
                                        </button>

                                        <button class="action-btn edit" title="Edit" @click="openEditModal(schedule)">
                                            Edit
                                        </button>

                                        <button v-if="schedule.status !== 'published'" class="action-btn publish"
                                            @click="changeStatus(schedule, 'published')">
                                            Publish
                                        </button>

                                        <button v-else class="action-btn deactivate"
                                            @click="changeStatus(schedule, 'inactive')">
                                            Deactivate
                                        </button>

                                        <button class="action-btn delete" @click="deleteSchedule(schedule)">
                                            Delete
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
                        Page {{ currentPage }} of {{ lastPage }}
                    </span>

                    <div>
                        <button :disabled="currentPage <= 1" @click="changePage(currentPage - 1)">
                            Previous
                        </button>

                        <button :disabled="currentPage >= lastPage" @click="changePage(currentPage + 1)">
                            Next
                        </button>
                    </div>
                </div>

            </div>

            <!-- CREATE / EDIT MODAL -->

            <div v-if="showFormModal" class="modal-overlay" @click.self="closeFormModal">
                <div class="modal-container">

                    <div class="modal-header">
                        <div>
                            <h2>
                                {{
                                    editingSchedule
                                        ? 'Edit Flight Schedule'
                                        : 'Create Flight Schedule'
                                }}
                            </h2>

                            <p>
                                Enter the flight and operating information.
                            </p>
                        </div>

                        <button class="close-btn" @click="closeFormModal">
                            ×
                        </button>
                    </div>

                    <form @submit.prevent="saveSchedule">

                        <div class="modal-body">

                            <h3 class="form-section-title">
                                Schedule Information
                            </h3>

                            <div class="form-grid">

                                <div>
                                    <label>Schedule Type *</label>

                                    <select v-model="form.schedule_type">
                                        <option value="recurring">
                                            Recurring Schedule
                                        </option>

                                        <option value="dated">
                                            Individual Dated Flight
                                        </option>
                                    </select>

                                    <small class="error">
                                        {{ errors.schedule_type?.[0] }}
                                    </small>
                                </div>

                                <div>
                                    <label>Flight Number *</label>

                                    <input v-model="form.flight_number" placeholder="e.g. TA101" required />

                                    <small class="error">
                                        {{ errors.flight_number?.[0] }}
                                    </small>
                                </div>

                                <div>
                                    <label>Aircraft Type</label>

                                    <input v-model="form.aircraft_type" placeholder="e.g. Cessna Caravan" />
                                </div>

                                <div>
                                    <label>Status *</label>

                                    <select v-model="form.status">
                                        <option v-for="status in statuses" :key="status.value" :value="status.value">
                                            {{ status.label }}
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <h3 class="form-section-title">
                                Flight Route
                            </h3>

                            <div class="form-grid">

                                <div>
                                    <label>Departure Airport *</label>

                                    <input v-model="form.departure_airport" placeholder="Lusaka International Airport"
                                        required />
                                </div>

                                <div>
                                    <label>Departure Airport Code</label>

                                    <input v-model="form.departure_airport_code" placeholder="LUN" maxlength="10" />
                                </div>

                                <div>
                                    <label>Destination Airport *</label>

                                    <input v-model="form.destination_airport"
                                        placeholder="OR Tambo International Airport" required />
                                </div>

                                <div>
                                    <label>Destination Airport Code</label>

                                    <input v-model="form.destination_airport_code" placeholder="JNB" maxlength="10" />
                                </div>

                            </div>

                            <h3 class="form-section-title">
                                Flight Times
                            </h3>

                            <div class="form-grid">

                                <div>
                                    <label>Departure Time *</label>

                                    <input v-model="form.departure_time" type="time" required />
                                </div>

                                <div>
                                    <label>Arrival Time *</label>

                                    <input v-model="form.arrival_time" type="time" required />
                                </div>


                                <div>
                                    <label>Arrival Day Offset</label>

                                    <select v-model.number="form.arrival_day_offset">
                                        <option :value="0">Same day</option>
                                        <option :value="1">Next day</option>
                                        <option :value="2">Two days later</option>
                                    </select>
                                </div>

                                <div>
                                    <label>Time Zone *</label>

                                    <input v-model="form.timezone" placeholder="Africa/Lusaka" required />
                                </div>

                                <div>
                                    <label>Flight Duration (Minutes)</label>

                                    <input v-model="form.flight_duration_minutes" type="number" min="1"
                                        placeholder="120" />
                                </div>

                                <div>
                                    <label>Total Seats</label>

                                    <input v-model="form.total_seats" type="number" min="1" placeholder="50" />
                                </div>

                            </div>

                            <!-- RECURRING FIELDS -->


                            <!-- RECURRING FIELDS -->

                            <template v-if="isRecurring">

                                <h3 class="form-section-title">
                                    Recurring Operating Days
                                </h3>

                                <div class="form-group full-width">

                                    <label class="form-label">
                                        Operating Days
                                        <span class="required">*</span>
                                    </label>

                                    <p class="field-description">
                                        Select at least one day when this flight operates.
                                    </p>

                                    <div class="days-grid">

                                        <label v-for="day in weekdays" :key="day" class="day-option" :class="{
                                            active: form.days_of_week.includes(day)
                                        }">

                                            <input type="checkbox" :value="day" v-model="form.days_of_week" />

                                            <span>{{ day.substring(0, 3) }}</span>

                                        </label>

                                    </div>

                                    <p v-if="errors.days_of_week" class="error-message">
                                        {{ errors.days_of_week[0] }}
                                    </p>

                                </div>

                                <div class="form-grid date-fields">

                                    <div>
                                        <label>Effective From *</label>

                                        <input v-model="form.effective_from" type="date" required />

                                        <small class="error">
                                            {{ errors.effective_from?.[0] }}
                                        </small>
                                    </div>

                                    <div>
                                        <label>Effective Until</label>

                                        <input v-model="form.effective_until" type="date" />

                                        <small class="error">
                                            {{ errors.effective_until?.[0] }}
                                        </small>
                                    </div>

                                </div>

                            </template>

                            <!-- DATED FIELDS -->

                            <template v-if="isDated">

                                <h3 class="form-section-title">
                                    Individual Flight Date
                                </h3>

                                <div>
                                    <label>Flight Date *</label>

                                    <input v-model="form.flight_date" type="date" required />

                                    <small class="error">
                                        {{ errors.flight_date?.[0] }}
                                    </small>
                                </div>

                            </template>


                            <h3 class="form-section-title">
                                Additional Information
                            </h3>

                            <div>
                                <label>Description / Notes</label>

                                <textarea v-model="form.description" rows="4"
                                    placeholder="Additional flight information..."></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="light-btn" @click="closeFormModal">
                                Cancel
                            </button>

                            <button type="submit" class="primary-btn" :disabled="saving">
                                {{
                                    saving
                                        ? 'Saving...'
                                        : editingSchedule
                                            ? 'Update Schedule'
                                            : 'Create Schedule'
                                }}
                            </button>

                        </div>

                    </form>

                </div>
            </div>

            <!-- DETAILS MODAL -->

            <div v-if="showDetailsModal && selectedSchedule" class="modal-overlay"
                @click.self="showDetailsModal = false">
                <div class="modal-container details-modal">

                    <div class="modal-header">
                        <div>
                            <h2>Flight Schedule Details</h2>

                            <p>
                                {{ selectedSchedule.schedule_code }}
                            </p>
                        </div>

                        <button class="close-btn" @click="showDetailsModal = false">
                            ×
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="details-flight">
                            <h2>{{ selectedSchedule.flight_number }}</h2>

                            <span class="status-badge" :class="statusClass(selectedSchedule.status)">
                                {{ selectedSchedule.status }}
                            </span>
                        </div>

                        <div class="route-details">

                            <div>
                                <small>Departure</small>

                                <h3>
                                    {{
                                        selectedSchedule.departure_airport_code ||
                                        selectedSchedule.departure_airport
                                    }}
                                </h3>

                                <p>
                                    {{ selectedSchedule.departure_airport }}
                                </p>

                                <strong>
                                    {{ formatTime(selectedSchedule.departure_time) }}
                                </strong>
                            </div>

                            <div class="route-arrow">→</div>

                            <div>
                                <small>Destination</small>

                                <h3>
                                    {{
                                        selectedSchedule.destination_airport_code ||
                                        selectedSchedule.destination_airport
                                    }}
                                </h3>

                                <p>
                                    {{ selectedSchedule.destination_airport }}
                                </p>

                                <strong>
                                    {{ formatTime(selectedSchedule.arrival_time) }}
                                </strong>
                            </div>

                        </div>

                        <div class="details-grid">

                            <div>
                                <small>Schedule Type</small>
                                <strong>{{ selectedSchedule.schedule_type }}</strong>
                            </div>

                            <div>
                                <small>Aircraft</small>
                                <strong>{{ selectedSchedule.aircraft_type || '—' }}</strong>
                            </div>

                            <div>
                                <small>Time Zone</small>
                                <strong>{{ selectedSchedule.timezone }}</strong>
                            </div>

                            <div>
                                <small>Duration</small>
                                <strong>
                                    {{
                                        selectedSchedule.flight_duration_minutes
                                            ? selectedSchedule.flight_duration_minutes + ' minutes'
                                            : '—'
                                    }}
                                </strong>
                            </div>

                            <div>
                                <small>Total Seats</small>
                                <strong>{{ selectedSchedule.total_seats || '—' }}</strong>
                            </div>

                            <div>
                                <small>Arrival Day Offset</small>
                                <strong>
                                    {{ selectedSchedule.arrival_day_offset }} day(s)
                                </strong>
                            </div>

                            <div v-if="selectedSchedule.schedule_type === 'recurring'">
                                <small>Operating Days</small>
                                <strong>
                                    {{ formatDays(selectedSchedule.days_of_week) }}
                                </strong>
                            </div>

                            <div v-if="selectedSchedule.schedule_type === 'recurring'">
                                <small>Effective Period</small>
                                <strong>
                                    {{ formatDate(selectedSchedule.effective_from) }}
                                    –
                                    {{ formatDate(selectedSchedule.effective_until) }}
                                </strong>
                            </div>

                            <div v-if="selectedSchedule.schedule_type === 'dated'">
                                <small>Flight Date</small>
                                <strong>
                                    {{ formatDate(selectedSchedule.flight_date) }}
                                </strong>
                            </div>

                        </div>

                        <div v-if="selectedSchedule.description" class="description-box">
                            <small>Description</small>
                            <p>{{ selectedSchedule.description }}</p>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button class="light-btn" @click="showDetailsModal = false">
                            Close
                        </button>

                        <button class="primary-btn" @click="showDetailsModal = false; openEditModal(selectedSchedule)">
                            Edit Schedule
                        </button>

                    </div>

                </div>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.troy-page {
    padding: 10px;
    width: 100%;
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
    font-size: 27px;
    font-weight: 700;
    color: #111827;
}

.page-header p,
.filter-heading p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 14px;
}

.primary-btn,
.light-btn {
    border: 0;
    border-radius: 7px;
    padding: 10px 16px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.primary-btn {
    color: white;
    background: #075b9a;
}

.primary-btn:hover {
    background: #064675;
}

.primary-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.light-btn {
    background: #f3f4f6;
    color: #374151;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 22px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 19px;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
}

.stat-card span {
    font-size: 12px;
    color: #6b7280;
}

.stat-card h2 {
    font-size: 25px;
    margin: 3px 0 0;
    color: #111827;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    font-size: 20px;
}

.blue {
    background: #dbeafe;
    color: #1d4ed8;
}

.purple {
    background: #ede9fe;
    color: #6d28d9;
}

.orange {
    background: #ffedd5;
    color: #c2410c;
}

.green {
    background: #dcfce7;
    color: #15803d;
}

.gray {
    background: #f3f4f6;
    color: #4b5563;
}

.filter-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 20px;
}

.filter-heading {
    margin-bottom: 20px;
}

.filter-heading h3 {
    margin: 0;
    font-size: 18px;
    color: #111827;
}

.filter-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 13px;
    align-items: end;
    margin-bottom: 22px;
}

.filter-grid label,
.modal-body label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}

.filter-grid input,
.filter-grid select,
.modal-body input,
.modal-body select,
.modal-body textarea {
    width: 100%;
    padding: 10px 11px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    outline: none;
    font-size: 13px;
    color: #374151;
    background: white;
}

.filter-grid input:focus,
.filter-grid select:focus,
.modal-body input:focus,
.modal-body select:focus,
.modal-body textarea:focus {
    border-color: #075b9a;
    box-shadow: 0 0 0 2px #075b9a15;
}

.filter-actions {
    display: flex;
    gap: 7px;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

th {
    padding: 13px 11px;
    background: #f9fafb;
    text-align: left;
    color: #6b7280;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .04em;
}

td {
    padding: 14px 11px;
    border-bottom: 1px solid #f0f0f0;
    color: #374151;
    font-size: 13px;
}

td strong,
td small {
    display: block;
}

td small {
    color: #9ca3af;
    margin-top: 4px;
    font-size: 11px;
}

.empty-state {
    text-align: center;
    padding: 35px;
    color: #9ca3af;
}

.type-badge,
.status-badge {
    display: inline-block;
    border-radius: 20px;
    padding: 5px 9px;
    font-size: 11px;
    font-weight: 600;
    text-transform: capitalize;
}

.type-badge.recurring {
    background: #ede9fe;
    color: #6d28d9;
}

.type-badge.dated {
    background: #dbeafe;
    color: #1d4ed8;
}

.status-draft {
    background: #f3f4f6;
    color: #4b5563;
}

.status-published {
    background: #dcfce7;
    color: #15803d;
}

.status-inactive {
    background: #ffedd5;
    color: #c2410c;
}

.status-cancelled {
    background: #fee2e2;
    color: #b91c1c;
}

.action-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.action-btn {
    padding: 6px 8px;
    border: 0;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.action-btn.view {
    background: #dbeafe;
    color: #1d4ed8;
}

.action-btn.edit {
    background: #f3f4f6;
    color: #374151;
}

.action-btn.publish {
    background: #dcfce7;
    color: #15803d;
}

.action-btn.deactivate {
    background: #ffedd5;
    color: #c2410c;
}

.action-btn.delete {
    background: #fee2e2;
    color: #b91c1c;
}

.pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 18px;
    color: #6b7280;
    font-size: 13px;
}

.pagination div {
    display: flex;
    gap: 7px;
}

.pagination button {
    padding: 8px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    background: white;
    cursor: pointer;
}

.pagination button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(17, 24, 39, 0.65);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
    overscroll-behavior: contain;
}

.modal-container {
    width: 100%;
    max-width: 850px;
    height: 90vh;
    max-height: 90vh;
    min-height: 0;
    background: #ffffff;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    flex-shrink: 0;
}

.header-actions {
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
    cursor: pointer;
    transition: 0.2s ease;
    border: none;
}

.excel-btn {
    background: #16834a;
    color: #fff;
}

.excel-btn:hover {
    background: #11683a;
}

.pdf-btn {
    background: #b42318;
    color: #fff;
}

.pdf-btn:hover {
    background: #8f1c14;
}

@media (max-width: 768px) {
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
}

:global(.swal2-container) {
    z-index: 20000 !important;
}

:global(.swal2-popup) {
    z-index: 20001 !important;
}

.modal-container>form {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    min-height: 0;
    overflow: hidden;
}

.details-modal {
    max-width: 750px;
}

.modal-header,
.modal-footer {
    padding: 18px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.modal-header {
    flex-shrink: 0;
    border-bottom: 1px solid #e5e7eb;
}

.modal-footer {
    flex-shrink: 0;
    border-top: 1px solid #e5e7eb;
    border-bottom: 0;
    background: #ffffff;
    position: relative;
    z-index: 2;
}

.modal-header h2 {
    margin: 0;
    font-size: 19px;
    color: #111827;
}

.modal-header p {
    margin: 5px 0 0;
    color: #6b7280;
    font-size: 12px;
}

.close-btn {
    border: 0;
    background: transparent;
    color: #6b7280;
    font-size: 28px;
    cursor: pointer;
}

.modal-body {
    padding: 22px;
    flex: 1 1 auto;
    min-height: 0;
    max-height: 100%;
    overflow-y: auto;
    overflow-x: hidden;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: #075b9a #f1f5f9;
}

/* Chrome, Edge and Safari */
.modal-body::-webkit-scrollbar {
    width: 8px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #075b9a;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #064675;
}

.form-section-title {
    margin: 12px 0 15px;
    padding-bottom: 9px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
    color: #075b9a;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.weekday-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 12px;
}

.weekday-option {
    display: flex !important;
    align-items: center;
    gap: 7px;
    padding: 9px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    cursor: pointer;
}

.weekday-option input {
    width: auto;
}

.error {
    display: block;
    color: #dc2626;
    font-size: 11px;
    margin-top: 4px;
}

.details-flight {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.details-flight h2 {
    font-size: 24px;
    color: #075b9a;
}

.route-details {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    gap: 20px;
    padding: 20px;
    background: #f9fafb;
    border-radius: 10px;
    margin: 15px 0 20px;
}

.route-details small,
.details-grid small,
.description-box small {
    display: block;
    color: #9ca3af;
    margin-bottom: 7px;
    font-size: 11px;
}

.route-details h3 {
    margin: 0;
    font-size: 22px;
}

.route-details p {
    color: #6b7280;
    font-size: 12px;
}

.route-arrow {
    font-size: 24px;
    color: #075b9a;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.details-grid strong {
    color: #374151;
    font-size: 13px;
}

.description-box {
    margin-top: 20px;
    padding: 15px;
    background: #f9fafb;
    border-radius: 8px;
}

.description-box p {
    margin: 0;
    font-size: 13px;
    color: #374151;
    white-space: pre-wrap;
}

@media (max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .filter-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 650px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .filter-grid,
    .form-grid {
        grid-template-columns: 1fr;
    }

    .route-details {
        gap: 10px;
        padding: 12px;
    }

    .route-details h3 {
        font-size: 17px;
    }

    .modal-overlay {
        padding: 8px;
    }

    .modal-container {
        height: 95vh;
        max-height: 95vh;
    }

    .modal-header,
    .modal-footer {
        padding: 14px 16px;
    }

    .modal-body {
        padding: 16px;
    }
}

.days-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 8px;
    margin-top: 12px;
}

.day-option {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 45px;
    padding: 8px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #fff;
    color: #374151;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s ease;
}

.day-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.day-option.active {
    background: #0B1F3A;
    color: white;
    border-color: #0B1F3A;
}

.field-description {
    color: #6b7280;
    font-size: 13px;
    margin: 5px 0;
}

.required {
    color: #dc2626;
}

.error-message {
    color: #dc2626;
    font-size: 12px;
    margin-top: 6px;
}

@media (max-width: 650px) {
    .days-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}
</style>
