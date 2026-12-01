
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import Swal from 'sweetalert2'

import {
    ArrowLeftOutlined,
    EditOutlined,
    DeleteOutlined,
    SettingOutlined,
    FileTextOutlined,
    SafetyCertificateOutlined,
    CalendarOutlined,
    DashboardOutlined,
    UserOutlined,
    EnvironmentOutlined,
    ThunderboltOutlined,
    ToolOutlined,
    FolderOpenOutlined,
    RightOutlined,

} from '@ant-design/icons-vue'

const props = defineProps({
    aircraft: {
        type: Object,
        required: true,
    },
})

const aircraft = computed(() => props.aircraft || {})

/*
|--------------------------------------------------------------------------
| AIRCRAFT IMAGE
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| AIRCRAFT IMAGE
|--------------------------------------------------------------------------
*/
const imageError = ref(false)

const imageUrl = computed(() => {
    return aircraft.value.image_url || null
})

const imageFailed = computed(() => {
    return !imageUrl.value || imageError.value
})


// const imageUrl = computed(() => {
//     return aircraft.value.image_url || null
// })

// const imageFailed = computed(() => !imageUrl.value)

/*
|--------------------------------------------------------------------------
| FORMAT DATE
|--------------------------------------------------------------------------
*/

const formatDate = (date) => {
    if (!date) return 'Not provided'

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    })
}

/*
|--------------------------------------------------------------------------
| SPECIFICATIONS
|--------------------------------------------------------------------------
*/

const specifications = computed(() => [
    {
        label: 'Manufacturer',
        value: aircraft.value.manufacturer,
    },
    {
        label: 'Aircraft Model',
        value: aircraft.value.model,
    },
    {
        label: 'Aircraft Name',
        value: aircraft.value.aircraft_name,
    },
    {
        label: 'Aircraft Category',
        value: aircraft.value.aircraft_category,
    },
    {
        label: 'Aircraft Type',
        value: aircraft.value.aircraft_type,
    },
    {
        label: 'Serial Number',
        value: aircraft.value.serial_number,
    },
    {
        label: 'Year Manufactured',
        value: aircraft.value.year_manufactured,
    },
    {
        label: 'Passenger Capacity',
        value: aircraft.value.passenger_capacity,
    },
    {
        label: 'Cargo Payload',
        value: aircraft.value.cargo_payload_kg
            ? `${aircraft.value.cargo_payload_kg} KG`
            : null,
    },
    {
        label: 'Maximum Takeoff Weight',
        value: aircraft.value.maximum_takeoff_weight_kg
            ? `${aircraft.value.maximum_takeoff_weight_kg} KG`
            : null,
    },
    {
        label: 'Maximum Range',
        value: aircraft.value.maximum_range_km
            ? `${aircraft.value.maximum_range_km} KM`
            : null,
    },
    {
        label: 'Cruising Speed',
        value: aircraft.value.cruising_speed_kmh
            ? `${aircraft.value.cruising_speed_kmh} KM/H`
            : null,
    },
    {
        label: 'Number of Engines',
        value: aircraft.value.engine_count,
    },
    {
        label: 'Engine Type',
        value: aircraft.value.engine_type,
    },
    {
        label: 'Fuel Type',
        value: aircraft.value.fuel_type,
    },
])

const statusClass = computed(() => {
    return String(aircraft.value.status || 'unknown')
        .toLowerCase()
        .replaceAll(' ', '-')
})

/*
|--------------------------------------------------------------------------
| DELETE AIRCRAFT
|--------------------------------------------------------------------------
*/

const deleteAircraft = async () => {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Delete Aircraft?',
        text: `Are you sure you want to delete ${aircraft.value.registration}?`,
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete Aircraft',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        reverseButtons: true,
    })

    if (!result.isConfirmed) return

    router.delete(
        `/troy-aviation/aircraft/${aircraft.value.id}`,
        {
            onSuccess: () => {
                Swal.fire({
                    icon: 'success',
                    title: 'Aircraft Deleted',
                    text: 'The aircraft has been deleted successfully.',
                })
            },

            onError: () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Unable to Delete',
                    text: 'Please check whether this aircraft has related records.',
                })
            },
        }
    )
}

</script>

