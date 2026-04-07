<template>
    <ConfirmDialog>
        <template #icon>
            <span class="material-icons text-main text-4xl">
                warning
            </span>
        </template>
    </ConfirmDialog>
    <div class="flex h-screen">
        <!-- Sidebar (fixed) -->
        <!-- Desktop / Tablet Sidebar -->
        <div class="hidden sm:block text-white inset-y-0 left-0 relative z-[10000]">
            <Sidebar />
        </div>


        <!-- Main Content -->
        <div class="flex-1 flex flex-col ">
            <div class="flex items-center justify-between">
                <!-- Mobile Sidebar Toggle -->
                <div class="block sm:hidden md:hidden lg:hidden relative z-[10000]">
                    <SidebarMobile />
                </div>

                <!-- NavBar Title -->
                <NavBar :title="title" class="flex-1 text-center sm:text-left z-[10000]" />
            </div>

            <main class="flex-1 overflow-y-auto">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import Sidebar from '../Components/Sidebar.vue'
import SidebarMobile from '../Components/SidebarMobile.vue'
import NavBar from '../Components/Navbar.vue'

defineProps({
    title: {
        type: String,
        default: 'Dashboard'
    }
})

</script>

<style lang="scss">
:root {
    --main-color: #be185d;
    --main-light-color: #a81e65;
    --main-color-org: #F05423;
    --dark-color: #343A40;
    --text-color: #5e6a75;
    --text-dark-color: #575e68;
    --text-light-color: #575e68b8;
    --border-color: #D2DBE5;
    --primary: #4ade80;
    --primary-alt: #22c55e;
    --grey: #64748b;
    --dark: #343A40;
    --dark-alt: #334155;
    --light: #f1f5f9;
    --sidebar-width: 240px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Figtree', sans-serif;
}

body {
    background: var(--light);
}

button {
    cursor: pointer;
    appearance: none;
    border: none;
    outline: none;
    background: none;
}

.app {
    display: flex;

    main {
        flex: 1 1 0;
        padding: 2rem;

        @media (max-width: 1024px) {
            padding-left: 6rem !important;
        }
    }
}

.p-autocomplete-input::placeholder,
.p-datepicker-input::placeholder,
input::placeholder,
.p-datepicker-input,
.p-select-label.p-placeholder {
    font-size: 0.875rem;
    color: var(--text-color);
}

input,
.p-autocomplete-input,
.p-datepicker-input,
.p-datepicker-input,
.p-select-label,
.p-select-label {
    font-size: 0.875rem !important;
    color: var(--text-color) !important;
}

.p-inputtext {
    font-size: 0.875rem !important;
}

.p-datepicker-day-selected {
    background-color: var(--main-color) !important;
}

.p-select-option.p-select-option-selected {
    color: var(--light) !important;
    background: var(--main-color) !important;
}

@media (max-width: 1024px) {
    .main-components {
        margin-left: 4rem;
        margin-right: 1rem;
    }

    main {
        margin-left: 4rem !important;
    }
}

@media (max-width: 640px) {
    .main-components {
        margin-left: 5rem;
        margin-right: 1rem;
    }

    main {
        margin: 1rem !important;
    }


}
</style>
