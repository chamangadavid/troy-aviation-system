<!-- resources\js\Pages\Site\Booking.vue -->
<script setup>
import { reactive, ref, computed, onMounted } from "vue";
import { Head } from "@inertiajs/vue3";
import axios from "axios";
import Swal from "sweetalert2";
import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";
import { WhatsAppOutlined } from "@ant-design/icons-vue";

const props = defineProps({
    whatsappNumber: {
        type: String,
        default: "",
    },
});

const selectedService = ref("passenger");
const isSubmitting = ref(false);
const errors = ref({});
const bookingReference = ref("");

const form = reactive({
    service_type: "passenger",
    flight_scope: "domestic",
    trip_type: "one_way",

    departure_location: "",
    destination_location: "",
    departure_date: "",
    return_date: "",

    passenger_count: 1,

    cargo_description: "",
    cargo_weight_kg: "",
    cargo_dimensions: "",
    cargo_package_count: 1,

    preferred_aircraft: "",

    full_name: "",
    company: "",
    email: "",
    phone: "",
    notes: "",
});

const today = computed(() => {
    const date = new Date();
    const offset = date.getTimezoneOffset();
    return new Date(date.getTime() - offset * 60000)
        .toISOString()
        .split("T")[0];
});

const selectService = (service) => {
    selectedService.value = service;
    form.service_type = service;
    errors.value = {};

    if (service === "passenger") {
        form.cargo_description = "";
        form.cargo_weight_kg = "";
        form.cargo_dimensions = "";
        form.cargo_package_count = 1;
    } else {
        form.flight_scope = "";
        form.trip_type = "";
        form.return_date = "";
        form.passenger_count = null;
    }
};

const resetBooking = () => {
    Object.assign(form, {
        service_type: selectedService.value,
        flight_scope: selectedService.value === "passenger" ? "domestic" : "",
        trip_type: selectedService.value === "passenger" ? "one_way" : "",
        departure_location: "",
        destination_location: "",
        departure_date: "",
        return_date: "",
        passenger_count: selectedService.value === "passenger" ? 1 : null,
        cargo_description: "",
        cargo_weight_kg: "",
        cargo_dimensions: "",
        cargo_package_count: 1,
        preferred_aircraft: "",
        full_name: "",
        company: "",
        email: "",
        phone: "",
        notes: "",
    });

    errors.value = {};
};

const formatService = () => {
    if (form.service_type === "cargo") {
        return "Air Freight / Cargo";
    }

    return `Passenger Flight - ${form.flight_scope}`;
};

const buildWhatsAppMessage = () => {
    const lines = [
        "TROY AVIATION - BOOKING REQUEST",
        "--------------------------------",
        `Service: ${formatService()}`,
        `Name: ${form.full_name}`,
        `Company: ${form.company || "Not provided"}`,
        `Email: ${form.email}`,
        `Phone / WhatsApp: ${form.phone}`,
        `Departure: ${form.departure_location}`,
        `Destination: ${form.destination_location}`,
        `Departure date: ${form.departure_date}`,
    ];

    if (form.service_type === "passenger") {
        lines.push(
            `Trip type: ${form.trip_type}`,
            `Return date: ${form.return_date || "Not applicable"}`,
            `Passengers: ${form.passenger_count}`,
            `Preferred aircraft: ${form.preferred_aircraft || "No preference"}`
        );
    } else {
        lines.push(
            `Cargo description: ${form.cargo_description}`,
            `Cargo weight: ${form.cargo_weight_kg} kg`,
            `Dimensions: ${form.cargo_dimensions || "Not provided"}`,
            `Number of packages: ${form.cargo_package_count}`,
            `Preferred aircraft: ${form.preferred_aircraft || "No preference"}`
        );
    }

    lines.push(
        `Additional notes: ${form.notes || "None"}`,
        "--------------------------------",
        "Please contact me regarding availability and a quotation."
    );

    return lines.join("\n");
};

