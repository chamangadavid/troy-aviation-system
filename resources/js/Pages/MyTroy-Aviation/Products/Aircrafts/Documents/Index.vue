
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import Swal from 'sweetalert2'

import {
    ArrowLeftOutlined,
    CloudUploadOutlined,
    FilePdfOutlined,
    FileImageOutlined,
    FileOutlined,
    EyeOutlined,
    DownloadOutlined,
    DeleteOutlined,
    CalendarOutlined,
    FolderOpenOutlined,
    SafetyCertificateOutlined,
    ExclamationCircleOutlined,
    SearchOutlined,
    PlusOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    aircraft: {
        type: Object,
        required: true,
    },
    documents: {
        type: Object,
        required: true,
    },
    statistics: {
        type: Object,
        required: true,
    },
    documentTypes: {
        type: Array,
        default: () => [],
    },
})

const uploadModalVisible = ref(false)
const search = ref('')
const selectedType = ref('all')

const form = useForm({
    title: '',
    document_type: '',
    document_number: '',
    issuing_authority: '',
    issue_date: '',
    expiry_date: '',
    description: '',
    document_file: null,
})

const filteredDocuments = computed(() => {
    let items = props.documents.data || []

    if (selectedType.value !== 'all') {
        items = items.filter(
            item => item.document_type === selectedType.value
        )
    }

    if (search.value.trim()) {
        const term = search.value.toLowerCase()

        items = items.filter(item =>
            [
                item.title,
                item.document_type,
                item.document_number,
                item.issuing_authority,
                item.original_file_name,
            ]
                .filter(Boolean)
                .some(value => String(value).toLowerCase().includes(term))
        )
    }

    return items
})

const uploadUrl = computed(() =>
    `/troy-aviation/aircraft/${props.aircraft.id}/documents`
)

function openUploadModal() {
    form.reset()
    form.clearErrors()
    uploadModalVisible.value = true
}

function closeUploadModal() {
    uploadModalVisible.value = false
    form.reset()
    form.clearErrors()
}

function handleFileChange(event) {
    const file = event.target.files?.[0] || null

    form.document_file = file
}

function formatDate(value) {
    if (!value) return 'Not specified'

    const date = new Date(value)

    if (Number.isNaN(date.getTime())) return value

    return date.toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

function formatFileSize(bytes) {
    if (!bytes) return '0 KB'

    if (bytes < 1024 * 1024) {
        return `${(bytes / 1024).toFixed(1)} KB`
    }

    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`
}

function expiryStatus(document) {
    if (!document.expiry_date) {
        return {
            label: 'No expiry date',
            class: 'bg-gray-100 text-gray-600',
        }
    }

    const today = new Date()
    today.setHours(0, 0, 0, 0)

    const expiry = new Date(document.expiry_date)
    expiry.setHours(0, 0, 0, 0)

    const days = Math.ceil(
        (expiry.getTime() - today.getTime()) / (1000 * 60 * 60 * 24)
    )

    if (days < 0) {
        return {
            label: 'Expired',
            class: 'bg-red-100 text-red-700',
        }
    }

    if (days <= 30) {
        return {
            label: 'Expiring soon',
            class: 'bg-orange-100 text-orange-700',
        }
    }

    return {
        label: 'Valid',
        class: 'bg-green-100 text-green-700',
    }
}

function documentIcon(document) {
    const mime = document.mime_type || ''

    if (mime.includes('pdf')) return FilePdfOutlined
    if (mime.startsWith('image/')) return FileImageOutlined

    return FileOutlined
}

function submitUpload() {
    if (!form.document_file) {
        form.setError('document_file', 'Please select a document to upload.')
        return
    }

    form.post(uploadUrl.value, {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            closeUploadModal()

            Swal.fire({
                icon: 'success',
                title: 'Document uploaded',
                text: 'The aircraft document has been uploaded successfully.',
                timer: 2500,
                showConfirmButton: false,
            })
        },
    })
}

// function viewDocument(document) {
//     window.open(
//         `/troy-aviation/aircraft/${props.aircraft.id}/documents/${document.id}/view`,
//         '_blank',
//         'noopener,noreferrer'
//     )
// }

// function downloadDocument(document) {
//     window.location.href =
//         `/troy-aviation/aircraft/${props.aircraft.id}/documents/${document.id}/download`
// }

// function deleteDocument(document) {
//     Swal.fire({
//         title: 'Delete aircraft document?',
//         text: `Are you sure you want to delete "${document.title}"? This will permanently remove the document and its stored file.`,
//         icon: 'warning',
//         showCancelButton: true,
//         confirmButtonColor: '#dc2626',
//         cancelButtonColor: '#6b7280',
//         confirmButtonText: 'Yes, delete document',
//         cancelButtonText: 'Cancel',
//     }).then(result => {
//         if (!result.isConfirmed) return

//         router.delete(
//             `/troy-aviation/aircraft/${props.aircraft.id}/documents/${document.id}`,
//             {
//                 preserveScroll: true,

//                 onSuccess: () => {
//                     Swal.fire({
//                         icon: 'success',
//                         title: 'Document deleted',
//                         text: 'The document has been removed successfully.',
//                         timer: 2000,
//                         showConfirmButton: false,
//                     })
//                 },
//             }
//         )
//     })
// }

function changePage(url) {
    if (!url) return

    router.visit(url, {
        preserveScroll: true,
        preserveState: true,
    })
}










function viewDocument(document) {
    const url = `/troy-aviation/aircraft/${props.aircraft.id}/documents/${document.id}/view`

    window.open(url, '_blank', 'noopener,noreferrer')
}

function downloadDocument(document) {
    const url = `/troy-aviation/aircraft/${props.aircraft.id}/documents/${document.id}/download`

    window.location.href = url
}

function deleteDocument(document) {
    Swal.fire({
        title: 'Delete aircraft document?',
        text: `Are you sure you want to delete "${document.title}"? This will permanently remove the document and its stored file.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete document',
        cancelButtonText: 'Cancel',
    }).then(result => {
        if (!result.isConfirmed) return

        router.delete(
            `/troy-aviation/aircraft/${props.aircraft.id}/documents/${document.id}`,
            {
                preserveScroll: true,

                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Document deleted',
                        text: 'The document has been removed successfully.',
                        timer: 2000,
                        showConfirmButton: false,
                    })
                },

                onError: errors => {
                    console.error('Document deletion errors:', errors)

                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to delete document',
                        text: 'Please try again.',
                    })
                },
            }
        )
    })
}

