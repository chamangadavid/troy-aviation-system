
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { ref, computed, watch } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

import {
    SettingOutlined,
    BankOutlined,
    PhoneOutlined,
    PictureOutlined,
    ShareAltOutlined,
    DollarOutlined,
    SearchOutlined,
    DesktopOutlined,
    SaveOutlined,
    ReloadOutlined,
    UploadOutlined,
    CheckCircleOutlined,
    GlobalOutlined,
    MailOutlined,
    SafetyCertificateOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    settings: {
        type: Object,
        default: () => ({}),
    },
    company: {
        type: Object,
        default: () => ({
            name: 'Troy Aviation',
            logo: null,
        }),
    },
})

/*
|--------------------------------------------------------------------------
| SETTINGS GROUPS
|--------------------------------------------------------------------------
*/

const groups = [
    {
        key: 'general',
        label: 'General Settings',
        description: 'Manage your company identity and website information.',
        icon: BankOutlined,
    },
    {
        key: 'contact',
        label: 'Contact Information',
        description: 'Manage your official company contact details.',
        icon: PhoneOutlined,
    },
    {
        key: 'branding',
        label: 'Branding & Appearance',
        description: 'Manage your company logo, favicon and brand identity.',
        icon: PictureOutlined,
    },
    {
        key: 'social',
        label: 'Social Media',
        description: 'Manage your social media profile links.',
        icon: ShareAltOutlined,
    },
    {
        key: 'business',
        label: 'Business Information',
        description: 'Manage your aviation business information.',
        icon: DollarOutlined,
    },
    {
        key: 'seo',
        label: 'SEO Settings',
        description: 'Manage website search engine information.',
        icon: SearchOutlined,
    },
    {
        key: 'system',
        label: 'System Preferences',
        description: 'Configure general application preferences.',
        icon: DesktopOutlined,
    },
]


/*
|--------------------------------------------------------------------------
| DEFAULT SETTINGS FIELDS
|--------------------------------------------------------------------------
| These fields appear even when the database has no settings yet.
*/

const defaultSettingsFields = {

    general: {
        company_name: { type: 'text', value: 'Troy Aviation' },
        company_tagline: { type: 'text', value: '' },
        company_description: { type: 'textarea', value: '' },
        website_name: { type: 'text', value: 'Troy Aviation' },
        website_url: { type: 'url', value: '' },
        copyright_text: { type: 'text', value: '' },
        footer_description: { type: 'textarea', value: '' },
        timezone: { type: 'text', value: 'Africa/Lusaka' },
        default_language: { type: 'text', value: 'en' },
    },

    contact: {
        company_email: { type: 'email', value: '' },
        support_email: { type: 'email', value: '' },
        company_phone: { type: 'tel', value: '' },
        alternative_phone: { type: 'tel', value: '' },
        whatsapp_number: { type: 'tel', value: '' },
        company_address: { type: 'textarea', value: '' },
        city: { type: 'text', value: '' },
        country: { type: 'text', value: '' },
        postal_code: { type: 'text', value: '' },
        google_maps_url: { type: 'url', value: '' },
    },

    branding: {
        primary_color: { type: 'text', value: '#142B4A' },
        secondary_color: { type: 'text', value: '#D4AF37' },
        accent_color: { type: 'text', value: '#2876C7' },
        company_logo: { type: 'image', value: '' },
        company_favicon: { type: 'image', value: '' },
    },

    social: {
        facebook_url: { type: 'url', value: '' },
        instagram_url: { type: 'url', value: '' },
        twitter_url: { type: 'url', value: '' },
        linkedin_url: { type: 'url', value: '' },
        youtube_url: { type: 'url', value: '' },
        tiktok_url: { type: 'url', value: '' },
    },

    business: {
        business_registration_number: { type: 'text', value: '' },
        tax_identification_number: { type: 'text', value: '' },
        business_type: { type: 'text', value: 'Aviation' },
        business_license_number: { type: 'text', value: '' },
        currency: { type: 'text', value: 'ZMW' },
        currency_symbol: { type: 'text', value: 'K' },
        operating_hours: { type: 'textarea', value: '' },
        business_description: { type: 'textarea', value: '' },
    },

    seo: {
        meta_title: { type: 'text', value: 'Troy Aviation' },
        meta_description: { type: 'textarea', value: '' },
        meta_keywords: { type: 'textarea', value: '' },
        meta_author: { type: 'text', value: 'Troy Aviation' },
        og_title: { type: 'text', value: '' },
        og_description: { type: 'textarea', value: '' },
        og_image: { type: 'text', value: '' },
        google_analytics_id: { type: 'text', value: '' },
        google_search_console: { type: 'text', value: '' },
    },

    system: {
        maintenance_mode: { type: 'boolean', value: '0' },
        allow_registration: { type: 'boolean', value: '1' },
        email_notifications: { type: 'boolean', value: '1' },
        booking_notifications: { type: 'boolean', value: '1' },
        default_timezone: { type: 'text', value: 'Africa/Lusaka' },
        date_format: { type: 'text', value: 'd M Y' },
        time_format: { type: 'text', value: '24' },
        items_per_page: { type: 'number', value: '10' },
    },

}

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const activeGroup = ref('general')
const formValues = ref({})
const logoFile = ref(null)
const faviconFile = ref(null)

