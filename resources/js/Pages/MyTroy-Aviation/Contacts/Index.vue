<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import Swal from 'sweetalert2'

import {
    SearchOutlined,
    EyeOutlined,
    DeleteOutlined,
    MailOutlined,
    PhoneOutlined,
    CalendarOutlined,
    SendOutlined,
    CloseOutlined,
    ReloadOutlined,
    InboxOutlined,
    CheckCircleOutlined,
    ClockCircleOutlined,
    UserOutlined,
    MessageOutlined,
} from '@ant-design/icons-vue'

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    contacts: {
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
        }),
    },

    statistics: {
        type: Object,
        default: () => ({
            total: 0,
            new: 0,
            read: 0,
            replied: 0,
            closed: 0,
        }),
    },
})

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const search = ref(props.filters.search || '')

const selectedContact = ref(null)
const showModal = ref(false)

const replyMessage = ref('')
const loadingContact = ref(false)
const sendingReply = ref(false)
const deletingContact = ref(null)

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| COMPUTED
|--------------------------------------------------------------------------
*/

const contactList = computed(() => props.contacts?.data || [])

const hasContacts = computed(() => contactList.value.length > 0)

/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

const csrfToken = () => {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
}

const formatDate = (date) => {
    if (!date) return 'Not available'

    return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

const formatDateTime = (date) => {
    if (!date) return 'Not available'

    return new Date(date).toLocaleString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}

const statusClass = (status) => {
    return {
        new: 'status-new',
        read: 'status-read',
        replied: 'status-replied',
        closed: 'status-closed',
    }[status] || 'status-read'
}

const statusLabel = (status) => {
    return status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Unknown'
}

const paginationLabel = (label) => {
    return label
        ?.replace(/&laquo;/g, '«')
        .replace(/&raquo;/g, '»')
        .replace(/&amp;/g, '&')
        .replace(/<[^>]*>/g, '')
        || ''
}

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

const searchContacts = () => {
    router.get('/troy-aviation/all-contacts', {
        search: search.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

const clearSearch = () => {
    search.value = ''
    searchContacts()
}

/*
|--------------------------------------------------------------------------
| FETCH CONTACT DETAILS
|--------------------------------------------------------------------------
*/

const viewContact = async (contact) => {
    loadingContact.value = true
    showModal.value = true
    selectedContact.value = null
    replyMessage.value = ''

    try {
        const response = await fetch(`/troy-aviation/contacts/${contact.id}`, {
            method: 'GET',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })

        const result = await response.json()

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Unable to retrieve contact details.')
        }

        selectedContact.value = result.contact

        // Refresh statistics and list after the backend marks a new message as read.
        router.reload({
            only: ['contacts', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        showModal.value = false

        Swal.fire({
            icon: 'error',
            title: 'Unable to open message',
            text: error.message || 'Something went wrong.',
            confirmButtonColor: '#142B4A',
        })
    } finally {
        loadingContact.value = false
    }
}

/*
|--------------------------------------------------------------------------
| SEND EMAIL REPLY
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| SEND EMAIL REPLY
|--------------------------------------------------------------------------
*/

const sendReply = async () => {
    // Validate selected contact
    if (!selectedContact.value?.id) {
        await Swal.fire({
            icon: 'error',
            title: 'No Message Selected',
            text: 'Please select a contact message again.',
            confirmButtonColor: '#142B4A',
        });

        return;
    }

    // Validate reply content
    if (!replyMessage.value.trim()) {
        await Swal.fire({
            icon: 'warning',
            title: 'Reply Required',
            text: 'Please enter your response before sending.',
            confirmButtonColor: '#142B4A',
        });

        return;
    }

    // Store contact details before displaying confirmation
    const contactId = selectedContact.value.id;
    const recipient = selectedContact.value.email;
    const message = replyMessage.value.trim();

    // Hide the existing modal so SweetAlert appears above the page
    showModal.value = false;

    const confirmation = await Swal.fire({
        icon: 'question',
        title: 'Send Email Reply?',
        text: `Your response will be sent to ${recipient}.`,
        showCancelButton: true,
        confirmButtonText: 'Yes, Send Reply',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#142B4A',
        cancelButtonColor: '#6B7280',
        reverseButtons: true,
        allowOutsideClick: false,
    });

    // Restore modal if cancelled
    if (!confirmation.isConfirmed) {
        showModal.value = true;
        return;
    }

    sendingReply.value = true;

    try {
        const response = await fetch(
            `/troy-aviation/contacts/${contactId}/reply`,
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    reply: message,
                }),
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to send email reply.'
            );
        }

        // Update selected contact with the latest backend response
        if (result.contact) {
            selectedContact.value = result.contact;
        }

        replyMessage.value = '';

        await Swal.fire({
            icon: 'success',
            title: 'Reply Sent Successfully',
            text: `Your response has been sent to ${recipient}.`,
            confirmButtonColor: '#142B4A',
        });

        // Close modal after successful reply
        showModal.value = false;
        selectedContact.value = null;

        // Refresh contacts and statistics
        router.reload({
            only: ['contacts', 'statistics'],
            preserveScroll: true,
        });

    } catch (error) {
        console.error('Reply error:', error);

        // Restore contact modal if sending fails
        showModal.value = true;

        await Swal.fire({
            icon: 'error',
            title: 'Reply Failed',
            text: error.message || 'Something went wrong.',
            confirmButtonColor: '#142B4A',
        });

    } finally {
        sendingReply.value = false;
    }
};


/*
|--------------------------------------------------------------------------
| DELETE CONTACT
|--------------------------------------------------------------------------
*/

const deleteContact = async (contact) => {
    const confirmation = await Swal.fire({
        title: 'Delete contact message?',
        text: `This will permanently delete the message from ${contact.name}.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        cancelButtonColor: '#777777',
    })

    if (!confirmation.isConfirmed) return

    deletingContact.value = contact.id

    try {
        const response = await fetch(`/troy-aviation/contacts/${contact.id}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })

        const result = await response.json()

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Unable to delete contact.')
        }

        if (selectedContact.value?.id === contact.id) {
            showModal.value = false
            selectedContact.value = null
        }

        await Swal.fire({
            icon: 'success',
            title: 'Message deleted',
            text: 'The contact message has been removed.',
            confirmButtonColor: '#142B4A',
        })

        router.reload({
            only: ['contacts', 'statistics'],
            preserveScroll: true,
        })

    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Delete failed',
            text: error.message || 'Unable to delete this message.',
            confirmButtonColor: '#142B4A',
        })
    } finally {
        deletingContact.value = null
    }
}

