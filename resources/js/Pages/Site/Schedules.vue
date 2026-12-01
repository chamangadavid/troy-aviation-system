<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";
import {
    SearchOutlined,
    EnvironmentOutlined,
    ClockCircleOutlined,
    CalendarOutlined,
    UserOutlined,
    ArrowRightOutlined,
    SwapOutlined,
    FilterOutlined,
    CloseOutlined,
    SendOutlined,
    SafetyCertificateOutlined,
    RocketOutlined,
} from '@ant-design/icons-vue'

const props = defineProps({
    schedules: {
        type: Array,
        default: () => [],
    },
})

const search = ref('')
const scheduleType = ref('all')
const selectedSchedule = ref(null)
const showDetails = ref(false)

const today = new Date().toISOString().substring(0, 10)

const filteredSchedules = computed(() => {
    const term = search.value.toLowerCase().trim()

    return props.schedules.filter(schedule => {
        const matchesSearch = !term || [
            schedule.flight_number,
            schedule.aircraft_type,
            schedule.departure_airport,
            schedule.departure_airport_code,
            schedule.destination_airport,
            schedule.destination_airport_code,
        ].some(value => String(value || '').toLowerCase().includes(term))

        const matchesType =
            scheduleType.value === 'all' ||
            schedule.schedule_type === scheduleType.value

        return matchesSearch && matchesType
    })
})

const recurringCount = computed(() =>
    props.schedules.filter(s => s.schedule_type === 'recurring').length
)

const datedCount = computed(() =>
    props.schedules.filter(s => s.schedule_type === 'dated').length
)

const formatTime = time => {
    if (!time) return '--:--'

    return time.substring(0, 5)
}

const formatDate = date => {
    if (!date) return 'Not specified'

    return new Date(`${date.substring(0, 10)}T00:00:00`)
        .toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        })
}

const formatDays = days => {
    if (!days?.length) return 'Schedule available'

    return days.map(day => day.substring(0, 3)).join(' • ')
}

const formatDuration = minutes => {
    if (!minutes) return 'Not specified'

    const hours = Math.floor(minutes / 60)
    const remaining = minutes % 60

    return `${hours ? `${hours}h ` : ''}${remaining ? `${remaining}m` : ''}`
}

const openDetails = schedule => {
    selectedSchedule.value = schedule
    showDetails.value = true
}

const closeDetails = () => {
    showDetails.value = false
    selectedSchedule.value = null
}

/*
|--------------------------------------------------------------------------
| BOOKING INTEGRATION
|--------------------------------------------------------------------------
| Existing booking page: Site/Booking
| Existing booking fields: departure_location, destination_location,
| departure_date, preferred_aircraft, etc.
*/

/*
|--------------------------------------------------------------------------
| BOOK SELECTED FLIGHT
|--------------------------------------------------------------------------
*/
const bookingUrl = (flight) => {
    const params = new URLSearchParams({
        schedule_id: String(flight.id),
        flight_number: flight.flight_number || '',
        aircraft_type: flight.aircraft_type || '',

        departure_location: flight.departure_airport || '',
        destination_location: flight.destination_airport || '',

        departure_time: flight.departure_time || '',
        arrival_time: flight.arrival_time || '',

        departure_date: flight.flight_date || '',

        schedule_type: flight.schedule_type || '',
        flight_scope: flight.flight_scope || 'domestic',
    })

    return `/booking?${params.toString()}`
}

const bookFlight = (flight) => {

    const params = new URLSearchParams({
        schedule_id: String(flight.id),
        flight_number: flight.flight_number || "",
        aircraft_type: flight.aircraft_type || "",

        departure_location:
            flight.departure_airport || "",

        destination_location:
            flight.destination_airport || "",

        departure_time:
            flight.departure_time || "",

        arrival_time:
            flight.arrival_time || "",

        departure_date:
            flight.flight_date || "",

        schedule_type:
            flight.schedule_type || "",

        flight_scope:
            flight.flight_scope || "domestic",
    });

    window.location.href = `/booking?${params.toString()}`;
};

</script>

