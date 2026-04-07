<script setup>
import { ref, computed, watch } from "vue";
import { } from 'vue';
import OutlineButton from '@/Components/OutlineButton.vue'
import airlinesData from '@/data/airlines.json'
import Accordion from 'primevue/accordion';
import AccordionPanel from 'primevue/accordionpanel';
import AccordionHeader from 'primevue/accordionheader';
import AccordionContent from 'primevue/accordioncontent';
import Checkbox from 'primevue/checkbox';

const props = defineProps({
    airlines: { type: Array, default: () => [] },
    selectedAirlines: { type: Array, default: () => [] },
    selectedCategories: { type: Array, default: () => [] },
    minFinalPrice: { type: Number, default: 0 },
    maxFinalPrice: { type: Number, default: 0 }
});

const emit = defineEmits(['filter-change', 'filter-reset']);

// Reactive state
const selectedAirlines = ref([...props.selectedAirlines]);
const selectedCategories = ref([...props.selectedCategories]);
const selectedStop = ref([]);

// Price range
const minPrice = ref(props.minFinalPrice)
const maxPrice = ref(props.maxFinalPrice)

// Watch for prop changes
watch(() => props.minFinalPrice, (newVal) => {
    minPrice.value = newVal;
});

watch(() => props.maxFinalPrice, (newVal) => {
    maxPrice.value = newVal;
});

// Keep validation in sync
watch(minPrice, (newVal) => {
    if (newVal > maxPrice.value) {
        maxPrice.value = newVal
    }
    applyFilter();
})

watch(maxPrice, (newVal) => {
    if (newVal < minPrice.value) {
        minPrice.value = newVal
    }
    applyFilter();
})

// Auto-trigger filter on any change
watch(selectedAirlines, () => {
    applyFilter();
}, { deep: true });

watch(selectedCategories, () => {
    applyFilter();
}, { deep: true });

watch(selectedStop, () => {
    applyFilter();
}, { deep: true });

// Reset
function resetFilter() {
    selectedAirlines.value = [];
    selectedCategories.value = [];
    selectedStop.value = [];
    minPrice.value = props.minFinalPrice;
    maxPrice.value = props.maxFinalPrice;
    emit('filter-reset');
};

// Apply
function applyFilter() {
    emit('filter-change', {
        selectedAirlines: selectedAirlines.value || [],
        selectedCategories: selectedCategories.value || [],
        selectedStop: selectedStop.value || [],
        minPrice: minPrice.value,
        maxPrice: maxPrice.value,
    });
};

// Filter sections
const categories = [
    { key: 'nonstop', name: 'Nonstop only', icon: 'flight' },
    { key: 'free_baggage', name: 'Includes free baggage', icon: 'luggage' },
    { key: 'carry_on_baggage', name: 'Carry-on baggage included', icon: 'work' },
];

// Create a map for quick airline lookup
const airlineMap = Object.fromEntries(
    airlinesData.map(a => [a.iata_designator, {
        name: a.airline_name,
        logo: a.logo_url // Assuming your airlines.json has a logo_url field
    }])
)

// Mapped airlines with logo support
const mappedAirlines = computed(() =>
    props.airlines.map(code => ({
        key: code,
        name: airlineMap[code]?.name || code,
        logo: airlineMap[code]?.logo || null
    }))
)

// Function to get airline logo URL
// Option 1: If you have logos in your assets folder
const getAirlineLogo = (airlineCode) => {
    // Using local assets (uncomment if you have logos in assets)
    // return `/images/airlines/${airlineCode}.png`;

    // Using a CDN service (example)
    return `https://images.kiwi.com/airlines/64/${airlineCode}.png`;
}

// Image error handler
const handleImageError = (event) => {
    event.target.style.display = 'none';
    event.target.nextElementSibling.style.display = 'flex';
}

const stops = [
    { key: '1_transfer_or_less', name: '1 Transfer Or Less', icon: 'connecting_airports' },
];

