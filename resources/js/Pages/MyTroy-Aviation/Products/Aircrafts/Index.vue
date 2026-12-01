<!-- resources\js\Pages\MyTroy-Aviation\Products\Aircrafts\Index.vue -->
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Swal from 'sweetalert2';

import {
    PlusOutlined,
    SearchOutlined,
    ReloadOutlined,
    EditOutlined,
    EyeOutlined,
    DeleteOutlined,
    ToolOutlined,
    WarningOutlined,
    CheckCircleOutlined,
    AppstoreOutlined,
    RocketOutlined,
} from '@ant-design/icons-vue';

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    aircrafts: {
        type: Object,
        default: () => ({
            data: [],
            links: [],
            current_page: 1,
            last_page: 1,
            total: 0,
        }),
    },

    statistics: {
        type: Object,
        default: () => ({
            total: 0,
            active: 0,
            maintenance: 0,
            grounded: 0,
            inactive: 0,
            retired: 0,
            passenger: 0,
            cargo: 0,
        }),
    },

    filters: {
        type: Object,
        default: () => ({
            search: '',
            category: '',
            status: '',
            ownership_type: '',
        }),
    },

    options: {
        type: Object,
        default: () => ({
            categories: [],
            statuses: [],
            ownership_types: [],
        }),
    },
});

/*
|--------------------------------------------------------------------------
| MODAL STATE
|--------------------------------------------------------------------------
*/

const modalVisible = ref(false);
const isEditing = ref(false);
const selectedAircraft = ref(null);
const imagePreview = ref(null);
const imageInput = ref(null);

/*
|--------------------------------------------------------------------------
| SEARCH AND FILTERS
|--------------------------------------------------------------------------
*/

const filterForm = ref({
    search: props.filters.search || '',
    category: props.filters.category || '',
    status: props.filters.status || '',
    ownership_type: props.filters.ownership_type || '',
});

const hasFilters = computed(() => {
    return Object.values(filterForm.value).some(value => value !== '');
});

function applyFilters() {
    router.get(
        '/troy-aviation/aircraft',
        filterForm.value,
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
}

function clearFilters() {
    filterForm.value = {
        search: '',
        category: '',
        status: '',
        ownership_type: '',
    };

    applyFilters();
}

/*
|--------------------------------------------------------------------------
| AIRCRAFT FORM
|--------------------------------------------------------------------------
*/

const form = useForm({
    registration: '',
    aircraft_name: '',
    manufacturer: '',
    model: '',
    serial_number: '',
    aircraft_category: 'passenger',
    aircraft_type: '',
    year_manufactured: '',
    passenger_capacity: '',
    cargo_payload_kg: '',
    maximum_takeoff_weight_kg: '',
    maximum_range_km: '',
    cruising_speed_kmh: '',
    engine_count: '',
    engine_type: '',
    fuel_type: '',
    ownership_type: 'owned',
    acquisition_date: '',
    home_base: '',
    status: 'active',
    image: null,
    remarks: '',
});

/*
|--------------------------------------------------------------------------
| FORM HELPERS
|--------------------------------------------------------------------------
*/

function resetForm() {
    // Release previously generated preview URL.
    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value);
    }

    form.reset();
    form.clearErrors();

    imagePreview.value = null;
    selectedAircraft.value = null;
    isEditing.value = false;

    if (imageInput.value) {
        imageInput.value.value = '';
    }
}

// function resetForm() {
//     form.reset();
//     form.clearErrors();

//     imagePreview.value = null;
//     selectedAircraft.value = null;
//     isEditing.value = false;
// }

function openCreateModal() {
    resetForm();

    isEditing.value = false;
    modalVisible.value = true;
}

function openEditModal(aircraft) {
    resetForm();

    isEditing.value = true;
    selectedAircraft.value = aircraft;

    Object.assign(form, {
        registration: aircraft.registration ?? '',
        aircraft_name: aircraft.aircraft_name ?? '',
        manufacturer: aircraft.manufacturer ?? '',
        model: aircraft.model ?? '',
        serial_number: aircraft.serial_number ?? '',

        aircraft_category: aircraft.aircraft_category ?? 'passenger',
        aircraft_type: aircraft.aircraft_type ?? '',

        year_manufactured: aircraft.year_manufactured ?? '',

        passenger_capacity: aircraft.passenger_capacity ?? '',
        cargo_payload_kg: aircraft.cargo_payload_kg ?? '',

        maximum_takeoff_weight_kg:
            aircraft.maximum_takeoff_weight_kg ?? '',

        maximum_range_km: aircraft.maximum_range_km ?? '',
        cruising_speed_kmh: aircraft.cruising_speed_kmh ?? '',

        engine_count: aircraft.engine_count ?? '',
        engine_type: aircraft.engine_type ?? '',
        fuel_type: aircraft.fuel_type ?? '',

        ownership_type: aircraft.ownership_type ?? 'owned',

        acquisition_date: aircraft.acquisition_date
            ? String(aircraft.acquisition_date).substring(0, 10)
            : '',

        home_base: aircraft.home_base ?? '',
        status: aircraft.status ?? 'active',

        remarks: aircraft.remarks ?? '',

        // No replacement image has been selected yet.
        image: null,
    });

    // Existing photograph remains available.
    imagePreview.value = aircraft.image_url || aircraftImage(aircraft);

    modalVisible.value = true;
}

// function openEditModal(aircraft) {
//     resetForm();

//     isEditing.value = true;
//     selectedAircraft.value = aircraft;

//     form.registration = aircraft.registration || '';
//     form.aircraft_name = aircraft.aircraft_name || '';
//     form.manufacturer = aircraft.manufacturer || '';
//     form.model = aircraft.model || '';
//     form.serial_number = aircraft.serial_number || '';

//     form.aircraft_category = aircraft.aircraft_category || 'passenger';
//     form.aircraft_type = aircraft.aircraft_type || '';