<template>

    <Head title="Flight Schedules | Troy Aviation" />

    <div class="schedule-page">
        <Header />
        <!-- HERO -->

        <section class="hero-section">
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <span class="eyebrow">
                    TROY AVIATION
                </span>

                <h1>
                    Discover Your Next
                    <span>Flight</span>
                </h1>

                <p>
                    Explore our available flight schedules and
                    discover convenient connections to your destination.
                </p>

                <a href="#available-flights" class="hero-button">
                    Explore Flight Schedules
                    <ArrowRightOutlined />
                </a>
            </div>

            <div class="hero-decoration">
                <RocketOutlined />
            </div>
        </section>

        <!-- SEARCH PANEL -->

        <section class="search-wrapper">
            <div class="search-panel">

                <div class="search-heading">
                    <div>
                        <span class="section-eyebrow">PLAN YOUR JOURNEY</span>
                        <h2>Find a Flight</h2>
                    </div>

                    <div class="search-icon">
                        <SearchOutlined />
                    </div>
                </div>

                <div class="search-controls">
                    <div class="search-field">
                        <SearchOutlined />

                        <input v-model="search" type="text"
                            placeholder="Search destination, airport or flight number..." />
                    </div>

                    <button class="search-button" @click="$refs.results?.scrollIntoView({ behavior: 'smooth' })">
                        Search Flights
                    </button>
                </div>

                <div class="filter-options">
                    <button :class="{ active: scheduleType === 'all' }" @click="scheduleType = 'all'">
                        All Flights
                    </button>

                    <button :class="{ active: scheduleType === 'recurring' }" @click="scheduleType = 'recurring'">
                        Recurring Flights
                    </button>

                    <button :class="{ active: scheduleType === 'dated' }" @click="scheduleType = 'dated'">
                        Scheduled Dates
                    </button>
                </div>
            </div>
        </section>

        <!-- STATISTICS -->

        <section class="stats-section">
            <div class="stat-item">
                <div class="stat-icon">
                    <RocketOutlined />
                </div>

                <div>
                    <strong>{{ schedules.length }}</strong>
                    <span>Available Flights</span>
                </div>
            </div>

            <div class="stat-item">
                <div class="stat-icon">
                    <CalendarOutlined />
                </div>

                <div>
                    <strong>{{ recurringCount }}</strong>
                    <span>Recurring Schedules</span>
                </div>
            </div>

            <div class="stat-item">
                <div class="stat-icon">
                    <ClockCircleOutlined />
                </div>

                <div>
                    <strong>{{ datedCount }}</strong>
                    <span>Dated Flights</span>
                </div>
            </div>
        </section>

        <!-- FLIGHTS -->

        <section id="available-flights" ref="results" class="flights-section">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">
                        FLIGHT INFORMATION
                    </span>

                    <h2>Available Flight Schedules</h2>

                    <p>
                        Browse our published flights and select your preferred journey.
                    </p>
                </div>

                <span class="result-count">
                    {{ filteredSchedules.length }} Flights
                </span>
            </div>

            <div v-if="filteredSchedules.length" class="flight-grid">

                <article v-for="flight in filteredSchedules" :key="flight.id" class="flight-card">
                    <div class="flight-card-top">
                        <div class="flight-brand">
                            <div class="plane-icon">
                                <RocketOutlined />
                            </div>

                            <div>
                                <strong>
                                    {{ flight.flight_number }}
                                </strong>

                                <span>
                                    {{ flight.aircraft_type || 'Aircraft not specified' }}
                                </span>
                            </div>
                        </div>

                        <span class="flight-type" :class="flight.schedule_type">
                            {{ flight.schedule_type === 'recurring'
                                ? 'Recurring'
                                : 'Dated Flight' }}
                        </span>
                    </div>

                    <div class="route-section">

                        <div class="airport">
                            <strong>
                                {{ flight.departure_airport_code || 'DEP' }}
                            </strong>

                            <span>
                                {{ flight.departure_airport }}
                            </span>

                            <small>
                                {{ formatTime(flight.departure_time) }}
                            </small>
                        </div>

                        <div class="route-line">
                            <span></span>
                            <RocketOutlined />
                            <span></span>
                        </div>

                        <div class="airport destination">
                            <strong>
                                {{ flight.destination_airport_code || 'ARR' }}
                            </strong>

                            <span>
                                {{ flight.destination_airport }}
                            </span>

                            <small>
                                {{ formatTime(flight.arrival_time) }}
                            </small>
                        </div>

                    </div>

                    <div class="flight-information">

                        <div>
                            <CalendarOutlined />

                            <span v-if="flight.schedule_type === 'recurring'">
                                {{ formatDays(flight.days_of_week) }}
                            </span>

                            <span v-else>
                                {{ formatDate(flight.flight_date) }}
                            </span>
                        </div>

                        <div>
                            <ClockCircleOutlined />

                            <span>
                                {{ formatDuration(flight.flight_duration_minutes) }}
                            </span>
                        </div>

                        <div v-if="flight.total_seats">
                            <UserOutlined />

                            <span>
                                {{ flight.total_seats }} Seats
                            </span>
                        </div>

                    </div>

                    <div v-if="flight.schedule_type === 'recurring'" class="effective-dates">
                        <span>
                            Effective:
                            {{ formatDate(flight.effective_from) }}
                            -
                            {{ formatDate(flight.effective_until) }}
                        </span>
                    </div>

                    <div v-else class="effective-dates">
                        <span>
                            Flight date: {{ formatDate(flight.flight_date) }}
                        </span>
                    </div>

                    <div class="flight-actions">
                        <button class="details-button" @click="openDetails(flight)">
                            View Details
                        </button>

                     
                        <Link
    :href="bookingUrl(flight)"
    class="book-flight-button"
