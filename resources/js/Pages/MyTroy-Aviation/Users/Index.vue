
<script setup>
import { ref, onMounted, h, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue';
import {
    Tabs,
    Table,
    Button,
    Modal,
    Input,
    Select,
    Tag,
    message,
    Popconfirm,
    Tooltip,
    Card
} from 'ant-design-vue';

import {
    UserOutlined,
    TeamOutlined,
    PlusOutlined,
    EditOutlined,
    DeleteOutlined,
    MailOutlined,
    LockOutlined,
    SafetyOutlined,
    ReloadOutlined
} from '@ant-design/icons-vue';

import axios from 'axios';

// ----------------------------------------------------
// STATE MANAGEMENT
// ----------------------------------------------------

const activeTab = ref('users');

// Roles state
const roles = ref([]);
const selectedRoleIds = ref([]);

const roleForm = ref({
    id: null,
    name: '',
    permissions: []
});

const showRoleModal = ref(false);
const isEditingRole = ref(false);

// Create Staff Modal
const showCreateUserModal = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

// Permissions state
const permissions = ref([]);

const permissionForm = ref({
    name: '',
    guard_name: 'web'
});

const showPermissionModal = ref(false);

// Users state
const users = ref([]);

const userForm = ref({
    userId: null,
    userName: '',
    roles: []
});

const showUserRoleModal = ref(false);
const loading = ref(false);

// ----------------------------------------------------
// FETCH DATA
// ----------------------------------------------------

const fetchData = async () => {
    loading.value = true;

    try {
        const [rolesRes, permissionsRes, usersRes] = await Promise.all([
            axios.get('/roles'),
            axios.get('/permissions'),
            axios.get('/users')
        ]);

        roles.value = rolesRes.data.roles || [];
        permissions.value = permissionsRes.data.permissions || [];
        users.value = usersRes.data.users || [];

        selectedRoleIds.value = [];

    } catch (error) {
        message.error('Failed to fetch data');
        console.error(error);

    } finally {
        loading.value = false;
    }
};

onMounted(fetchData);

// ----------------------------------------------------
// USER ROLE ASSIGNMENT
// ----------------------------------------------------

const openUserRoleModal = (user) => {
    userForm.value = {
        userId: user.id,
        userName: user.name,
        roles: user.roles.map(role => role.name)
    };

    showUserRoleModal.value = true;
};

const handleAssignRoles = async () => {
    try {
        await axios.post('/users/assign-role', {
            user_id: userForm.value.userId,
            roles: userForm.value.roles
        });

        message.success('Roles assigned successfully');

        showUserRoleModal.value = false;

        fetchData();

    } catch (error) {
        message.error(
            error.response?.data?.message || 'Failed to assign roles'
        );
    }
};

// ----------------------------------------------------
// CREATE USER
// ----------------------------------------------------

const handleCreateUser = async () => {
    try {
        const res = await axios.post('/add-users', {
            name: form.name,
            email: form.email,
            password: form.password,
            password_confirmation: form.password_confirmation,
        });

        message.success(res.data.message);

        showCreateUserModal.value = false;

        form.reset();

        fetchData();

    } catch (error) {
        if (error.response?.status === 422) {
            form.errors = error.response.data.errors;
        } else {
            message.error('Failed to create user');
        }
    }
};

// ----------------------------------------------------
// STATISTICS
// ----------------------------------------------------

const stats = computed(() => ({
    totalUsers: users.value.length,
    totalRoles: roles.value.length,
    totalPermissions: permissions.value.length,

    activeUsers: users.value.filter(
        user => user.status !== 'inactive'
    ).length
}));

// ----------------------------------------------------
// USER TABLE COLUMNS
// ----------------------------------------------------

const userColumns = [
    {
        title: 'ID',
        dataIndex: 'id',
        key: 'id',
        width: 70,
        align: 'center'
    },
    {
        title: 'Name',
        dataIndex: 'name',
        sorter: (a, b) => a.name.localeCompare(b.name),
        width: '20%'
    },
    {
        title: 'Email',
        dataIndex: 'email',
        sorter: (a, b) => a.email.localeCompare(b.email),
        width: '25%'
    },
    {
        title: 'Roles',
        dataIndex: 'roles',

        customRender: ({ text }) => h(
            'div',
            { class: 'flex flex-wrap gap-1' },

            text.length > 0
                ? text.map(role => h(
                    Tag,
                    {
                        color: 'gold',
                        class: 'role-tag'
                    },
                    () => role.name
                ))
                : h(
                    Tag,
                    {
                        color: 'default',
                        class: 'role-tag'
                    },
                    () => 'No roles assigned'
                )
        ),

        width: '30%'
    },
    {
        title: 'Actions',

        customRender: ({ record }) => {
            return h(
                Tooltip,
                { title: 'Assign Roles' },
                {
                    default: () => h(
                        Button,
                        {
                            size: 'small',

                            style: {
                                backgroundColor: '#142B4A',
                                borderColor: '#142B4A',
                                color: '#FFFFFF'
                            },

                            onClick: () => openUserRoleModal(record),

                            class: 'assign-roles-btn',

                            icon: h(TeamOutlined)
                        },
                        () => 'Assign Roles'
                    )
                }
            );
        },

        width: '15%',
        align: 'center'
    }
];
</script>

<template>
    <Head title="Staff Register" />

    <MyTroyAviationLayout>

        <!-- PAGE HEADER -->
        <template #header>
            <div class="flex justify-between items-center flex-wrap gap-4">

                <div>
                    <h2 class="text-2xl font-bold text-[#142B4A] dark:text-white">
                        Staff Management
                    </h2>

                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Manage users, roles, and permissions
                    </p>
                </div>

                <div class="flex gap-3">
                    <Tooltip title="Refresh Data">
                        <Button
                            @click="fetchData"
                            :loading="loading"
                            class="refresh-btn"
                        >
                            <ReloadOutlined />
                            Refresh
                        </Button>
                    </Tooltip>
                </div>

            </div>
        </template>

        <div class="py-12">

            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

                <!-- -------------------------------- -->
                <!-- STATISTICS CARDS -->
                <!-- -------------------------------- -->

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <!-- Total Users -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="stat-label">
                                    Total Users
                                </p>

                                <p class="stat-value">
                                    {{ stats.totalUsers }}
                                </p>
                            </div>

                            <div class="stat-icon">
                                <UserOutlined />
                            </div>

                        </div>
                    </div>

                    <!-- Total Roles -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="stat-label">
                                    Total Roles
                                </p>

                                <p class="stat-value">
                                    {{ stats.totalRoles }}
                                </p>
                            </div>

                            <div class="stat-icon">
                                <TeamOutlined />
                            </div>

                        </div>
                    </div>

                    <!-- Permissions -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="stat-label">
                                    Permissions
                                </p>

                                <p class="stat-value">
                                    {{ stats.totalPermissions }}
                                </p>
                            </div>

                            <div class="stat-icon">
                                <SafetyOutlined />
                            </div>

                        </div>
                    </div>

                    <!-- Active Users -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="stat-label">
                                    Active Users
                                </p>

                                <p class="stat-value">
                                    {{ stats.activeUsers }}
                                </p>
                            </div>

                            <div class="stat-icon">
                                <UserOutlined />
                            </div>

                        </div>
                    </div>

                </div>

                <!-- -------------------------------- -->
                <!-- MAIN CONTENT CARD -->
                <!-- -------------------------------- -->

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border border-gray-100 dark:border-gray-700">

                    <div class="p-6">

                        <!-- TABS -->
                        <a-tabs
                            v-model:activeKey="activeTab"
                            class="custom-tabs"
                        >

                            <!-- USERS TAB -->
                            <a-tab-pane key="users">

                                <template #tab>
                                    <div class="flex items-center gap-2">
                                        <UserOutlined class="text-[#D4AF37]" />
                                        <span>Users</span>
                                    </div>
                                </template>

                                <!-- SECTION HEADER -->
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">

                                    <div>
                                        <h3 class="text-lg font-semibold text-[#142B4A] dark:text-white">
                                            Manage Staff Users
                                        </h3>

                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                            Assign roles and manage user permissions
                                        </p>
                                    </div>

                                    <Button
                                        type="primary"
                                        @click="showCreateUserModal = true"
                                        class="add-user-btn"
                                    >
                                        <PlusOutlined class="mr-2" />
                                        Add New User
                                    </Button>

                                </div>

                                <!-- USERS TABLE -->
                                <div class="table-container">

                                    <a-table
                                        :dataSource="users"
                                        :columns="userColumns"
                                        :loading="loading"
                                        rowKey="id"

                                        :pagination="{
                                            pageSize: 10,
                                            showSizeChanger: true,
                                            showTotal: (total) => `Total ${total} users`,
                                            pageSizeOptions: ['10', '20', '50'],
                                            showQuickJumper: true
                                        }"

                                        :scroll="{ x: 800 }"
                                        class="users-table"
                                    >

                                        <template #emptyText>
                                            <div class="py-16 text-center">

                                                <div class="text-6xl mb-4">
                                                    👥
                                                </div>

                                                <p class="text-gray-500 dark:text-gray-400 text-lg font-medium">
                                                    No users found
                                                </p>

                                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-2">
                                                    Click "Add New User" to create your first user
                                                </p>

                                            </div>
                                        </template>

                                    </a-table>

                                </div>

                            </a-tab-pane>

                        </a-tabs>

                    </div>
                </div>

            </div>
        </div>

        <!-- -------------------------------- -->
        <!-- ASSIGN ROLES MODAL -->
        <!-- -------------------------------- -->

        <a-modal
            v-model:open="showUserRoleModal"
            :title="`Assign Roles to ${userForm.userName}`"
            @ok="handleAssignRoles"
            ok-text="Assign Roles"
            cancel-text="Cancel"
            :maskClosable="false"
            width="500px"
            class="custom-modal"
        >

            <div class="space-y-4 py-4">

                <div class="role-info-panel">

                    <div class="flex items-center gap-2 mb-2">
                        <TeamOutlined class="text-[#D4AF37]" />

                        <span class="text-sm font-medium text-[#142B4A] dark:text-gray-200">
                            Role Assignment
                        </span>
                    </div>

                    <p class="text-xs text-gray-600 dark:text-gray-400">
                        Select one or more roles for this user
                    </p>

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Select Roles
                    </label>

                    <a-select
                        v-model:value="userForm.roles"
                        mode="multiple"
                        placeholder="Select roles"
                        style="width: 100%"

                        :options="roles.map(role => ({
                            label: role.name,
                            value: role.name
                        }))"

                        class="role-select"
                    />

                </div>

            </div>

        </a-modal>

        <!-- -------------------------------- -->
        <!-- CREATE STAFF MODAL -->
        <!-- -------------------------------- -->

        <a-modal
            v-model:open="showCreateUserModal"
            title="Create Staff User"
            @ok="handleCreateUser"
            ok-text="Create User"
            cancel-text="Cancel"
            :confirm-loading="form.processing"
            :maskClosable="false"
            width="550px"
            class="custom-modal"
        >

            <div class="space-y-5 py-4">

                <div class="create-user-info-panel">

                    <div class="flex items-center gap-2">

                        <UserOutlined class="text-[#D4AF37] text-lg" />

                        <span class="text-sm font-medium text-[#142B4A] dark:text-gray-200">
                            Staff Information
                        </span>

                    </div>

                </div>

                <!-- FULL NAME -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <a-input
                        v-model:value="form.name"
                        placeholder="Enter full name"
                        size="large"
                        class="rounded-lg"
                    />

                    <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
                        {{ form.errors.name }}
                    </div>

                </div>

                <!-- EMAIL -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email Address <span class="text-red-500">*</span>
                    </label>

                    <a-input
                        v-model:value="form.email"
                        placeholder="Enter email address"
                        size="large"
                        class="rounded-lg"
                    />

                    <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">
                        {{ form.errors.email }}
                    </div>

                </div>

                <!-- PASSWORD -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>

                    <a-input-password
                        v-model:value="form.password"
                        placeholder="Enter password"
                        size="large"
                        class="rounded-lg"
                    />

                    <div v-if="form.errors.password" class="text-red-500 text-sm mt-1">
                        {{ form.errors.password }}
                    </div>

                </div>

                <!-- CONFIRM PASSWORD -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>

                    <a-input-password
                        v-model:value="form.password_confirmation"
                        placeholder="Confirm password"
                        size="large"
                        class="rounded-lg"
                    />

                </div>

            </div>

        </a-modal>

    </MyTroyAviationLayout>