//     form.year_manufactured = aircraft.year_manufactured || '';

//     form.passenger_capacity = aircraft.passenger_capacity ?? '';
//     form.cargo_payload_kg = aircraft.cargo_payload_kg ?? '';

//     form.maximum_takeoff_weight_kg =
//         aircraft.maximum_takeoff_weight_kg ?? '';

//     form.maximum_range_km = aircraft.maximum_range_km ?? '';
//     form.cruising_speed_kmh = aircraft.cruising_speed_kmh ?? '';
//     form.engine_count = aircraft.engine_count ?? '';

//     form.engine_type = aircraft.engine_type || '';
//     form.fuel_type = aircraft.fuel_type || '';

//     form.ownership_type = aircraft.ownership_type || 'owned';
//     form.acquisition_date = aircraft.acquisition_date
//         ? String(aircraft.acquisition_date).substring(0, 10)
//         : '';

//     form.home_base = aircraft.home_base || '';
//     form.status = aircraft.status || 'active';
//     form.remarks = aircraft.remarks || '';

//     modalVisible.value = true;
// }

function closeModal() {
    if (form.processing) return;

    modalVisible.value = false;
    resetForm();
}

/*
|--------------------------------------------------------------------------
| AIRCRAFT IMAGE
|--------------------------------------------------------------------------
*/
function handleImageUpload(event) {
    const file = event.target.files?.[0];

    if (!file) return;

    if (!file.type.startsWith('image/')) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid image',
            text: 'Please select a valid image file.',
        });

        event.target.value = '';
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        Swal.fire({
            icon: 'warning',
            title: 'Image too large',
            text: 'The aircraft image must not exceed 5 MB.',
        });

        event.target.value = '';
        return;
    }

    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value);
    }

    form.image = file;
    imagePreview.value = URL.createObjectURL(file);
}

// function handleImageUpload(event) {
//     const file = event.target.files?.[0];

//     if (!file) return;

//     if (!file.type.startsWith('image/')) {
//         Swal.fire({
//             icon: 'error',
//             title: 'Invalid image',
//             text: 'Please select a valid image file.',
//         });

//         event.target.value = '';
//         return;
//     }

//     if (file.size > 5 * 1024 * 1024) {
//         Swal.fire({
//             icon: 'warning',
//             title: 'Image too large',
//             text: 'The aircraft image must not exceed 5 MB.',
//         });

//         event.target.value = '';
//         return;
//     }

//     form.image = file;
//     imagePreview.value = URL.createObjectURL(file);
// }

function aircraftImage(aircraft) {
    if (!aircraft?.image_path) return null;

    return `/storage/${aircraft.image_path}`;
}

const displayedImage = computed(() => {
    if (imagePreview.value) {
        return imagePreview.value;
    }

    if (selectedAircraft.value?.image_path) {
        return aircraftImage(selectedAircraft.value);
    }

    return null;
});

/*
|--------------------------------------------------------------------------
| CREATE AIRCRAFT
|--------------------------------------------------------------------------
*/

function submitCreate() {
    form.post('/troy-aviation/aircraft', {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            modalVisible.value = false;
            resetForm();

            Swal.fire({
                icon: 'success',
                title: 'Aircraft registered',
                text: 'The aircraft has been successfully added to your fleet.',
                timer: 2500,
                showConfirmButton: false,
            });
        },
    });
}

/*
|--------------------------------------------------------------------------
| UPDATE AIRCRAFT
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| UPDATE AIRCRAFT
|--------------------------------------------------------------------------
*/

function submitUpdate() {
    if (!selectedAircraft.value) {
        Swal.fire({
            icon: 'error',
            title: 'No aircraft selected',
            text: 'Please select an aircraft to update.',
        });

        return;
    }

    const aircraftId = selectedAircraft.value.id;

    form.transform(data => ({
        ...data,
        _method: 'PUT',
    })).post(`/troy-aviation/aircraft/${aircraftId}`, {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            modalVisible.value = false;

            resetForm();

            Swal.fire({
                icon: 'success',
                title: 'Aircraft updated successfully!',
                text: 'The aircraft information has been saved.',
                timer: 2500,
                showConfirmButton: false,
            });
        },

        onError: (errors) => {
            console.error('Aircraft update validation errors:', errors);
        },

        onFinish: () => {
            // Restore normal form transformation.
            form.transform(data => data);
        },
    });
}

// function submitUpdate() {
//     if (!selectedAircraft.value) return;

//     const url = `/troy-aviation/aircraft/${selectedAircraft.value.id}`;

//     form.transform(data => ({
//         ...data,
//         _method: 'put',
//     })).post(url, {
//         forceFormData: true,
//         preserveScroll: true,

//         onSuccess: () => {
//             modalVisible.value = false;
//             resetForm();

//             Swal.fire({
//                 icon: 'success',
//                 title: 'Aircraft updated',
//                 text: 'Aircraft information has been updated successfully.',
//                 timer: 2500,
//                 showConfirmButton: false,
//             });
//         },

//         onFinish: () => {
//             form.transform(data => data);
//         },
//     });
// }

function submitForm() {
    if (isEditing.value) {
        submitUpdate();
    } else {
        submitCreate();
    }
}

/*
|--------------------------------------------------------------------------
| DELETE AIRCRAFT
|--------------------------------------------------------------------------
*/

function deleteAircraft(aircraft) {
    Swal.fire({
        title: 'Delete aircraft?',
        text: `Are you sure you want to delete ${aircraft.registration}? This action cannot be undone.`,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',

        confirmButtonText: 'Yes, delete aircraft',
        cancelButtonText: 'Cancel',
    }).then(result => {
        if (!result.isConfirmed) return;

        router.delete(`/troy-aviation/aircraft/${aircraft.id}`, {
            preserveScroll: true,

            onSuccess: () => {
                Swal.fire({
                    icon: 'success',
                    title: 'Aircraft deleted',
                    text: 'The aircraft has been removed from your fleet.',
                    timer: 2000,
                    showConfirmButton: false,
                });
            },
        });
    });
}

