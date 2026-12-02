
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, computed, onMounted, watch } from 'vue'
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
    PictureOutlined,
    CheckCircleOutlined,
    StopOutlined,
    CloudUploadOutlined,
} from '@ant-design/icons-vue'

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const partners = ref([])

const statistics = ref({
    total: 0,
    active: 0,
    inactive: 0,
})

const loading = ref(false)
const saving = ref(false)

const showFormModal = ref(false)
const showDetailsModal = ref(false)

const editingPartner = ref(null)
const selectedPartner = ref(null)

const search = ref('')
const filterStatus = ref('')

const currentPage = ref(1)
const lastPage = ref(1)
const perPage = ref(10)
const total = ref(0)

const imagePreview = ref(null)
const imageInput = ref(null)

const errors = ref({})

const showSuccess = (title, message) => {
    return Swal.fire({
        icon: 'success',
        title,
        text: message,
        confirmButtonText: 'OK',
        confirmButtonColor: '#102a4c',
        timer: 3000,
        timerProgressBar: true,
    })
}

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

const emptyForm = () => ({
    name: '',
    logo: null,
     is_active: true,
})

const form = ref(emptyForm())

const activePartners = computed(() => statistics.value.active || 0)
const inactivePartners = computed(() => statistics.value.inactive || 0)

/*
|--------------------------------------------------------------------------
| IMAGE HELPERS
|--------------------------------------------------------------------------
*/

const partnerLogo = (partner) => {
    return partner?.logo_url || null
}

const handleImageUpload = (event) => {
    const file = event.target.files?.[0]

    if (!file) return

    if (!file.type.startsWith('image/')) {
        Swal.fire('Invalid image', 'Please select an image file.', 'warning')
        event.target.value = ''
        return
    }

    if (file.size > 5 * 1024 * 1024) {
        Swal.fire('Image too large', 'Maximum image size is 5MB.', 'warning')
        event.target.value = ''
        return
    }

    form.value.logo = file

    imagePreview.value = URL.createObjectURL(file)
}

const clearImage = () => {
    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value)
    }

    imagePreview.value = null
    form.value.logo = null

    if (imageInput.value) {
        imageInput.value.value = ''
    }
}

/*
|--------------------------------------------------------------------------
| LOAD PARTNERS
|--------------------------------------------------------------------------
*/