<template>
    <Head :title="`${aircraft.registration || 'Aircraft'} | Fleet Management`" />

    <MyTroyAviationLayout>
        <div class="aircraft-profile">

            <!-- HEADER -->

            <div class="page-header">
                <div>
                    <span class="eyebrow">TROY AVIATION / FLEET</span>

                    <h1>Aircraft Profile</h1>

                    <p>
                        Aircraft registration, technical specifications
                        and operational information.
                    </p>
                </div>

                <div class="header-actions">
                    <Link
                        href="/troy-aviation/aircraft"
                        class="back-button"
                    >
                        <ArrowLeftOutlined />
                        Back to Fleet
                    </Link>

                    <Link
                        :href="`/troy-aviation/aircraft/${aircraft.id}/edit`"
                        class="edit-button"
                    >
                        <EditOutlined />
                        Edit Aircraft
                    </Link>

                    <button
                        class="delete-button"
                        @click="deleteAircraft"
                    >
                        <DeleteOutlined />
                        Delete
                    </button>
                </div>
            </div>

            <!-- AIRCRAFT OVERVIEW -->

            <div class="overview-card">

<div class="aircraft-image">

    <img
        v-if="imageUrl && !imageError"
        :src="imageUrl"
        :alt="aircraft.registration || 'Aircraft photograph'"
        @error="imageError = true"
    />

    <div
        v-if="imageFailed"
        class="image-placeholder"
    >
        <DashboardOutlined />
        <span>No Aircraft Photograph Available</span>
    </div>