// Mobile filter toggle
const isMobileFilterOpen = ref(false);
const toggleMobileFilter = () => {
    isMobileFilterOpen.value = !isMobileFilterOpen.value;
};

// Active filters count
const activeFiltersCount = computed(() => {
    let count = selectedAirlines.value.length + selectedCategories.value.length + selectedStop.value.length;

    // Add count if price range is modified
    if (minPrice.value !== props.minFinalPrice || maxPrice.value !== props.maxFinalPrice) {
        count++;
    }

    return count;
});
</script>

<template>
    <div>
        <!-- Mobile Toggle Button - Modern Design -->
        <div class="lg:hidden mb-2">
            <button @click="toggleMobileFilter"
                class="w-full bg-gradient-to-r px-3 from-pink-600 to-pink-700 text-white py-3 rounded-xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2 font-semibold relative overflow-hidden">
                <span class="material-icons text-lg">tune</span>
                <span>Filters</span>
                <span v-if="activeFiltersCount > 0"
                    class="absolute right-3 top-1/2 -translate-y-1/2 bg-white text-pink-700 text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">
                    {{ activeFiltersCount }}
                </span>
                <span class="material-icons text-lg ml-auto">{{ isMobileFilterOpen ? 'expand_less' : 'expand_more'
                    }}</span>
            </button>
        </div>

        <!-- Filter Panel -->
        <div :class="[
            'bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden',
            'transition-all duration-300 ease-in-out',
            { 'hidden lg:block': !isMobileFilterOpen },
            { 'block': isMobileFilterOpen }
        ]">
            <!-- Header with Gradient -->
            <div class="bg-gradient-to-r from-pink-600 to-pink-700 p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-white">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center backdrop-blur-sm">
                            <span class="material-icons text-lg">tune</span>
                        </div>
                        <div>
                            <h2 class="font-bold text-base">Filters</h2>
                            <p class="text-xs text-pink-100">Refine your search</p>
                        </div>
                    </div>
                    <div v-if="activeFiltersCount > 0"
                        class="bg-white text-pink-700 text-xs font-bold px-3 py-1 rounded-full">
                        {{ activeFiltersCount }} Active
                    </div>
                </div>
            </div>

            <!-- Filter Body -->
            <div class="p-4 overflow-y-auto max-h-[calc(100vh-280px)] lg:max-h-none">

                <!-- Price Range Filter with Modern Design -->
                <div class="mb-6 p-4 rounded-xl border border-main">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 bg-main rounded-lg flex items-center justify-center">
                            <span class="material-icons text-white text-sm">payments</span>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800">Price Range</h3>
                    </div>
                    <div class="flex gap-3">
                        <!-- Min Price -->
                        <div class="flex flex-col flex-1">
                            <label for="minPrice"
                                class="text-xs font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <span class="material-icons text-sm text-main">arrow_downward</span>
                                Minimum
                            </label>
                            <div class="relative">
                                <input id="minPrice" type="number" v-model.number="minPrice" :min="props.minFinalPrice"
                                    :max="maxPrice"
                                    class="w-full border-2 border-gray-200 bg-white rounded-lg p-2.5 text-sm font-semibold focus:ring-2 focus:ring-gray-500 focus:border-blue-500 transition-all"
                                    placeholder="Min" />
                            </div>
                            <span v-if="minPrice > maxPrice" class="text-xs text-red-600 mt-1 flex items-center gap-1">
                                <span class="material-icons text-xs">error</span>
                                Too high!
                            </span>
                        </div>

                        <!-- Max Price -->
                        <div class="flex flex-col flex-1">
                            <label for="maxPrice"
                                class="text-xs font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <span class="material-icons text-sm text-main">arrow_upward</span>
                                Maximum
                            </label>
                            <div class="relative">
                                <input id="maxPrice" type="number" v-model.number="maxPrice" :min="minPrice"
                                    :max="props.maxBasicPrice"
                                    class="w-full border-2 border-gray-200 bg-white rounded-lg p-2.5 text-sm font-semibold focus:ring-2 focus:ring-gray-500 focus:border-blue-500 transition-all"
                                    placeholder="Max" />
                            </div>
                            <span v-if="maxPrice < minPrice" class="text-xs text-red-600 mt-1 flex items-center gap-1">
                                <span class="material-icons text-xs">error</span>
                                Too low!
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Recommended Options with Icons -->
                <div class="mb-4">
                    <Accordion value="0" class="modern-accordion">
                        <AccordionPanel value="0">
                            <AccordionHeader
                                class="text-sm font-bold flex items-center gap-2 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg px-3 py-2 hover:from-pink-100 hover:to-purple-100 transition-all">
                                <span class="material-icons text-pink-600 text-base">recommend</span>
                                Recommended Options
                            </AccordionHeader>
                            <AccordionContent>
                                <div class="space-y">
                                    <div v-for="category of categories" :key="category.key"
                                        class="flex items-center gap-3 rounded-lg hover:bg-pink-100 transition-colors group cursor-pointer pl-3">
                                        <Checkbox v-model="selectedCategories" :inputId="category.key" name="category"
                                            :value="category.name" class="modern-checkbox" />
                                        <label :for="category.key"
                                            class="text-sm cursor-pointer flex items-center gap-2 flex-1 pt-1">
                                            <span
                                                class="material-icons text-base text-gray-400 group-hover:text-pink-600 transition-colors">
                                                {{ category.icon }}
                                            </span>
                                            <span class="font-medium text-gray-700 group-hover:text-gray-900">{{
                                                category.name }}</span>
                                        </label>
                                    </div>
                                </div>
                            </AccordionContent>
                        </AccordionPanel>
                    </Accordion>
                </div>

                <!-- Airlines with Logos -->
                <div class="mb-4">
                    <Accordion value="0" class="modern-accordion">
                        <AccordionPanel value="0">
                            <AccordionHeader
                                class="text-sm font-bold flex items-center gap-2 bg-gradient-to-r from-main to-cyan-50 rounded-lg px-3 py-2 hover:from-blue-100 hover:to-cyan-100 transition-all">
                                <span class="material-icons text-main text-base">airlines</span>
                                Airlines
                                <span v-if="selectedAirlines.length > 0"
                                    class="ml-auto mr-3 bg-main text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                    {{ selectedAirlines.length }}
                                </span>
                            </AccordionHeader>
                            <AccordionContent>
                                <div class="max-h-72 overflow-y-auto pr-2 custom-scrollbar">
                                    <div v-for="airline of mappedAirlines" :key="airline.key"
                                        class="flex items-center gap-3 py-2 rounded-lg hover:bg-pink-100 transition-colors group cursor-pointer pl-3">
                                        <Checkbox v-model="selectedAirlines" :inputId="airline.key" name="airlines"
                                            :value="airline.key" class="modern-checkbox" />
                                        <label :for="airline.key"
                                            class="text-sm cursor-pointer flex items-center gap-3 flex-1">
                                            <!-- Airline Logo Container -->
                                            <div class="relative w-8 h-8 flex-shrink-0">
                                                <!-- Airline Logo Image -->
                                                <img :src="airline.logo || getAirlineLogo(airline.key)"
                                                    :alt="airline.name"
                                                    class="w-8 h-8 rounded-md object-contain bg-white border border-gray-200 shadow-sm"
                                                    @error="handleImageError" />
                                                <!-- Fallback Icon -->
                                                <div
                                                    class="absolute inset-0 w-8 h-8 rounded-md bg-gradient-to-br from-blue-50 to-cyan-50 border border-gray-200 items-center justify-center hidden">
                                                    <span class="material-icons text-xs text-main">flight</span>
                                                </div>
                                            </div>
                                            <!-- Airline Name -->
                                            <div class="flex flex-col">
                                                <span
                                                    class="font-medium text-gray-700 group-hover:text-gray-900 text-sm">
                                                    {{ airline.name }}
                                                </span>
                                                <span class="text-xs text-gray-500">{{ airline.key }}</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </AccordionContent>
                        </AccordionPanel>
                    </Accordion>
                </div>

                <!-- Stops -->
                <div class="mb-4">
                    <Accordion value="0" class="modern-accordion">
                        <AccordionPanel value="0">
                            <AccordionHeader
                                class="text-sm font-bold flex items-center gap-2 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg px-3 py-2 hover:from-green-100 hover:to-emerald-100 transition-all">
                                <span class="material-icons text-green-600 text-base">connecting_airports</span>
                                Number of Stops
                            </AccordionHeader>
                            <AccordionContent>
                                <div class="space-y-2">
                                    <div v-for="stop of stops" :key="stop.key"
                                        class="flex items-center gap-3 rounded-lg hover:bg-pink-100 transition-colors group cursor-pointer pl-3">
                                        <Checkbox v-model="selectedStop" :inputId="stop.key" name="stops"
                                            :value="stop.name" class="modern-checkbox" />
                                        <label :for="stop.key"
                                            class="text-sm cursor-pointer flex items-center gap-2 flex-1 pt-1">
                                            <span
                                                class="material-icons text-base text-gray-400 group-hover:text-main transition-colors">
                                                {{ stop.icon }}
                                            </span>
                                            <span class="font-medium text-gray-700 group-hover:text-gray-900">{{
                                                stop.name }}</span>
                                        </label>
                                    </div>
                                </div>
                            </AccordionContent>
                        </AccordionPanel>
                    </Accordion>
                </div>
            </div>

            <!-- Footer Actions - Only Reset Button -->
            <div class="border-t border-gray-200 p-2 bg-gray-50">
                <div class="flex gap-2">
                    <button @click="resetFilter"
                        class="w-full bg-white border-2 border-gray-300 text-gray-700 py-2.5 rounded-lg font-semibold text-sm hover:bg-gray-50 hover:border-gray-400 transition-all flex items-center justify-center gap-1.5">
                        <span class="material-icons text-sm">restart_alt</span>
                        Reset All Filters
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #ec4899, #db2777);
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #db2777, #be185d);
}

