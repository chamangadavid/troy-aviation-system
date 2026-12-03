
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import {
    Bar, Line, Doughnut
} from 'vue-chartjs'

import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    ArcElement,
    Filler,
} from 'chart.js'

import Swal from 'sweetalert2'

import {
    FileExcelOutlined,
    FilePdfOutlined,
    ReloadOutlined,
    CalendarOutlined,
    BookOutlined,
    CheckCircleOutlined,
    ClockCircleOutlined,
    CloseCircleOutlined,
    TeamOutlined,
    PlusOutlined,
    DashboardOutlined,
    FilterOutlined,
    PrinterOutlined,
} from '@ant-design/icons-vue'

ChartJS.register(
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    ArcElement,
    Filler
)

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    statistics: {
        type: Object,
        default: () => ({}),
    },

    charts: {
        type: Object,
        default: () => ({
            monthly_bookings: [],
            booking_status: [],
            aircraft_categories: [],
            revenue_by_currency: [],
        }),
    },

    recentBookings: {
        type: Array,
        default: () => [],
    },

    filters: {
        type: Object,
        default: () => ({
            start_date: '',
            end_date: '',
            status: 'all',
        }),
    },
})

/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/

const startDate = ref(props.filters.start_date)
const endDate = ref(props.filters.end_date)
const selectedStatus = ref(props.filters.status || 'all')

const applyFilters = () => {
    if (startDate.value && endDate.value &&
        startDate.value > endDate.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Date Range',
            text: 'The start date cannot be after the end date.',
            confirmButtonColor: '#142B4A',
        })
        return
    }

    router.get(
        route('troy-aviation.report.index'),
        {
            start_date: startDate.value,
            end_date: endDate.value,
            status: selectedStatus.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    )
}

const resetFilters = () => {
    startDate.value = ''
    endDate.value = ''
    selectedStatus.value = 'all'

    router.get(route('troy-aviation.report.index'))
}

/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

const stats = computed(() => [
    {
        title: 'Total Bookings',
        value: props.statistics.total_bookings ?? 0,
        icon: BookOutlined,
        color: 'blue',
        description: 'All bookings in period',
    },
    {
        title: 'Pending Bookings',
        value: props.statistics.pending_bookings ?? 0,
        icon: ClockCircleOutlined,
        color: 'orange',
        description: 'Awaiting confirmation',
    },
    {
        title: 'Confirmed Bookings',
        value: props.statistics.confirmed_bookings ?? 0,
        icon: CheckCircleOutlined,
        color: 'green',
        description: 'Successfully confirmed',
    },
    {
        title: 'Completed Bookings',
        value: props.statistics.completed_bookings ?? 0,
        icon: DashboardOutlined,
        color: 'purple',
        description: 'Completed services',
    },
    {
        title: 'Total Aircraft',
        value: props.statistics.total_aircraft ?? 0,
        icon: DashboardOutlined,
        color: 'blue',
        description: 'Registered fleet',
    },
    {
        title: 'Total Clients',
        value: props.statistics.total_clients ?? 0,
        icon: TeamOutlined,
        color: 'teal',
        description: 'Unique booking customers',
    },
])

/*
|--------------------------------------------------------------------------
| MONTHLY BOOKINGS LINE CHART
|--------------------------------------------------------------------------
*/

const monthlyChart = computed(() => ({
    labels: props.charts.monthly_bookings?.map(
        item => item.month
    ) || [],

    datasets: [
        {
            label: 'Bookings',
            data: props.charts.monthly_bookings?.map(
                item => item.total
            ) || [],

            borderColor: '#D4AF37',
            backgroundColor: 'rgba(212,175,55,.12)',
            pointBackgroundColor: '#142B4A',
            pointBorderColor: '#D4AF37',
            fill: true,
            tension: 0.4,
        },
    ],
}))

const lineOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: { precision: 0 },
        },
    },
}

/*
|--------------------------------------------------------------------------
| BOOKING STATUS DOUGHNUT
|--------------------------------------------------------------------------
*/

const statusChart = computed(() => ({
    labels: props.charts.booking_status?.map(
        item => item.label
    ) || [],

    datasets: [{
        data: props.charts.booking_status?.map(
            item => item.value
        ) || [],

        backgroundColor: [
            '#E5A43A',
            '#3985D6',
            '#269C72',
            '#D95D5D',
        ],

        borderWidth: 0,
    }],
}))

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '70%',
    plugins: {
        legend: {
            position: 'bottom',
        },
    },
}

/*
|--------------------------------------------------------------------------
| AIRCRAFT CATEGORY BAR CHART
|--------------------------------------------------------------------------
*/