>
    Book This Flight
    <span>→</span>
</Link>

                        <!-- <button type="button" class="book-flight-button" @click="bookFlight(flight)">
                            Book This Flight
                            <span>→</span>
                        </button> -->

                    </div>
                </article>

            </div>

            <div v-else class="empty-state">
                <div class="empty-icon">
                    <SearchOutlined />
                </div>

                <h3>No Flights Found</h3>

                <p>
                    No published flights match your search.
                    Please try another destination or filter.
                </p>

                <button @click="search = ''; scheduleType = 'all'">
                    Clear Filters
                </button>
            </div>

        </section>

        <!-- INFORMATION -->

        <section class="information-section">
            <div class="information-icon">
                <SafetyCertificateOutlined />
            </div>

            <div>
                <h3>Travel with Troy Aviation</h3>

                <p>
                    Our team is ready to assist with your travel arrangements.
                    For flight availability, special requests and further
                    information, please contact our team.
                </p>
            </div>

            <a href="/contact" class="contact-button">
                Contact Us
                <ArrowRightOutlined />
            </a>
        </section>

        <!-- DETAILS MODAL -->

        <Teleport to="body">
            <div v-if="showDetails && selectedSchedule" class="modal-backdrop" @click.self="closeDetails">
                <div class="details-modal">

                    <div class="modal-header">
                        <div>
                            <span class="section-eyebrow">
                                FLIGHT DETAILS
                            </span>

                            <h2>
                                {{ selectedSchedule.flight_number }}
                            </h2>
                        </div>

                        <button class="close-button" @click="closeDetails">
                            <CloseOutlined />
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="modal-route">
                            <div>
                                <strong>
                                    {{ selectedSchedule.departure_airport_code }}
                                </strong>

                                <span>
                                    {{ selectedSchedule.departure_airport }}
                                </span>

                                <b>
                                    {{ formatTime(selectedSchedule.departure_time) }}
                                </b>
                            </div>

                            <ArrowRightOutlined />

                            <div>
                                <strong>
                                    {{ selectedSchedule.destination_airport_code }}
                                </strong>

                                <span>
                                    {{ selectedSchedule.destination_airport }}
                                </span>

                                <b>
                                    {{ formatTime(selectedSchedule.arrival_time) }}
                                </b>
                            </div>
                        </div>

                        <div class="detail-list">

                            <div>
                                <span>Aircraft</span>
                                <strong>
                                    {{ selectedSchedule.aircraft_type || 'Not specified' }}
                                </strong>
                            </div>

                            <div>
                                <span>Schedule type</span>
                                <strong>
                                    {{ selectedSchedule.schedule_type }}
                                </strong>
                            </div>

                            <div>
                                <span>Operating days</span>
                                <strong>
                                    {{ selectedSchedule.schedule_type === 'recurring'
                                        ? formatDays(selectedSchedule.days_of_week)
                                        : formatDate(selectedSchedule.flight_date) }}
                                </strong>
                            </div>

                            <div>
                                <span>Flight duration</span>
                                <strong>
                                    {{ formatDuration(selectedSchedule.flight_duration_minutes) }}
                                </strong>
                            </div>

                            <div>
                                <span>Available seats (configured capacity)</span>
                                <strong>
                                    {{ selectedSchedule.total_seats ?? 'Contact us' }}
                                </strong>
                            </div>

                            <div v-if="selectedSchedule.schedule_type === 'recurring'">
                                <span>Effective from</span>
                                <strong>
                                    {{ formatDate(selectedSchedule.effective_from) }}
                                </strong>
                            </div>

                            <div v-if="selectedSchedule.schedule_type === 'recurring'">
                                <span>Effective until</span>
                                <strong>
                                    {{ formatDate(selectedSchedule.effective_until) }}
                                </strong>
                            </div>

                        </div>

                        <div v-if="selectedSchedule.description" class="description-box">
                            <h4>Additional Information</h4>

                            <p>
                                {{ selectedSchedule.description }}
                            </p>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="details-button" @click="closeDetails">
                            Close
                        </button>

                        <button class="book-button" :href="bookingUrl(flight)">
                            Book This Flight
                            <ArrowRightOutlined />
                        </button>
                    </div>

                </div>
            </div>
        </Teleport>

        <!-- FOOTER -->
        <AppFooter />

    </div>
