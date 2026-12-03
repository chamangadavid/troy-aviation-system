<!-- resources/js/Components/AdminDashboardTroyAviation.vue -->
<script setup>
import { ref, computed } from "vue";
import { Link } from "@inertiajs/vue3";


import {
    DashboardOutlined,
    ShoppingOutlined,
    ShoppingCartOutlined,
    UserOutlined,
    LogoutOutlined,
    TeamOutlined,
    AppstoreOutlined,
    BarChartOutlined,
    SettingOutlined,
    FileTextOutlined,
    MenuOutlined,
    CloseOutlined,
    SearchOutlined,
    PlusOutlined,
    MoreOutlined,
    DownloadOutlined,
    EyeOutlined,
    ArrowUpOutlined,
    DollarOutlined,
    CheckCircleOutlined,
    ClockCircleOutlined,
    FolderOpenOutlined,
    PhoneOutlined,
    PictureOutlined,
    RocketOutlined,
    EnvironmentOutlined,
    ScheduleOutlined,
} from "@ant-design/icons-vue";

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/
// const props = defineProps({
//     auth: {
//         type: Object,
//         default: () => ({}),
//     },

//     stats: {
//         type: Object,
//         default: () => ({}),
//     },

//     charts: {
//         type: Object,
//         default: () => ({}),
//     },

//     bookings: {
//         type: Array,
//         default: () => [],
//     },

//     aircrafts: {
//         type: Array,
//         default: () => [],
//     },

//     reports: {
//         type: Array,
//         default: () => [],
//     },
// });


const props = defineProps({
    auth: {
        type: Object,
        default: () => ({}),
    },

    stats: {
        type: Object,
        default: () => ({}),
    },

    charts: {
        type: Object,
        default: () => ({}),
    },

    // Real booking records from Laravel
    bookings: {
        type: Array,
        default: () => [],
    },

    // Real aircraft records from Laravel
    aircrafts: {
        type: Array,
        default: () => [],
    },

    reports: {
        type: Array,
        default: () => [],
    },
});

/*
|--------------------------------------------------------------------------
| SIDEBAR
|--------------------------------------------------------------------------
*/
const sidebarOpen = ref(false);

/*
|--------------------------------------------------------------------------
| DROPDOWN
|--------------------------------------------------------------------------
*/
const openDropdown = ref(null);

const toggleDropdown = (label) => {
    openDropdown.value =
        openDropdown.value === label ? null : label;
};

const closeDropdown = () => {
    openDropdown.value = null;
};

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/
const search = ref("");

