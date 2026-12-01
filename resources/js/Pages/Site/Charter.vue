<!-- resources/js/Pages/Site/Charter.vue -->

<script setup>
import { Head, usePage } from '@inertiajs/vue3'
import { computed, reactive, ref } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

import Header from '@/Components/Header.vue'
import AppFooter from '@/Components/AppFooter.vue'
import { BookOutlined, RocketOutlined, SaveOutlined, WhatsAppOutlined } from '@ant-design/icons-vue'

const page = usePage()

const props = defineProps({
    whatsappNumber: {
        type: String,
        default: '',
    },
})

const serviceType = ref('passenger')
const submitting = ref(false)


const form = reactive({
     charter_type: 'passenger',
    flight_scope: 'domestic',
    trip_type: 'one_way',

    departure_location: '',
    destination_location: '',
    departure_date: '',
    return_date: '',

    passenger_count: 1,

    cargo_description: '',
    cargo_weight_kg: '',
    cargo_dimensions: '',
    cargo_package_count: 1,

    preferred_aircraft: '',

    full_name: '',
    company: '',
    email: '',
    phone: '',

    notes: '',
})

const today = computed(() => {
    const date = new Date()
    const year = date.getFullYear()
    const month = String(date.getMonth() + 1).padStart(2, '0')
    const day = String(date.getDate()).padStart(2, '0')

    return `${year}-${month}-${day}`
})

const isPassenger = computed(() => serviceType.value === 'passenger')
const isCargo = computed(() => serviceType.value === 'cargo')

const aircraftOptions = computed(() => {
    if (isPassenger.value) {
        return [
            'Light Aircraft',
            'Twin Engine Aircraft',
            'Turboprop Aircraft',
            'Business Jet',
            'Regional Aircraft',
            'Heavy Aircraft',
            'Other / Recommend an Aircraft',
        ]
    }

    return [
        'Dedicated Cargo Aircraft',
        'Light Cargo Aircraft',
        'Turboprop Cargo Aircraft',
        'Freighter Aircraft',
        'Heavy Cargo Aircraft',
        'Other / Recommend an Aircraft',
    ]
})

const resetServiceFields = () => {
    form.flight_scope = 'domestic'
    form.trip_type = 'one_way'
    form.return_date = ''
    form.passenger_count = 1

    form.cargo_description = ''
    form.cargo_weight_kg = ''
    form.cargo_dimensions = ''
    form.cargo_package_count = 1

    form.preferred_aircraft = ''
}

const selectService = (type) => {
    if (serviceType.value === type) return

    serviceType.value = type
    resetServiceFields()
}

const bookingPayload = () => ({
    charter_type: serviceType.value,

    flight_scope: isPassenger.value ? form.flight_scope : null,
    trip_type: isPassenger.value ? form.trip_type : null,

    departure_location: form.departure_location,
    destination_location: form.destination_location,

    departure_date: form.departure_date,
    return_date: isPassenger.value && form.trip_type === 'return'
        ? form.return_date
        : null,

    passenger_count: isPassenger.value
        ? Number(form.passenger_count)
        : null,

    cargo_description: isCargo.value
        ? form.cargo_description
        : null,

    cargo_weight_kg: isCargo.value
        ? Number(form.cargo_weight_kg)
        : null,

    cargo_dimensions: isCargo.value
        ? form.cargo_dimensions
        : null,

    cargo_package_count: isCargo.value
        ? Number(form.cargo_package_count)
        : null,

    preferred_aircraft: form.preferred_aircraft,

    full_name: form.full_name,
    company: form.company,
    email: form.email,
    phone: form.phone,
    notes: form.notes,
})

const validateForm = () => {
    if (!form.departure_location.trim() ||
        !form.destination_location.trim() ||
        !form.departure_date ||
        !form.full_name.trim() ||
        !form.email.trim() ||
        !form.phone.trim()) {
        return 'Please complete all required fields.'
    }

    if (isPassenger.value && Number(form.passenger_count) < 1) {
        return 'Please enter a valid number of passengers.'
    }

    if (isCargo.value) {
        if (!form.cargo_description.trim()) {
            return 'Please describe the cargo you want transported.'
        }

        if (!form.cargo_weight_kg || Number(form.cargo_weight_kg) <= 0) {
            return 'Please enter a valid cargo weight.'
        }
    }

    if (form.trip_type === 'return' &&
        isPassenger.value &&
        (!form.return_date || form.return_date < form.departure_date)) {
        return 'The return date must be on or after the departure date.'
    }

    return null
}