</template>

<style scoped>
:global(html) {
    scroll-behavior: smooth;
}

.schedule-page {
    background: #f6f8fc;
    color: #172b49;
    min-height: 100vh;
    font-family: inherit;
}

.hero-section {
    min-height: 85vh;
    background:
        linear-gradient(100deg, rgba(7, 24, 49, .96), rgba(7, 24, 49, .78)),
        url('/assets/academy.jpg') center/cover no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    padding: 65px 8%;
    overflow: hidden;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 680px;
    color: white;
}

.eyebrow,
.section-eyebrow {
    color: #c59b43;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.hero-content h1 {
    font-size: clamp(38px, 6vw, 65px);
    line-height: 1.12;
    margin: 20px 0;
    font-weight: 800;
}

.hero-content h1 span {
    color: #d5ad5a;
}

.hero-content p {
    color: #d6dfec;
    font-size: 16px;
    line-height: 1.8;
    max-width: 550px;
}

.hero-button,
.contact-button {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #c49a45;
    color: #102342;
    padding: 15px 23px;
    border-radius: 5px;
    font-weight: 800;
    text-decoration: none;
    margin-top: 22px;
}

.hero-decoration {
    position: absolute;
    right: 10%;
    color: rgba(255, 255, 255, .09);
    font-size: 190px;
    transform: rotate(-15deg);
}

.search-wrapper {
    max-width: 1180px;
    margin: -55px auto 0;
    padding: 0 20px;
    position: relative;
    z-index: 3;
}

.search-panel {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 15px 45px rgba(17, 39, 72, .12);
}

.search-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.search-heading h2 {
    font-size: 24px;
    margin: 8px 0 20px;
    color: #142b4a;
}

.search-icon,
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: #edf2f9;
    color: #c49a45;
    display: grid;
    place-items: center;
    font-size: 22px;
}

.search-controls {
    display: flex;
    gap: 12px;
}

.search-field {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f5f7fb;
    border: 1px solid #e4e9f1;
    border-radius: 6px;
    padding: 0 16px;
    min-height: 52px;
    color: #c49a45;
}

.search-field input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    color: #142b4a;
}

.search-button,
.book-button,
.book-flight-button {
    border: none;
    background: #142b4a;
    color: white;
    border-radius: 5px;
    padding: 13px 20px;
    cursor: pointer;
    font-weight: 700;
}