/*
|--------------------------------------------------------------------------
| NAVIGATION
|--------------------------------------------------------------------------
*/
const navigation = [
    {
        label: "Dashboard",
        href: "/dashboard",
        icon: DashboardOutlined,
    },

    /* ------------------------------------------------------------------
     | ABOUT US
     ------------------------------------------------------------------ */
    {
        label: "About Us",
        icon: TeamOutlined,
        children: [
            {
                label: "About Us",
                href: "/troy-aviation/about",
            },
            {
                label: "Our Team",
                href: "/troy-aviation/team",
            },
            {
                label: "Our Partners",
                href: "/troy-aviation/partners",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | FLEET
     ------------------------------------------------------------------ */
    {
        label: "Fleet",
        icon: AppstoreOutlined,
        children: [
            {
                label: "All Aircraft",
                href: "/troy-aviation/aircraft",
            },
            // {
            //     label: "Commercial Flights",
            //     href: "/troy-aviation/commercial-flight",
            // },
            // {
            //     label: "Cargo Aircraft",
            //     href: "/troy-aviation/cargo",
            // },

        ],
    },

    /* ------------------------------------------------------------------
     | BOOKINGS
     ------------------------------------------------------------------ */
    {
        label: "Bookings",
        icon: ScheduleOutlined,
        children: [
            {
                label: "All Bookings",
                href: "/troy-aviation/bookings",
            },
            {
                label: "Charter Requests",
                href: "/troy-aviation/charters",
            },
            {
                label: "Flight Schedule",
                href: "/troy-aviation/schedule",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | SOCIAL MEDIA / CONTENT
     ------------------------------------------------------------------ */
    {
        label: "Content",
        icon: TeamOutlined,
        children: [
            {
                label: "Latest News",
                href: "/troy-aviation/latest-news",
            },
            {
                label: "Latest Events",
                href: "/troy-aviation/events",
            },
            {
                label: "FAQs",
                href: "/troy-aviation/latest-faqs",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | GALLERY
     ------------------------------------------------------------------ */
    {
        label: "Gallery",
        icon: PictureOutlined,
        children: [
            {
                label: "Gallery",
                href: "/troy-aviation/all-gallery",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | DOCUMENTS
     ------------------------------------------------------------------ */
    {
        label: "Documents",
        icon: FolderOpenOutlined,
        children: [
            {
                label: "Documents",
                href: "/troy-aviation/all-documents",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | CONTACTS
     ------------------------------------------------------------------ */
    {
        label: "Contacts",
        icon: PhoneOutlined,
        children: [
            {
                label: "Contact Enquiries",
                href: "/troy-aviation/all-contacts",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | REPORTS
     ------------------------------------------------------------------ */
    {
        label: "Reports",
        icon: BarChartOutlined,
        children: [
            {
                label: "Reports",
                href: "/troy-aviation/all-reports",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | USERS
     ------------------------------------------------------------------ */
    {
        label: "Users",
        icon: UserOutlined,
        children: [
            {
                label: "All Users",
                href: "/troy-aviation/users",
            },
            {
                label: "Roles & Permissions",
                href: "/troy-aviation/users/roles",
            },
        ],
    },

    /* ------------------------------------------------------------------
     | SETTINGS
     ------------------------------------------------------------------ */
    {
        label: "Settings",
        icon: SettingOutlined,
        children: [
            {
                label: "General Settings",
                href: "/troy-aviation/settings",
            },
        ],
    },
];

/*
|--------------------------------------------------------------------------
| RECENT BOOKINGS (was: orders)
|--------------------------------------------------------------------------
*/
const displayedOrders = computed(() => {
    const source = Array.isArray(props.bookings)
        ? props.bookings
        : [];

    if (!search.value.trim()) {
        return source;
    }

    const term = search.value.toLowerCase().trim();

    return source.filter((booking) => {
        return (
            String(booking.id ?? "")
                .toLowerCase()
                .includes(term) ||

            String(booking.booking_number ?? "")
                .toLowerCase()
                .includes(term) ||

            String(booking.customer_name ?? "")
                .toLowerCase()
                .includes(term) ||

            String(booking.email ?? "")
                .toLowerCase()
                .includes(term) ||

            String(booking.aircraft ?? "")
                .toLowerCase()
                .includes(term) ||

            String(booking.status ?? "")
                .toLowerCase()
                .includes(term)
        );
    });
});

// const displayedOrders = computed(() => {
//     const source = props.orders || [];

//     if (!search.value.trim()) {
//         return source;
//     }

//     const term = search.value.toLowerCase();

//     return source.filter((order) => {
//         return (
//             String(order.id ?? "").toLowerCase().includes(term) ||
//             String(order.booking_number ?? order.order_number ?? "")
//                 .toLowerCase()
//                 .includes(term) ||
//             String(order.customer_name ?? "")
//                 .toLowerCase()
//                 .includes(term) ||
//             String(order.aircraft ?? order.aircraft_name ?? "")
//                 .toLowerCase()
//                 .includes(term) ||
//             String(order.status ?? "")
//                 .toLowerCase()
//                 .includes(term)
//         );
//     });
// });

/*
|--------------------------------------------------------------------------
| AIRCRAFT FEED (was: product feed)
|--------------------------------------------------------------------------
*/
const displayedProducts = computed(() => {
    const source = Array.isArray(props.aircrafts)
        ? props.aircrafts
        : [];

    if (!search.value.trim()) {
        return source;
    }

    const term = search.value.toLowerCase().trim();

    return source.filter((aircraft) => {
        return (
            String(aircraft.name ?? "")
                .toLowerCase()
                .includes(term) ||

            String(aircraft.manufacturer ?? "")
                .toLowerCase()
                .includes(term) ||

            String(aircraft.model ?? "")
                .toLowerCase()
                .includes(term) ||

            String(aircraft.registration ?? "")
                .toLowerCase()
                .includes(term) ||

            String(aircraft.category ?? "")
                .toLowerCase()
                .includes(term) ||

            String(aircraft.home_base ?? "")
                .toLowerCase()
                .includes(term)
        );
    });
});

// const displayedProducts = computed(() => {
//     const source = Array.isArray(props.products) ? props.products : [];

//     if (!search.value.trim()) {
//         return source;
//     }

//     const term = search.value.toLowerCase().trim();

//     return source.filter((aircraft) => {
//         return (
//             String(aircraft.name ?? "")
//                 .toLowerCase()
//                 .includes(term) ||
//             String(aircraft.registration ?? "")
//                 .toLowerCase()
//                 .includes(term) ||
//             String(aircraft.category ?? "")
//                 .toLowerCase()
//                 .includes(term)
//         );
//     });
// });

const feedIcon = (icon) => {
    const icons = {
        order: ShoppingCartOutlined,
        booking: ShoppingCartOutlined,
        customer: UserOutlined,
        aircraft: RocketOutlined,
        product: RocketOutlined,
        completed: CheckCircleOutlined,
        payment: DollarOutlined,
    };

    return icons[icon] || FileTextOutlined;
};

/*
|--------------------------------------------------------------------------
| REPORTS
|--------------------------------------------------------------------------
*/
const displayedReports = computed(() => props.reports || []);

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/
const totalOrders = computed(() =>
    Number(props.stats?.total_orders ?? props.stats?.total_bookings ?? 0)
);

const pendingOrders = computed(() =>
    Number(
        props.stats?.pending_orders ?? props.stats?.pending_bookings ?? 0
    )
);

const completedOrders = computed(() =>
    Number(
        props.stats?.completed_orders ?? props.stats?.completed_bookings ?? 0
    )
);

// const revenue = computed(() =>
//     Number(props.stats?.total_revenue ?? 0)
// );

// const customers = computed(() =>
//     Number(
//         props.stats?.total_customers ?? props.stats?.total_clients ?? 0
//     )
// );

const products = computed(() =>
    Number(
        props.stats?.products ?? props.stats?.total_aircraft ?? 0
    )
);

/*
|--------------------------------------------------------------------------
| FORMAT MONEY
|--------------------------------------------------------------------------
*/
const formatMoney = (amount) => {
    return new Intl.NumberFormat("en-US", {
        style: "currency",
        currency: "USD",
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount);
};

/*
|--------------------------------------------------------------------------
| AIRCRAFT PRICE HELPER
|--------------------------------------------------------------------------
*/
const productPrice = (aircraft) => {
    if (
        aircraft.sale_price !== null &&
        aircraft.sale_price !== undefined &&
        Number(aircraft.sale_price) < Number(aircraft.price ?? 0)
    ) {
        return aircraft.sale_price;
    }

    return aircraft.price ?? aircraft.hourly_rate ?? 0;
};

/*
|--------------------------------------------------------------------------
| AVAILABILITY HELPER
|--------------------------------------------------------------------------
*/
const availabilityClass = (aircraft) => {
    const status = String(
        aircraft.availability_status ?? aircraft.status ?? ""
    ).toLowerCase();

    if (status.includes("maintenance")) return "stock-out";
    if (status.includes("flight") || status.includes("booked"))
        return "stock-low";
    if (status.includes("available")) return "stock-good";

    // fallback: use stock thresholds if provided
    const qty = Number(aircraft.stock_quantity ?? aircraft.seats ?? 0);
    if (qty <= 0) return "stock-out";
    if (qty <= Number(aircraft.low_stock_threshold ?? 5))
        return "stock-low";
    return "stock-good";
};

const availabilityLabel = (aircraft) => {
    if (aircraft.availability_status) return aircraft.availability_status;

    const status = String(aircraft.status ?? "").toLowerCase();
    if (status) return aircraft.status;

    return "Available";
};

/*
|--------------------------------------------------------------------------
| CLOSE MOBILE SIDEBAR
|--------------------------------------------------------------------------
*/
const closeSidebar = () => {
    sidebarOpen.value = false;
    openDropdown.value = null;
};



const currentUser = computed(() => props.auth?.user ?? {});

const currentUserName = computed(() =>
    currentUser.value.name || 'Dashboard User'
);

const currentUserEmail = computed(() =>
    currentUser.value.email || ''
);

const currentUserRole = computed(() => {
    const roles = props.auth?.roles || [];
    return roles.length ? roles.join(', ') : 'User';
});

const userInitials = computed(() => {
    return currentUserName.value
        .split(' ')
        .filter(Boolean)
        .map(word => word[0])
        .join('')
        .substring(0, 2)
        .toUpperCase();
});


const totalBookings = computed(
    () => props.stats?.total_bookings ?? 0
);

const revenue = computed(
    () => props.stats?.total_revenue ?? 0
);

const customers = computed(
    () => props.stats?.total_clients ?? 0
);

const totalAircrafts = computed(
    () => props.stats?.total_aircraft ?? 0
);

/*
|--------------------------------------------------------------------------
| AIRCRAFT IMAGE
|--------------------------------------------------------------------------
*/

const aircraftImage = (aircraft) => {
    const image = aircraft.image_url || aircraft.image;

    if (!image) {
        return null;
    }

    // Already an absolute URL
    if (/^https?:\/\//i.test(image)) {
        return image;
    }

    // Already a root-relative URL
    if (image.startsWith('/')) {
        return image;
    }

    // Stored relative path
    return `/storage/${image.replace(/^storage\//, '')}`;
};

</script>

<template>
    <div class="admin-dashboard">

        <!-- =========================================================
             MOBILE OVERLAY
        ========================================================== -->
        <transition name="fade">
            <div v-if="sidebarOpen" class="sidebar-overlay" @click="closeSidebar"></div>
        </transition>

        <!-- =========================================================
             SIDEBAR
        ========================================================== -->
        <aside class="admin-sidebar" :class="{ 'sidebar-mobile-open': sidebarOpen }">
            <!-- =====================================================
                 LOGO
            ====================================================== -->
            <div class="sidebar-brand">
                <Link href="/" class="admin-logo">
                    <img src="/assets/aaib.png" alt="Troy Aviation" class="logo-image" />

                    <span class="logo-text">
                        <span class="logo-main">TROY</span>
                        <small class="logo-asara">AVIATION</small>
                    </span>
                </Link>

                <button class="mobile-close" @click="closeSidebar">
                    <CloseOutlined />
                </button>
            </div>

            <!-- =====================================================
                 NAVIGATION
            ====================================================== -->
            <nav class="sidebar-navigation">
                <p class="nav-heading">MAIN MENU</p>

                <div v-for="item in navigation" :key="item.label" class="nav-item">
                    <!-- NORMAL LINK -->
                    <Link v-if="!item.children" :href="item.href" class="sidebar-link"
                        :class="{ active: item.label === 'Dashboard' }" @click="closeSidebar">
                        <component :is="item.icon" class="sidebar-icon" />
                        <span>{{ item.label }}</span>
                    </Link>

                    <!-- DROPDOWN BUTTON -->
                    <button v-else type="button" class="sidebar-link sidebar-dropdown-trigger" :class="{
                        'dropdown-open': openDropdown === item.label,
                    }" @click="toggleDropdown(item.label)">
                        <component :is="item.icon" class="sidebar-icon" />

                        <span class="sidebar-link-text">
                            {{ item.label }}
                        </span>

                        <ArrowUpOutlined class="dropdown-arrow" :class="{
                            rotated: openDropdown === item.label,
                        }" />
                    </button>

                    <!-- DROPDOWN CHILDREN -->
                    <transition name="sidebar-dropdown">
                        <div v-if="
                            item.children &&
                            openDropdown === item.label
                        " class="sidebar-submenu">
                            <Link v-for="child in item.children" :key="child.label" :href="child.href"
                                class="sidebar-submenu-link" @click="closeSidebar">
                                {{ child.label }}
                            </Link>
                        </div>
                    </transition>
                </div>
            </nav>

            <!-- =====================================================
                 SIDEBAR BOTTOM
            ====================================================== -->
            <div class="sidebar-bottom">
                <div class="store-status">
                    <div class="status-ring">
                        <CheckCircleOutlined />
                    </div>

                    <div>
                        <strong>Fleet Active</strong>
                        <small>Troy Aviation Operations</small>
                    </div>
                </div>
            </div>
        </aside>

        <!-- =========================================================
             MAIN CONTENT
        ========================================================== -->
        <main class="admin-main">

            <!-- =====================================================
                 TOP HEADER
            ====================================================== -->
            <header class="dashboard-header">
                <button class="mobile-menu-button" @click="sidebarOpen = true">
                    <MenuOutlined />
                </button>

                <div class="dashboard-title">
                    <h1>Dashboard</h1>
                    <p>
                        Here's what's happening across Troy Aviation
                        today.
                    </p>
                </div>

                <div class="header-actions">
                    <!-- SEARCH -->
                    <div class="dashboard-search">
                        <SearchOutlined />
                        <input v-model="search" type="text" placeholder="Search anything" />
                        <span class="search-shortcut">⌘</span>
                        <span class="search-shortcut">F</span>
                    </div>
                    
                    <!-- USER ACCOUNT DROPDOWN -->
                    <a-dropdown placement="bottomRight" trigger="click">
                        <button type="button" class="profile-account">
                            <span class="profile-avatar">
                                {{ userInitials }}
                            </span>

                            <span class="profile-user-details">
                                <strong>{{ currentUserName }}</strong>
                                <small>{{ currentUserRole }}</small>
                            </span>

                            <span class="profile-chevron">⌄</span>
                        </button>

                        <template #overlay>
                            <a-menu class="account-menu">

                                <div class="account-dropdown-header">
                                    <strong>{{ currentUserName }}</strong>
                                    <small>{{ currentUserEmail }}</small>
                                    <span>{{ currentUserRole }}</span>
                                </div>

                                <a-menu-divider />

                                <a-menu-item key="profile">
                                    <Link :href="route('profile.edit')" class="account-menu-link">
                                        <UserOutlined />
                                        <span>My Profile</span>
                                    </Link>
                                </a-menu-item>

                                <a-menu-item key="logout">
                                    <Link :href="route('logout')" method="post" as="button"
                                        class="account-menu-link logout-link">
                                        <LogoutOutlined />
                                        <span>Log Out</span>
                                    </Link>
                                </a-menu-item>

                            </a-menu>
                        </template>
                    </a-dropdown>

                    <!-- <a-dropdown placement="bottomRight" trigger="click">
                        <a-tooltip title="Account" placement="bottom">
                            <button
                                type="button"
                                class="profile-button"
                            >
                                <UserOutlined />
                            </button>
                        </a-tooltip>

                        <template #overlay>
                            <a-menu class="account-menu">
                                <a-menu-item key="profile">
                                    <Link
                                        :href="route('profile.edit')"
                                        class="account-menu-link"
                                    >
                                        <UserOutlined />
                                        <span>Profile</span>
                                    </Link>
                                </a-menu-item>

                                <a-menu-item key="logout">
                                    <Link
                                        :href="route('logout')"
                                        method="post"
                                        as="button"
                                        class="account-menu-link logout-link"
                                    >
                                        <LogoutOutlined />
                                        <span>Log Out</span>
                                    </Link>
                                </a-menu-item>
                            </a-menu>
                        </template>
                    </a-dropdown> -->
                </div>
            </header>

            <!-- =====================================================
                 CONTENT
            ====================================================== -->
            <div class="dashboard-content">

                <!-- =================================================
                     STATISTICS
                ================================================== -->
                <section class="stats-grid">
                    <!-- BOOKINGS -->
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <div class="stat-icon orders">
                                <ShoppingCartOutlined />
                            </div>
                            <span class="stat-growth positive">
                                <ArrowUpOutlined />
                                12.5%
                            </span>
                        </div>
                        <p>Total Bookings</p>
                        <h2>{{ totalOrders }}</h2>
                    </div>

                    <!-- REVENUE -->
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <div class="stat-icon revenue">
                                <DollarOutlined />
                            </div>
                            <span class="stat-growth positive">
                                <ArrowUpOutlined />
                                8.2%
                            </span>
                        </div>
                        <p>Total Revenue</p>
                        <h2>{{ formatMoney(revenue) }}</h2>
                    </div>

                    <!-- CLIENTS -->
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <div class="stat-icon customers">
                                <TeamOutlined />
                            </div>
                            <span class="stat-growth positive">
                                <ArrowUpOutlined />
                                5.8%
                            </span>
                        </div>
                        <p>Clients</p>
                        <h2>{{ customers }}</h2>
                    </div>

                    <!-- AIRCRAFT -->
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <div class="stat-icon products">
                                <RocketOutlined />
                            </div>
                            <span class="stat-growth"> </span>
                        </div>
                        <p>Aircraft</p>
                        <h2>{{ totalAircrafts }}</h2>
                    </div>
                </section>

                <!-- =================================================
                     BOOKINGS + AIRCRAFT
                ================================================== -->
                <section class="dashboard-two-column">

                    <!-- RECENT BOOKINGS -->
                    <div class="dashboard-panel orders-panel">
                        <div class="panel-header">
                            <div>
                                <h3>Recent Bookings</h3>
                                <p>
                                    Latest charter activity from
                                    Troy Aviation
                                </p>
                            </div>

                            <a-tooltip title="More options" placement="bottom">
                                <button class="panel-menu">
                                    <MoreOutlined />
                                </button>
                            </a-tooltip>
                        </div>

                        <div class="orders-grid">
                            <div v-if="displayedOrders.length === 0" class="dashboard-empty">
                                <ShoppingCartOutlined />
                                <span>
                                    No recent bookings found.
                                </span>
                            </div>

                            <div v-for="order in displayedOrders.slice(0, 4)" v-else :key="order.id" class="order-item">
                                <div class="order-product-icon">
                                    <ShoppingOutlined />
                                </div>

                                <div class="order-information">
                                    <strong>
                                        {{
                                            order.booking_number ||
                                            order.order_number ||
                                            `#${order.id}`
                                        }}
                                    </strong>

                                    <span>
                                        {{
                                            order.customer_name ||
                                            "Unknown Client"
                                        }}
                                    </span>

                                    <small>
                                        {{
                                            order.aircraft ||
                                            order.aircraft_name ||
                                            "Aircraft"
                                        }}
                                    </small>
                                </div>

                                <div class="order-status">
                                    <span class="status-badge" :class="String(order.status)
                                            .toLowerCase()
                                            .replace(' ', '-')
                                        ">
                                        {{ order.status }}
                                    </span>

                                    <strong>
                                        {{
                                            formatMoney(
                                                order.amount ||
                                                order.total ||
                                                0
                                            )
                                        }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        <div class="panel-footer">
                            <Link href="/troy-aviation/bookings">
                                View all bookings
                            </Link>
                        </div>
                    </div>

                    <!-- =========================================================
                         AIRCRAFT
                    ========================================================== -->
                    <div class="dashboard-panel products-panel">
                        <div class="panel-header">
                            <div>
                                <h3>Aircraft</h3>
                                <p>Recently added aircraft</p>
                            </div>

                            <div class="product-panel-actions">
                                <span class="product-count">
                                    {{ displayedProducts.length }}
                                </span>

                                <a-tooltip title="Add Aircraft" placement="bottom">
                                    <Link href="/troy-aviation/aircraft/create" class="product-add-button">
                                        <PlusOutlined />
                                    </Link>
                                </a-tooltip>
                            </div>
                        </div>

                        <!-- AIRCRAFT LIST -->
                        <div class="products-list">
                            <div v-if="displayedProducts.length === 0" class="product-empty">
                                <RocketOutlined />
                                <span>No aircraft found.</span>
                                <Link href="/troy-aviation/aircraft/create" class="empty-product-link">
                                    Add your first aircraft
                                </Link>
                            </div>

                            <Link v-for="aircraft in displayedProducts.slice(0, 4)" :key="aircraft.id"
                                :href="`/troy-aviation/aircraft/${aircraft.id}`" class="product-item product-item-link">

                                <!-- AIRCRAFT IMAGE -->
                                <div class="product-image-wrapper">

                                    <img v-if="aircraftImage(aircraft)" :src="aircraftImage(aircraft)"
                                        :alt="aircraft.name || 'Aircraft'" class="product-image" loading="lazy" @error="(event) => {
                                            event.target.style.display = 'none';
                                        }" />

                                    <div v-else class="product-image-placeholder">
                                        <RocketOutlined />
                                    </div>

                                </div>

                                <!-- <div class="product-image-wrapper">
                                    <img
                                        v-if="aircraft.image"
                                        :src="
                                            String(
                                                aircraft.image
                                            ).startsWith('http')
                                                ? aircraft.image
                                                : `/storage/${String(
                                                      aircraft.image
                                                  ).replace(
                                                      /^\/?storage\//,
                                                      ''
                                                  )}`
                                        "
                                        :alt="
                                            aircraft.name || 'Aircraft'
                                        "
                                        class="product-image"
                                        @error="
                                            $event.target.style.display =
                                                'none'
                                        "
                                    />

                                    <div
                                        v-if="!aircraft.image"
                                        class="product-image-placeholder"
                                    >
                                        <RocketOutlined />
                                    </div>
                                </div> -->

                                <!-- INFORMATION -->
                                <!-- INFORMATION -->
                                <div class="product-information">
                                    <strong>
                                        {{ aircraft.name || "Unnamed Aircraft" }}
                                    </strong>

                                    <span>
                                        {{ aircraft.manufacturer || "Unknown Manufacturer" }}
                                        {{ aircraft.model || "" }}
                                    </span>

                                    <small v-if="aircraft.registration">
                                        Reg: {{ aircraft.registration }}
                                    </small>

                                    <small v-if="aircraft.passenger_capacity">
                                        Capacity: {{ aircraft.passenger_capacity }} passengers
                                    </small>

                                    <small v-if="aircraft.home_base">
                                        Base: {{ aircraft.home_base }}
                                    </small>
                                </div>

                                <!-- <div class="product-information">
                                    <strong>
                                        {{
                                            aircraft.name ||
                                            "Unnamed Aircraft"
                                        }}
                                    </strong>

                                    <span>
                                        {{
                                            aircraft.category ||
                                            "Uncategorized"
                                        }}
                                    </span>

                                    <small v-if="aircraft.registration">
                                        Reg:
                                        {{ aircraft.registration }}
                                    </small>
                                </div> -->

                                <!-- DETAILS -->
                                <div class="product-details">
                                    <div class="product-price">
                                        <strong>
                                            {{
                                                formatMoney(
                                                    productPrice(aircraft)
                                                )
                                            }}
                                        </strong>

                                        <small v-if="
                                            aircraft.sale_price !==
                                            null &&
                                            aircraft.sale_price !==
                                            undefined &&
                                            Number(
                                                aircraft.sale_price
                                            ) <
                                            Number(
                                                aircraft.price ??
                                                0
                                            )
                                        ">
                                            {{
                                                formatMoney(
                                                    aircraft.price
                                                )
                                            }}
                                        </small>
                                    </div>

                                    <span class="product-stock" :class="availabilityClass(aircraft)
                                        ">
                                        {{ availabilityLabel(aircraft) }}
                                    </span>
                                </div>

                                <!-- STATUS -->
                                <div class="product-status">
                                    <span v-if="aircraft.is_featured" class="featured-badge">
                                        Featured
                                    </span>

                                    <span v-if="aircraft.is_active" class="active-dot" title="Active"></span>

                                    <span v-else class="inactive-dot" title="Inactive"></span>
                                </div>

                                <!-- ARROW -->
                                <div class="product-arrow">
                                    <EyeOutlined />
                                </div>
                            </Link>
                        </div>

                        <div class="panel-footer">
                            <Link href="/troy-aviation/aircraft">
                                View all aircraft
                            </Link>
                        </div>
                    </div>
                </section>

                <!-- =================================================
                     REPORTS
                ================================================== -->
                <section class="dashboard-panel reports-panel">
                    <div class="panel-header">
                        <div>
                            <h3>Recent Reports</h3>
                            <p>
                                Download and view your latest reports
                            </p>
                        </div>

                        <a-tooltip title="More options" placement="bottom">
                            <button class="panel-menu">
                                <MoreOutlined />
                            </button>
                        </a-tooltip>
                    </div>

                    <div class="reports-grid">
                        <div v-for="(report, index) in displayedReports" :key="index" class="report-item">
                            <div class="report-file" :class="report.type.toLowerCase()">
                                <FileTextOutlined />
                                <span>{{ report.type }}</span>
                            </div>

                            <div class="report-information">
                                <strong>{{ report.title }}</strong>
                                <small>{{ report.date }}</small>
                            </div>

                            <div class="report-actions">
                                <a-tooltip title="View Report" placement="top">
                                    <a :href="report.url" target="_blank" rel="noopener noreferrer"
                                        class="report-action-button">
                                        <EyeOutlined />
                                    </a>
                                </a-tooltip>

                                <a-tooltip title="Download Report" placement="top">
                                    <a :href="report.download_url" class="report-action-button">
                                        <DownloadOutlined />
                                    </a>
                                </a-tooltip>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================
                     BOTTOM PROGRESS
                ================================================== -->
                <section class="bottom-section">
                    <div class="progress-card">
                        <div class="progress-circle">
                            <span>86%</span>
                        </div>

                        <div class="progress-information">
                            <strong>Operational Performance</strong>
                            <span>
                                Excellent performance this month
                            </span>
                        </div>

                        <div class="progress-bar">
                            <div class="progress-value" style="width: 86%"></div>
                        </div>
                    </div>

                    <div class="quick-summary">
                        <div>
                            <ClockCircleOutlined />
                            <span>{{ pendingOrders }} Pending</span>
                        </div>

                        <div>
                            <CheckCircleOutlined />
                            <span>{{ completedOrders }} Completed</span>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>

<style scoped>
/* =========================================================
   ROOT
========================================================= */
.admin-dashboard {
    min-height: 100vh;
    display: flex;
    background: #f5f5f3;
    color: #222;

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        sans-serif;
}

/* =========================================================
   LOGO
========================================================= */
.logo-main {
    font-size: 28px;
    font-weight: bold;
    line-height: 1;
    display: block;
}

.logo-asara {
    font-family: "Times New Roman", Times, serif;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 3px;
    display: block;
    margin-top: 5px;
}

/* =========================================================
   USER ACCOUNT
========================================================= */
.account-menu {
    min-width: 180px;
    padding: 6px;
    border-radius: 10px;
}

.account-menu-link {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 9px 12px;
    color: #374151;
    text-decoration: none;
    border-radius: 7px;
    transition: all 0.2s ease;
}

.account-menu-link:hover {
    background: #f0fdfa;
    color: #0f766e;
}

.logout-link {
    color: #dc2626;
}

.logout-link:hover {
    background: #fef2f2;
    color: #b91c1c;
}

.profile-button {
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 50%;
    background: #f0fdfa;
    color: #0f766e;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.profile-button:hover {
    background: #ccfbf1;
    color: #115e59;
    transform: translateY(-1px);
}

/* =========================================================
   SIDEBAR
========================================================= */
.admin-sidebar {
    width: 235px;
    min-width: 235px;
    min-height: 100vh;

    background: #ffffff;
    border-right: 1px solid #e8e8e8;

    display: flex;
    flex-direction: column;

    position: sticky;
    top: 0;

    height: 100vh;
    z-index: 1000;
}

/* =========================================================
   BRAND
========================================================= */
.sidebar-brand {
    height: 76px;
    padding: 0 20px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    border-bottom: 1px solid #f0f0f0;
}

.admin-logo {
    display: flex;
    align-items: center;
    gap: 10px;

    text-decoration: none;
    color: #064f4c;
}

.logo-image {
    width: 42px;
    height: 42px;
    object-fit: contain;
    display: block;
}

.logo-text {
    font-family: Georgia, "Times New Roman", serif;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 1px;
    line-height: 1;
}

.logo-text small {
    display: block;
    font-family: Arial, sans-serif;
    font-size: 7px;
    letter-spacing: 3px;
    margin-top: 4px;
}

.mobile-close {
    display: none;
    border: 0;
    background: transparent;
    font-size: 20px;
    cursor: pointer;
}

/* =========================================================
   NAVIGATION
========================================================= */
.sidebar-navigation {
    padding: 25px 12px;
    flex: 1;
    overflow-y: auto;
}

.nav-heading {
    font-size: 9px;
    letter-spacing: 1.5px;
    color: #999;
    font-weight: 700;
    padding: 0 12px;
    margin: 0 0 10px;
}

.nav-item {
    margin-bottom: 4px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 13px;

    height: 43px;
    width: 100%;

    padding: 0 13px;
    margin-bottom: 0;

    border-radius: 8px;
    text-decoration: none;
    color: #777;

    font-size: 12px;

    transition:
        background 0.2s ease,
        color 0.2s ease;

    box-sizing: border-box;
}

.sidebar-link:hover {
    background: #f2f7f6;
    color: #064f4c;
}

.sidebar-link.active {
    background: #f0f2f1;
    color: #111;
    font-weight: 600;
}

.sidebar-icon {
    font-size: 17px;
    flex: 0 0 17px;
}

/* =========================================================
   DROPDOWN
========================================================= */
.sidebar-dropdown-trigger {
    border: 0;
    background: transparent;
    cursor: pointer;
    font-family: inherit;
    text-align: left;
}

.sidebar-link-text {
    flex: 1;
}

.dropdown-arrow {
    margin-left: auto;
    font-size: 10px;
    transition: transform 0.2s ease;
}

.dropdown-arrow.rotated {
    transform: rotate(180deg);
}

.sidebar-dropdown-trigger.dropdown-open {
    background: #f2f7f6;
    color: #064f4c;
}

/* =========================================================
   SUBMENU
========================================================= */
.sidebar-submenu {
    margin: 3px 0 7px;
    padding-left: 30px;
    overflow: hidden;
}

.sidebar-submenu-link {
    display: flex;
    align-items: center;
    min-height: 34px;
    padding: 0 10px;
    margin-bottom: 2px;
    color: #999;
    text-decoration: none;
    font-size: 11px;
    border-radius: 6px;
    transition:
        background 0.2s ease,
        color 0.2s ease;
}

.sidebar-submenu-link:hover {
    background: #f2f7f6;
    color: #064f4c;
}

.sidebar-submenu-link::before {
    content: "";
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #d5d5d5;
    margin-right: 9px;
    transition: background 0.2s ease;
}

.sidebar-submenu-link:hover::before {
    background: #064f4c;
}

/* =========================================================
   DROPDOWN ANIMATION
========================================================= */
.sidebar-dropdown-enter-active,
.sidebar-dropdown-leave-active {
    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}

.sidebar-dropdown-enter-from,
.sidebar-dropdown-leave-to {
    opacity: 0;
    transform: translateY(-5px);
}

/* =========================================================
   SIDEBAR BOTTOM
========================================================= */
.sidebar-bottom {
    padding: 15px;
}

.store-status {
    background: #f5f7f6;
    border-radius: 10px;
    padding: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.status-ring {
    width: 31px;
    height: 31px;
    border-radius: 50%;
    background: #fff;
    color: #08766f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}

.store-status strong {
    display: block;
    font-size: 10px;
}

.store-status small {
    display: block;
    font-size: 8px;
    color: #999;
    margin-top: 3px;
}

/* =========================================================
   MAIN
========================================================= */
.admin-main {
    flex: 1;
    min-width: 0;
}

/* =========================================================
   HEADER
========================================================= */
.dashboard-header {
    min-height: 76px;
    background: #fff;
    border-bottom: 1px solid #e8e8e8;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    gap: 20px;
}

.dashboard-title h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    letter-spacing: -0.3px;
}

.dashboard-title p {
    margin: 4px 0 0;
    font-size: 10px;
    color: #999;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* =========================================================
   SEARCH
========================================================= */
.dashboard-search {
    width: 220px;
    height: 36px;
    border: 1px solid #e5e5e5;
    border-radius: 7px;
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 0 9px;
    color: #999;
    background: #fafafa;
}

.dashboard-search input {
    flex: 1;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    font-size: 10px;
}

.search-shortcut {
    border: 1px solid #ddd;
    border-radius: 3px;
    min-width: 17px;
    height: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8px;
    color: #999;
    background: white;
}

/* =========================================================
   NEW ACTION
========================================================= */
.new-action-button {
    height: 36px;
    padding: 0 14px;
    display: flex;
    align-items: center;
    gap: 6px;
    background: #064f4c;
    color: white;
    border-radius: 7px;
    text-decoration: none;
    font-size: 10px;
    font-weight: 600;
}

.new-action-button:hover {
    background: #043e3b;
}

.profile-account {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 5px 10px;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    background: #fff;
    cursor: pointer;
    text-align: left;
}

.profile-avatar {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: #064f4c;
    color: white;
    font-size: 13px;
    font-weight: 700;
}

.profile-user-details {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.profile-user-details strong {
    color: #222;
    font-size: 11px;
}

.profile-user-details small {
    color: #888;
    font-size: 9px;
}

.profile-chevron {
    color: #888;
    font-size: 16px;
}

.account-dropdown-header {
    display: flex;
    flex-direction: column;
    gap: 5px;
    padding: 12px 15px;
}

.account-dropdown-header strong {
    color: #111827;
    font-size: 13px;
}

.account-dropdown-header small {
    color: #6b7280;
    font-size: 11px;
}

.account-dropdown-header span {
    color: #064f4c;
    font-size: 10px;
    font-weight: 600;
}

/* =========================================================
   MOBILE MENU
========================================================= */
.mobile-menu-button {
    display: none;
    border: 0;
    background: transparent;
    font-size: 20px;
    cursor: pointer;
}

/* =========================================================
   CONTENT
========================================================= */
.dashboard-content {
    padding: 24px;
    max-width: 1500px;
    margin: auto;
}

/* =========================================================
   AIRCRAFT PANEL
========================================================= */
.products-panel {
    overflow: hidden;
}

.product-panel-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.product-count {
    min-width: 28px;
    height: 28px;
    padding: 0 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    background: #f3f4f6;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.product-add-button {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #111827;
    color: white;
    text-decoration: none;
    transition: all 0.2s ease;
}

.product-add-button:hover {
    background: #000;
    color: white;
    transform: translateY(-1px);
}

/* =========================================================
   AIRCRAFT LIST
========================================================= */
.products-list {
    display: flex;
    flex-direction: column;
    width: 100%;
}

.product-item {
    position: relative;
    display: grid;
    grid-template-columns:
        58px minmax(140px, 1fr) auto auto 30px;
    align-items: center;
    gap: 14px;
    width: 100%;
    padding: 14px 16px;
    border-bottom: 1px solid #f0f0f0;
    background: #fff;
    text-decoration: none;
    color: inherit;
    transition:
        background 0.2s ease,
        transform 0.2s ease;
}

.product-item:hover {
    background: #fafafa;
    color: inherit;
}

.product-item:last-child {
    border-bottom: none;
}

/* IMAGE */
.product-image-wrapper {
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 10px;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.product-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    color: #9ca3af;
    font-size: 22px;
}

/* INFORMATION */
.product-information {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.product-information strong {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: #111827;
    font-size: 14px;
    font-weight: 700;
}

.product-information span {
    display: block;
    color: #6b7280;
    font-size: 12px;
}

.product-information small {
    display: block;
    color: #9ca3af;
    font-size: 11px;
}

/* DETAILS */
.product-details {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 5px;
    white-space: nowrap;
}

.product-price {
    display: flex;
    align-items: center;
    gap: 6px;
}

.product-price strong {
    color: #111827;
    font-size: 13px;
    font-weight: 700;
}

.product-price small {
    color: #9ca3af;
    font-size: 10px;
    text-decoration: line-through;
}

/* STOCK / AVAILABILITY */
.product-stock {
    font-size: 10px;
    font-weight: 600;
}

.stock-out {
    color: #dc2626;
}

.stock-low {
    color: #d97706;
}

.stock-good {
    color: #16a34a;
}

/* STATUS */
.product-status {
    min-width: 55px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}

.featured-badge {
    padding: 3px 7px;
    border-radius: 999px;
    background: #fff7ed;
    color: #ea580c;
    font-size: 9px;
    font-weight: 700;
}

.active-dot,
.inactive-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.active-dot {
    background: #22c55e;
}

.inactive-dot {
    background: #d1d5db;
}

/* ARROW */
.product-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    font-size: 15px;
    transition: all 0.2s ease;
}

.product-item:hover .product-arrow {
    color: #111827;
    transform: translateX(3px);
}

/* EMPTY */
.product-empty {
    min-height: 180px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #9ca3af;
    text-align: center;
}

.product-empty>.anticon {
    font-size: 32px;
}

.empty-product-link {
    color: #111827;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.empty-product-link:hover {
    text-decoration: underline;
}

/* FOOTER */
.products-panel .panel-footer {
    padding: 12px 16px;
    border-top: 1px solid #f0f0f0;
}

.products-panel .panel-footer a {
    color: #111827;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.products-panel .panel-footer a:hover {
    text-decoration: underline;
}

/* =========================================================
   STATISTICS
========================================================= */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 16px;
}

.stat-card {
    background: white;
    border: 1px solid #e9e9e9;
    border-radius: 10px;
    padding: 16px;
}

.stat-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-icon {
    width: 35px;
    height: 35px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.stat-icon.orders {
    background: #edf4ff;
    color: #3274d8;
}

.stat-icon.revenue {
    background: #edf8f3;
    color: #25855b;
}

.stat-icon.customers {
    background: #f8f0ff;
    color: #8956b8;
}

.stat-icon.products {
    background: #fff4e8;
    color: #d17b28;
}

.stat-growth {
    font-size: 9px;
    color: #999;
}

.stat-growth.positive {
    color: #27865c;
}

.stat-card p {
    margin: 13px 0 3px;
    color: #888;
    font-size: 10px;
}

.stat-card h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
}

/* =========================================================
   TWO COLUMNS
========================================================= */
.dashboard-two-column {
    display: grid;
    grid-template-columns:
        minmax(0, 1.55fr) minmax(280px, 0.9fr);
    gap: 15px;
    margin-bottom: 15px;
}

/* =========================================================
   PANELS
========================================================= */
.dashboard-panel {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 10px;
    overflow: hidden;
}

.panel-header {
    min-height: 58px;
    padding: 12px 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #eee;
}

.panel-header h3 {
    margin: 0;
    font-size: 13px;
    font-weight: 600;
}

.panel-header p {
    margin: 3px 0 0;
    font-size: 9px;
    color: #999;
}

.panel-menu {
    width: 28px;
    height: 28px;
    border: 0;
    background: #f7f7f7;
    border-radius: 6px;
    cursor: pointer;
    color: #777;
}

/* =========================================================
   BOOKINGS
========================================================= */
.orders-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.order-item {
    min-height: 105px;
    padding: 14px;
    border-right: 1px solid #eee;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.order-product-icon {
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    border-radius: 7px;
    background: #f3f5f4;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #064f4c;
    font-size: 17px;
}

.order-information {
    min-width: 0;
    flex: 1;
}

.order-information strong {
    display: block;
    font-size: 10px;
}

.order-information span {
    display: block;
    margin-top: 3px;
    font-size: 9px;
    color: #666;
}

.order-information small {
    display: block;
    margin-top: 4px;
    font-size: 8px;
    color: #aaa;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.order-status {
    text-align: right;
}

.order-status strong {
    display: block;
    margin-top: 7px;
    font-size: 9px;
}

.status-badge {
    padding: 3px 6px;
    border-radius: 4px;
    font-size: 7px;
    display: inline-block;
}

.status-badge.pending {
    background: #fff4d8;
    color: #9d7118;
}

.status-badge.processing {
    background: #e9f2ff;
    color: #3470c5;
}

.status-badge.completed {
    background: #e5f6ed;
    color: #26805a;
}

.panel-footer {
    padding: 10px 15px;
    text-align: center;
    border-top: 1px solid #eee;
}

.panel-footer a {
    color: #064f4c;
    text-decoration: none;
    font-size: 9px;
}

/* =========================================================
   REPORTS
========================================================= */
.reports-panel {
    margin-bottom: 15px;
}

.reports-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.report-item {
    min-height: 100px;
    padding: 14px;
    border-right: 1px solid #eee;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.report-file {
    width: 32px;
    height: 38px;
    border-radius: 5px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}

.report-file span {
    font-size: 6px;
    margin-top: 2px;
    font-weight: 700;
}

.report-file.pdf {
    background: #fff0f0;
    color: #d93030;
}

.report-file.csv {
    background: #eef9ef;
    color: #2c8b4f;
}

.report-file.xls {
    background: #edf5ff;
    color: #3374ca;
}

.report-information {
    flex: 1;
    min-width: 0;
}

.report-information strong {
    display: block;
    font-size: 9px;
}

.report-information small {
    display: block;
    color: #aaa;
    font-size: 7px;
    margin-top: 4px;
}

.report-actions {
    display: flex;
    gap: 3px;
}

.report-actions button,
.report-actions a {
    border: 0;
    width: 25px;
    height: 25px;
    border-radius: 5px;
    background: #f7f7f7;
    color: #777;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}

.report-actions button:hover,
.report-actions a:hover {
    background: #edf5f3;
    color: #064f4c;
}

/* =========================================================
   BOTTOM
========================================================= */
.bottom-section {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 15px;
}

.progress-card {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 10px;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.progress-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 4px solid #e5efed;
    border-top-color: #064f4c;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 48px;
}

.progress-circle span {
    font-size: 9px;
    font-weight: 700;
}

.progress-information {
    min-width: 130px;
}

.progress-information strong {
    display: block;
    font-size: 10px;
}

.progress-information span {
    display: block;
    font-size: 8px;
    color: #999;
    margin-top: 3px;
}

.progress-bar {
    flex: 1;
    height: 6px;
    background: #edf0ef;
    border-radius: 10px;
    overflow: hidden;
}

.progress-value {
    height: 100%;
    background: #064f4c;
    border-radius: inherit;
}

.quick-summary {
    background: white;
    border: 1px solid #e8e8e8;
    border-radius: 10px;
    padding: 10px 15px;
    display: flex;
    align-items: center;
    gap: 18px;
}

.quick-summary div {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 9px;
    color: #777;
}

.dashboard-empty {
    grid-column: 1 / -1;
    min-height: 150px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #aaa;
    font-size: 11px;
}

.dashboard-empty .anticon {
    font-size: 28px;
    color: #ccc;
}

/* =========================================================
   OVERLAY
========================================================= */
.sidebar-overlay {
    display: none;
}

/* =========================================================
   FADE
========================================================= */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

/* =========================================================
   TABLET
========================================================= */
@media (max-width: 1100px) {
    .admin-sidebar {
        width: 210px;
        min-width: 210px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-two-column {
        grid-template-columns: 1fr;
    }

    .reports-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-search {
        width: 170px;
    }
}

/* =========================================================
   MOBILE
========================================================= */
@media (max-width: 900px) {
    .product-item {
        grid-template-columns:
            50px minmax(120px, 1fr) auto 25px;
    }

    .product-status {
        display: none;
    }

    .product-image-wrapper {
        width: 50px;
        height: 50px;
    }
}

@media (max-width: 768px) {
    .admin-sidebar {
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        width: 260px;
        min-width: 260px;
        height: 100vh;
        transform: translateX(-105%);
        transition: transform 0.3s ease;
        box-shadow: 10px 0 30px rgba(0, 0, 0, 0.12);
    }

    .admin-sidebar.sidebar-mobile-open {
        transform: translateX(0);
    }

    .mobile-close {
        display: block;
    }

    .sidebar-overlay {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.38);
        z-index: 999;
    }

    .admin-main {
        width: 100%;
    }

    .dashboard-header {
        min-height: 65px;
        padding: 10px 15px;
    }

    .mobile-menu-button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        border-radius: 7px;
        background: #f3f5f4;
        color: #064f4c;
    }

    .dashboard-title {
        flex: 1;
    }

    .dashboard-title h1 {
        font-size: 17px;
    }

    .dashboard-title p {
        font-size: 8px;
    }

    .header-actions {
        gap: 5px;
    }

    .dashboard-search {
        display: none;
    }

    .new-action-button {
        width: 36px;
        padding: 0;
        justify-content: center;
    }

    .new-action-button span {
        display: none;
    }

    .dashboard-content {
        padding: 12px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .stat-card {
        padding: 12px;
    }

    .stat-card h2 {
        font-size: 16px;
    }

    .stat-card p {
        font-size: 9px;
    }

    .dashboard-two-column {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .orders-grid {
        grid-template-columns: 1fr;
    }

    .order-item {
        border-right: 0;
    }

    .reports-grid {
        grid-template-columns: 1fr;
    }

    .report-item {
        border-right: 0;
    }

    .bottom-section {
        grid-template-columns: 1fr;
    }

    .quick-summary {
        justify-content: space-around;
    }
}

@media (max-width: 600px) {
    .product-item {
        grid-template-columns:
            48px minmax(0, 1fr) 25px;
        gap: 10px;
        padding: 12px;
    }

    .product-details {
        display: none;
    }

    .product-image-wrapper {
        width: 48px;
        height: 48px;
    }
}

/* =========================================================
   SMALL PHONES
========================================================= */
@media (max-width: 480px) {
    .dashboard-header {
        gap: 8px;
    }

    .profile-button {
        width: 32px;
        height: 32px;
    }

    .new-action-button {
        width: 32px;
        height: 32px;
    }

    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }

    .stat-icon {
        width: 30px;
        height: 30px;
        font-size: 13px;
    }

    .stat-card h2 {
        font-size: 14px;
    }

    .order-item {
        padding: 12px;
    }

    .order-status strong {
        font-size: 8px;
    }

    .progress-card {
        flex-wrap: wrap;
    }

    .progress-bar {
        flex-basis: 100%;
    }
}
</style>