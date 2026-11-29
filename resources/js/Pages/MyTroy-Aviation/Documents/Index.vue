
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import Swal from 'sweetalert2'

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    folders: {
        type: Array,
        default: () => [],
    },

    currentFolder: {
        type: Object,
        default: null,
    },

    documents: {
        type: [Array, Object],
        default: () => [],
    },
})

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const showCreateModal = ref(false)
const showRenameModal = ref(false)

const selectedFolder = ref(null)
const fileInput = ref(null)

const pageLoading = ref(false)

/*
|--------------------------------------------------------------------------
| SWEET ALERT CONFIGURATION
|--------------------------------------------------------------------------
*/

const swalSuccess = (message) => {
    Swal.fire({
        icon: 'success',
        title: 'Successful',
        text: message,
        confirmButtonColor: '#D4AF37',
        timer: 2500,
        timerProgressBar: true,
    })
}

const swalError = (message) => {
    Swal.fire({
        icon: 'error',
        title: 'Operation Failed',
        text: message,
        confirmButtonColor: '#0B1F3A',
    })
}

/*
|--------------------------------------------------------------------------
| CREATE FOLDER FORM
|--------------------------------------------------------------------------
*/

const createForm = useForm({
    name: '',
    description: '',
})

const openCreateModal = () => {
    createForm.reset()
    createForm.clearErrors()
    showCreateModal.value = true
}

const createFolder = () => {
    createForm.post('/troy-aviation/documents/folders', {
        preserveScroll: true,

        onSuccess: () => {
            showCreateModal.value = false
            createForm.reset()

            swalSuccess('Folder created successfully.')
        },

        onError: () => {
            swalError('Please check the folder details and try again.')
        },
    })
}

/*
|--------------------------------------------------------------------------
| RENAME FOLDER FORM
|--------------------------------------------------------------------------
*/

const renameForm = useForm({
    name: '',
    description: '',
})

const openRenameModal = (folder) => {
    selectedFolder.value = folder

    renameForm.name = folder.name
    renameForm.description = folder.description || ''

    renameForm.clearErrors()

    showRenameModal.value = true
}

const renameFolder = () => {
    if (!selectedFolder.value) return

    renameForm.put(
        `/troy-aviation/documents/folders/${selectedFolder.value.id}`,
        {
            preserveScroll: true,

            onSuccess: () => {
                showRenameModal.value = false
                selectedFolder.value = null

                swalSuccess('Folder renamed successfully.')
            },

            onError: () => {
                swalError('Unable to rename folder.')
            },
        }
    )
}

/*
|--------------------------------------------------------------------------
| DELETE FOLDER
|--------------------------------------------------------------------------
*/

const deleteFolder = async (folder) => {
    const result = await Swal.fire({
        title: 'Delete Folder?',
        text: `Are you sure you want to delete "${folder.name}" and all documents inside it? This action cannot be undone.`,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Yes, Delete Folder',
        cancelButtonText: 'Cancel',

        confirmButtonColor: '#DC2626',
        cancelButtonColor: '#64748B',
    })

    if (!result.isConfirmed) return

    router.delete(
        `/troy-aviation/documents/folders/${folder.id}`,
        {
            preserveScroll: true,

            onSuccess: () => {
                swalSuccess('Folder and its contents deleted successfully.')
            },

            onError: () => {
                swalError('Unable to delete folder.')
            },
        }
    )
}

/*
|--------------------------------------------------------------------------
| OPEN FOLDER
|--------------------------------------------------------------------------
*/

const openFolder = (folder) => {
    router.get(
        `/troy-aviation/documents/folders/${folder.id}`,
        {},
        {
            preserveScroll: true,
        }
    )
}

/*
|--------------------------------------------------------------------------
| BACK TO REPOSITORY
|--------------------------------------------------------------------------
*/

const backToRepository = () => {
    router.get('/troy-aviation/all-documents')
}

/*
|--------------------------------------------------------------------------
| DOCUMENT DATA
|--------------------------------------------------------------------------
*/

const documentItems = computed(() => {
    if (Array.isArray(props.documents)) {
        return props.documents
    }

    return props.documents?.data || []
})