const logoPreview = ref(null)
const faviconPreview = ref(null)

const saving = ref(false)
const resetting = ref(false)

const fileInputLogo = ref(null)
const fileInputFavicon = ref(null)

/*
|--------------------------------------------------------------------------
| COMPUTED
|--------------------------------------------------------------------------
*/

const activeTab = computed(() =>
    groups.find(group => group.key === activeGroup.value)
)


const currentSettings = computed(() => {

    const group = activeGroup.value

    const defaults = defaultSettingsFields[group] || {}

    const databaseSettings = props.settings?.[group] || {}

    return {
        ...defaults,
        ...databaseSettings,
    }

})



const settingsCount = computed(() =>
    groups.reduce(
        (total, group) =>
            total + Object.keys(props.settings?.[group.key] || {}).length,
        0
    )
)

/*
|--------------------------------------------------------------------------
| LOAD SETTINGS INTO FORM
|--------------------------------------------------------------------------
*/


const loadGroup = (group = activeGroup.value) => {

    const defaults = defaultSettingsFields[group] || {}

    const databaseSettings = props.settings?.[group] || {}

    const mergedSettings = {
        ...defaults,
        ...databaseSettings,
    }

    const values = {}

    Object.entries(mergedSettings).forEach(([key, setting]) => {

        values[key] = setting?.value ?? ''

    })

    formValues.value = values

    logoFile.value = null
    faviconFile.value = null

    logoPreview.value = null
    faviconPreview.value = null

}



watch(
    () => props.settings,
    () => loadGroup(),
    { deep: true, immediate: true }
)

/*
|--------------------------------------------------------------------------
| SWITCH SETTINGS GROUP
|--------------------------------------------------------------------------
*/

const selectGroup = (group) => {
    if (saving.value) return

    activeGroup.value = group
    loadGroup(group)
}

/*
|--------------------------------------------------------------------------
| FORMAT FIELD LABELS
|--------------------------------------------------------------------------
*/

const formatLabel = (key) => {
    return key
        .replace(/_/g, ' ')
        .replace(/\b\w/g, letter => letter.toUpperCase())
}

/*
|--------------------------------------------------------------------------
| FIELD TYPE
|--------------------------------------------------------------------------
*/

const fieldType = (key) => {

    const type = currentSettings.value?.[key]?.type

    if (type && type !== 'textarea' && type !== 'longtext') {
        return type
    }

    if (key.includes('email')) return 'email'
    if (key.includes('phone')) return 'tel'
    if (key.includes('url') || key.includes('website')) return 'url'

    if (
        key.includes('description') ||
        key.includes('footer') ||
        key.includes('address') ||
        key.includes('keywords')
    ) {
        return 'textarea'
    }

    return 'text'

}

const isTextarea = (key) => {

    return ['textarea', 'longtext'].includes(fieldType(key))

}