/*
|--------------------------------------------------------------------------
| DISPLAY HELPERS
|--------------------------------------------------------------------------
*/

function formatLabel(value) {
    if (!value) return '—';

    return String(value)
        .replaceAll('_', ' ')
        .replace(/\b\w/g, character => character.toUpperCase());
}

function statusClass(status) {
    const classes = {
        active: 'status-active',
        maintenance: 'status-maintenance',
        grounded: 'status-grounded',
        inactive: 'status-inactive',
        retired: 'status-retired',
    };

    return classes[status] || 'status-default';
}

function statusIcon(status) {
    const icons = {
        active: '✓',
        maintenance: '⚙',
        grounded: '!',
        inactive: '○',
        retired: '—',
    };

    return icons[status] || '○';
}

function pagination(link) {
    if (!link.url) return;

    router.get(link.url, {}, {
        preserveState: true,
        preserveScroll: true,
    });
}

function goToAircraft(aircraft) {
    router.visit(`/troy-aviation/aircraft/${aircraft.id}`);
}
</script>

<template>
    <Head title="Aircraft Fleet Management" />

    <MyTroyAviationLayout>
        <div class="troy-page">

            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <div class="page-header">

                <div>
                    <div class="page-eyebrow">
                        TROY AVIATION / FLEET OPERATIONS
                    </div>

                    <h1>
                        Aircraft Fleet Management
                    </h1>

                    <p>
                        Manage aircraft registration, specifications,
                        ownership and operational status.
                    </p>
                </div>

                <div class="header-actions">

                    <button
                        type="button"
                        class="btn-secondary"
                        @click="router.reload({ preserveScroll: true })"
                    >
                        <ReloadOutlined />
                        Refresh
                    </button>

                    <button
                        type="button"
                        class="btn-primary"
                        @click="openCreateModal"
                    >
                        <PlusOutlined />
                        Add Aircraft
                    </button>

                </div>

            </div>


            <!-- =====================================================
                 STATISTICS
            ====================================================== -->

            <div class="statistics-grid">

                <div class="stat-card">
                    <div class="stat-icon icon-blue">
                        <AppstoreOutlined />
                    </div>

                    <div>
                        <span>Total Aircraft</span>
                        <h2>{{ statistics.total || 0 }}</h2>
                        <small>Registered fleet</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green">
                        <CheckCircleOutlined />
                    </div>

                    <div>
                        <span>Active Aircraft</span>
                        <h2>{{ statistics.active || 0 }}</h2>
                        <small>Operational status</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-orange">
                        <ToolOutlined />
                    </div>

                    <div>
                        <span>In Maintenance</span>
                        <h2>{{ statistics.maintenance || 0 }}</h2>
                        <small>Under maintenance</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-red">
                        <WarningOutlined />
                    </div>

                    <div>
                        <span>Grounded</span>
                        <h2>{{ statistics.grounded || 0 }}</h2>
                        <small>Not operational</small>
                    </div>
                </div>

            </div>


            <!-- =====================================================
                 CATEGORY SUMMARY
            ====================================================== -->

            <div class="category-summary">

                <div class="category-item">
                    <div class="category-icon passenger-icon">
                        <RocketOutlined />
                    </div>

                    <div>
                        <span>Passenger Aircraft</span>
                        <strong>{{ statistics.passenger || 0 }}</strong>
                    </div>
                </div>

                <div class="category-item">
                    <div class="category-icon cargo-icon">
                        <AppstoreOutlined />
                    </div>

                    <div>
                        <span>Cargo Aircraft</span>
                        <strong>{{ statistics.cargo || 0 }}</strong>
                    </div>
                </div>

                <div class="category-item">
                    <div class="category-icon maintenance-icon">
                        <ToolOutlined />
                    </div>

                    <div>
                        <span>Inactive Aircraft</span>
                        <strong>{{ statistics.inactive || 0 }}</strong>
                    </div>
                </div>

                <div class="category-item">
                    <div class="category-icon retired-icon">
                        <WarningOutlined />
                    </div>

                    <div>
                        <span>Retired Aircraft</span>
                        <strong>{{ statistics.retired || 0 }}</strong>
                    </div>
                </div>

            </div>


            <!-- =====================================================
                 AIRCRAFT TABLE
            ====================================================== -->

            <div class="table-card">

                <div class="table-header">

                    <div>
                        <h2>Aircraft Register</h2>

                        <p>
                            View and manage all aircraft registered in
                            your fleet.
                        </p>
                    </div>

                    <span class="record-count">
                        {{ aircrafts.total || 0 }} Aircraft
                    </span>

                </div>


                <!-- FILTERS -->

                <div class="filters-container">

                    <div class="search-box">
                        <SearchOutlined />

                        <input
                            v-model="filterForm.search"
                            type="text"
                            placeholder="Search registration, manufacturer, model..."
                            @keyup.enter="applyFilters"
                        />
                    </div>

                    <select
                        v-model="filterForm.category"
                        @change="applyFilters"
                    >
                        <option value="">All Categories</option>

                        <option
                            v-for="category in options.categories"
                            :key="category"
                            :value="category"
                        >
                            {{ formatLabel(category) }}
                        </option>
                    </select>

                    <select
                        v-model="filterForm.status"
                        @change="applyFilters"
                    >
                        <option value="">All Statuses</option>

                        <option
                            v-for="status in options.statuses"
                            :key="status"
                            :value="status"
                        >
                            {{ formatLabel(status) }}
                        </option>
                    </select>

                    <select
                        v-model="filterForm.ownership_type"
                        @change="applyFilters"
                    >
                        <option value="">All Ownership</option>

                        <option
                            v-for="ownership in options.ownership_types"
                            :key="ownership"
                            :value="ownership"
                        >
                            {{ formatLabel(ownership) }}
                        </option>
                    </select>

                    <button
                        type="button"
                        class="filter-button"
                        @click="applyFilters"
                    >
                        <SearchOutlined />
                        Search
                    </button>

                    <button
                        v-if="hasFilters"
                        type="button"
                        class="clear-button"
                        @click="clearFilters"
                    >
                        Clear
                    </button>

                </div>


                <!-- TABLE -->

                <div class="table-responsive">

                    <table class="aircraft-table">

                        <thead>
                            <tr>
                                <th>Aircraft</th>
                                <th>Registration</th>
                                <th>Category</th>
                                <th>Manufacturer / Model</th>
                                <th>Capacity</th>
                                <th>Ownership</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="aircraft in aircrafts.data"
                                :key="aircraft.id"
                            >

                                <!-- AIRCRAFT -->

                                <td>
                                    <div class="aircraft-info">

                                        <div class="aircraft-photo">

                                            <img
                                                v-if="aircraftImage(aircraft)"
                                                :src="aircraftImage(aircraft)"
                                                :alt="aircraft.registration"
                                            />

                                            <RocketOutlined v-else />

                                        </div>

                                        <div>
                                            <strong>
                                                {{ aircraft.aircraft_name || aircraft.registration }}
                                            </strong>

                                            <small>
                                                {{ aircraft.aircraft_type || 'Aircraft' }}
                                            </small>
                                        </div>

                                    </div>
                                </td>


                                <!-- REGISTRATION -->

                                <td>
                                    <span class="registration-number">
                                        {{ aircraft.registration }}
                                    </span>

                                    <small
                                        v-if="aircraft.serial_number"
                                        class="serial-number"
                                    >
                                        S/N: {{ aircraft.serial_number }}
                                    </small>
                                </td>


                                <!-- CATEGORY -->

                                <td>
                                    <span class="category-badge">
                                        {{ formatLabel(aircraft.aircraft_category) }}
                                    </span>
                                </td>


                                <!-- MANUFACTURER -->

                                <td>
                                    <strong>
                                        {{ aircraft.manufacturer }}
                                    </strong>

                                    <small class="table-subtext">
                                        {{ aircraft.model }}
                                    </small>
                                </td>


                                <!-- CAPACITY -->

                                <td>
                                    <strong>
                                        {{ aircraft.passenger_capacity ?? '—' }}
                                    </strong>

                                    <small class="table-subtext">
                                        Passengers
                                    </small>
                                </td>


                                <!-- OWNERSHIP -->

                                <td>
                                    {{ formatLabel(aircraft.ownership_type) }}
                                </td>


                                <!-- STATUS -->

                                <td>
                                    <span
                                        class="status-badge"
                                        :class="statusClass(aircraft.status)"
                                    >
                                        <span class="status-dot">
                                            {{ statusIcon(aircraft.status) }}
                                        </span>

                                        {{ formatLabel(aircraft.status) }}
                                    </span>
                                </td>


                                <!-- ACTIONS -->

                                <td>
                                    <div class="action-buttons">

                                        <button
                                            type="button"
                                            class="action-btn view-btn"
                                            title="View aircraft"
                                            @click="goToAircraft(aircraft)"
                                        >
                                            <EyeOutlined />
                                        </button>

                                        <button
                                            type="button"
                                            class="action-btn edit-btn"
                                            title="Edit aircraft"
                                            @click="openEditModal(aircraft)"
                                        >
                                            <EditOutlined />
                                        </button>

                                        <button
                                            type="button"
                                            class="action-btn delete-btn"
                                            title="Delete aircraft"
                                            @click="deleteAircraft(aircraft)"
                                        >
                                            <DeleteOutlined />
                                        </button>

                                    </div>
                                </td>

                            </tr>


                            <!-- EMPTY STATE -->

                            <tr v-if="!aircrafts.data?.length">

                                <td colspan="8">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            <RocketOutlined />
                                        </div>

                                        <h3>No aircraft found</h3>

                                        <p>
                                            No aircraft match your search.
                                            Register an aircraft or adjust
                                            your filters.
                                        </p>

                                        <button
                                            type="button"
                                            class="btn-primary"
                                            @click="openCreateModal"
                                        >
                                            <PlusOutlined />
                                            Register Aircraft
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                <div
                    v-if="aircrafts.links?.length"
                    class="pagination-container"
                >

                    <div class="pagination-info">
                        Showing
                        {{ aircrafts.from || 0 }}
                        to
                        {{ aircrafts.to || 0 }}
                        of
                        {{ aircrafts.total || 0 }}
                        aircraft
                    </div>

                    <div class="pagination-links">

                        <button
                            v-for="(link, index) in aircrafts.links"
                            :key="index"
                            type="button"
                            class="pagination-button"
                            :class="{
                                active: link.active,
                                disabled: !link.url,
                            }"
                            :disabled="!link.url"
                            @click="pagination(link)"
                            v-html="link.label"
                        />

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 CREATE / EDIT MODAL
            ====================================================== -->

            <a-modal
                v-model:open="modalVisible"
                :title="null"
                :footer="null"
                :width="900"
                :mask-closable="false"
                destroy-on-close
                wrap-class-name="aircraft-modal-wrapper"
                @cancel="closeModal"
            >

                <div class="aircraft-modal">

                    <!-- MODAL HEADER -->

                    <div class="modal-heading">

                        <div class="modal-heading-icon">
                                 <RocketOutlined />
                        </div>

                        <div>
                            <h2>
                                {{ isEditing ? 'Edit Aircraft' : 'Register New Aircraft' }}
                            </h2>

                            <p>
                                {{
                                    isEditing
                                        ? 'Update aircraft information and operational details.'
                                        : 'Enter the aircraft information to add it to your fleet.'
                                }}
                            </p>
                        </div>

                    </div>


                    <!-- FORM -->

                    <form
                        class="aircraft-form"
                        @submit.prevent="submitForm"
                        enctype="multipart/form-data"
                    >

                        <!-- GENERAL INFORMATION -->

                        <div class="form-section">

                            <div class="section-heading">
                                <span>01</span>
                                <div>
                                    <h3>General Information</h3>
                                    <p>Aircraft identification and classification.</p>
                                </div>
                            </div>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>
                                        Aircraft Registration
                                        <span>*</span>
                                    </label>

                                    <input
                                        v-model="form.registration"
                                        type="text"
                                        placeholder="e.g. 9J-ABC"
                                        required
                                    />

                                    <small
                                        v-if="form.errors.registration"
                                        class="error-text"
                                    >
                                        {{ form.errors.registration }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Aircraft Name</label>

                                    <input
                                        v-model="form.aircraft_name"
                                        type="text"
                                        placeholder="Enter aircraft name"
                                    />

                                    <small
                                        v-if="form.errors.aircraft_name"
                                        class="error-text"
                                    >
                                        {{ form.errors.aircraft_name }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>
                                        Manufacturer
                                        <span>*</span>
                                    </label>

                                    <input
                                        v-model="form.manufacturer"
                                        type="text"
                                        placeholder="e.g. Cessna"
                                        required
                                    />

                                    <small
                                        v-if="form.errors.manufacturer"
                                        class="error-text"
                                    >
                                        {{ form.errors.manufacturer }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>
                                        Aircraft Model
                                        <span>*</span>
                                    </label>

                                    <input
                                        v-model="form.model"
                                        type="text"
                                        placeholder="e.g. Grand Caravan"
                                        required
                                    />

                                    <small
                                        v-if="form.errors.model"
                                        class="error-text"
                                    >
                                        {{ form.errors.model }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Serial Number</label>

                                    <input
                                        v-model="form.serial_number"
                                        type="text"
                                        placeholder="Aircraft serial number"
                                    />

                                    <small
                                        v-if="form.errors.serial_number"
                                        class="error-text"
                                    >
                                        {{ form.errors.serial_number }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Year Manufactured</label>

                                    <input
                                        v-model="form.year_manufactured"
                                        type="number"
                                        min="1900"
                                        :max="new Date().getFullYear() + 1"
                                        placeholder="e.g. 2022"
                                    />

                                    <small
                                        v-if="form.errors.year_manufactured"
                                        class="error-text"
                                    >
                                        {{ form.errors.year_manufactured }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>
                                        Aircraft Category
                                        <span>*</span>
                                    </label>

                                    <select
                                        v-model="form.aircraft_category"
                                        required
                                    >
                                        <option
                                            v-for="category in options.categories"
                                            :key="category"
                                            :value="category"
                                        >
                                            {{ formatLabel(category) }}
                                        </option>
                                    </select>

                                    <small
                                        v-if="form.errors.aircraft_category"
                                        class="error-text"
                                    >
                                        {{ form.errors.aircraft_category }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Aircraft Type</label>

                                    <input
                                        v-model="form.aircraft_type"
                                        type="text"
                                        placeholder="e.g. Turboprop, Jet, Helicopter"
                                    />

                                    <small
                                        v-if="form.errors.aircraft_type"
                                        class="error-text"
                                    >
                                        {{ form.errors.aircraft_type }}
                                    </small>
                                </div>

                            </div>

                        </div>


                        <!-- SPECIFICATIONS -->

                        <div class="form-section">

                            <div class="section-heading">
                                <span>02</span>
                                <div>
                                    <h3>Aircraft Specifications</h3>
                                    <p>Capacity, performance and engine details.</p>
                                </div>
                            </div>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Passenger Capacity</label>

                                    <input
                                        v-model="form.passenger_capacity"
                                        type="number"
                                        min="0"
                                        placeholder="Number of passengers"
                                    />

                                    <small
                                        v-if="form.errors.passenger_capacity"
                                        class="error-text"
                                    >
                                        {{ form.errors.passenger_capacity }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Cargo Payload (KG)</label>

                                    <input
                                        v-model="form.cargo_payload_kg"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        placeholder="e.g. 1200"
                                    />

                                    <small
                                        v-if="form.errors.cargo_payload_kg"
                                        class="error-text"
                                    >
                                        {{ form.errors.cargo_payload_kg }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Maximum Take-off Weight (KG)</label>

                                    <input
                                        v-model="form.maximum_takeoff_weight_kg"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        placeholder="Maximum take-off weight"
                                    />

                                    <small
                                        v-if="form.errors.maximum_takeoff_weight_kg"
                                        class="error-text"
                                    >
                                        {{ form.errors.maximum_takeoff_weight_kg }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Maximum Range (KM)</label>

                                    <input
                                        v-model="form.maximum_range_km"
                                        type="number"
                                        min="0"
                                        placeholder="Maximum flight range"
                                    />

                                    <small
                                        v-if="form.errors.maximum_range_km"
                                        class="error-text"
                                    >
                                        {{ form.errors.maximum_range_km }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Cruising Speed (KM/H)</label>

                                    <input
                                        v-model="form.cruising_speed_kmh"
                                        type="number"
                                        min="0"
                                        placeholder="Cruising speed"
                                    />

                                    <small
                                        v-if="form.errors.cruising_speed_kmh"
                                        class="error-text"
                                    >
                                        {{ form.errors.cruising_speed_kmh }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Number of Engines</label>

                                    <input
                                        v-model="form.engine_count"
                                        type="number"
                                        min="0"
                                        max="20"
                                        placeholder="e.g. 2"
                                    />

                                    <small
                                        v-if="form.errors.engine_count"
                                        class="error-text"
                                    >
                                        {{ form.errors.engine_count }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Engine Type</label>

                                    <input
                                        v-model="form.engine_type"
                                        type="text"
                                        placeholder="e.g. PT6A-114A"
                                    />

                                    <small
                                        v-if="form.errors.engine_type"
                                        class="error-text"
                                    >
                                        {{ form.errors.engine_type }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Fuel Type</label>

                                    <select v-model="form.fuel_type">
                                        <option value="">Select fuel type</option>
                                        <option value="Jet A-1">Jet A-1</option>
                                        <option value="Avgas">Avgas</option>
                                        <option value="Jet A">Jet A</option>
                                        <option value="Other">Other</option>
                                    </select>

                                    <small
                                        v-if="form.errors.fuel_type"
                                        class="error-text"
                                    >
                                        {{ form.errors.fuel_type }}
                                    </small>
                                </div>

                            </div>

                        </div>


                        <!-- OWNERSHIP -->

                        <div class="form-section">

                            <div class="section-heading">
                                <span>03</span>
                                <div>
                                    <h3>Ownership and Operations</h3>
                                    <p>Aircraft ownership and operating location.</p>
                                </div>
                            </div>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>
                                        Ownership Type
                                        <span>*</span>
                                    </label>

                                    <select
                                        v-model="form.ownership_type"
                                        required
                                    >
                                        <option
                                            v-for="ownership in options.ownership_types"
                                            :key="ownership"
                                            :value="ownership"
                                        >
                                            {{ formatLabel(ownership) }}
                                        </option>
                                    </select>

                                    <small
                                        v-if="form.errors.ownership_type"
                                        class="error-text"
                                    >
                                        {{ form.errors.ownership_type }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Acquisition Date</label>

                                    <input
                                        v-model="form.acquisition_date"
                                        type="date"
                                    />

                                    <small
                                        v-if="form.errors.acquisition_date"
                                        class="error-text"
                                    >
                                        {{ form.errors.acquisition_date }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Home Base / Airport</label>

                                    <input
                                        v-model="form.home_base"
                                        type="text"
                                        placeholder="e.g. Kenneth Kaunda International Airport"
                                    />

                                    <small
                                        v-if="form.errors.home_base"
                                        class="error-text"
                                    >
                                        {{ form.errors.home_base }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>
                                        Operational Status
                                        <span>*</span>
                                    </label>

                                    <select
                                        v-model="form.status"
                                        required
                                    >
                                        <option
                                            v-for="status in options.statuses"
                                            :key="status"
                                            :value="status"
                                        >
                                            {{ formatLabel(status) }}
                                        </option>
                                    </select>

                                    <small
                                        v-if="form.errors.status"
                                        class="error-text"
                                    >
                                        {{ form.errors.status }}
                                    </small>
                                </div>

                            </div>

                        </div>


                        <!-- AIRCRAFT IMAGE -->

                        <div class="form-section">

                            <div class="section-heading">
                                <span>04</span>
                                <div>
                                    <h3>Aircraft Photograph</h3>
                                    <p>Upload a photograph of the aircraft.</p>
                                </div>
                            </div>

                            <div class="image-upload-area">

                                <div
                                    v-if="displayedImage"
                                    class="image-preview"
                                >
                                    <img
                                        :src="displayedImage"
                                        alt="Aircraft preview"
                                    />
                                </div>

                                <div
                                    v-else
                                    class="image-placeholder"
                                >
                                         <RocketOutlined />
                                    <span>No aircraft image selected</span>
                                </div>

                                <div class="image-upload-controls">

                                    <label
                                        for="aircraft-image"
                                        class="upload-button"
                                    >
                                        <PlusOutlined />
                                        Choose Photograph
                                    </label>

                                   <input
                                        ref="imageInput"
                                        id="aircraft-image"
                                        type="file"
                                        accept="image/png,image/jpeg,image/jpg,image/webp"
                                        @change="handleImageUpload"
                                    />

                                    <small>
                                        JPG, PNG or WEBP. Maximum size: 5 MB.
                                    </small>

                                    <small
                                        v-if="form.errors.image"
                                        class="error-text"
                                    >
                                        {{ form.errors.image }}
                                    </small>

                                </div>

                            </div>

                        </div>


                        <!-- REMARKS -->

                        <div class="form-section">

                            <div class="section-heading">
                                <span>05</span>
                                <div>
                                    <h3>Additional Remarks</h3>
                                    <p>Other relevant aircraft information.</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Remarks</label>

                                <textarea
                                    v-model="form.remarks"
                                    rows="4"
                                    placeholder="Enter additional aircraft information..."
                                ></textarea>

                                <small
                                    v-if="form.errors.remarks"
                                    class="error-text"
                                >
                                    {{ form.errors.remarks }}
                                </small>
                            </div>

                        </div>


                        <!-- FORM FOOTER -->

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn-cancel"
                                :disabled="form.processing"
                                @click="closeModal"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="btn-primary submit-button"
                                :disabled="form.processing"
                            >
                                <span v-if="form.processing" class="loader"></span>

                                <span v-else>
                                    <CheckCircleOutlined />
                                </span>

                                {{
                                    form.processing
                                        ? 'Saving...'
                                        : isEditing
                                            ? 'Update Aircraft'
                                            : 'Register Aircraft'
                                }}
                            </button>

                        </div>

                    </form>

                </div>

            </a-modal>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>

/*
|--------------------------------------------------------------------------
| PAGE
|--------------------------------------------------------------------------
*/

.troy-page {
    padding: 18px;
    width: 100%;
    min-width: 0;
    color: #1f2937;
}

/*
|--------------------------------------------------------------------------
| PAGE HEADER
|--------------------------------------------------------------------------
*/

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.page-eyebrow {
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    margin-bottom: 7px;
}

.page-header h1 {
    margin: 0;
    font-size: 27px;
    font-weight: 800;
    color: #111827;
}

.page-header p {
    color: #64748b;
    font-size: 13px;
    margin: 7px 0 0;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-primary,
.btn-secondary,
.btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 0;
    border-radius: 7px;
    padding: 11px 16px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s ease;
}

.btn-primary {
    background: #075985;
    color: #fff;
}

.btn-primary:hover {
    background: #0c4a6e;
}

.btn-secondary {
    background: #fff;
    border: 1px solid #e2e8f0;
    color: #475569;
}

.btn-secondary:hover {
    background: #f8fafc;
}

.btn-cancel {
    background: #f1f5f9;
    color: #475569;
}

button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 18px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 19px;
    background: #fff;
    border: 1px solid #edf0f4;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border-radius: 10px;
    font-size: 20px;
    flex-shrink: 0;
}

.icon-blue {
    background: #e0f2fe;
    color: #0284c7;
}

.icon-green {
    background: #dcfce7;
    color: #16a34a;
}

.icon-orange {
    background: #ffedd5;
    color: #ea580c;
}

.icon-red {
    background: #fee2e2;
    color: #dc2626;
}

.stat-card span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
}

.stat-card h2 {
    margin: 4px 0;
    color: #111827;
    font-size: 25px;
    font-weight: 800;
}

.stat-card small {
    color: #94a3b8;
    font-size: 11px;
}

/*
|--------------------------------------------------------------------------
| CATEGORY SUMMARY
|--------------------------------------------------------------------------
*/

.category-summary {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.category-item {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #fff;
    border: 1px solid #edf0f4;
    border-radius: 9px;
    padding: 14px;
}

.category-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 8px;
    font-size: 17px;
}

.passenger-icon {
    color: #0284c7;
    background: #e0f2fe;
}

.cargo-icon {
    color: #7c3aed;
    background: #ede9fe;
}

.maintenance-icon {
    color: #d97706;
    background: #fef3c7;
}

.retired-icon {
    color: #64748b;
    background: #f1f5f9;
}

.category-item span {
    display: block;
    font-size: 11px;
    color: #64748b;
}

.category-item strong {
    display: block;
    font-size: 18px;
    color: #111827;
    margin-top: 3px;
}

/*
|--------------------------------------------------------------------------
| TABLE CARD
|--------------------------------------------------------------------------
*/

.table-card {
    background: #fff;
    border: 1px solid #edf0f4;
    border-radius: 10px;
    overflow: hidden;
}

.table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 20px;
}

.table-header h2 {
    color: #111827;
    font-size: 17px;
    font-weight: 800;
    margin: 0;
}

.table-header p {
    color: #94a3b8;
    font-size: 12px;
    margin: 5px 0 0;
}

.record-count {
    background: #f1f5f9;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    border-radius: 20px;
    padding: 7px 12px;
}

/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/

.filters-container {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px 20px;
    border-top: 1px solid #f1f5f9;
    border-bottom: 1px solid #f1f5f9;
    background: #fafbfc;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    padding: 0 11px;
    height: 38px;
    min-width: 240px;
    flex: 1;
    color: #94a3b8;
}

.search-box input {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: none;
    font-size: 12px;
    color: #334155;
}

.filters-container select {
    height: 38px;
    padding: 0 11px;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    outline: none;
    background: #fff;
    color: #475569;
    font-size: 12px;
    min-width: 130px;
}

.filter-button,
.clear-button {
    height: 38px;
    border: 0;
    border-radius: 7px;
    padding: 0 14px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.filter-button {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #075985;
    color: #fff;
}

.clear-button {
    background: #fee2e2;
    color: #b91c1c;
}

/*
|--------------------------------------------------------------------------
| TABLE
|--------------------------------------------------------------------------
*/

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.aircraft-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

.aircraft-table thead {
    background: #f8fafc;
}

.aircraft-table th {
    padding: 13px 15px;
    text-align: left;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
    border-bottom: 1px solid #edf0f4;
}

.aircraft-table td {
    padding: 14px 15px;
    border-bottom: 1px solid #f1f5f9;
    color: #475569;
    font-size: 12px;
    white-space: nowrap;
}

.aircraft-table tbody tr:hover {
    background: #fbfdff;
}

.aircraft-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.aircraft-photo {
    width: 43px;
    height: 38px;
    border-radius: 6px;
    background: #eff6ff;
    color: #0284c7;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    font-size: 18px;
    flex-shrink: 0;
}

.aircraft-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.aircraft-info strong,
.aircraft-table td strong {
    display: block;
    color: #1e293b;
    font-weight: 700;
}

.aircraft-info small,
.serial-number,
.table-subtext {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-top: 4px;
}

.registration-number {
    color: #075985;
    font-weight: 800;
    letter-spacing: 0.3px;
}

.category-badge {
    display: inline-flex;
    background: #eff6ff;
    color: #1d4ed8;
    border-radius: 20px;
    padding: 5px 9px;
    font-size: 10px;
    font-weight: 700;
}

/*
|--------------------------------------------------------------------------
| STATUS BADGES
|--------------------------------------------------------------------------
*/

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 20px;
    padding: 5px 9px;
    font-size: 10px;
    font-weight: 700;
}

.status-dot {
    font-size: 10px;
}

.status-active {
    background: #dcfce7;
    color: #15803d;
}

.status-maintenance {
    background: #fef3c7;
    color: #b45309;
}

.status-grounded {
    background: #fee2e2;
    color: #b91c1c;
}

.status-inactive {
    background: #f1f5f9;
    color: #64748b;
}

.status-retired {
    background: #e2e8f0;
    color: #475569;
}

.status-default {
    background: #f1f5f9;
    color: #475569;
}

/*
|--------------------------------------------------------------------------
| ACTION BUTTONS
|--------------------------------------------------------------------------
*/

.action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
}

.action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s ease;
}

.view-btn {
    background: #e0f2fe;
    color: #0284c7;
}

.edit-btn {
    background: #fef3c7;
    color: #b45309;
}

.delete-btn {
    background: #fee2e2;
    color: #dc2626;
}

.view-btn:hover,
.edit-btn:hover,
.delete-btn:hover {
    filter: brightness(0.95);
}

/*
|--------------------------------------------------------------------------
| EMPTY STATE
|--------------------------------------------------------------------------
*/

.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-icon {
    width: 55px;
    height: 55px;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: #eff6ff;
    color: #0284c7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
}

.empty-state h3 {
    margin: 0;
    color: #1e293b;
    font-size: 16px;
    font-weight: 800;
}

.empty-state p {
    color: #94a3b8;
    font-size: 12px;
    margin: 7px 0 17px;
}

/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

.pagination-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 20px;
}

.pagination-info {
    color: #94a3b8;
    font-size: 11px;
}

.pagination-links {
    display: flex;
    align-items: center;
    gap: 5px;
}

.pagination-button {
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    background: #fff;
    color: #475569;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    font-size: 11px;
    cursor: pointer;
}

.pagination-button.active {
    background: #075985;
    border-color: #075985;
    color: #fff;
}

.pagination-button.disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

/*
|--------------------------------------------------------------------------
| MODAL
|--------------------------------------------------------------------------
*/

.aircraft-modal {
    display: flex;
    flex-direction: column;
    max-height: 82vh;
    min-height: 0;
}

:deep(.aircraft-modal-wrapper .ant-modal-content) {
    padding: 0;
    border-radius: 12px;
    overflow: hidden;
}

:deep(.aircraft-modal-wrapper .ant-modal-body) {
    padding: 0;
}

:deep(.aircraft-modal-wrapper .ant-modal-close) {
    top: 17px;
    right: 17px;
}

.modal-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 22px 25px;
    border-bottom: 1px solid #edf0f4;
    flex-shrink: 0;
}

.modal-heading-icon {
    width: 43px;
    height: 43px;
    border-radius: 9px;
    background: #e0f2fe;
    color: #0284c7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.modal-heading h2 {
    color: #111827;
    font-size: 18px;
    font-weight: 800;
    margin: 0;
}

.modal-heading p {
    color: #94a3b8;
    font-size: 11px;
    margin: 5px 0 0;
}

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

.aircraft-form {
    overflow-y: auto;
    min-height: 0;
    padding: 5px 25px 20px;
}

.form-section {
    padding: 20px 0;
    border-bottom: 1px solid #edf0f4;
}

.section-heading {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-bottom: 17px;
}

.section-heading > span {
    width: 27px;
    height: 27px;
    border-radius: 7px;
    background: #e0f2fe;
    color: #0369a1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 800;
    flex-shrink: 0;
}

.section-heading h3 {
    margin: 0;
    color: #1e293b;
    font-size: 13px;
    font-weight: 800;
}

.section-heading p {
    margin: 4px 0 0;
    color: #94a3b8;
    font-size: 10px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
}

.form-group label {
    color: #475569;
    font-size: 11px;
    font-weight: 700;
}

.form-group label span {
    color: #dc2626;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    min-width: 0;
    border: 1px solid #dbe2ea;
    border-radius: 6px;
    padding: 10px 11px;
    outline: none;
    background: #fff;
    color: #334155;
    font-size: 12px;
    transition: border 0.2s ease;
}

.form-group input,
.form-group select {
    height: 39px;
}

.form-group textarea {
    resize: vertical;
    min-height: 90px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.08);
}

.error-text {
    color: #dc2626;
    font-size: 10px;
}

/*
|--------------------------------------------------------------------------
| IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

.image-upload-area {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    padding: 15px;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 8px;
}

.image-preview,
.image-placeholder {
    width: 130px;
    height: 95px;
    overflow: hidden;
    border-radius: 7px;
    flex-shrink: 0;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #e0f2fe;
    color: #0284c7;
    font-size: 20px;
}

.image-placeholder span {
    font-size: 9px;
}

.image-upload-controls {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
}

.image-upload-controls input[type="file"] {
    display: none;
}

.upload-button {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #075985;
    color: #fff;
    padding: 10px 13px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.image-upload-controls small {
    color: #94a3b8;
    font-size: 10px;
}

/*
|--------------------------------------------------------------------------
| MODAL FOOTER
|--------------------------------------------------------------------------
*/

.modal-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding-top: 18px;
    margin-top: 5px;
}

.submit-button {
    min-width: 155px;
}

.loader {
    width: 13px;
    height: 13px;
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media (max-width: 1100px) {
    .statistics-grid,
    .category-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filters-container {
        align-items: stretch;
    }

    .search-box {
        flex-basis: 100%;
    }
}

@media (max-width: 700px) {
    .troy-page {
        padding: 10px;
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

    .page-header h1 {
        font-size: 22px;
    }

    .statistics-grid,
    .category-summary {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .stat-card {
        padding: 12px;
        gap: 9px;
    }

    .stat-icon {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    .stat-card h2 {
        font-size: 20px;
    }

    .category-item {
        padding: 10px;
        gap: 8px;
    }

    .category-item span {
        font-size: 10px;
    }

    .table-header {
        padding: 15px;
    }

    .filters-container {
        padding: 12px;
    }

    .filters-container select {
        flex: 1;
        min-width: 0;
    }

    .filter-button,
    .clear-button {
        flex: 1;
    }

    .pagination-container {
        align-items: flex-start;
        flex-direction: column;
    }

    .pagination-links {
        flex-wrap: wrap;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .aircraft-modal {
        max-height: 78vh;
    }

    .modal-heading {
        padding: 18px;
    }

    .aircraft-form {
        padding: 5px 18px 18px;
    }
}

@media (max-width: 380px) {
    .statistics-grid,
    .category-summary {
        grid-template-columns: 1fr;
    }
}

</style>