.filter-options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 22px;
}

.filter-options button {
    border: 1px solid #e1e7ef;
    background: white;
    color: #53657c;
    padding: 9px 16px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
}

.filter-options button.active {
    background: #142b4a;
    color: white;
    border-color: #142b4a;
}

.stats-section {
    max-width: 1180px;
    margin: 40px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.stat-item {
    background: white;
    padding: 22px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 18px rgba(17, 39, 72, .04);
}

.stat-item strong {
    display: block;
    font-size: 25px;
    color: #142b4a;
}

.stat-item span {
    display: block;
    color: #738197;
    font-size: 12px;
    margin-top: 3px;
}

.flights-section {
    max-width: 1180px;
    margin: 65px auto;
    padding: 0 20px;
    scroll-margin-top: 25px;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    margin-bottom: 30px;
    gap: 20px;
}

.section-heading h2 {
    font-size: 30px;
    margin: 10px 0;
    color: #142b4a;
}

.section-heading p {
    color: #758398;
    margin: 0;
}

.result-count {
    background: #eaf0f8;
    color: #142b4a;
    padding: 9px 15px;
    border-radius: 30px;
    white-space: nowrap;
    font-weight: 700;
}

.flight-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.flight-card {
    background: white;
    border-radius: 10px;
    padding: 23px;
    border: 1px solid #e9edf3;
    box-shadow: 0 5px 20px rgba(17, 39, 72, .04);
    transition: .2s;
}

.flight-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(17, 39, 72, .09);
}

.flight-card-top,
.flight-brand,
.flight-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.flight-brand {
    justify-content: flex-start;
    gap: 12px;
}

.plane-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    background: #edf2f9;
    color: #c49a45;
    border-radius: 8px;
    font-size: 19px;
}

.flight-brand strong,
.flight-brand span {
    display: block;
}

.flight-brand strong {
    color: #142b4a;
}

.flight-brand span {
    color: #8490a0;
    font-size: 12px;
    margin-top: 4px;
}

.flight-type {
    font-size: 10px;
    font-weight: 800;
    padding: 7px 10px;
    border-radius: 20px;
    text-transform: uppercase;
}

.flight-type.recurring {
    background: #e8f5ee;
    color: #258452;
}

.flight-type.dated {
    background: #fff3df;
    color: #a46d13;
}

.route-section {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    align-items: center;
    gap: 8px;
    padding: 28px 0;
}

.airport strong,
.airport span,
.airport small {
    display: block;
}

.airport strong {
    font-size: 27px;
    color: #142b4a;
}

.airport span {
    color: #738197;
    font-size: 12px;
    min-height: 34px;
    margin-top: 4px;
}

.airport small {
    font-size: 18px;
    font-weight: 800;
    color: #c49a45;
    margin-top: 5px;
}

.destination {
    text-align: right;
}

.route-line {
    display: flex;
    align-items: center;
    color: #c49a45;
    gap: 7px;
    justify-content: center;
}

.route-line span {
    height: 1px;
    background: #d9e0ea;
    flex: 1;
}

.flight-information {
    border-top: 1px solid #edf0f5;
    border-bottom: 1px solid #edf0f5;
    padding: 15px 0;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.flight-information div {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #738197;
    font-size: 11px;
}

.flight-information :deep(svg) {
    color: #c49a45;
}

.effective-dates {
    color: #8994a4;
    font-size: 11px;
    padding-top: 13px;
}

.flight-actions {
    gap: 10px;
    margin-top: 18px;
}

.details-button {
    border: 1px solid #dce3ed;
    background: white;
    color: #142b4a;
    border-radius: 5px;
    padding: 12px 15px;
    cursor: pointer;
    font-weight: 700;
}

.flight-actions .book-button {
    flex: 1;
}

.empty-state {
    background: white;
    padding: 65px 20px;
    border-radius: 10px;
    text-align: center;
}

.empty-icon {
    color: #c49a45;
    font-size: 38px;
}

.empty-state h3 {
    color: #142b4a;
}

.empty-state p {
    color: #8290a2;
}

.empty-state button {
    background: #142b4a;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
}

.information-section {
    max-width: 1140px;
    margin: 70px auto;
    padding: 30px;
    background: #142b4a;
    border-radius: 10px;
    color: white;
    display: flex;
    align-items: center;
    gap: 22px;
}

.information-icon {
    color: #c49a45;
    font-size: 37px;
}

.information-section div:nth-child(2) {
    flex: 1;
}

.information-section h3 {
    margin: 0 0 8px;
}

.information-section p {
    color: #c6d1df;
    line-height: 1.6;
    margin: 0;
    font-size: 13px;
}

.contact-button {
    margin: 0;
    white-space: nowrap;
}

.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(5, 18, 37, .75);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}