const sendWhatsApp = async () => {
    if (!form.full_name || !form.phone || !form.email ||
        !form.departure_location || !form.destination_location ||
        !form.departure_date) {
        await Swal.fire({
            icon: "warning",
            title: "Complete the required details",
            text: "Please enter your contact details, departure, destination and preferred date before continuing.",
            confirmButtonColor: "#D4AF37",
        });
        return;
    }

    if (form.service_type === "passenger" &&
        (!form.passenger_count || !form.flight_scope || !form.trip_type)) {
        await Swal.fire({
            icon: "warning",
            title: "Incomplete passenger details",
            text: "Please complete the passenger flight details.",
            confirmButtonColor: "#D4AF37",
        });
        return;
    }

    if (form.service_type === "cargo" &&
        (!form.cargo_description || !form.cargo_weight_kg)) {
        await Swal.fire({
            icon: "warning",
            title: "Incomplete cargo details",
            text: "Please provide the cargo description and weight.",
            confirmButtonColor: "#D4AF37",
        });
        return;
    }

    if (!props.whatsappNumber) {
        await Swal.fire({
            icon: "error",
            title: "WhatsApp unavailable",
            text: "The WhatsApp contact number has not been configured. Please submit your request using the booking form.",
        });
        return;
    }

    const result = await Swal.fire({
        icon: "question",
        title: "Continue to WhatsApp?",
        text: "Your booking details will be prepared as a WhatsApp message. This does not submit or confirm a booking on the website.",
        showCancelButton: true,
        confirmButtonText: "Continue to WhatsApp",
        cancelButtonText: "Go back",
        confirmButtonColor: "#D4AF37",
        cancelButtonColor: "#64748b",
    });

    if (result.isConfirmed) {
        const number = props.whatsappNumber.replace(/\D/g, "");
        const message = encodeURIComponent(buildWhatsAppMessage());

        window.open(
            `https://wa.me/${number}?text=${message}`,
            "_blank",
            "noopener,noreferrer"
        );
    }
};

const submitBooking = async () => {
    const result = await Swal.fire({
        icon: "question",
        title: "Submit booking request?",
        text: "Please confirm that the information you entered is correct. Our team will contact you to discuss availability and the next steps.",
        showCancelButton: true,
        confirmButtonText: "Yes, submit request",
        cancelButtonText: "Review details",
        confirmButtonColor: "#D4AF37",
        cancelButtonColor: "#64748b",
    });

    if (!result.isConfirmed) return;

    isSubmitting.value = true;
    errors.value = {};

    try {
        const response = await axios.post(
            "/bookings",
            form
        );

        bookingReference.value = response.data.booking.reference;

        await Swal.fire({
            icon: "success",
            title: "Booking request received!",
            html: `
                <p>Your booking request has been submitted successfully.</p>
                <p style="margin-top:12px;">
                    Booking Reference:
                    <strong>${bookingReference.value}</strong>
                </p>
                <p style="margin-top:8px;font-size:13px;color:#64748b;">
                    Our team will contact you regarding availability and confirmation.
                </p>
            `,
            confirmButtonText: "Continue",
            confirmButtonColor: "#D4AF37",
        });

        resetBooking();
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};

            await Swal.fire({
                icon: "warning",
                title: "Please check your information",
                text: "Some required fields are missing or invalid. Please review the highlighted fields.",
                confirmButtonColor: "#D4AF37",
            });
        } else {
            await Swal.fire({
                icon: "error",
                title: "Submission failed",
                text: error.response?.data?.message ||
                    "We could not submit your booking request. Please try again.",
                confirmButtonColor: "#D4AF37",
            });
        }
    } finally {
        isSubmitting.value = false;
    }
};


/*
|--------------------------------------------------------------------------
| SELECTED FLIGHT FROM PUBLIC SCHEDULES
|--------------------------------------------------------------------------
*/

const selectedSchedule = ref(null);

onMounted(() => {
    const params = new URLSearchParams(window.location.search);

    const flightNumber = params.get("flight_number");

    if (!flightNumber) return;

    selectedSchedule.value = {
        id: params.get("schedule_id") || "",
        flight_number: flightNumber,
        aircraft_type: params.get("aircraft_type") || "",
        departure_time: params.get("departure_time") || "",
        arrival_time: params.get("arrival_time") || "",
        schedule_type: params.get("schedule_type") || "",
    };

    // Automatically populate the existing booking form.
    form.service_type = "passenger";
    selectedService.value = "passenger";

    form.departure_location =
        params.get("departure_location") || "";

    form.destination_location =
        params.get("destination_location") || "";

    form.departure_date =
        params.get("departure_date") || "";

    form.preferred_aircraft =
        params.get("aircraft_type") || "";

    form.trip_type = "one_way";
    form.flight_scope =
        params.get("flight_scope") || "domestic";

    Swal.fire({
        icon: "success",
        title: "Flight Selected",
        text: `Flight ${flightNumber} has been added to your booking request.`,
        confirmButtonColor: "#D4AF37",
        timer: 3000,
        timerProgressBar: true,
    });
});