const loadPartners = async () => {
    loading.value = true

    try {
        const response = await axios.get(
            '/troy-aviation/partners/data',
            {
                params: {
                    search: search.value,
                    status: filterStatus.value,
                    page: currentPage.value,
                    per_page: perPage.value,
                },
            }
        )

        const result = response.data

        partners.value = result.partners.data || []

        statistics.value = result.statistics || {
            total: 0,
            active: 0,
            inactive: 0,
        }

        currentPage.value = result.partners.current_page || 1
        lastPage.value = result.partners.last_page || 1
        total.value = result.partners.total || 0

    } catch (error) {
        console.error(error)

        Swal.fire(
            'Error',
            'Unable to load partners.',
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

let searchTimeout = null

watch(search, () => {
    clearTimeout(searchTimeout)

    searchTimeout = setTimeout(() => {
        currentPage.value = 1
        loadPartners()
    }, 400)
})

const applyFilters = () => {
    currentPage.value = 1
    loadPartners()
}

const clearFilters = () => {
    search.value = ''
    filterStatus.value = ''
    currentPage.value = 1
    loadPartners()
}

/*
|--------------------------------------------------------------------------
| OPEN CREATE MODAL
|--------------------------------------------------------------------------
*/

const openCreateModal = () => {
    editingPartner.value = null
    form.value = emptyForm()
    errors.value = {}
    clearImage()
    showFormModal.value = true
}

/*
|--------------------------------------------------------------------------
| CLOSE FORM MODAL
|--------------------------------------------------------------------------
*/

const closeFormModal = () => {
    showFormModal.value = false
    editingPartner.value = null

    clearImage()

    form.value = emptyForm()
    errors.value = {}
}

/*
|--------------------------------------------------------------------------
| EDIT PARTNER
|--------------------------------------------------------------------------
*/

const editPartner = async (partner) => {
    try {
        const response = await axios.get(
            `/troy-aviation/partners/${partner.id}`
        )

        const item = response.data.partner

        editingPartner.value = item

        form.value = {
            name: item.name,
            logo: null,
            is_active: item.is_active,
            //is_active: Boolean(item.is_active),
        }

        clearImage()

        imagePreview.value = item.logo_url || null

        errors.value = {}
        showFormModal.value = true

    } catch (error) {
        console.error(error)

        Swal.fire(
            'Error',
            'Unable to retrieve partner information.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| SAVE PARTNER
|--------------------------------------------------------------------------
*/

const savePartner = async () => {
    if (!form.value.name.trim()) {
        Swal.fire(
            'Required',
            'Please enter the partner name.',
            'warning'
        )
        return
    }

    if (!editingPartner.value && !form.value.logo) {
        Swal.fire(
            'Required',
            'Please upload the partner logo.',
            'warning'
        )
        return
    }

    saving.value = true
    errors.value = {}

    try {
        const payload = new FormData()

        payload.append('name', form.value.name)
        payload.append('is_active', form.value.is_active ? '1' : '0')

        if (form.value.logo) {
            payload.append('logo', form.value.logo)
        }

        let response

        if (editingPartner.value) {
            payload.append('_method', 'PUT')

            response = await axios.post(
                `/troy-aviation/partners/${editingPartner.value.id}`,
                payload
            )
        } else {
            response = await axios.post(
                '/troy-aviation/partners',
                payload
            )
        }

        await Swal.fire({
            icon: 'success',
            title: 'Success',
            text: response.data.message || 'Partner saved successfully.',
            timer: 1800,
            showConfirmButton: false,
        })

        closeFormModal()
        loadPartners()

    } catch (error) {
        console.error(error)

        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {}

            Swal.fire(
                'Validation error',
                'Please check the partner information.',
                'warning'
            )
        } else {
            Swal.fire(
                'Error',
                error.response?.data?.message || 'Unable to save partner.',
                'error'
            )
        }
    } finally {
        saving.value = false
    }
}

/*
|--------------------------------------------------------------------------
| VIEW PARTNER
|--------------------------------------------------------------------------
*/

const viewPartner = async (partner) => {
    try {
        const response = await axios.get(
            `/troy-aviation/partners/${partner.id}`
        )

        selectedPartner.value = response.data.partner
        showDetailsModal.value = true

    } catch (error) {
        console.error(error)

        Swal.fire(
            'Error',
            'Unable to retrieve partner details.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| CHANGE STATUS
|--------------------------------------------------------------------------
*/
const changeStatus = async (partner, isActive) => {
    const action = isActive ? 'activate' : 'deactivate'

    const result = await Swal.fire({
        title: 'Change partner status?',
        text: `Are you sure you want to ${action} ${partner.name}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, continue',
        cancelButtonText: 'Cancel',
    })

    if (!result.isConfirmed) return

    try {
        const response = await axios.patch(
            `/troy-aviation/partners/${partner.id}/status`,
            { is_active: isActive ? 1 : 0 }
        )

        await Swal.fire(
            'Updated',
            response.data.message || 'Partner status updated.',
            'success'
        )

        loadPartners()

    } catch (error) {
        console.error(error)

        Swal.fire(
            'Error',
            error.response?.data?.message || 'Unable to update partner status.',
            'error'
        )
    }
}



/*
|--------------------------------------------------------------------------
| DELETE PARTNER
|--------------------------------------------------------------------------
*/

const deletePartner = async (partner) => {
    const result = await Swal.fire({
        title: 'Delete partner?',
        html: `Are you sure you want to delete <strong>${partner.name}</strong>?<br>This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
    })

    if (!result.isConfirmed) return

    try {
        const response = await axios.delete(
            `/troy-aviation/partners/${partner.id}`
        )

        await Swal.fire(
            'Deleted',
            response.data.message || 'Partner deleted successfully.',
            'success'
        )

        if (partners.value.length === 1 && currentPage.value > 1) {
            currentPage.value--
        }

        loadPartners()

    } catch (error) {
        Swal.fire(
            'Error',
            error.response?.data?.message || 'Unable to delete partner.',
            'error'
        )
    }
}

/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

const changePage = (page) => {
    if (page < 1 || page > lastPage.value) return

    currentPage.value = page
    loadPartners()
}

const formatDate = (date) => {
    if (!date) return 'N/A'

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

const closeDetailsModal = () => {
    showDetailsModal.value = false
    selectedPartner.value = null
}

/*
|--------------------------------------------------------------------------
| INITIALIZE
|--------------------------------------------------------------------------
*/

onMounted(() => {
    loadPartners()
})
</script>

<template>
    <Head title="Partners" />

    <MyTroyAviationLayout>
        <div class="troy-page">

            <!-- HEADER -->

            <div class="page-header">
                <div>
                    <h1>Partners</h1>
                    <p>Manage partner information</p>
                </div>

                <button class="primary-btn" @click="openCreateModal">
                    <PlusOutlined />
                    Add Partner
                </button>
            </div>

            <!-- STATISTICS -->

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon total-icon">
                        <PictureOutlined />
                    </div>
                    <div>
                        <span>Total Partners</span>
                        <h2>{{ statistics.total }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon active-icon">
                        <CheckCircleOutlined />
                    </div>
                    <div>
                        <span>Active Partners</span>
                        <h2>{{ activePartners }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon inactive-icon">
                        <StopOutlined />
                    </div>
                    <div>
                        <span>Inactive Partners</span>
                        <h2>{{ inactivePartners }}</h2>
                    </div>
                </div>

            </div>

            <!-- TABLE CARD -->

            <div class="table-card">

                <div class="table-toolbar">

                    <div class="search-box">
                        <SearchOutlined />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search partners..."
                        />
                    </div>

                    <div class="filter-actions">

                        <select
                            v-model="filterStatus"
                            @change="applyFilters"
                        >
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>

                        <button
                            class="secondary-btn"
                            @click="clearFilters"
                        >
                            <ReloadOutlined />
                            Reset
                        </button>

                    </div>
                </div>

                <!-- TABLE -->

                <div class="table-responsive">

                    <table>
                        <thead>
                            <tr>
                                <th>Logo</th>
                                <th>Partner Name</th>
                                <th>Status</th>
                                <th>Date Added</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr v-if="loading">
                                <td colspan="5" class="empty-state">
                                    Loading partners...
                                </td>
                            </tr>

                            <tr v-else-if="partners.length === 0">
                                <td colspan="5" class="empty-state">
                                    No partners found.
                                </td>
                            </tr>

                            <tr
                                v-for="partner in partners"
                                :key="partner.id"
                            >
                                <td>
                                    <div class="logo-thumbnail">
                                        <img
                                            v-if="partnerLogo(partner)"
                                            :src="partnerLogo(partner)"
                                            :alt="partner.name"
                                        />
                                        <PictureOutlined v-else />
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ partner.name }}</strong>
                                </td>

                                <td>
                                    <span
                                        class="status-badge"
                                        :class="partner.is_active ? 'active' : 'inactive'"
                                    >
                                        {{ partner.is_active ? 'Active' : 'Inactive' }}
                                    </span>


                                </td>

                                <td>
                                    {{ formatDate(partner.created_at) }}
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <button
                                            class="action-btn view"
                                            title="View"
                                            @click="viewPartner(partner)"
                                        >
                                            <EyeOutlined />
                                        </button>

                                        <button
                                            class="action-btn edit"
                                            title="Edit"
                                            @click="editPartner(partner)"
                                        >
                                            <EditOutlined />
                                        </button>

                                        <button
                                            v-if="!partner.is_active"
                                            class="action-btn activate"
                                            title="Activate"
                                            @click="changeStatus(partner, 'active')"
                                        >
                                            <CheckCircleOutlined />
                                        </button>

                                        <button
                                            v-else
                                            class="action-btn deactivate"
                                            title="Deactivate"
                                            @click="changeStatus(partner, 'inactive')"
                                        >
                                            <StopOutlined />
                                        </button>

                                        <button
                                            class="action-btn delete"
                                            title="Delete"
                                            @click="deletePartner(partner)"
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
                        Showing {{ partners.length }} of {{ total }} partners
                    </span>

                    <div class="pagination-buttons">

                        <button
                            :disabled="currentPage <= 1 || loading"
                            @click="changePage(currentPage - 1)"
                        >
                            Previous
                        </button>

                        <span>
                            Page {{ currentPage }} of {{ lastPage }}
                        </span>

                        <button
                            :disabled="currentPage >= lastPage || loading"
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
                <div class="modal-content">

                    <div class="modal-header">
                        <div>
                            <h2>
                                {{ editingPartner ? 'Edit Partner' : 'Add Partner' }}
                            </h2>
                            <p>Enter partner information below.</p>
                        </div>

                        <button class="close-btn" @click="closeFormModal">
                            <CloseOutlined />
                        </button>
                    </div>

                    <form @submit.prevent="savePartner">

                        <div class="form-group">
                            <label>Partner Name *</label>

                            <input
                                v-model="form.name"
                                type="text"
                                placeholder="Enter partner name"
                            />

                            <small v-if="errors.name" class="error-text">
                                {{ errors.name[0] }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Partner Logo *</label>

                            <div class="upload-area">

                                <div v-if="imagePreview" class="image-preview">
                                    <img :src="imagePreview" alt="Partner logo preview" />
                                </div>

                                <div v-else class="upload-placeholder">
                                    <CloudUploadOutlined />
                                    <p>Upload partner logo</p>
                                    <small>PNG, JPG, JPEG or WEBP. Maximum 5MB.</small>
                                </div>

                                <input
                                    ref="imageInput"
                                    type="file"
                                    accept="image/png,image/jpeg,image/jpg,image/webp"
                                    @change="handleImageUpload"
                                />

                                <button
                                    v-if="imagePreview"
                                    type="button"
                                    class="remove-image"
                                    @click="clearImage"
                                >
                                    Remove / Replace Logo
                                </button>

                            </div>

                            <small v-if="errors.logo" class="error-text">
                                {{ errors.logo[0] }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Status</label>

                            <select v-model="form.is_active">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="modal-footer">
                            <button
                                type="button"
                                class="secondary-btn"
                                @click="closeFormModal"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="primary-btn"
                                :disabled="saving"
                            >
                                {{ saving ? 'Saving...' : editingPartner ? 'Update Partner' : 'Save Partner' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- VIEW DETAILS MODAL -->

            <div
                v-if="showDetailsModal && selectedPartner"
                class="modal-overlay"
                @click.self="closeDetailsModal"
            >
                <div class="modal-content details-modal">

                    <div class="modal-header">
                        <div>
                            <h2>Partner Details</h2>
                            <p>Partner information</p>
                        </div>

                        <button class="close-btn" @click="closeDetailsModal">
                            <CloseOutlined />
                        </button>
                    </div>

                    <div class="details-logo">
                        <img
                            v-if="partnerLogo(selectedPartner)"
                            :src="partnerLogo(selectedPartner)"
                            :alt="selectedPartner.name"
                        />
                        <PictureOutlined v-else />
                    </div>

                    <div class="details-info">

                        <div>
                            <span>Partner Name</span>
                            <strong>{{ selectedPartner.name }}</strong>
                        </div>

                        <div>
                            <span>Status</span>
                            <strong>
                                <span
                                    class="status-badge"
                                    :class="selectedPartner.status"
                                >
                                    {{ selectedPartner.status }}
                                </span>
                            </strong>
                        </div>

                        <div>
                            <span>Date Added</span>
                            <strong>
                                {{ formatDate(selectedPartner.created_at) }}
                            </strong>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button
                            class="secondary-btn"
                            @click="closeDetailsModal"
                        >
                            Close
                        </button>

                        <button
                            class="primary-btn"
                            @click="closeDetailsModal(); editPartner(selectedPartner)"
                        >
                            <EditOutlined />
                            Edit Partner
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
    font-size: 28px;
    font-weight: 700;
    color: #111827;
}

.page-header p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 14px;
}

.primary-btn,
.secondary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 17px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.primary-btn {
    border: 1px solid #102a4c;
    background: #102a4c;
    color: white;
}

.primary-btn:hover {
    background: #c5a15b;
    border-color: #c5a15b;
    color: #102a4c;
}

.primary-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.secondary-btn {
    border: 1px solid #e5e7eb;
    background: white;
    color: #374151;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 22px;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,.025);
}

.stat-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 21px;
}

.total-icon {
    color: #2563eb;
    background: #eff6ff;
}

.active-icon {
    color: #059669;
    background: #ecfdf5;
}

.inactive-icon {
    color: #dc2626;
    background: #fef2f2;
}

.stat-card span {
    color: #6b7280;
    font-size: 12px;
}

.stat-card h2 {
    margin: 5px 0 0;
    color: #111827;
    font-size: 25px;
}

.table-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
}

.table-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 18px;
    border-bottom: 1px solid #e5e7eb;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    width: min(350px, 100%);
    padding: 10px 13px;
    border: 1px solid #e5e7eb;
    border-radius: 7px;
    color: #9ca3af;
}

.search-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 13px;
}

.filter-actions {
    display: flex;
    gap: 10px;
}

.filter-actions select,
.form-group select {
    padding: 10px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 7px;
    background: white;
    color: #374151;
    outline: none;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

thead {
    background: #f9fafb;
}

th {
    padding: 15px 18px;
    color: #6b7280;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

td {
    padding: 14px 18px;
    border-top: 1px solid #f0f1f3;
    color: #4b5563;
    font-size: 13px;
}

td strong {
    color: #111827;
}

.logo-thumbnail {
    width: 55px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 4px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    background: white;
    color: #9ca3af;
    font-size: 20px;
}

.logo-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    text-transform: capitalize;
}

.status-badge.active {
    color: #047857;
    background: #d1fae5;
}

.status-badge.inactive {
    color: #b91c1c;
    background: #fee2e2;
}

.action-buttons {
    display: flex;
    gap: 7px;
}

.action-btn {
    width: 31px;
    height: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid transparent;
    border-radius: 5px;
    background: #f9fafb;
    cursor: pointer;
}

.action-btn.view {
    color: #2563eb;
}

.action-btn.edit {
    color: #b7791f;
}

.action-btn.activate {
    color: #059669;
}

.action-btn.deactivate {
    color: #d97706;
}

.action-btn.delete {
    color: #dc2626;
}

.action-btn:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
}

.empty-state {
    padding: 40px;
    text-align: center;
    color: #9ca3af;
}

.pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 18px;
    border-top: 1px solid #e5e7eb;
    color: #6b7280;
    font-size: 12px;
}

.pagination-buttons {
    display: flex;
    align-items: center;
    gap: 12px;
}

.pagination-buttons button {
    padding: 7px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 5px;
    background: white;
    cursor: pointer;
}

.pagination-buttons button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

/* MODALS */

.modal-overlay {
    position: fixed;
    z-index: 9999;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
    background: rgba(15, 23, 42, .6);
}

.modal-content {
    width: 100%;
    max-width: 570px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 25px;
    border-radius: 12px;
    background: white;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 25px;
}

.modal-header h2 {
    margin: 0;
    color: #111827;
    font-size: 20px;
}

.modal-header p {
    margin: 5px 0 0;
    color: #6b7280;
    font-size: 12px;
}

.close-btn {
    width: 32px;
    height: 32px;
    border: 0;
    border-radius: 6px;
    background: #f3f4f6;
    color: #6b7280;
    cursor: pointer;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #374151;
    font-size: 13px;
    font-weight: 600;
}

.form-group input[type="text"],
.form-group select {
    width: 100%;
    box-sizing: border-box;
    padding: 12px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    outline: none;
    font-size: 13px;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #c5a15b;
}

.upload-area {
    position: relative;
    min-height: 170px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px;
    border: 1px dashed #c5a15b;
    border-radius: 9px;
    background: #fffcf5;
}

.upload-area input[type="file"] {
    max-width: 100%;
    font-size: 12px;
}

.upload-placeholder {
    text-align: center;
    color: #9ca3af;
}

.upload-placeholder > span {
    font-size: 30px;
    color: #c5a15b;
}

.upload-placeholder p {
    margin: 8px 0 4px;
    color: #374151;
    font-weight: 600;
}

.upload-placeholder small {
    font-size: 11px;
}

.image-preview {
    width: 150px;
    height: 100px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.image-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.remove-image {
    padding: 5px 10px;
    border: 0;
    background: transparent;
    color: #dc2626;
    font-size: 11px;
    cursor: pointer;
}

.error-text {
    display: block;
    margin-top: 5px;
    color: #dc2626;
    font-size: 11px;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.details-modal {
    max-width: 480px;
}

.details-logo {
    width: 100%;
    height: 150px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 25px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    color: #9ca3af;
    font-size: 35px;
}

.details-logo img {
    max-width: 80%;
    max-height: 125px;
    object-fit: contain;
}

.details-info > div {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #f0f1f3;
}

.details-info > div > span {
    color: #6b7280;
    font-size: 12px;
}

.details-info strong {
    color: #111827;
    font-size: 12px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .page-header,
    .table-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .filter-actions {
        flex-wrap: wrap;
    }

    .pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .page-header h1 {
        font-size: 23px;
    }

    .modal-content {
        padding: 18px;
    }

    .filter-actions select {
        flex: 1;
    }
}
</style>
