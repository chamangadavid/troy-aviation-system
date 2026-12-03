
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { computed, reactive, ref, onBeforeUnmount } from 'vue'
import axios, { CanceledError } from 'axios'
import Swal from 'sweetalert2'
import { CheckCircleOutlined, UserSwitchOutlined, UserAddOutlined, DeleteOutlined, EditOutlined, UserOutlined } from '@ant-design/icons-vue'

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    teamMembers: {
        type: Object,
        default: () => ({
            data: [],
            current_page: 1,
            last_page: 1,
            total: 0,
            prev_page_url: null,
            next_page_url: null,
        }),
    },

    statistics: {
        type: Object,
        default: () => ({
            total: 0,
            active: 0,
            inactive: 0,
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

const showModal = ref(false)
const isEditing = ref(false)
const isSubmitting = ref(false)

const search = ref(props.filters.search || '')
const statusFilter = ref(
    props.filters.status === null
        ? ''
        : String(props.filters.status ?? '')
)

const selectedMemberId = ref(null)

const imagePreview = ref(null)
const imageInput = ref(null)

const errors = reactive({})

const form = reactive({
    name: '',
    position: '',
    department: '',
    initials: '',
    image: null,
    email: '',
    linkedin: '',
    is_active: true,
    sort_order: 0,
})

/*
|--------------------------------------------------------------------------
| COMPUTED
|--------------------------------------------------------------------------
*/

const members = computed(() => props.teamMembers.data || [])

const hasMembers = computed(() => members.value.length > 0)

const currentPage = computed(
    () => props.teamMembers.current_page || 1
)

const lastPage = computed(
    () => props.teamMembers.last_page || 1
)

/*
|--------------------------------------------------------------------------
| INITIALS GENERATION
|--------------------------------------------------------------------------
*/

const generateInitials = (name) => {
    if (!name) return ''

    return name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map(word => word.charAt(0).toUpperCase())
        .join('')
}

/*
|--------------------------------------------------------------------------
| RESET FORM
|--------------------------------------------------------------------------
*/

const resetForm = () => {
    form.name = ''
    form.position = ''
    form.department = ''
    form.initials = ''
    form.image = null
    form.email = ''
    form.linkedin = ''
    form.is_active = true
    form.sort_order = 0

    selectedMemberId.value = null

    clearErrors()
    clearImagePreview()
}

/*
|--------------------------------------------------------------------------
| CLEAR ERRORS
|--------------------------------------------------------------------------
*/

const clearErrors = () => {
    Object.keys(errors).forEach(key => {
        delete errors[key]
    })
}

/*
|--------------------------------------------------------------------------
| IMAGE PREVIEW
|--------------------------------------------------------------------------
*/

const clearImagePreview = () => {
    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value)
    }

    imagePreview.value = null
}

const handleImageUpload = (event) => {
    const file = event.target.files?.[0]

    if (!file) return

    if (!file.type.startsWith('image/')) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Image',
            text: 'Please select a valid image file.',
        })

        event.target.value = ''
        return
    }

    if (file.size > 5 * 1024 * 1024) {
        Swal.fire({
            icon: 'warning',
            title: 'Image Too Large',
            text: 'The profile image must not exceed 5MB.',
        })

        event.target.value = ''
        return
    }

    clearImagePreview()

    form.image = file
    imagePreview.value = URL.createObjectURL(file)
}

/*
|--------------------------------------------------------------------------
| OPEN ADD MODAL
|--------------------------------------------------------------------------
*/

const openCreateModal = () => {
    resetForm()

    isEditing.value = false
    showModal.value = true
}

/*
|--------------------------------------------------------------------------
| OPEN EDIT MODAL
|--------------------------------------------------------------------------
*/