</script>

<template>
    <Head title="Bookings | Troy Aviation" />

    <div class="booking-page">
        <Header />

        <!-- PAGE HERO -->
        <section class="booking-hero">
            <div class="booking-hero-overlay"></div>

            <div class="booking-hero-content">
                <span class="booking-eyebrow">
                    TROY AVIATION SERVICES
                </span>

                <h1>
                    Make Your <span>Booking</span>
                </h1>

                <div class="booking-hero-line"></div>

                <p>
                    Book passenger flights or arrange reliable air cargo
                    transportation with Troy Aviation.
                </p>
            </div>
        </section>

        <!-- BOOKING CONTENT -->
        <section class="booking-section">
            <div class="booking-container">

                <div class="booking-heading">
                    <span>OUR BOOKING SERVICES</span>
                    <h2>What would you like to book?</h2>
                    <p>
                        Select your preferred service to view the relevant
                        booking information.
                    </p>
                </div>

                <!-- SERVICE SELECTOR -->
                <div class="service-selector">

                    <button
                        type="button"
                        class="service-card"
                        :class="{ selected: selectedService === 'passenger' }"
                        @click="selectService('passenger')"
                    >
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5">
                                <path d="M2 16l20-5-20-5 4 5-4 5z"/>
                                <path d="M6 11h12"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Passenger Flights</h3>
                            <p>
                                Book domestic and international passenger
                                flights.
                            </p>
                        </div>

                        <span class="service-select">
                            {{ selectedService === 'passenger' ? 'SELECTED' : 'SELECT SERVICE' }}
                        </span>
                    </button>

                    <button
                        type="button"
                        class="service-card"
                        :class="{ selected: selectedService === 'cargo' }"
                        @click="selectService('cargo')"
                    >
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5">
                                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                <path d="M3 7v10l9 4 9-4V7"/>
                                <path d="M12 11v10"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Air Freight / Cargo</h3>
                            <p>
                                Arrange air transportation for cargo,
                                goods and other shipments.
                            </p>
                        </div>

                        <span class="service-select">
                            {{ selectedService === 'cargo' ? 'SELECTED' : 'SELECT SERVICE' }}
                        </span>
                    </button>

                </div>

                <!-- BOOKING FORM -->
                <div class="booking-form-card">
                    <!-- SELECTED FLIGHT INFORMATION -->

<div
    v-if="selectedSchedule"
    class="selected-flight-notice"
>
    <div class="selected-flight-header">
        <div>
            <span>SELECTED FLIGHT</span>
            <h3>{{ selectedSchedule.flight_number }}</h3>
        </div>

        <span class="flight-selected-badge">
            Flight Selected
        </span>
    </div>

    <div class="selected-flight-details">
        <div>
            <small>Departure</small>
            <strong>{{ form.departure_location }}</strong>
        </div>

        <div>
            <small>Destination</small>
            <strong>{{ form.destination_location }}</strong>
        </div>

        <div>
            <small>Departure Date</small>
            <strong>{{ form.departure_date || 'Select date' }}</strong>
        </div>

        <div>
            <small>Aircraft</small>
            <strong>{{ selectedSchedule.aircraft_type || 'To be advised' }}</strong>
        </div>

        <div>
            <small>Departure Time</small>
            <strong>{{ selectedSchedule.departure_time || 'To be advised' }}</strong>
        </div>

        <div>
            <small>Arrival Time</small>
            <strong>{{ selectedSchedule.arrival_time || 'To be advised' }}</strong>
        </div>
    </div>

    <p>
        Please review the selected flight information before
        submitting your booking request.
    </p>