/*
|--------------------------------------------------------------------------
| FILE UPLOADS
|--------------------------------------------------------------------------
*/

const chooseLogo = () => fileInputLogo.value?.click()

const chooseFavicon = () => fileInputFavicon.value?.click()

const handleLogo = (event) => {
    const file = event.target.files?.[0]
    if (!file) return

    logoFile.value = file
    logoPreview.value = URL.createObjectURL(file)
}

const handleFavicon = (event) => {
    const file = event.target.files?.[0]
    if (!file) return

    faviconFile.value = file
    faviconPreview.value = URL.createObjectURL(file)
}

/*
|--------------------------------------------------------------------------
| SAVE SETTINGS
|--------------------------------------------------------------------------
*/

const saveSettings = async () => {
    saving.value = true

    const payload = new FormData()

    payload.append('_method', 'PUT')
    payload.append('group', activeGroup.value)

    Object.entries(formValues.value).forEach(([key, value]) => {
        payload.append(
            `settings[${key}]`,
            value === null || value === undefined ? '' : String(value)
        )
    })

    if (activeGroup.value === 'branding') {
        if (logoFile.value) {
            payload.append('logo', logoFile.value)
        }

        if (faviconFile.value) {
            payload.append('favicon', faviconFile.value)
        }
    }

    try {
        const response = await axios.post(
            '/troy-aviation/settings',
            payload,
            {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
               
            }
        )

        await Swal.fire({
            icon: 'success',
            title: 'Settings Saved',
            text: response.data?.message ||
                'Your settings have been updated successfully.',
            confirmButtonColor: '#142B4A',
        })

        logoFile.value = null
        faviconFile.value = null
        logoPreview.value = null
        faviconPreview.value = null

        router.reload({
            only: ['settings', 'company'],
            preserveScroll: true,
        })

    } catch (error) {
        console.error('Settings error:', error)

        if (error.response?.status === 422) {
            const errors = error.response.data.errors || {}

            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                text: Object.values(errors).flat().join('\n') ||
                    'Please review the settings information.',
                confirmButtonColor: '#142B4A',
            })
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Unable to Save',
                text: error.response?.data?.message ||
                    'An error occurred while saving settings.',
                confirmButtonColor: '#142B4A',
            })
        }
    } finally {
        saving.value = false
    }
}

/*
|--------------------------------------------------------------------------
| RESET SETTINGS GROUP
|--------------------------------------------------------------------------
*/

const resetSettings = async () => {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Reset Settings?',
        text: `This will remove all saved ${activeTab.value.label.toLowerCase()} values. This action cannot be undone.`,
        showCancelButton: true,
        confirmButtonText: 'Yes, Reset',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#b42318',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
    })

    if (!result.isConfirmed) return

    resetting.value = true

    router.delete(
        `/troy-aviation/settings/${activeGroup.value}`,
        {
            preserveScroll: true,

            onSuccess: () => {
                Swal.fire({
                    icon: 'success',
                    title: 'Settings Reset',
                    text: 'The settings group has been reset successfully.',
                    confirmButtonColor: '#142B4A',
                })
            },

            onError: () => {
                Swal.fire(
                    'Error',
                    'Unable to reset these settings.',
                    'error'
                )
            },

            onFinish: () => {
                resetting.value = false
            },
        }
    )
}
</script>