const openEditModal = async (member) => {
    resetForm()

    isEditing.value = true
    selectedMemberId.value = member.id

    try {
        const response = await axios.get(
            `/troy-aviation/team/${member.id}/edit`
        )

        const data = response.data.member

        form.name = data.name || ''
        form.position = data.position || ''
        form.department = data.department || ''
        form.initials = data.initials || ''
        form.email = data.email || ''
        form.linkedin = data.linkedin || ''
        form.is_active = Boolean(data.is_active)
        form.sort_order = data.sort_order || 0

        imagePreview.value = data.image_url || null

        showModal.value = true

    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Unable to Load Member',
            text: error.response?.data?.message ||
                'Something went wrong while loading the team member.',
        })
    }
}

/*
|--------------------------------------------------------------------------
| CLOSE MODAL
|--------------------------------------------------------------------------
*/

const closeModal = () => {
    showModal.value = false
    resetForm()
}

/*
|--------------------------------------------------------------------------
| VALIDATION ERRORS
|--------------------------------------------------------------------------
*/

const handleValidationErrors = (error) => {
    clearErrors()

    if (error.response?.status === 422) {
        const validationErrors = error.response.data.errors || {}

        Object.keys(validationErrors).forEach(key => {
            errors[key] = validationErrors[key][0]
        })

        Swal.fire({
            icon: 'warning',
            title: 'Validation Error',
            text: 'Please check the form and correct the highlighted fields.',
        })

        return
    }

    Swal.fire({
        icon: 'error',
        title: 'Request Failed',
        text: error.response?.data?.message ||
            'An unexpected error occurred. Please try again.',
    })
}

/*
|--------------------------------------------------------------------------
| SAVE TEAM MEMBER
|--------------------------------------------------------------------------
*/

const submitForm = async () => {
    clearErrors()

    isSubmitting.value = true

    const formData = new FormData()

    formData.append('name', form.name)
    formData.append('position', form.position)
    formData.append('department', form.department || '')
    formData.append(
        'initials',
        form.initials || generateInitials(form.name)
    )
    formData.append('email', form.email || '')
    formData.append('linkedin', form.linkedin || '')
    formData.append('is_active', form.is_active ? '1' : '0')
    formData.append('sort_order', form.sort_order ?? 0)

    if (form.image) {
        formData.append('image', form.image)
    }

    try {
        if (isEditing.value) {
            await axios.post(
                `/troy-aviation/team/${selectedMemberId.value}`,
                formData
            )
        } else {
            await axios.post(
                '/troy-aviation/team',
                formData
            )
        }

        closeModal()

        await Swal.fire({
            icon: 'success',
            title: 'Success',
            text: isEditing.value
                ? 'Team member updated successfully.'
                : 'Team member added successfully.',
            timer: 1800,
            showConfirmButton: false,
        })

        router.reload({
            only: ['teamMembers', 'statistics'],
        })

    } catch (error) {
        handleValidationErrors(error)
    } finally {
        isSubmitting.value = false
    }
}

/*
|--------------------------------------------------------------------------
| DELETE TEAM MEMBER
|--------------------------------------------------------------------------
*/

const deleteMember = async (member) => {
    const result = await Swal.fire({
        title: 'Delete Team Member?',
        text: `Are you sure you want to delete ${member.name}? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
    })

    if (!result.isConfirmed) return

    try {
        const response = await axios.delete(
            `/troy-aviation/team/${member.id}`
        )

        await Swal.fire({
            icon: 'success',
            title: 'Deleted',
            text: response.data.message,
            timer: 1600,
            showConfirmButton: false,
        })

        router.reload({
            only: ['teamMembers', 'statistics'],
        })

    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Delete Failed',
            text: error.response?.data?.message ||
                'Unable to delete this team member.',
        })
    }
}

/*
|--------------------------------------------------------------------------
| TOGGLE STATUS
|--------------------------------------------------------------------------
*/

const toggleStatus = async (member) => {
    const action = member.is_active ? 'deactivate' : 'activate'

    const result = await Swal.fire({
        title: `${action.charAt(0).toUpperCase() + action.slice(1)} Member?`,
        text: `Are you sure you want to ${action} ${member.name}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: member.is_active ? '#dc2626' : '#059669',
        confirmButtonText: `Yes, ${action}`,
    })

    if (!result.isConfirmed) return

    try {
        const response = await axios.patch(
            `/troy-aviation/team/${member.id}/status`
        )

        await Swal.fire({
            icon: 'success',
            title: 'Status Updated',
            text: response.data.message,
            timer: 1500,
            showConfirmButton: false,
        })

        router.reload({
            only: ['teamMembers', 'statistics'],
        })

    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Update Failed',
            text: error.response?.data?.message ||
                'Unable to update the team member status.',
        })
    }
}