.details-modal {
    width: 100%;
    max-width: 650px;
    background: white;
    border-radius: 12px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header,
.modal-footer {
    padding: 23px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #edf0f5;
}

.modal-header h2 {
    margin: 7px 0 0;
    color: #142b4a;
}

.close-button {
    border: none;
    background: #f0f3f8;
    color: #142b4a;
    border-radius: 50%;
    width: 37px;
    height: 37px;
    cursor: pointer;
}

.modal-body {
    padding: 25px;
}

.modal-route {
    background: #f5f7fb;
    padding: 25px 15px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    color: #c49a45;
}

.modal-route div {
    flex: 1;
}

.modal-route strong,
.modal-route span,
.modal-route b {
    display: block;
}

.modal-route strong {
    font-size: 27px;
    color: #142b4a;
}

.modal-route span {
    font-size: 12px;
    color: #738197;
    margin: 7px 0;
}

.modal-route b {
    color: #c49a45;
}

.detail-list {
    margin-top: 20px;
}

.detail-list div {
    padding: 13px 0;
    display: flex;
    justify-content: space-between;
    gap: 15px;
    border-bottom: 1px solid #edf0f5;
    font-size: 13px;
}

.detail-list span {
    color: #7b8798;
}

.detail-list strong {
    color: #142b4a;
    text-align: right;
}

.description-box {
    margin-top: 20px;
    background: #f7f8fb;
    padding: 17px;
    border-radius: 7px;
}

.description-box h4 {
    margin: 0 0 10px;
    color: #142b4a;
}

.description-box p {
    color: #718096;
    line-height: 1.6;
    white-space: pre-line;
}

.modal-footer {
    border-top: 1px solid #edf0f5;
    border-bottom: none;
    justify-content: flex-end;
    gap: 12px;
}

.page-footer {
    background: #0b1f3a;
    padding: 35px 20px;
    text-align: center;
    color: white;
}

.page-footer strong {
    color: #d2aa5c;
    letter-spacing: 2px;
}

.page-footer p {
    color: #c5d0df;
}

.page-footer span {
    font-size: 11px;
    color: #8d9bad;
}

@media(max-width: 768px) {
    .hero-section {
        min-height: 390px;
        padding: 50px 25px;
    }

    .hero-decoration {
        right: -30px;
        font-size: 120px;
    }

    .search-panel {
        padding: 20px;
    }

    .search-controls {
        flex-direction: column;
    }

    .search-button {
        min-height: 48px;
    }

    .stats-section {
        grid-template-columns: 1fr;
    }

    .flight-grid {
        grid-template-columns: 1fr;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .information-section {
        margin: 40px 20px;
        flex-direction: column;
        align-items: flex-start;
    }

    .contact-button {
        margin-top: 10px;
    }

    .flight-information {
        justify-content: flex-start;
    }
}

@media(max-width: 450px) {
    .flight-card {
        padding: 16px;
    }

    .flight-type {
        font-size: 9px;
    }

    .route-section {
        gap: 5px;
    }

    .airport strong {
        font-size: 22px;
    }

    .airport span {
        font-size: 10px;
    }

    .flight-actions {
        flex-direction: column;
    }

    .flight-actions button {
        width: 100%;
    }

    .modal-footer {
        flex-direction: column;
    }

    .modal-footer button {
        width: 100%;
    }
}
</style>