const documentLinks = computed(() => {
    return Array.isArray(props.documents)
        ? []
        : props.documents?.links || []
})

/*
|--------------------------------------------------------------------------
| FILE UPLOAD FORM
|--------------------------------------------------------------------------
*/

const uploadForm = useForm({
    documents: [],
})

const triggerFileUpload = () => {
    fileInput.value?.click()
}

const handleFileSelection = (event) => {
    uploadForm.documents = Array.from(event.target.files || [])

    if (uploadForm.documents.length === 0) return

    const oversizedFile = uploadForm.documents.find(
        file => file.size > 20 * 1024 * 1024
    )

    if (oversizedFile) {
        uploadForm.reset()

        event.target.value = ''

        swalError(
            `${oversizedFile.name} exceeds the maximum file size of 20MB.`
        )

        return
    }

    uploadDocuments()
}

const uploadDocuments = () => {
    if (!props.currentFolder) return

    if (!uploadForm.documents.length) return

    uploadForm.post(
        `/troy-aviation/documents/folders/${props.currentFolder.id}/upload`,
        {
            forceFormData: true,

            preserveScroll: true,

            onSuccess: () => {
                uploadForm.reset()

                if (fileInput.value) {
                    fileInput.value.value = ''
                }

                swalSuccess('Documents uploaded successfully.')
            },

            onError: () => {
                swalError(
                    'Some documents could not be uploaded. Please check the selected files.'
                )
            },
        }
    )
}

/*
|--------------------------------------------------------------------------
| DOWNLOAD DOCUMENT
|--------------------------------------------------------------------------
*/

const downloadDocument = (document) => {
    window.location.href =
        `/troy-aviation/documents/download/${document.id}`
}

/*
|--------------------------------------------------------------------------
| DELETE DOCUMENT
|--------------------------------------------------------------------------
*/

const deleteDocument = async (document) => {
    const result = await Swal.fire({
        title: 'Delete Document?',
        text: `Are you sure you want to delete "${document.original_name}"?`,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',

        confirmButtonColor: '#DC2626',
        cancelButtonColor: '#64748B',
    })

    if (!result.isConfirmed) return

    router.delete(
        `/troy-aviation/documents/${document.id}`,
        {
            preserveScroll: true,

            onSuccess: () => {
                swalSuccess('Document deleted successfully.')
            },

            onError: () => {
                swalError('Unable to delete document.')
            },
        }
    )
}

/*
|--------------------------------------------------------------------------
| FILE UTILITIES
|--------------------------------------------------------------------------
*/