/*
|--------------------------------------------------------------------------
| SEARCH AND FILTER
|--------------------------------------------------------------------------
*/

const applyFilters = () => {
    router.get(
        '/troy-aviation/team',
        {
            search: search.value,
            status: statusFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    )
}

const clearFilters = () => {
    search.value = ''
    statusFilter.value = ''

    applyFilters()
}

/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

const goToPage = (url) => {
    if (!url) return

    router.visit(url, {
        preserveState: true,
        preserveScroll: true,
    })
}

/*
|--------------------------------------------------------------------------
| CLEANUP
|--------------------------------------------------------------------------
*/

onBeforeUnmount(() => {
    clearImagePreview()
})
</script>

<template>

    <Head title="Team Management" />

    <MyTroyAviationLayout>

        <div class="troy-page">

            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <div class="page-header">

                <div>
                    <h1>Team Management</h1>

                    <p>
                        Manage your team members, profile information
                        and public visibility.
                    </p>
                </div>

                <button
                    type="button"
                    class="primary-btn"
                    @click="openCreateModal"
                >
                    <span class="plus-icon">+</span>
                    Add Team Member
                </button>

            </div>


            <!-- =====================================================
                 STATISTICS
            ====================================================== -->

            <div class="statistics-grid">

                <div class="stat-card">

                    <div class="stat-icon total-icon">
                        <UserOutlined />
                    </div>

                    <div>
                        <span>Total Members</span>
                        <h2>{{ statistics.total }}</h2>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon active-icon">
                        <CheckCircleOutlined />
                    </div>

                    <div>
                        <span>Active Members</span>
                        <h2>{{ statistics.active }}</h2>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon inactive-icon">
                        <UserOutlined />
                    </div>

                    <div>
                        <span>Inactive Members</span>
                        <h2>{{ statistics.inactive }}</h2>
                    </div>

                </div>

            </div>


            <!-- =====================================================
                 TABLE CARD
            ====================================================== -->

            <div class="table-card">

                <div class="table-card-header">

                    <div>
                        <h3>Team Members</h3>

                        <p>
                            View and manage your organisation's team.
                        </p>
                    </div>

                </div>


                <!-- SEARCH AND FILTER -->

                <div class="filter-area">

                    <div class="search-box">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search by name, position or department..."
                            @keyup.enter="applyFilters"
                        />

                    </div>


                    <select
                        v-model="statusFilter"
                        class="filter-select"
                        @change="applyFilters"
                    >
                        <option value="">All Members</option>
                        <option value="1">Active Members</option>
                        <option value="0">Inactive Members</option>
                    </select>


                    <button
                        type="button"
                        class="filter-btn"
                        @click="applyFilters"
                    >
                        Search
                    </button>


                    <button
                        type="button"
                        class="clear-btn"
                        @click="clearFilters"
                    >
                        Clear
                    </button>

                </div>


                <!-- TABLE -->

                <div class="table-responsive">

                    <table class="team-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Team Member</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Contact</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>


                        <tbody>

                            <tr
                                v-for="(member, index) in members"
                                :key="member.id"
                            >

                                <td>
                                    {{
                                        (currentPage - 1) * 10 + index + 1
                                    }}
                                </td>


                                <!-- MEMBER -->

                                <td>

                                    <div class="member-info">

                                        <div class="member-avatar">

                                            <img
                                                v-if="member.image_url"
                                                :src="member.image_url"
                                                :alt="member.name"
                                            />

                                            <span v-else>
                                                {{ member.initials || generateInitials(member.name) }}
                                            </span>

                                        </div>

                                        <div>
                                            <strong>{{ member.name }}</strong>
                                            <small>{{ member.email || 'No email provided' }}</small>
                                        </div>

                                    </div>

                                </td>


                                <td>
                                    {{ member.position }}
                                </td>


                                <td>
                                    {{ member.department || '—' }}
                                </td>


                                <td>

                                    <a
                                        v-if="member.linkedin"
                                        :href="member.linkedin"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="linkedin-link"
                                    >
                                        LinkedIn
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>

                                    <span v-else class="muted-text">
                                        —
                                    </span>

                                </td>


                                <td>
                                    {{ member.sort_order }}
                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span
                                        class="status-badge"
                                        :class="member.is_active ? 'status-active' : 'status-inactive'"
                                    >
                                        {{ member.is_active ? 'Active' : 'Inactive' }}
                                    </span>

                                </td>


                                <!-- ACTIONS -->

                                <td>

                                    <div class="action-buttons">

                                        <button
                                            type="button"
                                            class="action-btn edit-btn"
                                            title="Edit member"
                                            @click="openEditModal(member)"
                                        >
                                            <EditOutlined />
                                        </button>

                                       <button type="button" class="action-btn status-action-btn"
                                            :title="member.is_active ? 'Deactivate member' : 'Activate member'"
                                            @click="toggleStatus(member)">
                                            <UserSwitchOutlined v-if="member.is_active" />
                                            <UserAddOutlined v-else />
                                        </button>


                                        <button
                                            type="button"
                                            class="action-btn delete-btn"
                                            title="Delete member"
                                            @click="deleteMember(member)"
                                        >
                                            <DeleteOutlined />
                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <!-- EMPTY STATE -->

                            <tr v-if="!hasMembers">

                                <td colspan="8">

                                    <div class="empty-state">

                                        <i class="fa-solid fa-users"></i>

                                        <h3>No Team Members Found</h3>

                                        <p>
                                            Add a team member or adjust your search filters.
                                        </p>

                                        <button
                                            type="button"
                                            class="primary-btn"
                                            @click="openCreateModal"
                                        >
                                            Add First Member
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                <div
                    v-if="teamMembers.last_page > 1"
                    class="pagination-area"
                >

                    <span>
                        Page {{ currentPage }} of {{ lastPage }}
                        ({{ teamMembers.total }} members)
                    </span>

                    <div class="pagination-buttons">

                        <button
                            type="button"
                            :disabled="!teamMembers.prev_page_url"
                            @click="goToPage(teamMembers.prev_page_url)"
                        >
                            <i class="fa-solid fa-chevron-left"></i>
                            Previous
                        </button>

                        <button
                            type="button"
                            :disabled="!teamMembers.next_page_url"
                            @click="goToPage(teamMembers.next_page_url)"
                        >
                            Next
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 ADD / EDIT MODAL
            ====================================================== -->

            <div
                v-if="showModal"
                class="modal-overlay"
                @click.self="closeModal"
            >

                <div class="team-modal">

                    <div class="modal-header">

                        <div>
                            <h2>
                                {{ isEditing ? 'Edit Team Member' : 'Add Team Member' }}
                            </h2>

                            <p>
                                Enter the team member's information below.
                            </p>
                        </div>

                        <button
                            type="button"
                            class="modal-close"
                            @click="closeModal"
                        >
                            &times;
                        </button>

                    </div>


                    <form @submit.prevent="submitForm">

                        <div class="modal-body">

                            <!-- PROFILE IMAGE -->

                            <div class="profile-upload-section">

                                <div class="profile-preview">

                                    <img
                                        v-if="imagePreview"
                                        :src="imagePreview"
                                        alt="Profile preview"
                                    />

                                    <span v-else>
                                        {{ form.initials || generateInitials(form.name) || 'TM' }}
                                    </span>

                                </div>

                                <div class="upload-details">

                                    <label class="upload-btn">

                                        <i class="fa-solid fa-camera"></i>
                                        Upload Profile Image

                                        <input
                                            ref="imageInput"
                                            type="file"
                                            accept="image/jpeg,image/png,image/webp"
                                            hidden
                                            @change="handleImageUpload"
                                        />

                                    </label>

                                    <small>
                                        JPG, PNG or WEBP. Maximum file size: 5MB.
                                    </small>

                                    <small class="error-text" v-if="errors.image">
                                        {{ errors.image }}
                                    </small>

                                </div>

                            </div>


                            <!-- NAME -->

                            <div class="form-group">

                                <label>
                                    Full Name <span>*</span>
                                </label>

                                <input
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Enter full name"
                                    required
                                />

                                <small v-if="errors.name" class="error-text">
                                    {{ errors.name }}
                                </small>

                            </div>


                            <!-- POSITION AND DEPARTMENT -->

                            <div class="form-row">

                                <div class="form-group">

                                    <label>
                                        Position <span>*</span>
                                    </label>

                                    <input
                                        v-model="form.position"
                                        type="text"
                                        placeholder="e.g. Chief Executive Officer"
                                        required
                                    />

                                    <small v-if="errors.position" class="error-text">
                                        {{ errors.position }}
                                    </small>

                                </div>


                                <div class="form-group">

                                    <label>Department</label>

                                    <input
                                        v-model="form.department"
                                        type="text"
                                        placeholder="e.g. Executive Leadership"
                                    />

                                    <small v-if="errors.department" class="error-text">
                                        {{ errors.department }}
                                    </small>

                                </div>

                            </div>


                            <!-- INITIALS -->

                            <div class="form-group">

                                <label>Display Initials</label>

                                <input
                                    v-model="form.initials"
                                    type="text"
                                    maxlength="10"
                                    placeholder="Automatically generated if empty"
                                />

                                <small class="help-text">
                                    Used when no profile image is uploaded.
                                </small>

                            </div>


                            <!-- EMAIL -->

                            <div class="form-group">

                                <label>Email Address</label>

                                <input
                                    v-model="form.email"
                                    type="email"
                                    placeholder="Enter email address"
                                />

                                <small v-if="errors.email" class="error-text">
                                    {{ errors.email }}
                                </small>

                            </div>


                            <!-- LINKEDIN -->

                            <div class="form-group">

                                <label>LinkedIn Profile</label>

                                <input
                                    v-model="form.linkedin"
                                    type="url"
                                    placeholder="https://www.linkedin.com/in/..."
                                />

                                <small v-if="errors.linkedin" class="error-text">
                                    {{ errors.linkedin }}
                                </small>

                            </div>


                            <!-- SORT ORDER -->

                            <div class="form-group">

                                <label>Display Order</label>

                                <input
                                    v-model.number="form.sort_order"
                                    type="number"
                                    min="0"
                                    placeholder="0"
                                />

                                <small class="help-text">
                                    Lower numbers appear first on the public Team page.
                                </small>

                                <small v-if="errors.sort_order" class="error-text">
                                    {{ errors.sort_order }}
                                </small>

                            </div>


                            <!-- STATUS -->

                            <div class="form-group">

                                <label>Member Status</label>

                                <label class="status-toggle">

                                    <input
                                        v-model="form.is_active"
                                        type="checkbox"
                                    />

                                    <span>
                                        {{ form.is_active ? 'Active — visible on public website' : 'Inactive — hidden from public website' }}
                                    </span>

                                </label>

                            </div>

                        </div>


                        <!-- MODAL FOOTER -->

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="cancel-btn"
                                @click="closeModal"
                                :disabled="isSubmitting"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="primary-btn"
                                :disabled="isSubmitting"
                            >
                                <i
                                    v-if="isSubmitting"
                                    class="fa-solid fa-spinner fa-spin"
                                ></i>

                                <i
                                    v-else
                                    class="fa-solid fa-floppy-disk"
                                ></i>

                                {{
                                    isSubmitting
                                        ? 'Saving...'
                                        : isEditing
                                            ? 'Update Member'
                                            : 'Save Member'
                                }}
                            </button>

                        </div>

                    </form>

                </div>

            </div>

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
    width: 100%;
    padding: 10px;
    color: #1f2937;
}


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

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
    color: #102a4c;
}