<template>
    <Head title="General Settings | Troy Aviation" />

    <MyTroyAviationLayout>
        <div class="settings-page">

            <!-- PAGE HEADER -->
            <header class="page-header">
                <div>
                    <span class="eyebrow">TROY AVIATION / CONFIGURATION</span>
                    <h1>System Settings</h1>
                    <p>
                        Manage your company profile, website configuration
                        and application preferences.
                    </p>
                </div>

                <div class="header-status">
                    <span class="status-dot"></span>
                    System Configuration
                </div>
            </header>

            <!-- SUMMARY -->
            <section class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon navy">
                        <SettingOutlined />
                    </div>
                    <div>
                        <span>Settings Categories</span>
                        <h3>{{ groups.length }}</h3>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon blue">
                        <CheckCircleOutlined />
                    </div>
                    <div>
                        <span>Configured Options</span>
                        <h3>{{ settingsCount }}</h3>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon gold">
                        <GlobalOutlined />
                    </div>
                    <div>
                        <span>Company</span>
                        <h3>{{ company?.name || 'Troy Aviation' }}</h3>
                    </div>
                </div>
            </section>

            <!-- SETTINGS LAYOUT -->
            <section class="settings-layout">

                <!-- SIDEBAR -->
                <aside class="settings-sidebar">
                    <div class="sidebar-heading">
                        <h3>Configuration</h3>
                        <span>{{ groups.length }} sections</span>
                    </div>

                    <button
                        v-for="group in groups"
                        :key="group.key"
                        type="button"
                        class="settings-nav"
                        :class="{ active: activeGroup === group.key }"
                        @click="selectGroup(group.key)"
                    >
                        <span class="nav-icon">
                            <component :is="group.icon" />
                        </span>

                        <span class="nav-text">
                            <strong>{{ group.label }}</strong>
                            <small>
                                {{ Object.keys(props.settings?.[group.key] || {}).length }}
                                options
                            </small>
                        </span>

                        <span class="nav-arrow">›</span>
                    </button>
                </aside>

                <!-- CONTENT -->
                <main class="settings-content">

                    <div class="content-heading">
                        <div class="heading-icon">
                            <component :is="activeTab?.icon" />
                        </div>

                        <div class="heading-text">
                            <h2>{{ activeTab?.label }}</h2>
                            <p>{{ activeTab?.description }}</p>
                        </div>
                    </div>

                    <div class="content-divider"></div>

                    <!-- BRANDING UPLOADS -->
                    <template v-if="activeGroup === 'branding'">
                        <div class="branding-grid">

                            <div class="upload-card">
                                <div class="upload-heading">
                                    <h3>Company Logo</h3>
                                    <p>Main logo displayed throughout the website.</p>
                                </div>

                                <div class="image-preview logo-preview">
                                    <img
                                        v-if="logoPreview || props.settings?.branding?.company_logo?.value"
                                        :src="logoPreview || `/storage/${props.settings?.branding?.company_logo?.value}`"
                                        alt="Company logo"
                                    />

                                    <div v-else class="empty-image">
                                        <PictureOutlined />
                                        <span>No logo uploaded</span>
                                    </div>
                                </div>

                                <input
                                    ref="fileInputLogo"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    hidden
                                    @change="handleLogo"
                                />

                                <button
                                    type="button"
                                    class="upload-button"
                                    @click="chooseLogo"
                                >
                                    <UploadOutlined />
                                    Choose Logo
                                </button>
                            </div>

                            <div class="upload-card">
                                <div class="upload-heading">
                                    <h3>Website Favicon</h3>
                                    <p>Small icon displayed in browser tabs.</p>
                                </div>

                                <div class="image-preview favicon-preview">
                                    <img
                                        v-if="faviconPreview || props.settings?.branding?.company_favicon?.value"
                                        :src="faviconPreview || `/storage/${props.settings?.branding?.company_favicon?.value}`"
                                        alt="Website favicon"
                                    />

                                    <div v-else class="empty-image">
                                        <GlobalOutlined />
                                        <span>No favicon uploaded</span>
                                    </div>
                                </div>

                                <input
                                    ref="fileInputFavicon"
                                    type="file"
                                    accept=".png,.ico,.jpg"
                                    hidden
                                    @change="handleFavicon"
                                />

                                <button
                                    type="button"
                                    class="upload-button"
                                    @click="chooseFavicon"
                                >
                                    <UploadOutlined />
                                    Choose Favicon
                                </button>
                            </div>

                        </div>
                    </template>

                    <!-- DYNAMIC SETTINGS FIELDS -->
                  
<!-- DYNAMIC SETTINGS FIELDS -->

