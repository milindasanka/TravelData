<template>
    <nav class="">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Left: Title / Logo -->
                <div class="flex items-center">
                    <span class="text-base sm:text-lg md:text-xl lg:text-xl font-bold text-gray-500 uppercase">
                        {{ title }}
                    </span>
                </div>

                <!-- Right: Desktop Menu -->
                <div class="hidden md:flex items-center gap-2">
                    <IconButton @click="onButtonClick">
                        <img src="/images/icons/WechatLogo.png" alt="Logo" />
                        <span class="badge">2</span>
                    </IconButton>
                    <IconButton @click="onButtonClick">
                        <img src="/images/icons/Bell.png" alt="Logo" />
                        <span class="badge">17</span>
                    </IconButton>
                    <OutlineButton @click="router.visit(route('bookmarks.index'))" title="Bookmarked Flights">
                        <span class="material-icons text-lg">collections_bookmark</span>
                    </OutlineButton>
                    <TextButton @click="onButtonClick">
                        <div class="nav-avatar">
                            <img src="https://i.pravatar.cc/32" alt="Avatar">
                        </div>
                        My Account
                    </TextButton>
                    <OutlineButton @click="signOutButtonClick">
                        Sign Out <span class="material-icons">logout</span>
                    </OutlineButton>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                        <span class="sr-only">Open main menu</span>
                        <span v-if="!mobileMenuOpen" class="material-icons text-main">more_vert</span>
                        <span v-else class="material-icons text-main">close</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div v-if="mobileMenuOpen"
            class="md:hidden bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
            <div class="px-2 pt-2 pb-3 space-y-1 flex flex-col">
                <IconButton @click="onButtonClick">
                    <img src="/images/icons/WechatLogo.png" alt="Logo" />
                    <span class="badge">2</span>
                </IconButton>
                <IconButton @click="onButtonClick">
                    <img src="/images/icons/Bell.png" alt="Logo" />
                    <span class="badge">17</span>
                </IconButton>
                <TextButton @click="onButtonClick">Fare Basket</TextButton>
                <TextButton @click="onButtonClick">
                    <div class="nav-avatar">
                        <img src="https://i.pravatar.cc/32" alt="Avatar">
                    </div>
                    My Account
                </TextButton>
                <OutlineButton @click="signOutButtonClick">
                    Sign Out <span class="material-icons">logout</span>
                </OutlineButton>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import OutlineButton from './OutlineButton.vue'
import TextButton from './TextButton.vue'
import IconButton from './IconButton.vue'

defineProps({
    title: {
        type: String,
        default: 'Dashboard'
    }
})

const page = usePage()
const user = page.props.authUser

const mobileMenuOpen = ref(false)

const onButtonClick = () => {
    // Placeholder for button click
    console.log('Button clicked');
}

function signOutButtonClick() {

    router.post('/logout');
    // if (import.meta.env.PROD) {

    // } else {
    //     console.log('Button clicked!')
    // }
}
</script>