.page-header p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 14px;
}


/*
|--------------------------------------------------------------------------
| BUTTONS
|--------------------------------------------------------------------------
*/

.primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 18px;
    border: none;
    border-radius: 7px;
    background: #102a4c;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.primary-btn:hover {
    background: #1b416d;
}

.primary-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.plus-icon {
    font-size: 20px;
    line-height: 15px;
}


/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: 10px;
    font-size: 19px;
}

.total-icon {
    background: #e8eff8;
    color: #102a4c;
}

.active-icon {
    background: #e5f7ed;
    color: #16834a;
}

.inactive-icon {
    background: #fff0e9;
    color: #d97706;
}

.stat-card span {
    color: #6b7280;
    font-size: 13px;
}

.stat-card h2 {
    margin: 4px 0 0;
    color: #111827;
    font-size: 25px;
    font-weight: 700;
}


/*
|--------------------------------------------------------------------------
| TABLE CARD
|--------------------------------------------------------------------------
*/

.table-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
}

.table-card-header {
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.table-card-header h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #102a4c;
}

.table-card-header p {
    margin: 5px 0 0;
    font-size: 13px;
    color: #6b7280;
}


/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/

.filter-area {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 17px 20px;
    flex-wrap: wrap;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 220px;
    padding: 0 12px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    color: #9ca3af;
}