</div>

                    <div class="form-header">
                        <div>
                            <span>BOOKING REQUEST FORM</span>
                            <h2>
                                {{
                                    selectedService === 'passenger'
                                        ? 'Passenger Flight Booking'
                                        : 'Air Freight / Cargo Booking'
                                }}
                            </h2>
                        </div>

                        <span class="form-step">BOOKING REQUEST</span>
                    </div>

                    <form @submit.prevent="submitBooking">

                        <!-- PASSENGER FLIGHT FIELDS -->
                        <template v-if="selectedService === 'passenger'">

                            <div class="form-section-title">
                                <span>01</span>
                                <div>
                                    <h3>Flight Information</h3>
                                    <p>Select your flight type and journey details.</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Flight Category <b>*</b></label>

                                <div class="choice-group">
                                    <button
                                        type="button"
                                        :class="{ active: form.flight_scope === 'domestic' }"
                                        @click="form.flight_scope = 'domestic'"
                                    >
                                        Domestic Flight
                                    </button>

                                    <button
                                        type="button"
                                        :class="{ active: form.flight_scope === 'international' }"
                                        @click="form.flight_scope = 'international'"
                                    >
                                        International Flight
                                    </button>
                                </div>

                                <small v-if="errors.flight_scope" class="field-error">
                                    {{ errors.flight_scope[0] }}
                                </small>
                            </div><br/>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Departure Airport / Airstrip <b>*</b></label>
                                    <input
                                        v-model="form.departure_location"
                                        type="text"
                                        placeholder="e.g. Kenneth Kaunda International Airport"
                                        required
                                    />
                                    <small v-if="errors.departure_location" class="field-error">
                                        {{ errors.departure_location[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Destination Airport / Airstrip <b>*</b></label>
                                    <input
                                        v-model="form.destination_location"
                                        type="text"
                                        placeholder="Enter destination"
                                        required
                                    />
                                    <small v-if="errors.destination_location" class="field-error">
                                        {{ errors.destination_location[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Preferred Departure Date <b>*</b></label>
                                    <input
                                        v-model="form.departure_date"
                                        type="date"
                                        :min="today"
                                        required
                                    />
                                    <small v-if="errors.departure_date" class="field-error">
                                        {{ errors.departure_date[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Trip / Movement Type <b>*</b></label>
                                    <select v-model="form.trip_type" required>
                                        <option value="one_way">One Way</option>
                                        <option value="return">Return Trip</option>
                                        <option value="multi_leg">Multi-leg / Multiple Destinations</option>
                                    </select>
                                    <small v-if="errors.trip_type" class="field-error">
                                        {{ errors.trip_type[0] }}
                                    </small>
                                </div>

                                <div
                                    v-if="form.trip_type === 'return'"
                                    class="form-group"
                                >
                                    <label>Preferred Return Date <b>*</b></label>
                                    <input
                                        v-model="form.return_date"
                                        type="date"
                                        :min="form.departure_date || today"
                                        required
                                    />
                                    <small v-if="errors.return_date" class="field-error">
                                        {{ errors.return_date[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Number of Passengers <b>*</b></label>
                                    <input
                                        v-model.number="form.passenger_count"
                                        type="number"
                                        min="1"
                                        max="500"
                                        required
                                    />
                                    <small v-if="errors.passenger_count" class="field-error">
                                        {{ errors.passenger_count[0] }}
                                    </small>
                                </div>

                                <div class="form-group full-width">
                                    <label>Preferred Aircraft</label>
                                    <select v-model="form.preferred_aircraft">
                                        <option value="">No preference - Recommend an aircraft</option>
                                        <option value="Private Jet">Private Jet</option>
                                        <option value="Executive Aircraft">Executive Aircraft</option>
                                        <option value="Turboprop Aircraft">Turboprop Aircraft</option>
                                        <option value="Light Aircraft">Light Aircraft</option>
                                        <option value="Other / To be advised">Other / To be advised</option>
                                    </select>
                                </div>
                            </div>

                        </template>

                        <!-- CARGO FIELDS -->
                        <template v-else>

                            <div class="form-section-title">
                                <span>01</span>
                                <div>
                                    <h3>Cargo / Freight Information</h3>
                                    <p>Provide details about your shipment and delivery requirements.</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Collection Airport / Airstrip <b>*</b></label>
                                    <input
                                        v-model="form.departure_location"
                                        type="text"
                                        placeholder="Enter collection location"
                                        required
                                    />
                                    <small v-if="errors.departure_location" class="field-error">
                                        {{ errors.departure_location[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Destination Airport / Airstrip <b>*</b></label>
                                    <input
                                        v-model="form.destination_location"
                                        type="text"
                                        placeholder="Enter delivery destination"
                                        required
                                    />
                                    <small v-if="errors.destination_location" class="field-error">
                                        {{ errors.destination_location[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Preferred Delivery / Departure Date <b>*</b></label>
                                    <input
                                        v-model="form.departure_date"
                                        type="date"
                                        :min="today"
                                        required
                                    />
                                    <small v-if="errors.departure_date" class="field-error">
                                        {{ errors.departure_date[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Total Cargo Weight (KG) <b>*</b></label>
                                    <input
                                        v-model="form.cargo_weight_kg"
                                        type="number"
                                        min="0.01"
                                        step="0.01"
                                        placeholder="e.g. 500"
                                        required
                                    />
                                    <small v-if="errors.cargo_weight_kg" class="field-error">
                                        {{ errors.cargo_weight_kg[0] }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label>Number of Packages</label>
                                    <input
                                        v-model.number="form.cargo_package_count"
                                        type="number"
                                        min="1"
                                        placeholder="e.g. 10"
                                    />
                                </div>

                                <div class="form-group">
                                    <label>Cargo Dimensions</label>
                                    <input
                                        v-model="form.cargo_dimensions"
                                        type="text"
                                        placeholder="e.g. 120cm x 80cm x 60cm"
                                    />
                                </div>

                                <div class="form-group full-width">
                                    <label>Preferred Cargo Aircraft</label>
                                    <select v-model="form.preferred_aircraft">
                                        <option value="">No preference - Recommend an aircraft</option>
                                        <option value="Dedicated Cargo Aircraft">Dedicated Cargo Aircraft</option>
                                        <option value="Freighter Aircraft">Freighter Aircraft</option>
                                        <option value="Turboprop Aircraft">Turboprop Aircraft</option>
                                        <option value="Light Aircraft">Light Aircraft</option>
                                        <option value="Other / To be advised">Other / To be advised</option>
                                    </select>
                                </div>

                                <div class="form-group full-width">
                                    <label>Description of Cargo / Goods <b>*</b></label>
                                    <textarea
                                        v-model="form.cargo_description"
                                        rows="4"
                                        placeholder="Describe the goods, nature of cargo, handling requirements and any special considerations..."
                                        required
                                    ></textarea>
                                    <small v-if="errors.cargo_description" class="field-error">
                                        {{ errors.cargo_description[0] }}
                                    </small>
                                </div>
                            </div>

                        </template>

                        <!-- CONTACT DETAILS -->
                        <div class="form-section-title">
                            <span>02</span>
                            <div>
                                <h3>Customer / Contact Information</h3>
                                <p>Provide your contact details so our team can reach you.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Full Name <b>*</b></label>
                                <input
                                    v-model="form.full_name"
                                    type="text"
                                    placeholder="Your full name"
                                    required
                                />
                                <small v-if="errors.full_name" class="field-error">
                                    {{ errors.full_name[0] }}
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Company / Organisation</label>
                                <input
                                    v-model="form.company"
                                    type="text"
                                    placeholder="Company name (optional)"
                                />
                            </div>

                            <div class="form-group">
                                <label>Email Address <b>*</b></label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    placeholder="you@example.com"
                                    required
                                />
                                <small v-if="errors.email" class="field-error">
                                    {{ errors.email[0] }}
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Phone / WhatsApp Number <b>*</b></label>
                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    placeholder="+260..."
                                    required
                                />
                                <small v-if="errors.phone" class="field-error">
                                    {{ errors.phone[0] }}
                                </small>
                            </div>

                            <div class="form-group full-width">
                                <label>Additional Operational Notes</label>
                                <textarea
                                    v-model="form.notes"
                                    rows="4"
                                    placeholder="Any additional requirements, special arrangements or operational information..."
                                ></textarea>
                            </div>
                        </div>

                        <!-- INFORMATION NOTICE -->
                        <div class="booking-notice">
                            <span class="notice-icon">i</span>
                            <p>
                                This form submits a booking request, not a confirmed
                                reservation. Our team will review your requirements
                                and contact you about availability, pricing and
                                confirmation.
                            </p>
                        </div>

                        <!-- ACTIONS -->
                        <div class="booking-actions">
                            <button
                                type="button"
                                class="whatsapp-button"
                                @click="sendWhatsApp"
                            >
                                <WhatsAppOutlined />
                                Send via WhatsApp
                            </button>

                            <button
                                type="submit"
                                class="submit-button"
                                :disabled="isSubmitting"
                            >
                                {{ isSubmitting ? 'SUBMITTING...' : 'SUBMIT BOOKING REQUEST' }}
                                <span>→</span>
                            </button>
                        </div>

                    </form>
                </div>

                <div class="booking-bottom-note">
                    <span>NEED ASSISTANCE?</span>
                    <p>
                        Contact Troy Aviation for assistance with your passenger
                        flight or cargo transportation requirements.
                    </p>
                </div>

            </div>
        </section>

        <AppFooter />
    </div>
</template>

<style scoped>
.booking-page {
    --booking-navy: #0B1F3A;
    --booking-deep: #091B30;
    --booking-gold: #D4AF37;
    --booking-light: #f5f7fa;
    color: #263445;
    background: #fff;
}

/* HERO */
.booking-hero {
    position: relative;
    min-height: 85vh;
    display: flex;
    align-items: center;
    background:
        linear-gradient(90deg, rgba(9,27,48,.95), rgba(9,27,48,.65)),
        url('/assets/bg-001.png') center/cover no-repeat;
}

.booking-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(9,27,48,.35), transparent);
}

.booking-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1250px;
    margin: auto;
    padding: 65px 30px;
    color: white;
}

.booking-eyebrow,
.booking-heading > span,
.form-header > div > span,
.booking-bottom-note > span {
    color: var(--booking-gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

.booking-hero h1 {
    margin: 15px 0;
    color: #fff;
    font-size: clamp(38px, 5vw, 58px);
    font-weight: 800;
}

.booking-hero h1 span {
    color: var(--booking-gold);
}

.booking-hero-line {
    width: 75px;
    height: 4px;
    margin: 20px 0;
    background: var(--booking-gold);
}

.booking-hero p {
    max-width: 600px;
    color: rgba(255,255,255,.85);
    font-size: 15px;
    line-height: 1.8;
}

/* MAIN SECTION */
.booking-section {
    padding: 75px 20px 85px;
    background: #f7f8fa;
}

.booking-container {
    max-width: 1150px;
    margin: auto;
}

.booking-heading {
    margin-bottom: 35px;
    text-align: center;
}

.booking-heading h2 {
    margin: 12px 0;
    color: var(--booking-navy);
    font-size: clamp(25px, 3vw, 34px);
    font-weight: 800;
}

.booking-heading p {
    color: #718096;
    font-size: 14px;
}

/* SERVICE CARDS */
.service-selector {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 22px;
    margin-bottom: 35px;
}

.service-card {
    position: relative;
    display: grid;
    grid-template-columns: 65px 1fr;
    gap: 15px;
    align-items: center;
    padding: 25px;
    text-align: left;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    transition: .3s ease;
}

.service-card:hover,
.service-card.selected {
    border-color: var(--booking-gold);
    box-shadow: 0 12px 35px rgba(11,31,58,.08);
    transform: translateY(-3px);
}

.service-card.selected {
    background: #fffdf6;
}

.service-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    color: var(--booking-gold);
    background: var(--booking-navy);
    border-radius: 8px;
}

.service-icon svg {
    width: 30px;
    height: 30px;
}

.service-card h3 {
    margin: 0 0 7px;
    color: var(--booking-navy);
    font-size: 17px;
    font-weight: 800;
}

.service-card p {
    margin: 0;
    color: #718096;
    font-size: 12px;
    line-height: 1.7;
}

.service-select {
    grid-column: 2;
    margin-top: 5px;
    color: #8a6b14;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

/* FORM CARD */
.booking-form-card {
    padding: 38px;
    background: #fff;
    border: 1px solid #e8edf2;
    border-radius: 9px;
    box-shadow: 0 12px 40px rgba(11,31,58,.045);
}

.form-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding-bottom: 25px;
    margin-bottom: 32px;
    border-bottom: 1px solid #edf0f3;
}

.form-header h2 {
    margin: 8px 0 0;
    color: var(--booking-navy);
    font-size: 23px;
    font-weight: 800;
}

.form-step {
    padding: 9px 13px;
    color: #8a6b14;
    background: #fff9e8;
    border: 1px solid #f1e3b5;
    border-radius: 4px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* FORM SECTIONS */
.form-section-title {
    display: flex;
    align-items: center;
    gap: 15px;
    margin: 30px 0 23px;
}

.form-section-title > span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    color: var(--booking-gold);
    background: var(--booking-navy);
    border-radius: 50%;
    font-size: 12px;
    font-weight: 800;
}

.form-section-title h3 {
    margin: 0 0 5px;
    color: var(--booking-navy);
    font-size: 16px;
    font-weight: 800;
}

.form-section-title p {
    margin: 0;
    color: #8a96a5;
    font-size: 12px;
}

/* INPUTS */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.form-group {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 9px;
    color: #344256;
    font-size: 12px;
    font-weight: 700;
}

.form-group label b {
    color: #c0392b;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    min-height: 48px;
    padding: 12px 14px;
    color: #334155;
    background: #fff;
    border: 1px solid #dfe5eb;
    border-radius: 5px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    transition: .25s ease;
}

.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--booking-gold);
    box-shadow: 0 0 0 3px rgba(212,175,55,.1);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #a0aab7;
}

.field-error {
    margin-top: 6px;
    color: #c0392b;
    font-size: 11px;
}

/* FLIGHT CATEGORY */
.choice-group {
    display: flex;
    gap: 10px;
}

.choice-group button {
    flex: 1;
    min-height: 46px;
    padding: 10px;
    color: #526174;
    background: #fff;
    border: 1px solid #dfe5eb;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    transition: .25s ease;
}

.choice-group button.active {
    color: var(--booking-navy);
    background: #fff9e8;
    border-color: var(--booking-gold);
}

/* NOTICE */
.booking-notice {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-top: 32px;
    padding: 17px;
    background: #f7f9fc;
    border-left: 3px solid var(--booking-gold);
}

.notice-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    flex-shrink: 0;
    color: #fff;
    background: var(--booking-navy);
    border-radius: 50%;
    font-size: 12px;
    font-weight: 800;
}

.booking-notice p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.8;
}

/* ACTION BUTTONS */
.booking-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 28px;
}

.booking-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    min-height: 50px;
    padding: 13px 22px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    transition: .3s ease;
}

.whatsapp-button {
    color: #fff;
    background: #168b55;
    border: 1px solid #168b55;
}

.whatsapp-button:hover {
    background: #106c41;
    transform: translateY(-2px);
}

.submit-button {
    color: var(--booking-navy);
    background: var(--booking-gold);
    border: 1px solid var(--booking-gold);
}

.submit-button:hover {
    color: #fff;
    background: var(--booking-navy);
    border-color: var(--booking-navy);
    transform: translateY(-2px);
}

.submit-button:disabled {
    opacity: .6;
    cursor: not-allowed;
    transform: none;
}

.booking-bottom-note {
    margin-top: 35px;
    text-align: center;
}

.booking-bottom-note p {
    color: #718096;
    font-size: 13px;
    line-height: 1.8;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .booking-section {
        padding: 55px 15px;
    }

    .service-selector {
        grid-template-columns: 1fr;
    }

    .booking-form-card {
        padding: 25px 18px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .full-width {
        grid-column: auto;
    }

    .form-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .booking-actions {
        flex-direction: column;
    }

    .booking-actions button {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .booking-hero {
        min-height: 300px;
    }

    .booking-hero-content {
        padding: 55px 22px;
    }

    .service-card {
        grid-template-columns: 50px 1fr;
        padding: 18px;
    }

    .service-icon {
        width: 46px;
        height: 46px;
    }

    .service-icon svg {
        width: 24px;
        height: 24px;
    }

    .choice-group {
        flex-direction: column;
    }

    .form-header h2 {
        font-size: 20px;
    }
}

.selected-flight-notice {
    margin-bottom: 25px;
    padding: 22px;
    background: #f0f6fb;
    border: 1px solid #cbddec;
    border-radius: 12px;
}

.selected-flight-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.selected-flight-header span:first-child {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    letter-spacing: 1px;
}

.selected-flight-header h3 {
    margin: 5px 0 0;
    font-size: 23px;
    font-weight: 800;
    color: #142b4a;
}

.flight-selected-badge {
    padding: 7px 12px;
    border-radius: 20px;
    background: #dcfce7;
    color: #166534;
    font-size: 11px;
    font-weight: 700;
}

.selected-flight-details {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.selected-flight-details div {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.selected-flight-details small {
    color: #64748b;
    font-size: 12px;
}

.selected-flight-details strong {
    color: #142b4a;
    font-size: 13px;
    overflow-wrap: anywhere;
}

.selected-flight-notice > p {
    margin: 18px 0 0;
    color: #64748b;
    font-size: 12px;
}

@media (max-width: 650px) {
    .selected-flight-details {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .selected-flight-header {
        align-items: flex-start;
        gap: 10px;
    }
}
</style>