const submitBooking = async () => {
    if (submitting.value) return

    const validationError = validateForm()

    if (validationError) {
        await Swal.fire({
            icon: 'warning',
            title: 'Incomplete Information',
            text: validationError,
            confirmButtonColor: '#142B4A',
        })

        return
    }

    const serviceName = isPassenger.value
        ? 'Passenger Charter'
        : 'Cargo Charter'

    const confirmation = await Swal.fire({
        icon: 'question',
        title: 'Submit Charter Request?',
        html: `
            <div style="text-align:left;line-height:1.8">
                <p><strong>Service:</strong> ${serviceName}</p>
                <p><strong>From:</strong> ${escapeHtml(form.departure_location)}</p>
                <p><strong>To:</strong> ${escapeHtml(form.destination_location)}</p>
                <p><strong>Date:</strong> ${escapeHtml(form.departure_date)}</p>
                <p><strong>Customer:</strong> ${escapeHtml(form.full_name)}</p>
            </div>
            <p style="margin-top:12px;color:#64748b">
                Please confirm that your information is correct.
            </p>
        `,
        showCancelButton: true,
        confirmButtonText: 'Submit Request',
        cancelButtonText: 'Review Details',
        confirmButtonColor: '#142B4A',
        reverseButtons: true,
    })

    if (!confirmation.isConfirmed) return

    submitting.value = true

    try {
        const response = await axios.post(
            '/charter-requests',
            bookingPayload()
        )

        const reference = response.data.booking?.reference

        await Swal.fire({
            icon: 'success',
            title: 'Request Submitted!',
            html: `
                <p>Your charter request has been submitted successfully.</p>
                <p style="margin-top:12px">
                    Booking Reference:
                    <strong>${escapeHtml(reference || 'Pending')}</strong>
                </p>
                <p style="color:#64748b;margin-top:8px">
                    Our team will contact you regarding your request.
                </p>
            `,
            confirmButtonColor: '#142B4A',
        })

        window.location.reload()

    } catch (error) {
        let message = error.response?.data?.message ||
            'Unable to submit your charter request. Please try again.'

        if (error.response?.status === 422) {
            const errors = Object.values(
                error.response.data.errors || {}
            ).flat()

            message = errors.join('\n')
        }

        Swal.fire({
            icon: 'error',
            title: 'Submission Failed',
            text: message,
            confirmButtonColor: '#142B4A',
        })

    } finally {
        submitting.value = false
    }
}

const escapeHtml = (value) => {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[char])
}

const submitWhatsApp = async () => {
    const validationError = validateForm()

    if (validationError) {
        await Swal.fire({
            icon: 'warning',
            title: 'Incomplete Information',
            text: validationError,
            confirmButtonColor: '#142B4A',
        })

        return
    }

    if (!props.whatsappNumber) {
        Swal.fire({
            icon: 'error',
            title: 'WhatsApp Unavailable',
            text: 'Our WhatsApp contact number is not configured.',
            confirmButtonColor: '#142B4A',
        })

        return
    }

    const confirmation = await Swal.fire({
        icon: 'question',
        title: 'Continue to WhatsApp?',
        text: 'Your charter request details will be prepared in WhatsApp.',
        showCancelButton: true,
        confirmButtonText: 'Continue',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#16a34a',
    })

    if (!confirmation.isConfirmed) return

    const details = bookingPayload()

    const message = `
TROY AVIATION
CHARTER REQUEST

Service: ${isPassenger.value ? 'Passenger Charter' : 'Cargo Charter'}

Departure: ${details.departure_location}
Destination: ${details.destination_location}
Departure Date: ${details.departure_date}

${isPassenger.value ? `
Flight Scope: ${details.flight_scope}
Trip Type: ${details.trip_type}
Return Date: ${details.return_date || 'N/A'}
Passengers: ${details.passenger_count}
` : `
Cargo Description: ${details.cargo_description}
Cargo Weight: ${details.cargo_weight_kg} KG
Dimensions: ${details.cargo_dimensions || 'Not provided'}
Packages: ${details.cargo_package_count || 'Not provided'}
`}

Preferred Aircraft: ${details.preferred_aircraft || 'Please recommend'}

CUSTOMER INFORMATION

Name: ${details.full_name}
Company: ${details.company || 'N/A'}
Email: ${details.email}
Phone: ${details.phone}

Additional Notes:
${details.notes || 'None'}

Please assist with this charter request.
    `.trim()

    const number = props.whatsappNumber.replace(/\D/g, '')

    window.open(
        `https://wa.me/${number}?text=${encodeURIComponent(message)}`,
        '_blank',
        'noopener,noreferrer'
    )
}
</script>