.search-box input {
    width: 100%;
    height: 40px;
    border: none;
    outline: none;
    color: #374151;
    font-size: 13px;
}

.filter-select {
    height: 42px;
    min-width: 160px;
    padding: 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: #fff;
    color: #374151;
    outline: none;
    font-size: 13px;
}

.filter-btn,
.clear-btn {
    height: 42px;
    padding: 0 17px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.filter-btn {
    border: 1px solid #102a4c;
    background: #102a4c;
    color: #fff;
}

.clear-btn {
    border: 1px solid #d1d5db;
    background: #fff;
    color: #4b5563;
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

.team-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

.team-table th {
    padding: 14px 15px;
    background: #f8fafc;
    color: #64748b;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    white-space: nowrap;
    border-top: 1px solid #e5e7eb;
    border-bottom: 1px solid #e5e7eb;
}

.team-table td {
    padding: 13px 15px;
    border-bottom: 1px solid #f0f1f3;
    color: #4b5563;
    font-size: 13px;
    white-space: nowrap;
}

.team-table tbody tr:hover {
    background: #fafcff;
}

.member-info {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 190px;
}

.member-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 50%;
    background: #e8eff8;
    color: #102a4c;
    font-size: 12px;
    font-weight: 700;
}

.member-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.member-info strong {
    display: block;
    color: #1f2937;
    font-size: 13px;
    font-weight: 700;
}

.member-info small {
    display: block;
    margin-top: 4px;
    color: #9ca3af;
    font-size: 11px;
}

.linkedin-link {
    color: #2563eb;
    font-size: 12px;
    text-decoration: none;
}

.linkedin-link:hover {
    text-decoration: underline;
}

.linkedin-link i {
    margin-left: 3px;
    font-size: 10px;
}

.muted-text {
    color: #9ca3af;
}


/*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.status-active {
    background: #e5f7ed;
    color: #16834a;
}

.status-inactive {
    background: #feecec;
    color: #dc2626;
}


/*
|--------------------------------------------------------------------------
| ACTIONS
|--------------------------------------------------------------------------
*/

.action-buttons {
    display: flex;
    align-items: center;
    gap: 7px;
}

.action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.2s;
}