/*
|--------------------------------------------------------------------------
| MODAL
|--------------------------------------------------------------------------
*/


const closeModal = () => {
    if (sendingReply.value) return;

    showModal.value = false;
    selectedContact.value = null;
    replyMessage.value = '';
};

</script>

<template>

    <Head title="Contact Management" />

    <MyTroyAviationLayout>
        <div class="contact-page">

            <!-- PAGE HEADER -->
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">TROY AVIATION / COMMUNICATIONS</div>
                    <h1>Contact Management</h1>
                    <p>Manage enquiries, review messages and respond to your contacts.</p>
                </div>

                <button class="refresh-button" @click="router.reload()">
                    <ReloadOutlined />
                    Refresh
                </button>
            </div>

            <!-- STATISTICS -->
            <div class="statistics-grid">

                <div class="stat-card">
                    <div class="stat-icon navy">
                        <InboxOutlined />
                    </div>
                    <div>
                        <span class="stat-label">Total Messages</span>
                        <h2>{{ statistics.total || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon gold">
                        <MessageOutlined />
                    </div>
                    <div>
                        <span class="stat-label">New Messages</span>
                        <h2>{{ statistics.new || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon blue">
                        <EyeOutlined />
                    </div>
                    <div>
                        <span class="stat-label">Read Messages</span>
                        <h2>{{ statistics.read || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <CheckCircleOutlined />
                    </div>
                    <div>
                        <span class="stat-label">Replied</span>
                        <h2>{{ statistics.replied || 0 }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon grey">
                        <ClockCircleOutlined />
                    </div>
                    <div>
                        <span class="stat-label">Closed</span>
                        <h2>{{ statistics.closed || 0 }}</h2>
                    </div>
                </div>

            </div>

            <!-- CONTACT TABLE -->
            <div class="content-card">

                <div class="table-heading">
                    <div>
                        <h2>Contact Enquiries</h2>
                        <p>All messages submitted through the Troy Aviation website.</p>
                    </div>

                    <div class="total-count">
                        {{ contacts.total || 0 }} Messages
                    </div>
                </div>

                <!-- SEARCH -->
                <form class="search-area" @submit.prevent="searchContacts">
                    <div class="search-input">
                        <SearchOutlined />
                        <input v-model="search" type="text" placeholder="Search by name, email, subject or phone..." />
                    </div>

                    <button type="submit" class="search-button">
                        Search
                    </button>

                    <button v-if="search" type="button" class="clear-button" @click="clearSearch">
                        Clear
                    </button>
                </form>

                <!-- TABLE -->
                <div class="table-responsive">
                    <table class="contact-table">
                        <thead>
                            <tr>
                                <th>CONTACT</th>
                                <th>SUBJECT</th>
                                <th>DATE RECEIVED</th>
                                <th>STATUS</th>
                                <th class="action-heading">ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="contact in contactList" :key="contact.id">

                                <td>
                                    <div class="contact-person">
                                        <div class="avatar">
                                            {{ contact.name?.charAt(0)?.toUpperCase() || 'C' }}
                                        </div>

                                        <div class="person-details">
                                            <strong>{{ contact.name }}</strong>
                                            <span>{{ contact.email }}</span>
                                            <small v-if="contact.phone">
                                                {{ contact.phone }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="subject-text">
                                        {{ contact.subject }}
                                    </div>
                                    <div class="message-preview">
                                        {{ contact.message }}
                                    </div>
                                </td>

                                <td>
                                    <div class="date-cell">
                                        <CalendarOutlined />
                                        {{ formatDate(contact.created_at) }}
                                    </div>
                                </td>

                                <td>
                                    <span class="status-badge" :class="statusClass(contact.status)">
                                        <span class="status-dot"></span>
                                        {{ statusLabel(contact.status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <button class="action-button view-action" title="View message"
                                            @click="viewContact(contact)">
                                            <EyeOutlined />
                                        </button>

                                        <button class="action-button delete-action" title="Delete message"
                                            :disabled="deletingContact === contact.id" @click="deleteContact(contact)">
                                            <DeleteOutlined />
                                        </button>

                                    </div>
                                </td>

                            </tr>

                            <tr v-if="!hasContacts">
                                <td colspan="5">
                                    <div class="empty-state">
                                        <InboxOutlined />
                                        <h3>No contact messages found</h3>
                                        <p>
                                            {{
                                                search
                                                    ? 'Try changing your search terms.'
                                                    : 'Messages submitted through your website will appear here.'
                                            }}
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div v-if="contacts.links?.length > 3" class="pagination-area">
                    <div class="pagination-info">
                        Showing {{ contacts.from || 0 }} to
                        {{ contacts.to || 0 }} of
                        {{ contacts.total || 0 }} messages
                    </div>

                    <div class="pagination-links">
                        <template v-for="(link, index) in contacts.links" :key="index">

                            <Link v-if="link.url" :href="link.url" class="pagination-link"
                                :class="{ active: link.active }" preserve-scroll>
                                {{ paginationLabel(link.label) }}
                            </Link>

                            <span v-else class="pagination-link disabled">
                                {{ paginationLabel(link.label) }}
                            </span>

                        </template>
                    </div>
                </div>

            </div>

            <!-- VIEW CONTACT MODAL -->
            <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
                <div class="contact-modal">

                    <div class="modal-header">
                        <div>
                            <span class="modal-eyebrow">TROY AVIATION</span>
                            <h2>Contact Message</h2>
                        </div>

                        <button class="modal-close" @click="closeModal" :disabled="sendingReply">
                            <CloseOutlined />
                        </button>
                    </div>

                    <div v-if="loadingContact" class="modal-loading">
                        <div class="loader"></div>
                        <p>Loading contact details...</p>
                    </div>

                    <template v-else-if="selectedContact">

                        <div class="modal-contact-heading">
                            <div class="modal-avatar">
                                {{ selectedContact.name?.charAt(0)?.toUpperCase() || 'C' }}
                            </div>

                            <div>
                                <h3>{{ selectedContact.name }}</h3>
                                <p>{{ selectedContact.email }}</p>
                            </div>

                            <span class="status-badge modal-status" :class="statusClass(selectedContact.status)">
                                {{ statusLabel(selectedContact.status) }}
                            </span>
                        </div>

                        <div class="contact-information">

                            <div class="information-item">
                                <MailOutlined />
                                <div>
                                    <span>Email Address</span>
                                    <strong>{{ selectedContact.email }}</strong>
                                </div>
                            </div>

                            <div class="information-item">
                                <PhoneOutlined />
                                <div>
                                    <span>Phone Number</span>
                                    <strong>{{ selectedContact.phone || 'Not provided' }}</strong>
                                </div>
                            </div>

                            <div class="information-item">
                                <CalendarOutlined />
                                <div>
                                    <span>Date Received</span>
                                    <strong>{{ formatDateTime(selectedContact.created_at) }}</strong>
                                </div>
                            </div>

                            <div class="information-item">
                                <UserOutlined />
                                <div>
                                    <span>Subject</span>
                                    <strong>{{ selectedContact.subject }}</strong>
                                </div>
                            </div>

                        </div>

                        <div class="message-content">
                            <h4>Message</h4>
                            <p>{{ selectedContact.message }}</p>
                        </div>

                        <!-- PREVIOUS REPLY -->
                        <div v-if="selectedContact.admin_reply" class="previous-reply">
                            <h4>
                                <CheckCircleOutlined />
                                Previous Reply
                            </h4>

                            <p>{{ selectedContact.admin_reply }}</p>

                            <small v-if="selectedContact.replied_at">
                                Replied on {{ formatDateTime(selectedContact.replied_at) }}
                            </small>
                        </div>

                        <!-- REPLY FORM -->
                        <div class="reply-section">
                            <div class="reply-heading">
                                <h4>
                                    <MailOutlined />
                                    Send Email Reply
                                </h4>
                                <span>Reply will be emailed to the contact.</span>
                            </div>

                            <textarea v-model="replyMessage" rows="5"
                                placeholder="Write your response to this enquiry..."
                                :disabled="sendingReply"></textarea>

                            <div class="reply-footer">
                                <span>
                                    <MailOutlined />
                                    To: {{ selectedContact.email }}
                                </span>

                                <button class="send-reply-button" @click="sendReply"
                                    :disabled="sendingReply || !replyMessage.trim()">
                                    <SendOutlined />
                                    {{ sendingReply ? 'Sending...' : 'Send Reply' }}
                                </button>
                            </div>
                        </div>

                    </template>

                </div>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
/* PAGE */
.contact-page {
    width: 100%;
    padding: 12px;
    color: #142b4a;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 26px;
}

.page-eyebrow,
.modal-eyebrow {
    color: #b08d3c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 8px;
}

.page-header h1 {
    color: #142b4a;
    font-size: 27px;
    font-weight: 800;
    margin: 0;
}

.page-header p {
    color: #7b8491;
    font-size: 13px;
    margin: 7px 0 0;
}

.refresh-button {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 17px;
    border: 1px solid #e3e7ed;
    border-radius: 7px;
    background: #fff;
    color: #142b4a;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.refresh-button:hover {
    border-color: #b08d3c;
    color: #b08d3c;
}

/* STATISTICS */
.statistics-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    min-height: 92px;
    padding: 17px;
    background: #fff;
    border: 1px solid #e9edf2;
    border-radius: 9px;
    box-shadow: 0 3px 12px rgba(20, 43, 74, 0.035);
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 9px;
    font-size: 19px;
}

.stat-icon.navy {
    color: #142b4a;
    background: #eaf0f7;
}

.stat-icon.gold {
    color: #9b782b;
    background: #f8f1df;
}

.stat-icon.blue {
    color: #2872a9;
    background: #e9f3fa;
}

.stat-icon.green {
    color: #23845c;
    background: #e8f6ef;
}

.stat-icon.grey {
    color: #737d8b;
    background: #f0f2f5;
}

.stat-label {
    display: block;
    color: #7b8491;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 6px;
}

.stat-card h2 {
    color: #142b4a;
    font-size: 23px;
    font-weight: 800;
    margin: 0;
}

/* CONTENT CARD */
.content-card {
    background: #fff;
    border: 1px solid #e8ecf1;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(20, 43, 74, 0.035);
    overflow: hidden;
}

.table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 21px 23px;
    border-bottom: 1px solid #edf0f4;
}

.table-heading h2 {
    color: #142b4a;
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.table-heading p {
    color: #87909d;
    font-size: 12px;
    margin: 6px 0 0;
}

.total-count {
    padding: 7px 12px;
    border-radius: 20px;
    color: #9b782b;
    background: #f8f1df;
    font-size: 11px;
    font-weight: 800;
}

/* SEARCH */
.search-area {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 17px 23px;
}

.search-input {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    max-width: 430px;
    padding: 0 13px;
    border: 1px solid #e3e8ef;
    border-radius: 7px;
    color: #929baa;
}

.search-input:focus-within {
    border-color: #b08d3c;
}

.search-input input {
    width: 100%;
    height: 39px;
    border: 0;
    outline: 0;
    color: #142b4a;
    background: transparent;
    font-size: 12px;
}

.search-button,
.clear-button {
    height: 39px;
    padding: 0 19px;
    border: 0;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.search-button {
    color: #fff;
    background: #142b4a;
}

.search-button:hover {
    background: #203e65;
}

.clear-button {
    color: #687385;
    background: #f0f2f5;
}

/* TABLE */
.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.contact-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.contact-table thead {
    background: #f8f9fb;
}

.contact-table th {
    padding: 13px 19px;
    color: #8490a0;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
    white-space: nowrap;
}

.contact-table td {
    padding: 15px 19px;
    border-top: 1px solid #edf0f4;
    vertical-align: middle;
}

.contact-table tbody tr:hover {
    background: #fcfcfd;
}

.contact-person {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 190px;
}

.avatar,
.modal-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    color: #142b4a;
    background: #f2ead6;
    font-size: 14px;
    font-weight: 800;
}

.person-details {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.person-details strong {
    color: #243650;
    font-size: 12px;
    font-weight: 800;
}

.person-details span,
.person-details small {
    color: #8993a1;
    font-size: 10px;
}

.subject-text {
    max-width: 230px;
    color: #263b57;
    font-size: 12px;
    font-weight: 700;
}

.message-preview {
    max-width: 230px;
    margin-top: 5px;
    overflow: hidden;
    color: #9099a6;
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.date-cell {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #788493;
    font-size: 11px;
    white-space: nowrap;
}

/* STATUS */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status-new {
    color: #a67b20;
    background: #fbf3df;
}

.status-read {
    color: #2872a9;
    background: #eaf3fa;
}

.status-replied {
    color: #23845c;
    background: #e9f6ef;
}

.status-closed {
    color: #707986;
    background: #eff1f4;
}

/* ACTIONS */
.action-heading {
    text-align: center;
}

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 7px;
}

.action-button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    border: 0;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}

.action-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.view-action {
    color: #142b4a;
    background: #edf2f8;
}

.view-action:hover {
    color: #fff;
    background: #142b4a;
}

.delete-action {
    color: #b42318;
    background: #fff0ee;
}

.delete-action:hover {
    color: #fff;
    background: #b42318;
}

/* EMPTY STATE */
.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-state>span {
    color: #b08d3c;
    font-size: 35px;
}

.empty-state h3 {
    color: #142b4a;
    font-size: 15px;
    margin: 13px 0 6px;
}

.empty-state p {
    color: #929baa;
    font-size: 12px;
}

/* PAGINATION */
.pagination-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 17px 22px;
    border-top: 1px solid #edf0f4;
}

.pagination-info {
    color: #8993a1;
    font-size: 11px;
}

.pagination-links {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.pagination-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 30px;
    padding: 0 9px;
    border: 1px solid #e7ebf0;
    border-radius: 5px;
    color: #536176;
    background: #fff;
    font-size: 11px;
    text-decoration: none;
}

.pagination-link.active {
    border-color: #142b4a;
    color: #fff;
    background: #142b4a;
}

.pagination-link.disabled {
    opacity: .4;
    cursor: not-allowed;
}

/* MODAL */
.modal-overlay {
    position: fixed;
    z-index: 9999;
    inset: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background: rgba(9, 22, 39, .68);
    backdrop-filter: blur(3px);
}

.contact-modal {
    width: 100%;
    max-width: 680px;
    max-height: 92vh;
    overflow-y: auto;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 20px 70px rgba(0, 0, 0, .2);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 22px 25px;
    border-bottom: 1px solid #edf0f4;
}

.modal-header h2 {
    margin: 0;
    color: #142b4a;
    font-size: 19px;
    font-weight: 800;
}

.modal-eyebrow {
    display: block;
    font-size: 9px;
}

.modal-close {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 6px;
    color: #687385;
    background: #f1f3f6;
    cursor: pointer;
}

.modal-close:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.modal-contact-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 22px 25px;
    border-bottom: 1px solid #edf0f4;
}

.modal-avatar {
    width: 46px;
    height: 46px;
    font-size: 17px;
}

.modal-contact-heading h3 {
    margin: 0 0 5px;
    color: #142b4a;
    font-size: 14px;
    font-weight: 800;
}

.modal-contact-heading p {
    margin: 0;
    color: #8993a1;
    font-size: 11px;
}

.modal-status {
    margin-left: auto;
}

/* CONTACT INFORMATION */
.contact-information {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    padding: 22px 25px;
    background: #fafbfc;
}

.information-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #b08d3c;
    font-size: 17px;
}

.information-item div {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}

.information-item span {
    color: #8993a1;
    font-size: 10px;
}

.information-item strong {
    overflow-wrap: anywhere;
    color: #263b57;
    font-size: 11px;
}

/* MESSAGE */
.message-content {
    padding: 22px 25px;
}

.message-content h4,
.previous-reply h4 {
    margin: 0 0 12px;
    color: #142b4a;
    font-size: 13px;
    font-weight: 800;
}

.message-content p,
.previous-reply p {
    margin: 0;
    padding: 15px;
    border: 1px solid #edf0f4;
    border-radius: 7px;
    color: #536176;
    background: #fff;
    font-size: 12px;
    line-height: 1.8;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.previous-reply {
    margin: 0 25px 22px;
    padding: 15px;
    border: 1px solid #d8eee2;
    border-radius: 8px;
    background: #f5fbf7;
}

.previous-reply h4 {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #23845c;
}

.previous-reply p {
    border-color: #e0eee5;
    background: #fff;
}

.previous-reply small {
    display: block;
    margin-top: 10px;
    color: #819487;
    font-size: 10px;
}

/* REPLY */
.reply-section {
    padding: 20px 25px 25px;
    border-top: 1px solid #edf0f4;
    background: #fafbfc;
}

.reply-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 12px;
}

.reply-heading h4 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    color: #142b4a;
    font-size: 13px;
    font-weight: 800;
}

.reply-heading h4 span {
    color: #b08d3c;
}

.reply-heading>span {
    color: #8993a1;
    font-size: 10px;
}

.reply-section textarea {
    display: block;
    width: 100%;
    padding: 13px;
    border: 1px solid #e0e5ec;
    border-radius: 7px;
    outline: none;
    resize: vertical;
    color: #263b57;
    background: #fff;
    font-family: inherit;
    font-size: 12px;
    line-height: 1.7;
}

.reply-section textarea:focus {
    border-color: #b08d3c;
}

.reply-section textarea:disabled {
    opacity: .6;
}

.reply-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 13px;
}

.reply-footer>span {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #8993a1;
    font-size: 10px;
    overflow-wrap: anywhere;
}

.send-reply-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 38px;
    padding: 0 17px;
    border: 0;
    border-radius: 6px;
    color: #fff;
    background: #142b4a;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.send-reply-button:hover {
    background: #203e65;
}

.send-reply-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* LOADING */
.modal-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 260px;
    color: #8993a1;
    font-size: 12px;
}

.loader {
    width: 34px;
    height: 34px;
    margin-bottom: 14px;
    border: 3px solid #e9edf2;
    border-top-color: #b08d3c;
    border-radius: 50%;
    animation: spin .8s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    .statistics-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .contact-page {
        padding: 8px;
    }

    .page-header {
        align-items: flex-start;
    }

    .page-header h1 {
        font-size: 21px;
    }

    .refresh-button {
        padding: 9px 11px;
        font-size: 11px;
    }

    .statistics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .stat-card {
        min-height: 78px;
        padding: 12px;
        gap: 9px;
    }

    .stat-icon {
        width: 35px;
        height: 35px;
        font-size: 16px;
    }

    .stat-card h2 {
        font-size: 19px;
    }

    .stat-label {
        font-size: 10px;
    }

    .table-heading {
        padding: 17px;
    }

    .search-area {
        flex-wrap: wrap;
        padding: 14px 17px;
    }

    .search-input {
        max-width: none;
        flex: 1 1 100%;
    }

    .pagination-area {
        align-items: flex-start;
    }

    .contact-information {
        grid-template-columns: 1fr;
        gap: 14px;
        padding: 18px;
    }

    .modal-header,
    .modal-contact-heading,
    .message-content,
    .reply-section {
        padding-left: 18px;
        padding-right: 18px;
    }

    .modal-status {
        font-size: 9px;
    }
}

@media (max-width: 420px) {
    .page-header {
        flex-direction: column;
    }

    .modal-overlay {
        padding: 8px;
    }

    .contact-modal {
        max-height: 96vh;
    }

    .modal-contact-heading {
        flex-wrap: wrap;
    }

    .reply-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .send-reply-button {
        width: 100%;
    }
}
</style>