</div>
                <div class="overview-details">

                    <span class="eyebrow">
                        AIRCRAFT REGISTRATION
                    </span>

                    <h2>
                        {{ aircraft.registration || 'Not registered' }}
                    </h2>

                    <h3>
                        {{ aircraft.manufacturer }}
                        {{ aircraft.model }}
                    </h3>

                    <p>
                        {{ aircraft.remarks || 'No aircraft remarks available.' }}
                    </p>

                    <div class="overview-tags">
                        <span>
                            {{ aircraft.aircraft_category || 'Unclassified' }}
                        </span>

                        <span>
                            {{ aircraft.aircraft_type || 'Type not specified' }}
                        </span>

                        <span :class="['status-badge', statusClass]">
                            {{ aircraft.status || 'Unknown' }}
                        </span>
                    </div>

                    <div class="overview-meta">

                        <div>
                            <UserOutlined />
                            {{ aircraft.ownership_type || 'Ownership not provided' }}
                        </div>

                        <div>
                            <EnvironmentOutlined />
                            {{ aircraft.home_base || 'Base not provided' }}
                        </div>

                        <div>
                            <CalendarOutlined />
                            Acquired:
                            {{ formatDate(aircraft.acquisition_date) }}
                        </div>

                    </div>

                </div>
            </div>

            <!-- TECHNICAL SPECIFICATIONS -->

            <div class="content-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <SettingOutlined />
                    </div>

                    <div>
                        <h2>Technical Specifications</h2>
                        <p>
                            Aircraft configuration and performance information.
                        </p>
                    </div>
                </div>

                <div class="specification-grid">

                    <div
                        v-for="spec in specifications"
                        :key="spec.label"
                        class="specification-item"
                    >
                        <span>{{ spec.label }}</span>

                        <strong>
                            {{ spec.value ?? 'Not provided' }}
                        </strong>
                    </div>

                </div>

            </div>

            <!-- ENGINE INFORMATION -->

            <div class="content-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <ThunderboltOutlined />
                    </div>

                    <div>
                        <h2>Engine & Fuel Information</h2>
                        <p>Aircraft propulsion configuration.</p>
                    </div>
                </div>

                <div class="specification-grid">

                    <div class="specification-item">
                        <span>Engine Type</span>
                        <strong>
                            {{ aircraft.engine_type || 'Not provided' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Engine Count</span>
                        <strong>
                            {{ aircraft.engine_count ?? 'Not provided' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Fuel Type</span>
                        <strong>
                            {{ aircraft.fuel_type || 'Not provided' }}
                        </strong>
                    </div>

                </div>

            </div>

            <!-- OWNERSHIP -->

            <div class="content-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <SafetyCertificateOutlined />
                    </div>

                    <div>
                        <h2>Ownership & Registration</h2>
                        <p>Aircraft ownership and registration information.</p>
                    </div>
                </div>

                <div class="specification-grid">

                    <div class="specification-item">
                        <span>Registration Number</span>
                        <strong>
                            {{ aircraft.registration || 'Not provided' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Ownership Type</span>
                        <strong>
                            {{ aircraft.ownership_type || 'Not provided' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Home Base</span>
                        <strong>
                            {{ aircraft.home_base || 'Not provided' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Acquisition Date</span>
                        <strong>
                            {{ formatDate(aircraft.acquisition_date) }}
                        </strong>
                    </div>

                </div>

            </div>

            <!-- REMARKS -->

            <div class="content-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <FileTextOutlined />
                    </div>

                    <div>
                        <h2>Aircraft Remarks</h2>
                        <p>Additional aircraft information.</p>
                    </div>
                </div>

                <p class="remarks-text">
                    {{ aircraft.remarks || 'No remarks have been recorded for this aircraft.' }}
                </p>

                <br/>
                <Link
    :href="`/troy-aviation/aircraft/${aircraft.id}/documents`"
    class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-400 hover:shadow-md"
>
    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
        <FolderOpenOutlined class="text-2xl" />
    </div>

    <div class="flex-1">
        <h3 class="font-bold text-slate-800">
            Aircraft Documents
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Manage certificates, licences, insurance and maintenance records.
        </p>
    </div>

    <RightOutlined class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-700" />
</Link>

            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.aircraft-profile {
    padding: 10px;
    width: 100%;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.page-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #142b4a;
    margin: 5px 0;
}

.page-header p,
.section-heading p {
    color: #64748b;
    margin: 5px 0;
    font-size: 13px;
}

.eyebrow {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #b18b42;
}

.header-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.back-button,
.edit-button,
.delete-button {
    padding: 11px 16px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    cursor: pointer;
}

.back-button {
    background: white;
    color: #142b4a;
    border: 1px solid #dbe2ea;
}

.edit-button {
    background: #142b4a;
    color: white;
}

.delete-button {
    background: #fff1f0;
    color: #b42318;
    border: 1px solid #fecaca;
}

.overview-card,
.content-card {
    background: white;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    margin-bottom: 20px;
    overflow: hidden;
}

.overview-card {
    display: grid;
    grid-template-columns: minmax(260px, 38%) 1fr;
}

.aircraft-image {
    min-height: 280px;
    background: #eef2f7;
    position: relative;
}

.aircraft-image img {
    width: 100%;
    height: 100%;
    min-height: 280px;
    object-fit: cover;
    display: block;
}

.image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 280px;
    height: 100%;
    color: #94a3b8;
    gap: 12px;
}

.image-placeholder :deep(svg) {
    font-size: 45px;
}

.overview-details {
    padding: 30px;
}

.overview-details h2 {
    color: #142b4a;
    font-size: 30px;
    margin: 10px 0;
    font-weight: 800;
}

.overview-details h3 {
    color: #334155;
    font-size: 18px;
}

.overview-details p {
    color: #64748b;
    font-size: 13px;
    line-height: 1.7;
}

.overview-tags,
.overview-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 18px;
}

.overview-tags span {
    background: #f1f5f9;
    color: #334155;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.overview-tags .status-badge {
    background: #dcfce7;
    color: #166534;
}

.overview-tags .status-badge.maintenance {
    background: #fef3c7;
    color: #92400e;
}

.overview-tags .status-badge.out-of-service {
    background: #fee2e2;
    color: #991b1b;
}

.overview-meta {
    color: #64748b;
    font-size: 12px;
}

.overview-meta div {
    display: flex;
    align-items: center;
    gap: 7px;
}

.content-card {
    padding: 23px;
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 23px;
}

.section-icon {
    width: 42px;
    height: 42px;
    border-radius: 9px;
    background: #eef3f9;
    color: #142b4a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.section-heading h2 {
    font-size: 17px;
    color: #142b4a;
    font-weight: 800;
    margin: 0;
}

.specification-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.specification-item {
    padding: 15px;
    border: 1px solid #e8edf3;
    border-radius: 8px;
    min-width: 0;
}

.specification-item span {
    display: block;
    color: #64748b;
    font-size: 11px;
    margin-bottom: 8px;
}

.specification-item strong {
    color: #142b4a;
    font-size: 13px;
    overflow-wrap: anywhere;
}

.remarks-text {
    color: #475569;
    font-size: 13px;
    line-height: 1.8;
    white-space: pre-wrap;
}

@media(max-width: 900px) {
    .overview-card {
        grid-template-columns: 1fr;
    }

    .specification-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .specification-grid {
        grid-template-columns: 1fr;
    }

    .header-actions {
        width: 100%;
    }

    .header-actions > * {
        flex: 1;
        justify-content: center;
    }

    .overview-details {
        padding: 20px;
    }
}
</style>