.edit-btn {
    background: #e8eff8;
    color: #102a4c;
}

.status-action-btn {
    background: #fff5df;
    color: #b7791f;
}

.delete-btn {
    background: #feecec;
    color: #dc2626;
}

.action-btn:hover {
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

.empty-state > i {
    color: #cbd5e1;
    font-size: 42px;
}

.empty-state h3 {
    margin: 15px 0 5px;
    color: #102a4c;
    font-size: 17px;
}

.empty-state p {
    margin: 0 0 18px;
    color: #9ca3af;
    font-size: 13px;
}


/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

.pagination-area {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 20px;
    border-top: 1px solid #e5e7eb;
}

.pagination-area > span {
    color: #6b7280;
    font-size: 12px;
}

.pagination-buttons {
    display: flex;
    gap: 8px;
}

.pagination-buttons button {
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background: #fff;
    color: #374151;
    font-size: 12px;
    cursor: pointer;
}

.pagination-buttons button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}


/*
|--------------------------------------------------------------------------
| MODAL
|--------------------------------------------------------------------------
*/

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 23, 42, 0.65);
    overflow-y: auto;
}

.team-modal {
    width: 100%;
    max-width: 700px;
    max-height: 92vh;
    overflow-y: auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 21px 24px;
    border-bottom: 1px solid #e5e7eb;
}