</script>

<template>
    <Head :title="`Aircraft Documents - ${aircraft.registration}`" />

    <MyTroyAviationLayout>
        <div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-6">
                <Link
                    :href="`/troy-aviation/aircraft/${aircraft.id}`"
                    class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-700"
                >
                    <ArrowLeftOutlined />
                    Back to Aircraft Details
                </Link>

                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <div class="mb-2 flex items-center gap-2">
                            <FolderOpenOutlined class="text-2xl text-blue-700" />
                            <span class="text-sm font-semibold uppercase tracking-wider text-blue-700">
                                Fleet Management
                            </span>
                        </div>

                        <h1 class="text-2xl font-bold text-slate-800 sm:text-3xl">
                            Aircraft Documents
                        </h1>

                        <p class="mt-1 text-sm text-slate-500">
                            Manage certificates, licences, insurance and maintenance records.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="openUploadModal"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800"
                    >
                        <PlusOutlined />
                        Upload Document
                    </button>
                </div>
            </div>

            <!-- Aircraft Information -->
            <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Aircraft Registration
                        </p>

                        <h2 class="mt-1 text-xl font-bold text-slate-800">
                            {{ aircraft.registration }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ aircraft.manufacturer }}
                            {{ aircraft.model }}
                            <span v-if="aircraft.aircraft_name">
                                · {{ aircraft.aircraft_name }}
                            </span>
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3 text-sm">
                        <span class="rounded-lg bg-blue-50 px-3 py-2 font-medium text-blue-700">
                            {{ aircraft.status }}
                        </span>

                        <span class="rounded-lg bg-slate-100 px-3 py-2 text-slate-600">
                            Document Repository
                        </span>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Total Documents</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800">
                                {{ statistics.total }}
                            </p>
                        </div>
                        <FolderOpenOutlined class="text-3xl text-blue-600" />
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Valid Documents</p>
                            <p class="mt-2 text-3xl font-bold text-green-600">
                                {{ statistics.total - statistics.expired - statistics.expiring_soon - statistics.without_expiry }}
                            </p>
                        </div>
                        <SafetyCertificateOutlined class="text-3xl text-green-600" />
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Expiring Soon</p>
                            <p class="mt-2 text-3xl font-bold text-orange-600">
                                {{ statistics.expiring_soon }}
                            </p>
                        </div>
                        <CalendarOutlined class="text-3xl text-orange-500" />
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Expired Documents</p>
                            <p class="mt-2 text-3xl font-bold text-red-600">
                                {{ statistics.expired }}
                            </p>
                        </div>
                        <ExclamationCircleOutlined class="text-3xl text-red-500" />
                    </div>
                </div>
            </div>

            <!-- Documents Table -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 p-5">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Aircraft Document Register
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Documents uploaded for this aircraft.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <div class="relative">
                                <SearchOutlined class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Search documents..."
                                    class="w-full rounded-lg border border-slate-300 py-2.5 pl-9 pr-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-64"
                                />
                            </div>

                            <select
                                v-model="selectedType"
                                class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                            >
                                <option value="all">All document types</option>
                                <option
                                    v-for="type in documentTypes"
                                    :key="type"
                                    :value="type"
                                >
                                    {{ type }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left">
                        <thead class="bg-slate-50">
                            <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                <th class="px-5 py-4">Document</th>
                                <th class="px-5 py-4">Category</th>
                                <th class="px-5 py-4">Document Number</th>
                                <th class="px-5 py-4">Issue Date</th>
                                <th class="px-5 py-4">Expiry Date</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">File Size</th>
                                <th class="px-5 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="document in filteredDocuments"
                                :key="document.id"
                                class="transition hover:bg-slate-50"
                            >
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xl text-blue-700">
                                            <component :is="documentIcon(document)" />
                                        </div>

                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-800">
                                                {{ document.title }}
                                            </p>
                                            <p class="max-w-xs truncate text-xs text-slate-400">
                                                {{ document.original_file_name }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600">
                                    {{ document.document_type }}
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600">
                                    {{ document.document_number || '—' }}
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600">
                                    {{ formatDate(document.issue_date) }}
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600">
                                    {{ formatDate(document.expiry_date) }}
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="expiryStatus(document).class"
                                    >
                                        {{ expiryStatus(document).label }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-500">
                                    {{ formatFileSize(document.file_size) }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            type="button"
                                            title="View document"
                                            @click="viewDocument(document)"
                                            class="rounded-lg border border-slate-200 p-2 text-blue-700 hover:bg-blue-50"
                                        >
                                            <EyeOutlined />
                                        </button>

                                        <button
                                            type="button"
                                            title="Download document"
                                            @click="downloadDocument(document)"
                                            class="rounded-lg border border-slate-200 p-2 text-green-700 hover:bg-green-50"
                                        >
                                            <DownloadOutlined />
                                        </button>

                                        <button
                                            type="button"
                                            title="Delete document"
                                            @click="deleteDocument(document)"
                                            class="rounded-lg border border-slate-200 p-2 text-red-600 hover:bg-red-50"
                                        >
                                            <DeleteOutlined />
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="filteredDocuments.length === 0">
                                <td colspan="8" class="px-5 py-16 text-center">
                                    <FolderOpenOutlined class="text-4xl text-slate-300" />

                                    <h4 class="mt-3 font-semibold text-slate-700">
                                        No documents found
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Upload an aircraft document or change your search filters.
                                    </p>

                                    <button
                                        type="button"
                                        @click="openUploadModal"
                                        class="mt-4 inline-flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800"
                                    >
                                        <CloudUploadOutlined />
                                        Upload First Document
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    v-if="documents.last_page > 1"
                    class="flex flex-col justify-between gap-4 border-t border-slate-200 p-5 sm:flex-row sm:items-center"
                >
                    <p class="text-sm text-slate-500">
                        Showing {{ documents.from }} to {{ documents.to }}
                        of {{ documents.total }} documents
                    </p>

                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="(link, index) in documents.links"
                            :key="index"
                            type="button"
                            :disabled="!link.url"
                            @click="changePage(link.url)"
                            v-html="link.label"
                            class="rounded-lg border px-3 py-2 text-sm"
                            :class="[
                                link.active
                                    ? 'border-blue-700 bg-blue-700 text-white'
                                    : 'border-slate-200 text-slate-600 hover:bg-slate-50',
                                !link.url ? 'cursor-not-allowed opacity-40' : ''
                            ]"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Document Modal -->
        <a-modal
            v-model:open="uploadModalVisible"
            title="Upload Aircraft Document"
            :width="760"
            :mask-closable="false"
            :footer="null"
            destroy-on-close
        >
            <form @submit.prevent="submitUpload" class="space-y-5">

                <div class="rounded-lg bg-blue-50 p-4">
                    <div class="flex items-center gap-2 text-blue-800">
                        <SafetyCertificateOutlined />
                        <span class="font-semibold">
                            Aircraft: {{ aircraft.registration }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-blue-700">
                        Add a certificate, licence, insurance document or maintenance record.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                            Document Title <span class="text-red-500">*</span>
                        </label>

                        <a-input
                            v-model:value="form.title"
                            placeholder="e.g. Certificate of Airworthiness"
                            size="large"
                        />

                        <p v-if="form.errors.title" class="mt-1 text-xs text-red-600">
                            {{ form.errors.title }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                            Document Category <span class="text-red-500">*</span>
                        </label>

                        <a-select
                            v-model:value="form.document_type"
                            placeholder="Select category"
                            size="large"
                            class="w-full"
                            :options="documentTypes.map(type => ({ label: type, value: type }))"
                        />

                        <p v-if="form.errors.document_type" class="mt-1 text-xs text-red-600">
                            {{ form.errors.document_type }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                            Document Number
                        </label>

                        <a-input
                            v-model:value="form.document_number"
                            placeholder="Enter document reference"
                            size="large"
                        />

                        <p v-if="form.errors.document_number" class="mt-1 text-xs text-red-600">
                            {{ form.errors.document_number }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                            Issuing Authority
                        </label>

                        <a-input
                            v-model:value="form.issuing_authority"
                            placeholder="e.g. Civil Aviation Authority"
                            size="large"
                        />

                        <p v-if="form.errors.issuing_authority" class="mt-1 text-xs text-red-600">
                            {{ form.errors.issuing_authority }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                            Issue Date
                        </label>

                        <a-input
                            v-model:value="form.issue_date"
                            type="date"
                            size="large"
                        />

                        <p v-if="form.errors.issue_date" class="mt-1 text-xs text-red-600">
                            {{ form.errors.issue_date }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                            Expiry Date
                        </label>

                        <a-input
                            v-model:value="form.expiry_date"
                            type="date"
                            size="large"
                        />

                        <p v-if="form.errors.expiry_date" class="mt-1 text-xs text-red-600">
                            {{ form.errors.expiry_date }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-semibold text-slate-700">
                            Description
                        </label>

                        <a-textarea
                            v-model:value="form.description"
                            placeholder="Enter additional document information..."
                            :rows="3"
                            show-count
                            :maxlength="5000"
                        />

                        <p v-if="form.errors.description" class="mt-1 text-xs text-red-600">
                            {{ form.errors.description }}
                        </p>
                    </div>

                    <!-- File Upload -->
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Select Document <span class="text-red-500">*</span>
                        </label>

                        <label
                            for="document-file"
                            class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center transition hover:border-blue-500 hover:bg-blue-50"
                        >
                            <CloudUploadOutlined class="text-4xl text-blue-600" />

                            <span class="mt-3 font-semibold text-slate-700">
                                Choose a document to upload
                            </span>

                            <span class="mt-1 text-xs text-slate-500">
                                PDF, JPG, JPEG or PNG — Maximum 10 MB
                            </span>

                            <span
                                v-if="form.document_file"
                                class="mt-3 rounded-lg bg-blue-100 px-3 py-2 text-sm font-medium text-blue-800"
                            >
                                {{ form.document_file.name }}
                            </span>
                        </label>

                        <input
                            id="document-file"
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                            class="hidden"
                            @change="handleFileChange"
                        />

                        <p v-if="form.errors.document_file" class="mt-2 text-xs text-red-600">
                            {{ form.errors.document_file }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row">
                    <a-button
                        size="large"
                        @click="closeUploadModal"
                        :disabled="form.processing"
                    >
                        Cancel
                    </a-button>

                    <a-button
                        type="primary"
                        html-type="submit"
                        size="large"
                        :loading="form.processing"
                    >
                        <CloudUploadOutlined />
                        Upload Document
                    </a-button>
                </div>
            </form>
        </a-modal>
    </MyTroyAviationLayout>
</template>