<div class="fields-grid">

    <template
        v-for="(setting, key) in currentSettings"
        :key="key"
    >

        <div
            v-if="!['company_logo', 'company_favicon'].includes(key)"
            class="form-field"
            :class="{ full: isTextarea(key) }"
        >

            <label :for="`setting-${key}`">
                {{ formatLabel(key) }}
            </label>

            <!-- TEXTAREA -->
            <textarea
                v-if="isTextarea(key)"
                :id="`setting-${key}`"
                v-model="formValues[key]"
                rows="4"
                :placeholder="`Enter ${formatLabel(key).toLowerCase()}`"
            ></textarea>

            <!-- BOOLEAN -->
            <div
                v-else-if="fieldType(key) === 'boolean'"
                class="toggle-field"
            >

                <label class="toggle-switch">

                    <input
                        type="checkbox"
                        v-model="formValues[key]"
                        :true-value="'1'"
                        :false-value="'0'"
                    />

                    <span class="toggle-slider"></span>

                </label>

                <span class="toggle-status">
                    {{ String(formValues[key]) === '1' ? 'Enabled' : 'Disabled' }}
                </span>

            </div>

            <!-- COLOR -->
            <div
                v-else-if="fieldType(key) === 'color'"
                class="color-field"
            >

                <input
                    type="color"
                    v-model="formValues[key]"
                />

                <span>{{ formValues[key] }}</span>

            </div>

            <!-- NORMAL INPUT -->
            <div
                v-else
                class="input-wrapper"
            >

                <input
                    :id="`setting-${key}`"
                    v-model="formValues[key]"
                    :type="fieldType(key)"
                    :placeholder="`Enter ${formatLabel(key).toLowerCase()}`"
                />

            </div>

            <small>
                Configure your {{ formatLabel(key).toLowerCase() }}
                information.
            </small>

        </div>

    </template>