<template>
    <Head title="Aircraft Charter | Troy Aviation" />

    <div class="charter-page">
        <Header />

        <!-- HERO -->
        <section class="charter-hero">
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <span class="hero-eyebrow">
                    TROY AVIATION / CHARTER SERVICES
                </span>

                <h1>
                    Your Journey.<br>
                    <span>Our Aircraft.</span>
                </h1>

                <div class="gold-divider"></div>

                <p>
                    Experience flexible passenger transportation and
                    dedicated air cargo solutions with Troy Aviation.
                    Request your charter and let our team arrange
                    the right aircraft for your operation.
                </p>

                <a href="#charter-form" class="hero-button">
                    Request a Charter
                </a>
            </div>
        </section>

        <!-- SERVICES -->
        <section class="charter-services">
            <div class="section-heading">
                <span>OUR CHARTER SOLUTIONS</span>
                <h2>Choose Your Charter Service</h2>
                <p>
                    Select the service that meets your transportation needs.
                </p>
            </div>

            <div class="service-grid">

                <button
                    type="button"
                    class="service-card"
                    :class="{ selected: isPassenger }"
                    @click="selectService('passenger')"
                >
                    <div class="service-icon">
                        <RocketOutlined />
                    </div>

                    <span class="service-number">01</span>

                    <h3>Passenger Charter</h3>

                    <p>
                        Private and flexible aircraft transportation
                        for individuals, groups and corporate travel.
                    </p>

                    <span class="service-select">
                        {{ isPassenger ? 'Selected Service' : 'Select Passenger Charter' }}
                    </span>
                </button>

                <button
                    type="button"
                    class="service-card"
                    :class="{ selected: isCargo }"
                    @click="selectService('cargo')"
                >
                    <div class="service-icon">
                        <BookOutlined />
                    </div>

                    <span class="service-number">02</span>

                    <h3>Air Cargo Charter</h3>

                    <p>
                        Dedicated air freight transportation for
                        commercial cargo, equipment and special shipments.
                    </p>

                    <span class="service-select">
                        {{ isCargo ? 'Selected Service' : 'Select Cargo Charter' }}
                    </span>
                </button>

            </div>
        </section>

        <!-- BOOKING FORM -->
        <section id="charter-form" class="booking-section">

            <div class="booking-container">

                <div class="booking-heading">
                    <span>CHARTER REQUEST FORM</span>

                    <h2>
                        {{ isPassenger ? 'Passenger Charter Request' : 'Cargo Charter Request' }}
                    </h2>

                    <p>
                        Complete the information below and our team
                        will get in touch with you.
                    </p>
                </div>

                <form @submit.prevent="submitBooking">

                    <!-- 01 TRIP INFORMATION -->
                    <div class="form-section">

                        <div class="form-section-title">
                            <span>01</span>

                            <div>
                                <h3>Flight Information</h3>
                                <p>Provide your departure and destination details.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Departure Airport / Airstrip *</label>

                                <input
                                    v-model="form.departure_location"
                                    type="text"
                                    placeholder="e.g. Lusaka International Airport"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label>Destination Airport / Airstrip *</label>

                                <input
                                    v-model="form.destination_location"
                                    type="text"
                                    placeholder="e.g. Livingstone Airport"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label>Preferred Departure Date *</label>

                                <input
                                    v-model="form.departure_date"
                                    type="date"
                                    :min="today"
                                    required
                                >
                            </div>

                            <template v-if="isPassenger">

                                <div class="form-group">
                                    <label>Flight Scope *</label>

                                    <select v-model="form.flight_scope">
                                        <option value="domestic">Domestic</option>
                                        <option value="international">International</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Trip Type *</label>

                                    <select v-model="form.trip_type">
                                        <option value="one_way">One Way</option>
                                        <option value="return">Return Trip</option>
                                        <option value="multi_leg">Multi-Leg</option>
                                    </select>
                                </div>

                                <div
                                    v-if="form.trip_type === 'return'"
                                    class="form-group"
                                >
                                    <label>Return Date *</label>

                                    <input
                                        v-model="form.return_date"
                                        type="date"
                                        :min="form.departure_date || today"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Number of Passengers *</label>

                                    <input
                                        v-model.number="form.passenger_count"
                                        type="number"
                                        min="1"
                                        max="500"
                                        required
                                    >
                                </div>

                            </template>

                            <template v-if="isCargo">

                                <div class="form-group full-width">
                                    <label>Cargo Description *</label>

                                    <textarea
                                        v-model="form.cargo_description"
                                        rows="4"
                                        placeholder="Describe the cargo, goods or equipment to be transported..."
                                        required
                                    ></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Total Cargo Weight (KG) *</label>

                                    <input
                                        v-model="form.cargo_weight_kg"
                                        type="number"
                                        min="0.01"
                                        step="0.01"
                                        placeholder="e.g. 2500"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Package Count</label>

                                    <input
                                        v-model.number="form.cargo_package_count"
                                        type="number"
                                        min="1"
                                        placeholder="Number of packages"
                                    >
                                </div>

                                <div class="form-group full-width">
                                    <label>Cargo Dimensions</label>

                                    <input
                                        v-model="form.cargo_dimensions"
                                        type="text"
                                        placeholder="e.g. 200cm x 150cm x 100cm"
                                    >
                                </div>

                            </template>

                            <div class="form-group full-width">
                                <label>Preferred Aircraft</label>

                                <select v-model="form.preferred_aircraft">
                                    <option value="">
                                        Select preferred aircraft
                                    </option>

                                    <option
                                        v-for="aircraft in aircraftOptions"
                                        :key="aircraft"
                                        :value="aircraft"
                                    >
                                        {{ aircraft }}
                                    </option>
                                </select>

                                <small>
                                    Our operations team can recommend an
                                    appropriate aircraft based on your requirements.
                                </small>
                            </div>

                        </div>
                    </div>

                    <!-- 02 CUSTOMER INFORMATION -->
                    <div class="form-section">

                        <div class="form-section-title">
                            <span>02</span>

                            <div>
                                <h3>Customer Information</h3>
                                <p>Provide your contact details.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Full Name *</label>

                                <input
                                    v-model="form.full_name"
                                    type="text"
                                    placeholder="Enter your full name"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label>Company / Organization</label>

                                <input
                                    v-model="form.company"
                                    type="text"
                                    placeholder="Company name"
                                >
                            </div>

                            <div class="form-group">
                                <label>Email Address *</label>

                                <input
                                    v-model="form.email"
                                    type="email"
                                    placeholder="example@email.com"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label>Phone / WhatsApp Number *</label>

                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    placeholder="+260..."
                                    required
                                >
                            </div>

                        </div>
                    </div>

                    <!-- 03 ADDITIONAL NOTES -->
                    <div class="form-section">

                        <div class="form-section-title">
                            <span>03</span>

                            <div>
                                <h3>Additional Requirements</h3>
                                <p>Share any additional operational information.</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Additional Notes</label>

                            <textarea
                                v-model="form.notes"
                                rows="5"
                                placeholder="Special requirements, cargo handling instructions, passenger needs, or other operational information..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- ACTIONS -->
                    <div class="form-actions">

                        <button
                            type="submit"
                            class="submit-button"
                            :disabled="submitting"
                        >
                            <SaveOutlined/>

                            {{ submitting ? 'Submitting Request...' : 'Submit Charter Request' }}
                        </button>

                        <button
                            type="button"
                            class="whatsapp-button"
                            :disabled="submitting"
                            @click="submitWhatsApp"
                        >
                            <WhatsAppOutlined />

                            Send via WhatsApp
                        </button>

                    </div>

                    <p class="form-disclaimer">
                        Submitting a charter request does not constitute
                        a confirmed flight booking. Our operations team
                        will contact you to discuss availability,
                        aircraft suitability and quotation.
                    </p>

                </form>
            </div>
        </section>

        <AppFooter />
    </div>