const formatFileSize = (bytes) => {
    if (!bytes) return '0 KB'

    if (bytes < 1024 * 1024) {
        return `${(bytes / 1024).toFixed(1)} KB`
    }

    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`
}

const formatDate = (date) => {
    if (!date) return 'N/A'

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

const fileExtension = (filename) => {
    return filename?.split('.').pop()?.toUpperCase() || 'FILE'
}

const fileIcon = (filename) => {
    const ext = fileExtension(filename)

    const icons = {
        PDF: '📕',
        DOC: '📘',
        DOCX: '📘',
        XLS: '📗',
        XLSX: '📗',
        PPT: '📙',
        PPTX: '📙',
        JPG: '🖼️',
        JPEG: '🖼️',
        PNG: '🖼️',
        CSV: '📊',
        TXT: '📄',
    }

    return icons[ext] || '📄'
}

const folderCount = computed(() => props.folders.length)

const totalDocuments = computed(() => {
    return props.folders.reduce(
        (total, folder) => total + Number(folder.documents_count || 0),
        0
    )
})

</script>


<template>

    <Head title="Document Repository" />

    <MyTroyAviationLayout>

        <div class="repository-page">

            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <div class="repository-header">

                <div class="header-title">

                    <div class="title-icon">
                        <span>📁</span>
                    </div>

                    <div>
                        <h1>Document Repository</h1>

                        <p>
                            Manage and organize Troy Aviation documents
                            in one central location.
                        </p>
                    </div>

                </div>

                <button
                    v-if="!currentFolder"
                    class="btn-gold"
                    @click="openCreateModal"
                >
                    <span>＋</span>
                    New Folder
                </button>

                <button
                    v-else
                    class="btn-gold"
                    @click="triggerFileUpload"
                    :disabled="uploadForm.processing"
                >
                    <span>↑</span>
                    {{ uploadForm.processing ? 'Uploading...' : 'Upload Documents' }}
                </button>

            </div>


            <!-- =================================================
                 STATISTICS
            ================================================== -->

            <div
                v-if="!currentFolder"
                class="stats-grid"
            >

                <div class="stat-card">

                    <div class="stat-icon navy-icon">
                        📁
                    </div>

                    <div>
                        <span>Total Folders</span>
                        <h2>{{ folderCount }}</h2>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon gold-icon">
                        📄
                    </div>

                    <div>
                        <span>Total Documents</span>
                        <h2>{{ totalDocuments }}</h2>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon green-icon">
                        ✓
                    </div>

                    <div>
                        <span>Repository Status</span>
                        <h2 class="status-text">Active</h2>
                    </div>

                </div>

            </div>


            <!-- =================================================
                 BREADCRUMB
            ================================================== -->

            <div class="breadcrumb">

                <button @click="backToRepository">
                    <span>🏠</span>
                    Repository
                </button>

                <template v-if="currentFolder">
                    <span class="breadcrumb-separator">/</span>

                    <span class="active-breadcrumb">
                        {{ currentFolder.name }}
                    </span>
                </template>

            </div>


            <!-- =================================================
                 FOLDERS SECTION
            ================================================== -->

            <section
                v-if="!currentFolder"
                class="content-card"
            >

                <div class="section-heading">

                    <div>
                        <h2>Repository Folders</h2>

                        <p>
                            Double-click a folder to view its documents.
                        </p>
                    </div>

                    <span class="count-badge">
                        {{ folderCount }} Folders
                    </span>

                </div>


                <div
                    v-if="folders.length"
                    class="folders-grid"
                >

                    <div
                        v-for="folder in folders"
                        :key="folder.id"
                        class="folder-card"
                        @dblclick="openFolder(folder)"
                    >

                        <div class="folder-top">

                            <img
                                src="/assets/document.png"
                                alt="Folder"
                                class="folder-image"
                            />

                            <div class="folder-actions">

                                <button
                                    class="action-button"
                                    title="Rename folder"
                                    @click.stop="openRenameModal(folder)"
                                >
                                    ✎
                                </button>

                                <button
                                    class="action-button delete-action"
                                    title="Delete folder"
                                    @click.stop="deleteFolder(folder)"
                                >
                                    🗑
                                </button>

                            </div>

                        </div>


                        <div class="folder-details">

                            <h3>{{ folder.name }}</h3>

                            <p>
                                {{ folder.documents_count || 0 }}
                                Documents
                            </p>

                            <div class="folder-footer">

                                <span>
                                    {{ formatDate(folder.created_at) }}
                                </span>

                                <span class="open-label">
                                    Open →
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- EMPTY FOLDERS -->

                <div
                    v-else
                    class="empty-state"
                >

                    <img
                        src="/assets/document.png"
                        alt="Empty repository"
                    />

                    <h3>No folders created yet</h3>

                    <p>
                        Start organizing your documents by creating
                        your first repository folder.
                    </p>

                    <button
                        class="btn-gold"
                        @click="openCreateModal"
                    >
                        ＋ Create First Folder
                    </button>

                </div>

            </section>


            <!-- =================================================
                 FOLDER DOCUMENTS
            ================================================== -->

            <section
                v-else
                class="content-card"
            >

                <div class="section-heading document-heading">

                    <div>
                        <h2>{{ currentFolder.name }}</h2>

                        <p>
                            {{ documentItems.length }}
                            documents displayed in this folder.
                        </p>
                    </div>

                    <button
                        class="btn-outline"
                        @click="backToRepository"
                    >
                        ← Back to Folders
                    </button>

                </div>


                <!-- HIDDEN FILE INPUT -->

                <input
                    ref="fileInput"
                    type="file"
                    multiple
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png"
                    class="hidden-input"
                    @change="handleFileSelection"
                />


                <!-- UPLOAD AREA -->

                <div
                    class="upload-area"
                    @click="triggerFileUpload"
                >

                    <div class="upload-icon">
                        ↑
                    </div>

                    <div>
                        <h3>
                            {{ uploadForm.processing
                                ? 'Uploading documents...'
                                : 'Upload Documents'
                            }}
                        </h3>

                        <p>
                            Select multiple files to upload into
                            {{ currentFolder.name }}.
                        </p>

                        <small>
                            PDF, Word, Excel, PowerPoint, Images and CSV.
                            Maximum 20MB per file.
                        </small>
                    </div>

                </div>


                <!-- DOCUMENT TABLE -->

                <div class="table-container">

                    <table
                        v-if="documentItems.length"
                        class="documents-table"
                    >

                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Type</th>
                                <th>Size</th>
                                <th>Uploaded By</th>
                                <th>Date Uploaded</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="document in documentItems"
                                :key="document.id"
                            >

                                <td>
                                    <div class="document-name">

                                        <span class="file-icon">
                                            {{ fileIcon(document.original_name) }}
                                        </span>

                                        <span>
                                            {{ document.original_name }}
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    <span class="file-type">
                                        {{ fileExtension(document.original_name) }}
                                    </span>
                                </td>

                                <td>
                                    {{ formatFileSize(document.file_size) }}
                                </td>

                                <td>
                                    {{ document.uploader?.name || 'Unknown' }}
                                </td>

                                <td>
                                    {{ formatDate(document.created_at) }}
                                </td>

                                <td>

                                    <div class="document-actions">

                                        <button
                                            class="download-button"
                                            title="Download document"
                                            @click="downloadDocument(document)"
                                        >
                                            ↓
                                        </button>

                                        <button
                                            class="delete-button"
                                            title="Delete document"
                                            @click="deleteDocument(document)"
                                        >
                                            🗑
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>


                    <!-- EMPTY DOCUMENTS -->

                    <div
                        v-else
                        class="empty-state document-empty"
                    >

                        <div class="empty-file-icon">
                            📄
                        </div>

                        <h3>No documents in this folder</h3>

                        <p>
                            Upload documents to start populating
                            this folder.
                        </p>

                        <button
                            class="btn-gold"
                            @click="triggerFileUpload"
                        >
                            ↑ Upload Documents
                        </button>

                    </div>

                </div>


                <!-- PAGINATION -->

                <div
                    v-if="documentLinks.length > 3"
                    class="pagination"
                >

                    <Link
                        v-for="(link, index) in documentLinks"
                        :key="index"
                        :href="link.url || '#'"
                        class="pagination-link"
                        :class="{
                            active: link.active,
                            disabled: !link.url
                        }"
                        v-html="link.label"
                    />

                </div>

            </section>


            <!-- =================================================
                 CREATE FOLDER MODAL
            ================================================== -->

            <div
                v-if="showCreateModal"
                class="modal-overlay"
                @click.self="showCreateModal = false"
            >

                <div class="modal-card">

                    <div class="modal-header">

                        <div>
                            <h2>Create New Folder</h2>

                            <p>
                                Add a new folder to your document repository.
                            </p>
                        </div>

                        <button
                            class="close-modal"
                            @click="showCreateModal = false"
                        >
                            ×
                        </button>

                    </div>


                    <form @submit.prevent="createFolder">

                        <div class="modal-folder-preview">
                            <img
                                src="/assets/document.png"
                                alt="Folder"
                            />
                            <span>New Repository Folder</span>
                        </div>


                        <div class="form-group">

                            <label>Folder Name <span>*</span></label>

                            <input
                                v-model="createForm.name"
                                type="text"
                                placeholder="Enter folder name"
                                required
                            />

                            <small
                                v-if="createForm.errors.name"
                                class="error-text"
                            >
                                {{ createForm.errors.name }}
                            </small>

                        </div>


                        <div class="form-group">

                            <label>Description</label>

                            <textarea
                                v-model="createForm.description"
                                rows="3"
                                placeholder="Enter folder description (optional)"
                            ></textarea>

                            <small
                                v-if="createForm.errors.description"
                                class="error-text"
                            >
                                {{ createForm.errors.description }}
                            </small>

                        </div>


                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn-cancel"
                                @click="showCreateModal = false"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="btn-gold"
                                :disabled="createForm.processing"
                            >
                                {{
                                    createForm.processing
                                        ? 'Creating...'
                                        : 'Create Folder'
                                }}
                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <!-- =================================================
                 RENAME FOLDER MODAL
            ================================================== -->

            <div
                v-if="showRenameModal"
                class="modal-overlay"
                @click.self="showRenameModal = false"
            >

                <div class="modal-card">

                    <div class="modal-header">

                        <div>
                            <h2>Rename Folder</h2>

                            <p>
                                Update the repository folder details.
                            </p>
                        </div>

                        <button
                            class="close-modal"
                            @click="showRenameModal = false"
                        >
                            ×
                        </button>

                    </div>


                    <form @submit.prevent="renameFolder">

                        <div class="form-group">

                            <label>Folder Name <span>*</span></label>

                            <input
                                v-model="renameForm.name"
                                type="text"
                                required
                            />

                            <small
                                v-if="renameForm.errors.name"
                                class="error-text"
                            >
                                {{ renameForm.errors.name }}
                            </small>

                        </div>


                        <div class="form-group">

                            <label>Description</label>

                            <textarea
                                v-model="renameForm.description"
                                rows="3"
                            ></textarea>

                        </div>


                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn-cancel"
                                @click="showRenameModal = false"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="btn-gold"
                                :disabled="renameForm.processing"
                            >
                                {{
                                    renameForm.processing
                                        ? 'Saving...'
                                        : 'Save Changes'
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
| GLOBAL PAGE
|--------------------------------------------------------------------------
*/

.repository-page {
    padding: 12px;
    width: 100%;
    min-height: 100vh;
    background: #F8FAFC;
    color: #111827;
}


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

.repository-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.header-title {
    display: flex;
    align-items: center;
    gap: 16px;
}

.title-icon {
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0B1F3A;
    border-radius: 12px;
    font-size: 25px;
}

.header-title h1 {
    font-size: 26px;
    font-weight: 800;
    color: #0B1F3A;
    margin: 0;
}

.header-title p {
    font-size: 13px;
    color: #64748B;
    margin: 5px 0 0;
}


/*
|--------------------------------------------------------------------------
| BUTTONS
|--------------------------------------------------------------------------
*/

.btn-gold {
    background: #D4AF37;
    color: #0B1F3A;
    border: none;
    padding: 11px 20px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: 0.25s ease;
}

.btn-gold:hover {
    background: #B89628;
    transform: translateY(-1px);
}

.btn-gold:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-outline {
    background: white;
    border: 1px solid #D4AF37;
    color: #0B1F3A;
    padding: 9px 15px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
}

.btn-cancel {
    padding: 11px 20px;
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}


/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border: 1px solid #E5E7EB;
    border-radius: 10px;
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
}

.stat-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    font-size: 20px;
}

.navy-icon {
    background: #E8EDF4;
}

.gold-icon {
    background: #FBF5E3;
}

.green-icon {
    background: #E8F7EE;
    color: #15803D;
}

.stat-card span {
    font-size: 12px;
    color: #64748B;
}

.stat-card h2 {
    margin: 4px 0 0;
    font-size: 22px;
    color: #0B1F3A;
    font-weight: 800;
}

.stat-card .status-text {
    color: #15803D;
    font-size: 17px;
}


/*
|--------------------------------------------------------------------------
| BREADCRUMB
|--------------------------------------------------------------------------
*/

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 18px;
    font-size: 13px;
}

.breadcrumb button {
    background: none;
    border: none;
    color: #64748B;
    cursor: pointer;
    font-weight: 600;
}

.breadcrumb button:hover {
    color: #D4AF37;
}

.breadcrumb-separator {
    color: #CBD5E1;
}

.active-breadcrumb {
    color: #0B1F3A;
    font-weight: 700;
}


/*
|--------------------------------------------------------------------------
| CONTENT CARD
|--------------------------------------------------------------------------
*/

.content-card {
    background: white;
    border: 1px solid #E5E7EB;
    border-radius: 11px;
    padding: 23px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.025);
}

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 25px;
}

.section-heading h2 {
    color: #0B1F3A;
    font-size: 18px;
    font-weight: 800;
    margin: 0;
}

.section-heading p {
    font-size: 12px;
    color: #94A3B8;
    margin: 5px 0 0;
}

.count-badge {
    background: #FBF5E3;
    color: #94731A;
    padding: 7px 12px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
}


/*
|--------------------------------------------------------------------------
| FOLDER GRID
|--------------------------------------------------------------------------
*/

.folders-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 18px;
}

.folder-card {
    border: 1px solid #E5E7EB;
    border-radius: 10px;
    padding: 17px;
    background: white;
    cursor: pointer;
    transition: all 0.25s ease;
}

.folder-card:hover {
    border-color: #D4AF37;
    box-shadow: 0 8px 20px rgba(11, 31, 58, 0.08);
    transform: translateY(-3px);
}

.folder-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    min-height: 105px;
}

.folder-image {
    width: 100px;
    height: 90px;
    object-fit: contain;
}

.folder-actions {
    display: flex;
    gap: 5px;
}

.action-button {
    width: 29px;
    height: 29px;
    border: none;
    background: #F1F5F9;
    color: #0B1F3A;
    border-radius: 5px;
    cursor: pointer;
}

.action-button:hover {
    background: #FBF5E3;
    color: #94731A;
}

.delete-action:hover {
    background: #FEE2E2;
    color: #DC2626;
}

.folder-details {
    border-top: 1px solid #F1F5F9;
    padding-top: 12px;
}

.folder-details h3 {
    font-size: 14px;
    font-weight: 800;
    color: #0B1F3A;
    margin: 0 0 7px;
    word-break: break-word;
}

.folder-details p {
    font-size: 12px;
    color: #64748B;
    margin: 0 0 13px;
}

.folder-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 10px;
    color: #94A3B8;
}

.open-label {
    color: #B89628;
    font-weight: 800;
}


/*
|--------------------------------------------------------------------------
| EMPTY STATE
|--------------------------------------------------------------------------
*/

.empty-state {
    padding: 45px 15px;
    text-align: center;
}

.empty-state img {
    width: 115px;
    height: 95px;
    object-fit: contain;
    margin: 0 auto 15px;
}

.empty-state h3 {
    font-size: 17px;
    color: #0B1F3A;
    font-weight: 800;
    margin: 0 0 8px;
}

.empty-state p {
    color: #94A3B8;
    font-size: 12px;
    margin-bottom: 20px;
}

.document-empty {
    padding: 40px 15px;
}

.empty-file-icon {
    font-size: 42px;
    margin-bottom: 12px;
}


/*
|--------------------------------------------------------------------------
| UPLOAD AREA
|--------------------------------------------------------------------------
*/

.upload-area {
    border: 2px dashed #D4AF37;
    background: #FFFEFA;
    padding: 22px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    gap: 18px;
    cursor: pointer;
    margin-bottom: 25px;
    transition: 0.25s ease;
}

.upload-area:hover {
    background: #FBF5E3;
    border-color: #B89628;
}

.upload-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #0B1F3A;
    color: #D4AF37;
    font-size: 25px;
    font-weight: 800;
}

.upload-area h3 {
    color: #0B1F3A;
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 5px;
}

.upload-area p {
    font-size: 12px;
    color: #64748B;
    margin: 0 0 4px;
}

.upload-area small {
    font-size: 10px;
    color: #94A3B8;
}

.hidden-input {
    display: none;
}


/*
|--------------------------------------------------------------------------
| DOCUMENT TABLE
|--------------------------------------------------------------------------
*/

.table-container {
    width: 100%;
    overflow-x: auto;
}

.documents-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.documents-table thead {
    background: #F8FAFC;
}

.documents-table th {
    padding: 13px;
    text-align: left;
    font-size: 11px;
    color: #64748B;
    font-weight: 800;
    border-bottom: 1px solid #E5E7EB;
}

.documents-table td {
    padding: 14px 13px;
    border-bottom: 1px solid #F1F5F9;
    font-size: 12px;
    color: #475569;
}

.documents-table tbody tr:hover {
    background: #FFFEFA;
}

.document-name {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    color: #0B1F3A;
}

.file-icon {
    font-size: 20px;
}

.file-type {
    background: #F1F5F9;
    color: #475569;
    padding: 5px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 800;
}

.document-actions {
    display: flex;
    gap: 7px;
}

.download-button,
.delete-button {
    width: 30px;
    height: 30px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 15px;
}

.download-button {
    background: #E8EDF4;
    color: #0B1F3A;
}

.download-button:hover {
    background: #D4AF37;
}

.delete-button {
    background: #FEF2F2;
    color: #DC2626;
}

.delete-button:hover {
    background: #FEE2E2;
}


/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

.pagination {
    display: flex;
    justify-content: flex-end;
    gap: 5px;
    margin-top: 20px;
}

.pagination-link {
    padding: 7px 11px;
    background: #F1F5F9;
    color: #475569;
    text-decoration: none;
    border-radius: 5px;
    font-size: 12px;
}

.pagination-link.active {
    background: #0B1F3A;
    color: white;
}

.pagination-link.disabled {
    opacity: 0.4;
    pointer-events: none;
}


/*
|--------------------------------------------------------------------------
| MODALS
|--------------------------------------------------------------------------
*/

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(11, 31, 58, 0.65);
    backdrop-filter: blur(3px);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.modal-card {
    background: white;
    width: 100%;
    max-width: 490px;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
}

.modal-header h2 {
    color: #0B1F3A;
    font-size: 19px;
    font-weight: 800;
    margin: 0;
}

.modal-header p {
    color: #94A3B8;
    font-size: 12px;
    margin: 5px 0 0;
}

.close-modal {
    border: none;
    background: #F1F5F9;
    color: #475569;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    font-size: 22px;
    cursor: pointer;
}

.close-modal:hover {
    background: #FEE2E2;
    color: #DC2626;
}


/*
|--------------------------------------------------------------------------
| MODAL FOLDER PREVIEW
|--------------------------------------------------------------------------
*/

.modal-folder-preview {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #F8FAFC;
    border: 1px solid #E5E7EB;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    color: #0B1F3A;
    font-size: 12px;
    font-weight: 700;
}

.modal-folder-preview img {
    width: 45px;
    height: 40px;
    object-fit: contain;
}


/*
|--------------------------------------------------------------------------
| FORM ELEMENTS
|--------------------------------------------------------------------------
*/

.form-group {
    margin-bottom: 17px;
}

.form-group label {
    display: block;
    color: #0B1F3A;
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 7px;
}

.form-group label span {
    color: #DC2626;
}

.form-group input,
.form-group textarea {
    width: 100%;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    padding: 11px 12px;
    font-size: 13px;
    outline: none;
    color: #111827;
    background: white;
    transition: 0.2s;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #D4AF37;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.12);
}

.form-group textarea {
    resize: vertical;
}

.error-text {
    display: block;
    color: #DC2626;
    margin-top: 5px;
    font-size: 11px;
}


/*
|--------------------------------------------------------------------------
| MODAL FOOTER
|--------------------------------------------------------------------------
*/

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid #E5E7EB;
    padding-top: 18px;
    margin-top: 20px;
}


/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media (max-width: 768px) {

    .repository-page {
        padding: 8px;
    }

    .repository-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-title h1 {
        font-size: 21px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .folders-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .folder-card {
        padding: 11px;
    }

    .folder-image {
        width: 75px;
        height: 75px;
    }

    .folder-top {
        min-height: 80px;
    }

    .content-card {
        padding: 14px;
    }

    .document-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .upload-area {
        align-items: flex-start;
        padding: 15px;
    }

}

@media (max-width: 420px) {

    .folders-grid {
        grid-template-columns: 1fr;
    }

    .modal-card {
        padding: 18px;
    }

}

</style>