const aircraftChart = computed(() => ({
    labels: props.charts.aircraft_categories?.map(
        item => item.category
    ) || [],

    datasets: [{
        label: 'Aircraft',
        data: props.charts.aircraft_categories?.map(
            item => item.total
        ) || [],

        backgroundColor: '#142B4A',
        borderRadius: 6,
    }],
}))

const barOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: { precision: 0 },
        },
    },
}

/*
|--------------------------------------------------------------------------
| REVENUE
|--------------------------------------------------------------------------
*/

const revenueList = computed(() =>
    props.charts.revenue_by_currency || []
)

/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

const formatMoney = (amount, currency) => {
    if (amount === null || amount === undefined) return 'N/A'

    return new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(Number(amount)) + ' ' + (currency || '')
}

const statusClass = (status) => {
    return {
        pending: 'status-pending',
        confirmed: 'status-confirmed',
        completed: 'status-completed',
        cancelled: 'status-cancelled',
    }[status?.toLowerCase()] || 'status-default'
}

const exportReport = (type) => {
    const url = type === 'excel'
        ? route('troy-aviation.report.export.excel')
        : route('troy-aviation.report.export.pdf')

    window.location.href = url + '?' + new URLSearchParams({
        start_date: startDate.value || '',
        end_date: endDate.value || '',
        status: selectedStatus.value || 'all',
    }).toString()
}
</script>

<template>
    <Head title="Aviation Reports" />

    <MyTroyAviationLayout>
        <div class="report-page">

            <!-- HEADER -->

            <div class="report-header">
                <div>
                    <span class="eyebrow">TROY AVIATION / ANALYTICS</span>
                    <h1>Reports & Analytics</h1>
                    <p>
                        Monitor bookings, fleet performance,
                        clients and financial activity.
                    </p>
                </div>

                <div class="header-actions">
                    <button class="export-btn excel-btn"
                        @click="exportReport('excel')">
                        <FileExcelOutlined />
                        Export Excel
                    </button>

                    <button class="export-btn pdf-btn"
                        @click="exportReport('pdf')">
                        <FilePdfOutlined />
                        Export PDF
                    </button>
                </div>
            </div>

            <!-- FILTERS -->

            <div class="filter-card">
                <div class="filter-title">
                    <FilterOutlined />
                    <strong>Report Filters</strong>
                </div>

                <div class="filter-grid">
                    <div class="filter-field">
                        <label>Start Date</label>
                        <input type="date" v-model="startDate">
                    </div>

                    <div class="filter-field">
                        <label>End Date</label>
                        <input type="date" v-model="endDate">
                    </div>

                    <div class="filter-field">
                        <label>Booking Status</label>
                        <select v-model="selectedStatus">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button class="apply-btn" @click="applyFilters">
                            Apply Filters
                        </button>

                        <button class="reset-btn" @click="resetFilters">
                            <ReloadOutlined />
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- STATISTICS -->

            <div class="stats-grid">
                <div v-for="stat in stats"
                    :key="stat.title"
                    class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon" :class="stat.color">
                            <component :is="stat.icon" />
                        </div>
                    </div>

                    <h3>{{ stat.title }}</h3>

                    <div class="stat-value">
                        {{ Number(stat.value).toLocaleString() }}
                    </div>

                    <p>{{ stat.description }}</p>
                </div>
            </div>

            <!-- CHARTS ROW 1 -->

            <div class="charts-grid">

                <div class="chart-card large-chart">
                    <div class="card-heading">
                        <div>
                            <h2>Booking Performance</h2>
                            <p>Monthly booking activity</p>
                        </div>
                        <span class="chart-label">BOOKINGS</span>
                    </div>

                    <div class="chart-container">
                        <Line
                            :data="monthlyChart"
                            :options="lineOptions"
                        />
                    </div>
                </div>

                <div class="chart-card">
                    <div class="card-heading">
                        <div>
                            <h2>Booking Status</h2>
                            <p>Distribution by status</p>
                        </div>
                    </div>

                    <div class="chart-container doughnut-container">
                        <Doughnut
                            :data="statusChart"
                            :options="doughnutOptions"
                        />
                    </div>
                </div>

            </div>

            <!-- CHARTS ROW 2 -->

            <div class="charts-grid second-row">

                <div class="chart-card">
                    <div class="card-heading">
                        <div>
                            <h2>Fleet Categories</h2>
                            <p>Aircraft distribution</p>
                        </div>
                    </div>

                    <div class="chart-container">
                        <Bar
                            :data="aircraftChart"
                            :options="barOptions"
                        />
                    </div>
                </div>

                <div class="chart-card revenue-card">
                    <div class="card-heading">
                        <div>
                            <h2>Revenue Overview</h2>
                            <p>Confirmed and completed quotations</p>
                        </div>
                    </div>

                    <div v-if="revenueList.length" class="revenue-list">
                        <div v-for="item in revenueList"
                            :key="item.currency"
                            class="revenue-item">

                            <div>
                                <span class="revenue-currency">
                                    {{ item.currency }}
                                </span>
                                <p>Quotation Revenue</p>
                            </div>

                            <strong>
                                {{ formatMoney(item.total, item.currency) }}
                            </strong>
                        </div>
                    </div>

                    <div v-else class="empty-state">
                        No quotation revenue available for this period.
                    </div>
                </div>

            </div>

            <!-- AIRCRAFT SUMMARY -->

            <div class="fleet-summary">
                <div class="fleet-heading">
                    <div>
                        <h2>Fleet Overview</h2>
                        <p>Current aircraft operational status</p>
                    </div>
                    <DashboardOutlined />
                </div>

                <div class="fleet-grid">
                    <div>
                        <span>Total Aircraft</span>
                        <strong>{{ statistics.total_aircraft ?? 0 }}</strong>
                    </div>

                    <div>
                        <span>Active Aircraft</span>
                        <strong class="green-text">
                            {{ statistics.active_aircraft ?? 0 }}
                        </strong>
                    </div>

                    <div>
                        <span>Under Maintenance</span>
                        <strong class="orange-text">
                            {{ statistics.maintenance_aircraft ?? 0 }}
                        </strong>
                    </div>

                    <div>
                        <span>Inactive Aircraft</span>
                        <strong>
                            {{ statistics.inactive_aircraft ?? 0 }}
                        </strong>
                    </div>
                </div>
            </div>

            <!-- RECENT BOOKINGS -->

            <div class="table-card">
                <div class="table-heading">
                    <div>
                        <h2>Recent Bookings</h2>
                        <p>Latest customer booking activity</p>
                    </div>

                    <span class="record-count">
                        {{ recentBookings.length }} Records
                    </span>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking Reference</th>
                                <th>Customer</th>
                                <th>Aircraft</th>
                                <th>Route</th>
                                <th>Departure</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="booking in recentBookings"
                                :key="booking.id">

                                <td class="reference">
                                    {{ booking.booking_number }}
                                </td>

                                <td>
                                    <strong>{{ booking.customer_name }}</strong>
                                    <small>{{ booking.email }}</small>
                                </td>

                                <td>{{ booking.aircraft || 'Not specified' }}</td>

                                <td>
                                    {{ booking.departure_location || '-' }}
                                    <span class="route-arrow">→</span>
                                    {{ booking.destination_location || '-' }}
                                </td>

                                <td>{{ booking.departure_date
                                    ? new Date(booking.departure_date)
                                        .toLocaleDateString('en-GB')
                                    : '-' }}</td>

                                <td>
                                    {{ formatMoney(booking.amount, booking.currency) }}
                                </td>

                                <td>
                                    <span class="status-badge"
                                        :class="statusClass(booking.status)">
                                        {{ booking.status }}
                                    </span>
                                </td>
                            </tr>

                            <tr v-if="!recentBookings.length">
                                <td colspan="7" class="empty-table">
                                    No bookings found for the selected filters.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- FOOTER -->

            <div class="report-footer">
                <span>TROY AVIATION | REPORTING & ANALYTICS</span>
                <span>Generated {{ new Date().toLocaleDateString('en-GB') }}</span>
            </div>

        </div>
    </MyTroyAviationLayout>