/* Modern Accordion Styling */
.modern-accordion :deep(.p-accordion-header-link) {
    border: none !important;
    background: transparent !important;
    padding: 0 !important;
}

.modern-accordion :deep(.p-accordion-header-link:focus) {
    box-shadow: none !important;
}

.modern-accordion :deep(.p-accordion-content) {
    border: none !important;
    padding: 0 !important;
    background: transparent !important;
}

/* Modern Checkbox Styling */
:deep(.p-checkbox) {
    width: 20px;
    height: 20px;
}

:deep(.p-checkbox .p-checkbox-box) {
    width: 20px;
    height: 20px;
    border: 2px solid #cbd5e1;
    border-radius: 6px;
    transition: all 0.2s ease;
}

:deep(.p-checkbox:not(.p-checkbox-checked) .p-checkbox-box:hover) {
    border-color: #ec4899;
    background: #fdf2f8;
}

:deep(.p-checkbox-checked .p-checkbox-box) {
    background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
    border-color: #ec4899;
}

:deep(.p-checkbox-checked .p-checkbox-box .p-checkbox-icon) {
    color: white;
    font-size: 14px;
}

/* Input Focus Glow Effect */
input[type="number"]:focus {
    box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.1);
}

/* Smooth Transitions */
* {
    transition: all 0.2s ease;
}

/* Airline Logo Styles */
img[alt] {
    font-size: 0;
    /* Hide broken image alt text */
}
</style>