</template>

<style scoped>

/* ------------------------------------------- */
/* TROY AVIATION BRAND COLOURS */
/* ------------------------------------------- */

:root {
    --troy-navy: #142B4A;
    --troy-navy-dark: #0D1F36;
    --troy-gold: #D4AF37;
    --troy-gold-light: #F8F6EF;
}

/* ------------------------------------------- */
/* STATISTICS CARDS */
/* ------------------------------------------- */

.stat-card {
    background: linear-gradient(135deg, #F8F6EF, #FFFFFF);
    border: 1px solid rgba(212, 175, 55, 0.3);
    border-radius: 12px;
    padding: 1rem;
    transition: all 0.3s ease;
}

.dark .stat-card {
    background: linear-gradient(
        135deg,
        rgba(20, 43, 74, 0.5),
        rgba(13, 31, 54, 0.7)
    );
    border-color: rgba(212, 175, 55, 0.3);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(20, 43, 74, 0.1);
}

.stat-label {
    font-size: 0.875rem;
    color: #142B4A;
    font-weight: 600;
}

.dark .stat-label {
    color: #D4AF37;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #142B4A;
    margin-top: 0.25rem;
}

.dark .stat-value {
    color: #FFFFFF;
}

.stat-icon {
    width: 40px;
    height: 40px;
    background: rgba(212, 175, 55, 0.2);
    color: #142B4A;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.dark .stat-icon {
    background: rgba(212, 175, 55, 0.2);
    color: #D4AF37;
}

/* ------------------------------------------- */
/* TABLE CONTAINER */
/* ------------------------------------------- */

.table-container {
    width: 100%;
    overflow-x: auto;
    position: relative;
}

/* ------------------------------------------- */
/* TABLE STYLING */
/* ------------------------------------------- */

.users-table :deep(.ant-table) {
    font-family: inherit;
    border-radius: 12px;
    overflow: hidden;
    min-width: 600px;
}

.users-table :deep(.ant-table-thead > tr > th) {
    background: #F8F6EF;
    font-weight: 600;
    color: #142B4A;
    border-bottom: 2px solid #D4AF37;
    padding: 14px 16px;
    font-size: 0.875rem;
}

.dark .users-table :deep(.ant-table-thead > tr > th) {
    background: #142B4A;
    color: #FFFFFF;
    border-bottom-color: #D4AF37;
}

.users-table :deep(.ant-table-tbody > tr > td) {
    padding: 14px 16px;
    border-bottom: 1px solid #F1F5F9;
}

.dark .users-table :deep(.ant-table-tbody > tr > td) {
    border-bottom-color: #374151;
}

.users-table :deep(.ant-table-tbody > tr:hover > td) {
    background: #F8F6EF;
}

.dark .users-table :deep(.ant-table-tbody > tr:hover > td) {
    background: #142B4A;
}

/* ------------------------------------------- */
/* ROLE TAGS */
/* ------------------------------------------- */

.role-tag {
    border-radius: 6px;
    padding: 2px 10px;
    font-weight: 500;
    border: none;
    margin: 2px;
}

:deep(.ant-tag-gold) {
    background: #F8F0D8;
    color: #142B4A;
}

/* ------------------------------------------- */
/* BUTTONS */
/* ------------------------------------------- */

.refresh-btn {
    border-color: #142B4A;
    color: #142B4A;
    transition: all 0.3s ease;
}

.refresh-btn:hover {
    background: #F8F6EF;
    border-color: #D4AF37;
    color: #142B4A;
}

.add-user-btn {
    background: #142B4A !important;
    border-color: #142B4A !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 6px rgba(20, 43, 74, 0.15);
    transition: all 0.3s ease;
}

.add-user-btn:hover {
    background: #D4AF37 !important;
    border-color: #D4AF37 !important;
    color: #142B4A !important;
}

.assign-roles-btn {
    background: linear-gradient(135deg, #142B4A, #0D1F36) !important;
    border: none !important;
    color: #FFFFFF !important;
    transition: all 0.3s ease;
}

.assign-roles-btn:hover {
    background: linear-gradient(135deg, #D4AF37, #B99527) !important;
    color: #142B4A !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
}

/* ------------------------------------------- */
/* TABS */
/* ------------------------------------------- */

.custom-tabs :deep(.ant-tabs-nav) {
    margin-bottom: 24px;
}

.custom-tabs :deep(.ant-tabs-tab) {
    padding: 12px 20px;
    font-size: 0.95rem;
    font-weight: 500;
    transition: all 0.3s;
}

.custom-tabs :deep(.ant-tabs-tab-active) {
    color: #142B4A;
}

.custom-tabs :deep(.ant-tabs-tab-active .ant-tabs-tab-btn) {
    color: #142B4A;
    font-weight: 600;
}

.custom-tabs :deep(.ant-tabs-ink-bar) {
    background: linear-gradient(90deg, #142B4A, #D4AF37);
    height: 3px;
    border-radius: 3px;
}

/* ------------------------------------------- */
/* MODALS */
/* ------------------------------------------- */

.custom-modal :deep(.ant-modal-header) {
    border-bottom: 2px solid #D4AF37;
    padding: 20px 24px;
    background: linear-gradient(135deg, #F8F6EF, #FFFFFF);
}

.custom-modal :deep(.ant-modal-title) {
    font-size: 1.25rem;
    font-weight: 600;
    color: #142B4A;
}

.custom-modal :deep(.ant-modal-footer) {
    border-top: 1px solid #E2E8F0;
    padding: 16px 24px;
}

.custom-modal :deep(.ant-btn-primary) {
    background: #142B4A;
    border-color: #142B4A;
}

.custom-modal :deep(.ant-btn-primary:hover) {
    background: #D4AF37;
    border-color: #D4AF37;
    color: #142B4A;
}

/* ------------------------------------------- */
/* MODAL INFORMATION PANELS */
/* ------------------------------------------- */

.role-info-panel {
    background: #F8F6EF;
    border: 1px solid rgba(212, 175, 55, 0.4);
    border-radius: 8px;
    padding: 1rem;
}

.create-user-info-panel {
    background: linear-gradient(90deg, #F8F6EF, #FFFFFF);
    border: 1px solid rgba(212, 175, 55, 0.4);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.dark .role-info-panel,
.dark .create-user-info-panel {
    background: rgba(20, 43, 74, 0.4);
    border-color: rgba(212, 175, 55, 0.3);
}

/* ------------------------------------------- */
/* SELECT DROPDOWN */
/* ------------------------------------------- */

.role-select :deep(.ant-select-selector) {
    border-radius: 8px;
    border-color: #E2E8F0;
}

.role-select :deep(.ant-select-selector:hover) {
    border-color: #D4AF37;
}

.role-select :deep(.ant-select-focused) {
    border-color: #D4AF37;
    box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.15);
}

/* ------------------------------------------- */
/* INPUTS */
/* ------------------------------------------- */

:deep(.ant-input),
:deep(.ant-input-password) {
    border-radius: 8px;
    border-color: #E2E8F0;
}

:deep(.ant-input:hover),
:deep(.ant-input-password:hover) {
    border-color: #D4AF37;
}

:deep(.ant-input:focus),
:deep(.ant-input-password:focus) {
    border-color: #D4AF37;
    box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.15);
}

/* ------------------------------------------- */
/* CARD ANIMATION */
/* ------------------------------------------- */

.stat-card {
    transition: all 0.3s ease;
}

/* ------------------------------------------- */
/* PAGINATION */
/* ------------------------------------------- */

.users-table :deep(.ant-pagination) {
    margin-top: 24px;
}

.users-table :deep(.ant-pagination-item-active) {
    border-color: #142B4A;
    background: #142B4A;
}

.users-table :deep(.ant-pagination-item-active a) {
    color: #FFFFFF;
}

.users-table :deep(.ant-pagination-item:hover) {
    border-color: #D4AF37;
}

.users-table :deep(.ant-pagination-item:hover a) {
    color: #D4AF37;
}

/* ------------------------------------------- */
/* SCROLLBAR */
/* ------------------------------------------- */

.table-container::-webkit-scrollbar {
    height: 8px;
}

.table-container::-webkit-scrollbar-track {
    background: #F1F5F9;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb:hover {
    background: #D4AF37;
}

/* ------------------------------------------- */
/* RESPONSIVE */
/* ------------------------------------------- */

@media (max-width: 768px) {
    .users-table :deep(.ant-table) {
        font-size: 12px;
    }

    .users-table :deep(.ant-table-thead > tr > th),
    .users-table :deep(.ant-table-tbody > tr > td) {
        padding: 8px 12px;
    }

    .assign-roles-btn {
        font-size: 12px;
        padding: 4px 8px;
    }
}

/* ------------------------------------------- */
/* DARK MODE */
/* ------------------------------------------- */

.dark .users-table :deep(.ant-table) {
    background: #1F2937;
}

.dark .users-table :deep(.ant-table-tbody > tr) {
    background: #1F2937;
}

.dark .custom-modal :deep(.ant-modal-header) {
    background: #142B4A;
    border-bottom-color: #D4AF37;
}

.dark .custom-modal :deep(.ant-modal-title) {
    color: #FFFFFF;
}

.dark .custom-modal :deep(.ant-modal-content) {
    background: #1F2937;
}

.dark .custom-modal :deep(.ant-modal-footer) {
    border-top-color: #374151;
}

.dark .refresh-btn {
    border-color: #D4AF37;
    color: #D4AF37;
}

.dark .refresh-btn:hover {
    background: #142B4A;
    color: #FFFFFF;
}

.dark .custom-tabs :deep(.ant-tabs-tab-active .ant-tabs-tab-btn) {
    color: #D4AF37;
}

.dark .role-select :deep(.ant-select-selector) {
    background: #142B4A;
    border-color: #D4AF37;
    color: #FFFFFF;
}

</style>

<style>

/* ------------------------------------------- */
/* GLOBAL ANT DESIGN DARK MODE */
/* ------------------------------------------- */

.dark .ant-empty-description {
    color: #9CA3AF;
}

.dark .ant-pagination-item {
    background: #374151;
    border-color: #4B5563;
}

.dark .ant-pagination-item a {
    color: #F3F4F6;
}

.dark .ant-pagination-item:hover a {
    color: #D4AF37;
}

.dark .ant-pagination-prev .ant-pagination-item-link,
.dark .ant-pagination-next .ant-pagination-item-link {
    background: #374151;
    border-color: #4B5563;
    color: #F3F4F6;
}

.dark .ant-pagination-options-quick-jumper {
    color: #F3F4F6;
}

.dark .ant-pagination-options-quick-jumper input {
    background: #142B4A;
    border-color: #D4AF37;
    color: #F3F4F6;
}

.dark .ant-select-selector {
    background: #142B4A !important;
    border-color: #4B5563 !important;
    color: #F3F4F6 !important;
}

.dark .ant-select-selection-placeholder {
    color: #9CA3AF !important;
}

</style>
