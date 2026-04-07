<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { useToast } from 'primevue/usetoast';
import Toast from 'primevue/toast';
import FlightCard2 from "@/Components/FlightCard.vue";

const props = defineProps({
    bookmarks: {
        type: Array,
        default: () => []
    }
});

const toast = useToast();
const expandedFlightIndex = ref(null);

const toggleExpand = (index) => {
    expandedFlightIndex.value = expandedFlightIndex.value === index ? null : index;
};

// Handle removing a bookmark
const removeBookmark = (id) => {
    router.delete(route('bookmarks.destroy', id), {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({ severity: 'success', summary: 'Success', detail: 'Bookmark removed', life: 3000 });
        },
        onError: () => {
            toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to remove bookmark', life: 3000 });
        }
    });
};

</script>

<template>

    <Head title="Bookmarked Flights" />

    <AuthenticatedLayout title="Bookmarked Flights">
        <Toast />

        <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Your Bookmarked Flights</h2>
                    <p class="text-sm text-gray-500 mt-1">Flights you have saved for later.</p>
                </div>
                <div class="bg-blue-50 text-main px-3 py-1.5 rounded-lg text-sm font-semibold border border-blue-100">
                    {{ bookmarks.length }} Saved Flight{{ bookmarks.length !== 1 ? 's' : '' }}
                </div>
            </div>

            <div v-if="bookmarks.length > 0" class="space-y-6">
                <!-- Iterate through bookmarks -->
                <div v-for="(bookmark, index) in bookmarks" :key="bookmark.id" class="relative group">

                    <!-- Search info summary for this specific bookmarked flight -->
                    <div
                        class="mb-2 px-4 py-2 bg-white rounded-t-xl border-x border-t border-gray-200 shadow-sm flex items-center justify-between text-xs text-gray-600">
                        <div class="flex items-center gap-3">
                            <span class="material-icons text-blue-500 text-sm">flight_takeoff</span>
                            <span class="font-semibold text-gray-800">{{ bookmark.search_data.from }} → {{
                                bookmark.search_data.to }}</span>
                            <span class="opacity-50">|</span>
                            <span>{{ bookmark.search_data.date }}</span>
                            <span class="opacity-50">|</span>
                            <span>{{ bookmark.search_data.passengers?.ADT || 1 }} Adult(s)</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-[10px] text-gray-400">Saved on {{ new
                                Date(bookmark.created_at).toLocaleDateString() }}</span>
                            <button @click="removeBookmark(bookmark.id)"
                                class="text-gray-400 hover:text-red-500 transition-colors flex items-center gap-1"
                                title="Remove Bookmark">
                                <span class="material-icons text-base">bookmark_remove</span>
                                <span class="hidden sm:inline">Remove</span>
                            </button>
                        </div>
                    </div>

                    <!-- The actual flight card -->
                    <div class="-mt-1 relative z-10 shadow-md rounded-b-xl overflow-hidden border border-gray-200">
                        <FlightCard2 :flightInfo="bookmark.flight_data.flightInfo"
                            :price="bookmark.flight_data.price || bookmark.flight_data" :flightIndex="index"
                            :isExpanded="expandedFlightIndex === index" :isSelected="false" :isBookmarkedView="true"
                            @toggle-expand="toggleExpand" />
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-20 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="flex flex-col items-center gap-4">
                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-2">
                        <span class="material-icons text-5xl text-blue-300">book</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700">No bookmarked flights yet</h3>
                    <p class="text-base text-gray-500 max-w-sm mx-auto">
                        When you find a flight you like, click the bookmark icon to save it here for quick access later.
                    </p>
                    <a :href="route('flights.search')"
                        class="mt-4 px-6 py-2.5 bg-main text-white rounded-lg font-semibold hover:bg-blue-700 transition-all flex items-center gap-2">
                        <span class="material-icons text-sm">search</span>
                        Search Flights
                    </a>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Minimal styling, utilities cover most */
</style>
