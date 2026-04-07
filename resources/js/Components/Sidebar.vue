<template>
    <aside :class="`${is_expanded ? 'is-expanded' : ''}`">

        <div class="logo">
            <ApplicationLogo />
        </div>
        <div class="sidebar-content">
            <div class="menu-toggle-wrap">
                <button class="menu-toggle" @click="ToggleMenu">
                    <span class="material-icons">keyboard_double_arrow_right</span>
                </button>
            </div>

            <h3 class="user-name">{{ user.name }}</h3>

            <div class="menu">
                <!-- Dashboard -->
                <Link v-if="hasPermission('dashboard.view')" :href="route('dashboard.view')" class="button"
                    :class="{ active: $page.component === 'Dashboard' }">
                    <span class="material-icons">grid_view</span>
                    <span class="text">Dashboard</span>
                </Link>

                <!-- Flights -->
                <Link v-if="hasPermission('flights.search')" :href="route('flights.search')" class="button"
                    :class="{ active: $page.component === 'Bookings/SubAgentFlightBooking' }">
                    <span class="material-icons">flight</span>
                    <span class="text">Flights</span>
                </Link>

                <!-- Bookings -->
                <Link v-if="hasPermission('booking.list')" :href="route('booking.list')" class="button"
                    :class="{ active: $page.component === 'Bookings/SubAgentBookings/SubAgentBookings' || $page.component === 'Bookings/SubAgentBookings/BookedData' }">
                    <span class="material-icons">airplane_ticket</span>
                    <span class="text">Bookings</span>
                </Link>

                <!-- Flight Booking (New Module) -->
                <div class="menu-group" :class="{ active: $page.component?.startsWith('FlightBooking/') }">
                    <Link :href="route('flt.search')" class="button"
                        :class="{ active: $page.component === 'FlightBooking/views/FlightSearchView' }">
                        <span class="material-icons">flight_takeoff</span>
                        <span class="text">Flight Search</span>
                    </Link>
                    <div class="sub-menu" v-if="$page.component?.startsWith('FlightBooking/')">
                        <Link :href="route('flt.bookings')" class="button sub-button"
                            :class="{ active: $page.component === 'FlightBooking/views/BookingHistoryView' }">
                            <span class="material-icons">history</span>
                            <span class="text">Booking History</span>
                        </Link>
                        <Link :href="route('flt.pnr.manage')" class="button sub-button"
                            :class="{ active: $page.component === 'FlightBooking/views/PNRManageView' }">
                            <span class="material-icons">manage_search</span>
                            <span class="text">PNR Manage</span>
                        </Link>
                    </div>
                </div>

                <!-- Roles -->
                <Link v-if="hasPermission('roles.list')" :href="route('roles.list')" class="button"
                    :class="{ active: $page.component === 'Settings/Roles/Roles' || $page.component === 'Settings/Roles/AddRoles' }">
                    <span class="material-icons">supervised_user_circle</span>
                    <span class="text">Roles</span>
                </Link>

                <!-- Users -->
                <Link v-if="hasPermission('user.list')" :href="route('user.list')" class="button"
                    :class="{ active: $page.component === 'Settings/Users/Users' || $page.component === 'Settings/Users/AddUser' }">
                    <span class="material-icons">groups_2</span>
                    <span class="text">Users</span>
                </Link>

                <!-- Settings -->
                <Link v-if="hasPermission('settings.show')" :href="route('settings.show')" class="button"
                    :class="{ active: $page.component === 'Settings/Settings' }">
                    <span class="material-icons">settings</span>
                    <span class="text">Settings</span>
                </Link>

                <!-- Wallet Balance -->
                <Link v-if="hasPermission('wallet.transactions')" :href="route('wallet.transactions')" class="button"
                    :class="{ active: $page.component === 'Wallets/WalletBalance' }">
                    <span class="material-icons">wallet</span>
                    <span class="text">Wallet Balance</span>
                </Link>

                <!-- Acknowledge Payment -->
                <Link v-if="hasPermission('wallet.payments')" :href="route('wallet.payments')" class="button"
                    :class="{ active: $page.component === 'Wallets/AcknowledgePayment' }">
                    <span class="material-icons">wallet</span>
                    <span class="text">Acknowledge Payment</span>
                </Link>

                <!-- Modules -->
                <Link v-if="hasPermission('modules.list')" :href="route('modules.list')" class="button"
                    :class="{ active: $page.component === 'Modules/Module' }">
                    <span class="material-icons">view_module</span>
                    <span class="text">Modules</span>
                </Link>

                <!-- Airlines -->
                <Link v-if="hasPermission('airlines.list')" :href="route('airlines.list')" class="button"
                    :class="{ active: $page.component === 'Airlines/index' }">
                    <span class="material-icons">airlines</span>
                    <span class="text">Airlines</span>
                </Link>

                <!-- Sub Agents -->
                <Link v-if="hasPermission('agents.index')" :href="route('agents.index')" class="button"
                    :class="{ active: $page.component === 'Agents/index' }">
                    <span class="material-icons">groups_2</span>
                    <span class="text">Sub Agents</span>
                </Link>
            </div>

            <div class="flex"></div>
        </div>
    </aside>
</template>

<script setup>
import { ref, computed } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import { usePage } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import { route } from '../../../vendor/tightenco/ziggy';

const page = usePage()
const user = page.props.auth.user

// Get permissions from page props
const permissions = computed(() => page.props.auth.permissions || {})

// Helper function to check if user has permission
const hasPermission = (permission) => {
    // Split permission into category and action (e.g., 'dashboard.view' -> ['dashboard', 'view'])
    const [category, action] = permission.split('.')

    // Check if the category exists in permissions
    if (!permissions.value[category]) {
        return false
    }

    // If no specific action is provided, just check if category exists
    if (!action) {
        return true
    }

    // Check if the action exists in the category's permissions array
    return permissions.value[category].includes(action)
}

// Check for multiple permissions (OR logic)
const hasAnyPermission = (...permissionList) => {
    return permissionList.some(permission => hasPermission(permission))
}

// Check for multiple permissions (AND logic)
const hasAllPermissions = (...permissionList) => {
    return permissionList.every(permission => hasPermission(permission))
}

const is_expanded = ref(localStorage.getItem("is_expanded") === "true")

const ToggleMenu = () => {
    is_expanded.value = !is_expanded.value
    localStorage.setItem("is_expanded", is_expanded.value)
}
</script>

<style lang="scss" scoped></style>