</div>


                    <!-- FOOTER ACTIONS -->
                    <div class="settings-actions">
                        <button
                            type="button"
                            class="reset-button"
                            :disabled="saving || resetting"
                            @click="resetSettings"
                        >
                            <ReloadOutlined />
                            {{ resetting ? 'Resetting...' : 'Reset Section' }}
                        </button>

                        <button
                            type="button"
                            class="save-button"
                            :disabled="saving || resetting"
                            @click="saveSettings"
                        >
                            <SaveOutlined />
                            {{ saving ? 'Saving Changes...' : 'Save Changes' }}
                        </button>
                    </div>

                </main>
            </section>

            <footer class="settings-footer">
                <span>
                    <SafetyCertificateOutlined />
                    Troy Aviation Administration
                </span>
                <span>System Configuration</span>
            </footer>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.settings-page {
    width: 100%;
    padding: 12px;
    color: #263445;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}

.eyebrow {
    color: #b28b1e;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.page-header h1 {
    margin: 9px 0 5px;
    color: #142b4a;
    font-size: 29px;
    font-weight: 850;
}

.page-header p {
    margin: 0;
    color: #718096;
    font-size: 13px;
}

.header-status {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px 16px;
    border: 1px solid #dce9e2;
    border-radius: 6px;
    background: #f0f8f3;
    color: #24734a;
    font-size: 11px;
    font-weight: 700;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #16a34a;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 25px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border: 1px solid #e6ebf1;
    border-radius: 7px;
    background: white;
    box-shadow: 0 3px 12px rgba(20,43,74,.025);
    min-width: 0;
}

.summary-icon {
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    border-radius: 7px;
    font-size: 19px;
}

.summary-icon.navy {
    background: #edf1f7;
    color: #142b4a;
}

.summary-icon.blue {
    background: #eaf4ff;
    color: #2876c7;
}

.summary-icon.gold {
    background: #fbf5e6;
    color: #b28b1e;
}

.summary-card span {
    color: #8490a0;
    font-size: 11px;
}

.summary-card h3 {
    overflow: hidden;
    margin: 5px 0 0;
    color: #142b4a;
    font-size: 21px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.summary-card:last-child h3 {
    font-size: 16px;
}

.settings-layout {
    display: grid;
    grid-template-columns: 265px minmax(0, 1fr);
    align-items: start;
    gap: 20px;
}

.settings-sidebar,
.settings-content {
    border: 1px solid #e5eaf0;
    border-radius: 8px;
    background: white;
    box-shadow: 0 4px 18px rgba(20,43,74,.035);
}

.settings-sidebar {
    padding: 18px 12px;
}

.sidebar-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 3px 8px 17px;
}

.sidebar-heading h3 {
    margin: 0;
    color: #142b4a;
    font-size: 13px;
    font-weight: 800;
}

.sidebar-heading span {
    color: #94a0af;
    font-size: 10px;
}

.settings-nav {
    display: flex;
    width: 100%;
    align-items: center;
    gap: 11px;
    padding: 12px 10px;
    margin-bottom: 5px;
    border: 1px solid transparent;
    border-radius: 6px;
    background: transparent;
    text-align: left;
    cursor: pointer;
    transition: .2s ease;
}

.settings-nav:hover {
    background: #f6f8fb;
}

.settings-nav.active {
    border-color: #e4eaf2;
    background: #edf2f8;
}

.nav-icon {
    display: grid;
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    place-items: center;
    border-radius: 5px;
    background: #f0f3f7;
    color: #536984;
    font-size: 16px;
}

.settings-nav.active .nav-icon {
    background: #142b4a;
    color: #d4af37;
}

.nav-text {
    display: flex;
    flex: 1;
    min-width: 0;
    flex-direction: column;
    gap: 4px;
}

.nav-text strong {
    color: #34445a;
    font-size: 11px;
    font-weight: 750;
}

.settings-nav.active .nav-text strong {
    color: #142b4a;
}

.nav-text small {
    color: #98a3b2;
    font-size: 10px;
}

.nav-arrow {
    color: #9aa5b2;
    font-size: 20px;
}

.settings-content {
    min-height: 470px;
    padding: 27px;
}

.content-heading {
    display: flex;
    align-items: center;
    gap: 15px;
}

.heading-icon {
    display: grid;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    place-items: center;
    border-radius: 7px;
    background: #142b4a;
    color: #d4af37;
    font-size: 20px;
}

.heading-text h2 {
    margin: 0 0 5px;
    color: #142b4a;
    font-size: 19px;
    font-weight: 850;
}

.heading-text p {
    margin: 0;
    color: #8792a2;
    font-size: 12px;
    line-height: 1.6;
}

.content-divider {
    height: 1px;
    margin: 24px 0;
    background: #edf0f4;
}

.fields-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 20px;
}

.form-field {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 9px;
}

.form-field.full {
    grid-column: 1 / -1;
}

.form-field label {
    color: #3c4b60;
    font-size: 12px;
    font-weight: 750;
}

.form-field input,
.form-field textarea {
    width: 100%;
    min-height: 43px;
    padding: 11px 13px;
    border: 1px solid #dce3eb;
    border-radius: 5px;
    outline: none;
    background: #fff;
    color: #34445a;
    font-size: 12px;
    transition: .2s ease;
}

.form-field textarea {
    min-height: 110px;
    resize: vertical;
}

.form-field input:focus,
.form-field textarea:focus {
    border-color: #526e91;
    box-shadow: 0 0 0 3px rgba(20,43,74,.07);
}

.form-field input::placeholder,
.form-field textarea::placeholder {
    color: #b0bac7;
}

.form-field small {
    color: #94a0af;
    font-size: 10px;
}

.branding-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}


.toggle-field {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 43px;
}

.toggle-switch {
    position: relative;
    width: 44px;
    height: 24px;
    display: inline-block;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    inset: 0;
    cursor: pointer;
    background: #cbd5e1;
    border-radius: 30px;
    transition: .25s;
}

.toggle-slider::before {
    content: '';
    position: absolute;
    width: 18px;
    height: 18px;
    left: 3px;
    bottom: 3px;
    background: white;
    border-radius: 50%;
    transition: .25s;
}

.toggle-switch input:checked + .toggle-slider {
    background: #142b4a;
}

.toggle-switch input:checked + .toggle-slider::before {
    transform: translateX(20px);
}

.toggle-status {
    color: #64748b;
    font-size: 12px;
}