</template>

<style scoped>
.report-page {
    padding: 15px;
    width: 100%;
    color: #263445;
}

.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.eyebrow {
    color: #b28b1e;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.report-header h1 {
    color: #142b4a;
    font-size: 28px;
    font-weight: 850;
    margin: 8px 0;
}

.report-header p,
.card-heading p,
.table-heading p,
.fleet-heading p {
    color: #8491a3;
    font-size: 12px;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.export-btn {
    padding: 11px 17px;
    border: none;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 750;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

.excel-btn {
    background: #e5f4ec;
    color: #16804c;
}

.pdf-btn {
    background: #fcebea;
    color: #bd4242;
}

.filter-card,
.chart-card,
.table-card,
.fleet-summary {
    background: white;
    border: 1px solid #e8edf3;
    border-radius: 9px;
    box-shadow: 0 4px 18px rgba(20,43,74,.035);
}

.filter-card {
    padding: 20px;
    margin-bottom: 22px;
}

.filter-title {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #142b4a;
    font-size: 13px;
    margin-bottom: 18px;
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    align-items: end;
}

.filter-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.filter-field label {
    font-size: 11px;
    font-weight: 750;
    color: #64748b;
}

.filter-field input,
.filter-field select {
    width: 100%;
    height: 42px;
    border: 1px solid #e0e6ee;
    border-radius: 5px;
    padding: 0 11px;
    font-size: 12px;
    outline: none;
    background: white;
}

.filter-field input:focus,
.filter-field select:focus {
    border-color: #d4af37;
}

.filter-actions {
    display: flex;
    gap: 8px;
}

.apply-btn,
.reset-btn {
    height: 42px;
    padding: 0 15px;
    border: none;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 750;
    cursor: pointer;
}

.apply-btn {
    background: #142b4a;
    color: white;
}

.reset-btn {
    background: #f0f3f7;
    color: #475569;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 22px;
}

.stat-card {
    padding: 20px;
    background: white;
    border: 1px solid #e8edf3;
    border-radius: 8px;
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 7px;
    display: grid;
    place-items: center;
    font-size: 19px;
}

.stat-icon.blue { background: #e9f1fc; color: #3985d6; }
.stat-icon.orange { background: #fff2df; color: #d28a25; }
.stat-icon.green { background: #e6f6ed; color: #269c72; }
.stat-icon.purple { background: #f0eafa; color: #8560c6; }
.stat-icon.teal { background: #e3f6f4; color: #269c96; }

.stat-card h3 {
    color: #64748b;
    font-size: 12px;
    font-weight: 650;
    margin: 17px 0 7px;
}

.stat-value {
    color: #142b4a;
    font-size: 27px;
    font-weight: 850;
}

.stat-card p {
    color: #9aa5b3;
    font-size: 10px;
    margin: 6px 0 0;
}

.charts-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 18px;
    margin-bottom: 20px;
}

.second-row {
    grid-template-columns: 1fr 1fr;
}

.chart-card {
    padding: 22px;
    min-width: 0;
}

.card-heading,
.table-heading,
.fleet-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 15px;
}

.card-heading h2,
.table-heading h2,
.fleet-heading h2 {
    color: #142b4a;
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 5px;
}

.chart-label {
    background: #edf3f9;
    color: #42617e;
    padding: 7px 10px;
    border-radius: 4px;
    font-size: 9px;
    font-weight: 800;
}

.chart-container {
    position: relative;
    height: 280px;
}

.doughnut-container {
    height: 280px;
}

.revenue-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.revenue-item {
    padding: 17px;
    background: #f6f8fb;
    border-radius: 6px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.revenue-currency {
    color: #142b4a;
    font-weight: 850;
    font-size: 16px;
}

.revenue-item p {
    color: #8995a5;
    font-size: 11px;
    margin: 5px 0 0;
}

.revenue-item strong {
    color: #269c72;
    font-size: 15px;
}

.empty-state,
.empty-table {
    padding: 45px 15px;
    text-align: center;
    color: #94a3b8;
    font-size: 12px;
}

.fleet-summary {
    padding: 23px;
    margin-bottom: 22px;
}

.fleet-heading > .anticon {
    color: #d4af37;
    font-size: 23px;
}

.fleet-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.fleet-grid > div {
    background: #f6f8fb;
    padding: 17px;
    border-radius: 6px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.fleet-grid span {
    font-size: 11px;
    color: #8491a3;
}

.fleet-grid strong {
    color: #142b4a;
    font-size: 23px;
    font-weight: 850;
}

.green-text { color: #269c72 !important; }
.orange-text { color: #d28a25 !important; }

.table-card {
    overflow: hidden;
    margin-bottom: 20px;
}

.table-heading {
    padding: 22px;
    margin: 0;
}

.record-count {
    padding: 7px 11px;
    background: #edf3f9;
    color: #42617e;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 800;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

thead {
    background: #f5f7fa;
}

th {
    padding: 14px;
    text-align: left;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    white-space: nowrap;
}

td {
    padding: 15px 14px;
    border-top: 1px solid #edf0f4;
    font-size: 11px;
    color: #526174;
    white-space: nowrap;
}

td strong {
    display: block;
    color: #263c56;
}

td small {
    display: block;
    margin-top: 5px;
    color: #98a3b1;
}

.reference {
    color: #142b4a;
    font-weight: 800;
}

.route-arrow {
    color: #d4af37;
    padding: 0 5px;
}

.status-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    text-transform: capitalize;
}

.status-pending { background: #fff2df; color: #b7791f; }
.status-confirmed { background: #e7f0fc; color: #3478bd; }
.status-completed { background: #e5f5eb; color: #16804c; }
.status-cancelled { background: #fceaea; color: #bd4242; }
.status-default { background: #edf0f4; color: #64748b; }

.report-footer {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    color: #9aa5b3;
    font-size: 9px;
    letter-spacing: 1px;
}

@media(max-width: 1000px) {
    .filter-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .charts-grid,
    .second-row {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .report-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions {
        width: 100%;
    }

    .export-btn {
        flex: 1;
        justify-content: center;
    }

    .filter-grid,
    .stats-grid,
    .fleet-grid {
        grid-template-columns: 1fr;
    }

    .report-footer {
        flex-direction: column;
        gap: 8px;
    }
}
</style>
