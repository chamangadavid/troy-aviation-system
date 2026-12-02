<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import Swal from 'sweetalert2'

import {
    PlusOutlined,
    SearchOutlined,
    EditOutlined,
    DeleteOutlined,
    QuestionCircleOutlined,
    CloseOutlined,
    ReloadOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    faqs: {
        type: Object,
        default: () => ({ data: [], links: [], meta: {} }),
    },
    categories: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({
            search: '',
            category: '',
            status: '',
        }),
    },
    stats: {
        type: Object,
        default: () => ({
            total: 0,
            published: 0,
            drafts: 0,
            categories: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const selectedCategory = ref(props.filters.category || '')
const selectedStatus = ref(
    props.filters.status === null ? '' : String(props.filters.status ?? '')
)

const showModal = ref(false)
const editingFaq = ref(false)

const form = useForm({
    category: '',
    question: '',
    answer: '',
    is_published: true,
    sort_order: 0,
})

let searchTimeout = null

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
})

const paginationLinks = computed(() => props.faqs?.links || [])
const faqRecords = computed(() => props.faqs?.data || [])

function showToast(message, icon = 'success') {
    toast.fire({
        icon,
        title: message,
    })
}

function applyFilters() {
    router.get(
        route('media.faqs-index'),
        {
            search: search.value || undefined,
            category: selectedCategory.value || undefined,
            status: selectedStatus.value !== ''
                ? selectedStatus.value
                : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    )
}

watch(
    search,
    () => {
        clearTimeout(searchTimeout)
        searchTimeout = setTimeout(() => {
            applyFilters()
        }, 400)
    }
)

watch([selectedCategory, selectedStatus], () => {
    applyFilters()
})

onBeforeUnmount(() => {
    clearTimeout(searchTimeout)
})

function resetFilters() {
    search.value = ''
    selectedCategory.value = ''
    selectedStatus.value = ''
}

function openCreateModal() {
    editingFaq.value = false

    form.reset()
    form.clearErrors()

    form.category = ''
    form.question = ''
    form.answer = ''
    form.is_published = true
    form.sort_order = 0

    showModal.value = true
}

function openEditModal(faq) {
    editingFaq.value = true

    form.clearErrors()
    form.category = faq.category
    form.question = faq.question
    form.answer = faq.answer
    form.is_published = Boolean(faq.is_published)
    form.sort_order = faq.sort_order ?? 0

    showModal.value = true
}

function closeModal() {
    showModal.value = false
    form.clearErrors()
    form.reset()
}

function submitForm() {
    if (editingFaq.value) {
        const faqId = formFaqId.value

        form.put(
            route('media.faqs-update', faqId),
            {
                preserveScroll: true,
                onSuccess: () => {
                    closeModal()
                    showToast('FAQ updated successfully.')
                },
            }
        )
    } else {
        form.post(
            route('media.faqs-store'),
            {
                preserveScroll: true,
                onSuccess: () => {
                    closeModal()
                    showToast('FAQ created successfully.')
                },
            }
        )
    }
}

const formFaqId = ref(null)

function editFaq(faq) {
    formFaqId.value = faq.id
    openEditModal(faq)
}

function deleteFaq(faq) {
    Swal.fire({
        title: 'Delete FAQ?',
        text: `Are you sure you want to delete "${faq.question}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(
                route('media.faqs-destroy', faq.id),
                {
                    preserveScroll: true,
                    onSuccess: () => {
                        showToast('FAQ deleted successfully.')
                    },
                }
            )
        }
    })
}

function changePage(url) {
    if (url) {
        router.visit(url, {
            preserveScroll: true,
            preserveState: true,
        })
    }
}

function formatDate(date) {
    if (!date) return '—'

    return new Date(date).toLocaleDateString(undefined, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    })
}
</script>

<template>

    <Head title="Frequently Asked Questions" />

    <MyTroyAviationLayout>
        <div class="troy-page">
            <!-- Page heading -->
            <div class="page-header">
                <div>
                    <h1>Frequently Asked Questions</h1>
                    <p>Manage the questions and answers displayed on your website.</p>
                </div>

                <button class="primary-button" @click="openCreateModal">
                    <PlusOutlined />
                    <span>Add New FAQ</span>
                </button>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon total-icon">
                        <QuestionCircleOutlined />
                    </div>
                    <div>
                        <span class="stat-label">Total FAQs</span>
                        <h3>{{ stats.total ?? 0 }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon published-icon">
                        <span class="status-dot"></span>
                    </div>
                    <div>
                        <span class="stat-label">Published</span>
                        <h3>{{ stats.published ?? 0 }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon draft-icon">
                        <span class="status-dot"></span>
                    </div>
                    <div>
                        <span class="stat-label">Drafts</span>
                        <h3>{{ stats.drafts ?? 0 }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon category-icon">
                        <QuestionCircleOutlined />
                    </div>
                    <div>
                        <span class="stat-label">Categories</span>
                        <h3>{{ stats.categories ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <!-- FAQ table section -->
            <div class="content-card">
                <div class="table-toolbar">
                    <div class="toolbar-heading">
                        <h2>All FAQs</h2>
                        <span class="record-count">
                            {{ faqs.total ?? faqRecords.length }} records
                        </span>
                    </div>

                    <div class="filter-controls">
                        <div class="search-box">
                            <SearchOutlined />
                            <input v-model="search" type="text" placeholder="Search FAQs..." />
                        </div>

                        <select v-model="selectedCategory" class="filter-select">
                            <option value="">All Categories</option>
                            <option v-for="category in categories" :key="category" :value="category">
                                {{ category }}
                            </option>
                        </select>

                        <select v-model="selectedStatus" class="filter-select">
                            <option value="">All Statuses</option>
                            <option value="1">Published</option>
                            <option value="0">Draft</option>
                        </select>

                        <button type="button" class="reset-button" title="Reset filters" @click="resetFilters">
                            <ReloadOutlined />
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="faq-table">
                        <thead>
                            <tr>
                                <th class="number-column">#</th>
                                <th>QUESTION</th>
                                <th>CATEGORY</th>
                                <th>STATUS</th>
                                <th>ORDER</th>
                                <th>DATE CREATED</th>
                                <th class="actions-column">ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="(faq, index) in faqRecords" :key="faq.id">
                                <td class="number-cell">
                                    {{ (faqs.from ?? 1) + index }}
                                </td>

                                <td class="question-cell">
                                    <strong>{{ faq.question }}</strong>
                                    <span>
                                        {{ faq.answer?.replace(/<[^>]*>/g, '').slice(0, 100) }}
                                            {{ faq.answer?.length > 100 ? '...' : '' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ faq.category }}
                                    </span>
                                </td>

                                <td>
                                    <span :class="[
                                        'status-badge',
                                        faq.is_published ? 'published' : 'draft'
                                    ]">
                                        <span class="status-dot"></span>
                                        {{ faq.is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>

                                <td>{{ faq.sort_order ?? 0 }}</td>

                                <td class="date-cell">
                                    {{ formatDate(faq.created_at) }}
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="action-button edit-button" title="Edit FAQ"
                                            @click="editFaq(faq)">
                                            <EditOutlined />
                                        </button>

                                        <button type="button" class="action-button delete-button" title="Delete FAQ"
                                            @click="deleteFaq(faq)">
                                            <DeleteOutlined />
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="faqRecords.length === 0">
                                <td colspan="7">
                                    <div class="empty-state">
                                        <QuestionCircleOutlined />
                                        <h3>No FAQs found</h3>
                                        <p>
                                            No FAQ records match your search.
                                            Add a new FAQ or adjust your filters.
                                        </p>
                                        <button class="primary-button" @click="openCreateModal">
                                            <PlusOutlined />
                                            Add New FAQ
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="paginationLinks.length > 3" class="pagination-container">
                    <div class="pagination-info">
                        Showing {{ faqs.from ?? 0 }} to
                        {{ faqs.to ?? 0 }} of {{ faqs.total ?? 0 }} FAQs
                    </div>

                    <div class="pagination-links">
                        <button v-for="(link, index) in paginationLinks" :key="index" type="button"
                            :disabled="!link.url" :class="[
                                'pagination-link',
                                { active: link.active, disabled: !link.url }
                            ]" @click="changePage(link.url)" v-html="link.label"></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create / Edit Modal -->
        <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
            <div class="faq-modal">
                <div class="modal-header">
                    <div>
                        <h2>{{ editingFaq ? 'Edit FAQ' : 'Create New FAQ' }}</h2>
                        <p>
                            {{
                                editingFaq
                                    ? 'Update the question and answer below.'
                                    : 'Add a new question and answer to your FAQ section.'
                            }}
                        </p>
                    </div>

                    <button type="button" class="modal-close" @click="closeModal">
                        <CloseOutlined />
                    </button>
                </div>

                <form @submit.prevent="submitForm">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="category">Category</label>

                            <select id="category" v-model="form.category" class="form-control" style="width: 100%;"
                                required>
                                <option value="" disabled>Select a category</option>
                                <option value="General Question">General Question</option>
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="faq-question">
                                Question <span>*</span>
                            </label>
                            <input id="faq-question" v-model="form.question" type="text"
                                placeholder="Enter the frequently asked question" required />
                            <small v-if="form.errors.question" class="error-text">
                                {{ form.errors.question }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="faq-answer">
                                Answer <span>*</span>
                            </label>
                            <textarea id="faq-answer" v-model="form.answer" rows="6"
                                placeholder="Write the answer here..." required></textarea>
                            <small v-if="form.errors.answer" class="error-text">
                                {{ form.errors.answer }}
                            </small>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="faq-order">Display Order</label>
                                <input id="faq-order" v-model.number="form.sort_order" type="number" min="0"
                                    placeholder="0" />
                                <small v-if="form.errors.sort_order" class="error-text">
                                    {{ form.errors.sort_order }}
                                </small>
                            </div>

                            <div class="form-group status-form-group">
                                <label>Publication Status</label>
                                <label class="switch-label">
                                    <input v-model="form.is_published" type="checkbox" />
                                    <span class="switch-slider"></span>
                                    <span>
                                        {{ form.is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </label>
                                <small v-if="form.errors.is_published" class="error-text">
                                    {{ form.errors.is_published }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="secondary-button" :disabled="form.processing" @click="closeModal">
                            Cancel
                        </button>

                        <button type="submit" class="primary-button" :disabled="form.processing">
                            <span v-if="form.processing" class="button-spinner"></span>
                            {{
                                form.processing
                                    ? 'Saving...'
                                    : editingFaq
                                        ? 'Update FAQ'
                                        : 'Save FAQ'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.troy-page {
    width: 100%;
    padding: 10px;
    color: #111827;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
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

.primary-button,
.secondary-button {
    min-height: 42px;
    padding: 10px 17px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.primary-button {
    background: #111827;
    color: #fff;
    border: 1px solid #111827;
}

.primary-button:hover {
    background: #374151;
}

.primary-button:disabled,
.secondary-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.secondary-button {
    background: #fff;
    color: #374151;
    border: 1px solid #d1d5db;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 19px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.total-icon {
    background: #eff6ff;
    color: #2563eb;
}

.published-icon {
    background: #ecfdf5;
}

.draft-icon {
    background: #fff7ed;
}

.category-icon {
    background: #f5f3ff;
    color: #7c3aed;
}

.stat-label {
    display: block;
    margin-bottom: 5px;
    font-size: 12px;
    color: #6b7280;
}

.stat-card h3 {
    margin: 0;
    font-size: 23px;
    font-weight: 700;
    color: #111827;
}

.status-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.published-icon .status-dot {
    color: #059669;
}

.draft-icon .status-dot {
    color: #d97706;
}

.content-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
}

.table-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.toolbar-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.toolbar-heading h2 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
}

.record-count {
    padding: 4px 9px;
    border-radius: 20px;
    background: #f3f4f6;
    color: #6b7280;
    font-size: 11px;
}

.filter-controls {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.search-box {
    height: 38px;
    min-width: 220px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 11px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    color: #9ca3af;
}

.search-box input {
    width: 100%;
    border: 0;
    outline: none;
    color: #111827;
    font-size: 12px;
}

.filter-select {
    height: 38px;
    min-width: 135px;
    padding: 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background: #fff;
    color: #374151;
    font-size: 12px;
    outline: none;
}

.reset-button {
    height: 38px;
    width: 38px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background: #fff;
    color: #6b7280;
    cursor: pointer;
}

.reset-button:hover {
    background: #f3f4f6;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.faq-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.faq-table thead {
    background: #f9fafb;
}

.faq-table th {
    padding: 14px 16px;
    color: #6b7280;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.faq-table td {
    padding: 15px 16px;
    border-top: 1px solid #f3f4f6;
    color: #374151;
    font-size: 12px;
    vertical-align: middle;
}

.faq-table tbody tr:hover {
    background: #fafafa;
}

.number-column {
    width: 45px;
}

.number-cell {
    color: #9ca3af !important;
}

.question-cell {
    min-width: 250px;
    max-width: 390px;
}

.question-cell strong {
    display: block;
    margin-bottom: 5px;
    color: #111827;
    font-size: 12px;
    font-weight: 600;
}

.question-cell span {
    display: block;
    color: #9ca3af;
    line-height: 1.5;
}

.category-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 5px;
    background: #f3f4f6;
    color: #4b5563;
    font-size: 11px;
    white-space: nowrap;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
}

.status-badge.published {
    background: #ecfdf5;
    color: #047857;
}

.status-badge.draft {
    background: #fff7ed;
    color: #c2410c;
}

.date-cell {
    white-space: nowrap;
    color: #6b7280 !important;
}

.actions-column {
    text-align: center;
}

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 7px;
}

.action-button {
    width: 31px;
    height: 31px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    background: #fff;
    cursor: pointer;
    transition: 0.2s ease;
}

.edit-button {
    color: #2563eb;
}

.edit-button:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
}

.delete-button {
    color: #dc2626;
}

.delete-button:hover {
    background: #fef2f2;
    border-color: #fecaca;
}

.empty-state {
    padding: 55px 20px;
    text-align: center;
    color: #9ca3af;
}

.empty-state>span {
    font-size: 30px;
}

.empty-state h3 {
    margin: 12px 0 5px;
    color: #374151;
    font-size: 16px;
}

.empty-state p {
    margin: 0 auto 18px;
    max-width: 350px;
    font-size: 12px;
    line-height: 1.6;
}

.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 17px 20px;
    border-top: 1px solid #e5e7eb;
}

.pagination-info {
    color: #6b7280;
    font-size: 11px;
}

.pagination-links {
    display: flex;
    gap: 5px;
}

.pagination-link {
    min-width: 32px;
    height: 32px;
    padding: 0 9px;
    border: 1px solid #e5e7eb;
    border-radius: 5px;
    background: #fff;
    color: #4b5563;
    font-size: 11px;
    cursor: pointer;
}

.pagination-link.active {
    background: #111827;
    border-color: #111827;
    color: #fff;
}

.pagination-link.disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

/* Modal */
.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(17, 24, 39, 0.65);
    overflow-y: auto;
}

.faq-modal {
    width: 100%;
    max-width: 620px;
    max-height: calc(100vh - 40px);
    overflow-y: auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding: 22px 24px;
    border-bottom: 1px solid #e5e7eb;
}

.modal-header h2 {
    margin: 0;
    color: #111827;
    font-size: 19px;
    font-weight: 700;
}

.modal-header p {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 12px;
}

.modal-close {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 6px;
    background: #f3f4f6;
    color: #6b7280;
    cursor: pointer;
}

.modal-body {
    padding: 23px 24px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #374151;
    font-size: 12px;
    font-weight: 600;
}

.form-group label span {
    color: #dc2626;
}

.form-group input:not([type="checkbox"]),
.form-group textarea {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    outline: none;
    color: #111827;
    background: #fff;
    font-size: 12px;
    transition: border-color 0.2s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #6b7280;
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
    line-height: 1.6;
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #9ca3af;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.status-form-group {
    padding-top: 1px;
}

.switch-label {
    display: flex !important;
    align-items: center;
    gap: 9px;
    min-height: 40px;
    cursor: pointer;
}

.switch-label input {
    width: 16px;
    height: 16px;
    accent-color: #111827;
}

.switch-label span:last-child {
    color: #374151;
    font-size: 12px;
    font-weight: 500;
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
    padding: 17px 24px;
    border-top: 1px solid #e5e7eb;
}

.button-spinner {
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

@media (max-width: 1000px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .table-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .filter-controls {
        width: 100%;
    }

    .search-box {
        flex: 1;
    }
}

@media (max-width: 600px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .page-header h1 {
        font-size: 23px;
    }

    .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .stat-card {
        padding: 12px;
        gap: 9px;
    }

    .stat-icon {
        width: 35px;
        height: 35px;
    }

    .stat-card h3 {
        font-size: 19px;
    }

    .filter-controls {
        align-items: stretch;
        flex-direction: column;
    }

    .search-box,
    .filter-select,
    .reset-button {
        width: 100%;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .pagination-container {
        align-items: flex-start;
        flex-direction: column;
    }

    .modal-overlay {
        padding: 10px;
    }

    .modal-header,
    .modal-body,
    .modal-footer {
        padding-left: 17px;
        padding-right: 17px;
    }
}
</style>