</template>

<style scoped>
.charter-page {
    background: #f7f9fc;
    color: #263445;
    font-family: var(--font-primary, Arial, sans-serif);
}

/* HERO */

.charter-hero {
    position: relative;
     min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(90deg, rgba(9,27,48,.94), rgba(16,42,76,.55)),
        url('/assets/bg-001.png') center/cover no-repeat;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(9,27,48,.5), transparent);
}

.hero-content {
    position: relative;
    min-height: 570px;
    z-index: 2;
    max-width: 1250px;
    width: 100%;
    margin: auto;
    padding: 90px 6%;
    color: white;
}

.hero-eyebrow,
.section-heading > span,
.booking-heading > span {
    color: #d4af37;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 3px;
}

.hero-content h1 {
    margin: 22px 0;
    color: white;
    font-size: clamp(42px, 6vw, 68px);
    font-weight: 800;
    line-height: 1.1;
}

.hero-content h1 span {
    color: #d4af37;
}

.gold-divider {
    width: 75px;
    height: 4px;
    background: #d4af37;
    margin: 24px 0;
}

.hero-content p {
    max-width: 620px;
    color: rgba(255,255,255,.9);
    font-size: 16px;
    line-height: 1.9;
}

.hero-button {
    display: inline-flex;
    margin-top: 20px;
    padding: 15px 28px;
    background: #d4af37;
    color: #102a4c;
    border-radius: 4px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
}

