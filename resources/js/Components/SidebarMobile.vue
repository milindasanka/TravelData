<template>
    <div class="">
        <Drawer v-model:visible="visible">
            <template #container="{ closeCallback }">
                <div class="mobile-sidebar">
                    <div class="pl-4 pr-4 logo justify-content-between">
                        <ApplicationLogo />
                        <button class="menu-toggle pt-2" @click="closeCallback">
                            <span class="material-icons">keyboard_double_arrow_left</span>
                        </button>
                    </div>

                    <div class="sidebar-content">

                        <!-- <h3 class="user-name">{{ user.u_first_name }}</h3> -->
                        <h3 class="user-name">ADMIN</h3>
                        <div class="menu">
                            <Link :href="route('dashboard.view')" class="button gap-4"
                                :class="{ active: $page.component === 'Dashboard' }">
                                <span class="material-icons">grid_view</span>
                                <span class="text">Dashboard</span>
                            </Link>
                            <Link :href="route('flights.search')" class="button gap-4"
                                :class="{ active: $page.component === 'Bookings/SubAgentFlightBooking' }">
                                <span class="material-icons">flight</span>
                                <span class="text">Flights</span>
                            </Link>

                            <Link :href="route('booking.list')" class="button gap-4"
                                :class="{ active: $page.component === 'Bookings/SubAgentBookings/SubAgentBookings' || $page.component === 'Bookings/SubAgentBookings/BookedData' }">
                                <span class="material-icons">airplane_ticket</span>
                                <span class="text">Bookings</span>
                            </Link>

                            <!-- Flight Booking (New Module) -->
                            <div class="menu-group" :class="{ active: $page.component?.startsWith('FlightBooking/') }">
                                <Link :href="route('flt.search')" class="button gap-4"
                                    :class="{ active: $page.component === 'FlightBooking/views/FlightSearchView' }">
                                    <span class="material-icons">flight_takeoff</span>
                                    <span class="text">Flight Search</span>
                                </Link>
                                <div class="sub-menu pl-8" v-if="$page.component?.startsWith('FlightBooking/')">
                                    <Link :href="route('flt.bookings')" class="button gap-4 sub-button"
                                        :class="{ active: $page.component === 'FlightBooking/views/BookingHistoryView' }">
                                        <span class="material-icons">history</span>
                                        <span class="text">Booking History</span>
                                    </Link>
                                    <Link :href="route('flt.pnr.manage')" class="button gap-4 sub-button"
                                        :class="{ active: $page.component === 'FlightBooking/views/PNRManageView' }">
                                        <span class="material-icons">manage_search</span>
                                        <span class="text">PNR Manage</span>
                                    </Link>
                                </div>
                            </div>

                            <!-- <span class="button gap-4">
                                <span class="material-icons">settings_voice</span>
                                <span class="text">Manual Request</span>
                            </span>

                            <span class="button gap-4">
                                <span class="material-icons">apartment</span>
                                <span class="text">ADM</span>
                            </span>

                            <span class="button gap-4">
                                <span class="material-icons">cached</span>
                                <span class="text">Refunds</span>
                            </span>


                            <span class="button gap-4">
                                <span class="material-icons">account_circle</span>
                                <span class="text">Users</span>
                            </span>

                            <span class="button gap-4">
                                <span class="material-icons">library_books</span>
                                <span class="text">Reports</span>
                            </span> -->

                            <Link :href="route('roles.list')" class="button gap-4"
                                :class="{ active: $page.component === 'Settings/Roles' || $page.component === 'Settings/AddRoles' }">
                                <span class="material-icons">supervised_user_circle</span>
                                <span class="text">Settings</span>
                            </Link>

                            <Link :href="route('user.list')" class="button gap-4"
                                :class="{ active: $page.component === 'Settings/Users' || $page.component === 'Settings/AddUser' }">
                                <span class="material-icons">groups_2</span>
                                <span class="text">Users</span>
                            </Link>

                            <Link :href="route('settings.show')" class="button gap-4"
                                :class="{ active: $page.component === 'Settings/Settings' || $page.component === 'Settings/Settings' }">
                                <span class="material-icons">settings</span>
                                <span class="text">Settings</span>
                            </Link>

                            <Link :href="route('wallet.transactions')" class="button gap-4"
                                :class="{ active: $page.component === 'Wallets/WalletBalance' || $page.component === 'Wallets/WalletBalance' }">
                                <span class="material-icons">wallet</span>
                                <span class="text">Wallet Balance</span>
                            </Link>

                            <Link :href="route('wallet.payments')" class="button gap-4"
                                :class="{ active: $page.component === 'Wallets/AcknowledgePayment' || $page.component === 'Wallets/AcknowledgePayment' }">
                                <span class="material-icons">wallet</span>
                                <span class="text">Acknowledge Payment</span>
                            </Link>

                            <Link :href="route('modules.list')" class="button gap-4"
                                :class="{ active: $page.component === 'Modules/Module' || $page.component === 'Modules/Module' }">
                                <span class="material-icons">view_module</span>
                                <span class="text">Modules</span>
                            </Link>

                            <Link :href="route('airlines.list')" class="button gap-4"
                                :class="{ active: $page.component === 'Airlines/index' || $page.component === 'Airlines/index' }">
                                <span class="material-icons">airlines</span>
                                <span class="text">Airlines</span>
                            </Link>

                            <Link :href="route('agents.index')" class="button gap-4"
                                :class="{ active: $page.component === 'Agents/index' || $page.component === 'Agents/index' }">
                                <span class="material-icons">groups_2</span>
                                <span class="text">Sub Agents</span>
                            </Link>


                            <!-- <span class="button gap-4">
                                <span class="material-icons">help</span>
                                <span class="text">FAQS</span>
                            </span>

                            <span class="button gap-4">
                                <span class="material-icons">trending_up</span>
                                <span class="text">Finance</span>
                            </span> -->
                        </div>

                        <div class="flex"></div>


                    </div>

                </div>




            </template>
        </Drawer>
        <button class="p-3 rounded-md focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500"
            @click="visible = true"><span class="sr-only">Open main menu</span><span
                class="material-icons text-main">menu</span></button>
    </div>
</template>

<!-- <script setup>
import { ref } from "vue";
import Drawer from 'primevue/drawer';
import ApplicationLogo from '@/Components/ApplicationLogo.vue'

const visible = ref(false);
</script> -->


<script setup>

import { ref } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import { usePage } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import { route } from '../../../vendor/tightenco/ziggy';
import Drawer from 'primevue/drawer';


const page = usePage()
const user = page.props.authUser
const visible = ref(false);

const is_expanded = true;

</script>

<style lang="scss" scoped></style>