.color-field {
    display: flex;
    align-items: center;
    gap: 12px;
}

.color-field input {
    width: 55px;
    height: 42px;
    padding: 3px;
    border: 1px solid #dce3eb;
    border-radius: 5px;
    cursor: pointer;
}

.upload-card {
    padding: 19px;
    border: 1px solid #e6ebf1;
    border-radius: 7px;
    background: #fbfcfe;
}

.upload-heading h3 {
    margin: 0 0 6px;
    color: #263b56;
    font-size: 13px;
    font-weight: 800;
}

.upload-heading p {
    margin: 0;
    color: #8995a5;
    font-size: 11px;
    line-height: 1.6;
}

.image-preview {
    display: flex;
    min-height: 145px;
    align-items: center;
    justify-content: center;
    margin: 17px 0;
    overflow: hidden;
    border: 1px dashed #d6dfe9;
    border-radius: 6px;
    background: white;
}

.logo-preview img {
    max-width: 90%;
    max-height: 110px;
    object-fit: contain;
}

.favicon-preview img {
    width: 65px;
    height: 65px;
    object-fit: contain;
}

.empty-image {
    display: flex;
    align-items: center;
    flex-direction: column;
    gap: 9px;
    color: #a1adbb;
    font-size: 12px;
}

.empty-image :deep(.anticon) {
    font-size: 27px;
}

.upload-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    width: 100%;
    padding: 11px;
    border: 1px solid #dce3eb;
    border-radius: 5px;
    background: white;
    color: #344c69;
    font-size: 11px;
    font-weight: 750;
    cursor: pointer;
}

.upload-button:hover {
    border-color: #142b4a;
    background: #f2f5f9;
}

.empty-settings {
    display: flex;
    align-items: center;
    flex-direction: column;
    padding: 55px 20px;
    text-align: center;
}

.empty-icon {
    display: grid;
    width: 60px;
    height: 60px;
    place-items: center;
    border-radius: 50%;
    background: #f0f3f7;
    color: #8291a5;
    font-size: 25px;
}

.empty-settings h3 {
    margin: 17px 0 7px;
    color: #34445a;
    font-size: 15px;
    font-weight: 800;
}

.empty-settings p {
    max-width: 390px;
    margin: 0;
    color: #8995a5;
    font-size: 12px;
    line-height: 1.8;
}

.settings-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 35px;
    padding-top: 22px;
    border-top: 1px solid #edf0f4;
}

.reset-button,
.save-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 42px;
    padding: 0 19px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.reset-button {
    border: 1px solid #e5caca;
    background: white;
    color: #a33b3b;
}

.save-button {
    border: 1px solid #142b4a;
    background: #142b4a;
    color: white;
}

.save-button:hover {
    background: #244568;
}

.reset-button:hover {
    background: #fff5f5;
}

.reset-button:disabled,
.save-button:disabled {
    opacity: .55;
    cursor: not-allowed;
}

.settings-footer {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 20px 5px;
    color: #9aa5b2;
    font-size: 10px;
}

.settings-footer span:first-child {
    display: flex;
    align-items: center;
    gap: 8px;
}

@media(max-width: 1050px) {
    .settings-layout {
        grid-template-columns: 220px minmax(0, 1fr);
    }

    .settings-content {
        padding: 20px;
    }
}

@media(max-width: 760px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .summary-grid {
        grid-template-columns: 1fr;
    }

    .settings-layout {
        grid-template-columns: 1fr;
    }

    .settings-sidebar {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 5px;
    }

    .sidebar-heading {
        grid-column: 1 / -1;
    }

    .settings-nav {
        margin: 0;
    }

    .fields-grid,
    .branding-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 480px) {
    .settings-page {
        padding: 5px;
    }

    .settings-content {
        padding: 17px;
    }

    .settings-sidebar {
        grid-template-columns: 1fr;
    }

    .settings-actions {
        align-items: stretch;
        flex-direction: column-reverse;
    }

    .settings-actions button {
        width: 100%;
    }

    .settings-footer {
        flex-direction: column;
    }
}
</style>