/* SERVICE CARDS */

.charter-services {
    max-width: 1200px;
    margin: auto;
    padding: 85px 25px;
}

.section-heading,
.booking-heading {
    text-align: center;
    margin-bottom: 40px;
}

.section-heading h2,
.booking-heading h2 {
    margin: 13px 0;
    color: #102a4c;
    font-size: 32px;
    font-weight: 800;
}

.section-heading p,
.booking-heading p {
    color: #64748b;
    font-size: 14px;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.service-card {
    position: relative;
    padding: 38px;
    text-align: left;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    cursor: pointer;
    transition: .3s ease;
}

.service-card:hover,
.service-card.selected {
    border-color: #d4af37;
    box-shadow: 0 12px 35px rgba(16,42,76,.1);
    transform: translateY(-4px);
}

.service-icon {
    width: 60px;
    height: 60px;
    display: grid;
    place-items: center;
    border-radius: 8px;
    color: #d4af37;
    background: #102a4c;
    font-size: 23px;
}

.service-number {
    position: absolute;
    top: 35px;
    right: 35px;
    color: #dbe2ec;
    font-size: 35px;
    font-weight: 800;
}

.service-card h3 {
    margin: 25px 0 10px;
    color: #102a4c;
    font-size: 22px;
    font-weight: 800;
}

.service-card p {
    min-height: 65px;
    color: #64748b;
    font-size: 14px;
    line-height: 1.8;
}

.service-select {
    display: inline-block;
    margin-top: 15px;
    color: #b28b1e;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* BOOKING FORM */

.booking-section {
    padding: 85px 20px;
    background: #edf2f8;
}

.booking-container {
    max-width: 1000px;
    margin: auto;
    padding: 45px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 10px 40px rgba(16,42,76,.06);
}

.booking-heading {
    margin-bottom: 50px;
}

.form-section {
    padding: 35px 0;
    border-top: 1px solid #e5eaf0;
}

.form-section-title {
    display: flex;
    gap: 17px;
    align-items: flex-start;
    margin-bottom: 30px;
}

.form-section-title > span {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 50%;
    color: #d4af37;
    background: #102a4c;
    font-weight: 800;
}

.form-section-title h3 {
    margin: 0 0 6px;
    color: #102a4c;
    font-size: 19px;
    font-weight: 800;
}

.form-section-title p {
    margin: 0;
    color: #94a3b8;
    font-size: 13px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 23px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    color: #263445;
    font-size: 13px;
    font-weight: 700;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    min-height: 48px;
    padding: 12px 14px;
    color: #263445;
    background: #f9fafc;
    border: 1px solid #dce3eb;
    border-radius: 5px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    box-sizing: border-box;
    transition: .2s;
}

.form-group textarea {
    resize: vertical;
    min-height: 115px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #d4af37;
    box-shadow: 0 0 0 3px rgba(212,175,55,.12);
}

.form-group small {
    color: #94a3b8;
    font-size: 11px;
}

.form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    padding-top: 25px;
}

.submit-button,
.whatsapp-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 50px;
    padding: 14px 25px;
    border: none;
    border-radius: 5px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.submit-button {
    color: white;
    background: #102a4c;
}

.submit-button:hover {
    background: #d4af37;
    color: #102a4c;
}

.whatsapp-button {
    color: white;
    background: #16a34a;
}

.whatsapp-button:hover {
    background: #12843d;
}

.submit-button:disabled,
.whatsapp-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.form-disclaimer {
    margin-top: 25px;
    padding: 15px;
    color: #64748b;
    background: #f8fafc;
    border-left: 3px solid #d4af37;
    font-size: 12px;
    line-height: 1.8;
}

@media(max-width: 768px) {
    .charter-hero {
        min-height: 560px;
    }

    .service-grid,
    .form-grid {
        grid-template-columns: 1fr;
    }

    .booking-container {
        padding: 25px 18px;
    }

    .section-heading h2,
    .booking-heading h2 {
        font-size: 26px;
    }

    .form-actions {
        flex-direction: column;
    }

    .submit-button,
    .whatsapp-button {
        width: 100%;
    }

    .service-card {
        padding: 28px;
    }
}

@media(prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>