.modal-header h2 {
    margin: 0;
    color: #102a4c;
    font-size: 19px;
    font-weight: 700;
}

.modal-header p {
    margin: 5px 0 0;
    color: #6b7280;
    font-size: 12px;
}

.modal-close {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 6px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 23px;
    cursor: pointer;
}

.modal-body {
    padding: 22px 24px;
}


/*
|--------------------------------------------------------------------------
| IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

.profile-upload-section {
    display: flex;
    align-items: center;
    gap: 17px;
    margin-bottom: 23px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.profile-preview {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 85px;
    height: 85px;
    flex-shrink: 0;
    overflow: hidden;
    border: 3px solid #e8eff8;
    border-radius: 50%;
    background: #e8eff8;
    color: #102a4c;
    font-size: 22px;
    font-weight: 700;
}

.profile-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.upload-details {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 7px;
}

.upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid #102a4c;
    border-radius: 6px;
    background: #fff;
    color: #102a4c;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.upload-details small {
    color: #9ca3af;
    font-size: 11px;
}


/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-bottom: 17px;
}

.form-group > label {
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.form-group > label span {
    color: #dc2626;
}

.form-group input:not([type="checkbox"]) {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    outline: none;
    color: #374151;
    font-size: 13px;
    box-sizing: border-box;
}

.form-group input:focus {
    border-color: #102a4c;
    box-shadow: 0 0 0 2px rgba(16, 42, 76, 0.08);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.help-text {
    color: #9ca3af;
    font-size: 11px;
}

.error-text {
    color: #dc2626 !important;
    font-size: 11px;
}

.status-toggle {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 12px;
    font-weight: 500 !important;
}

.status-toggle input {
    accent-color: #16834a;
    width: 16px;
    height: 16px;
}


/*
|--------------------------------------------------------------------------
| MODAL FOOTER
|--------------------------------------------------------------------------
*/

.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 17px 24px;
    border-top: 1px solid #e5e7eb;
    background: #fafafa;
}

.cancel-btn {
    padding: 11px 17px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: #fff;
    color: #4b5563;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.cancel-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}


/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media (max-width: 900px) {

    .statistics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 600px) {

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .statistics-grid {
        grid-template-columns: 1fr;
    }

    .filter-area {
        align-items: stretch;
        flex-direction: column;
    }

    .search-box {
        min-width: 100%;
        box-sizing: border-box;
    }

    .filter-select {
        width: 100%;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .pagination-area {
        align-items: flex-start;
        flex-direction: column;
    }

    .modal-overlay {
        padding: 10px;
    }

    .team-modal {
        max-height: 95vh;
    }

    .modal-header,
    .modal-body,
    .modal-footer {
        padding-left: 16px;
        padding-right: 16px;
    }

}

</style>
