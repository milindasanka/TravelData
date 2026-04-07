<template>
    <div ref="wrapperRef" class="relative">
        <TextInput :placeholder="placeholder" class="input w-full" v-model="search" @input="fetchAirports" />

        <ul v-if="results.length > 0 && search"
            class="absolute top-full left-0 bg-white border mt-1 rounded-lg shadow-lg z-10 max-h-60 overflow-y-auto">
            <li v-for="airport in results" :key="airport.code" @click="selectAirport(airport)"
                class="px-3 py-2 cursor-pointer hover:bg-gray-100">
                {{ airport.label }}
            </li>
        </ul>
    </div>
</template>

<script setup>
import TextInput from '@/Components/TextInput.vue'
import { ref, onMounted, onBeforeUnmount } from "vue";
import axios from "axios";
import _ from "lodash";

const props = defineProps({
    modelValue: String,
    placeholder: { type: String, default: "Search airport..." },
});
const emit = defineEmits(["update:modelValue"]);

const search = ref(props.modelValue || "");
const results = ref([]);
const wrapperRef = ref(null);

const fetchAirports = _.debounce(async () => {
    if (search.value.length < 2) {
        results.value = [];
        return;
    }
    const res = await axios.get("/flights/airports/search", { params: { q: search.value } });
    results.value = res.data;
}, 300);

const selectAirport = (airport) => {
    search.value = airport.label;
    results.value = [];
    emit("update:modelValue", airport.code); // pass code to parent
};

// Close when clicking outside
const handleClickOutside = (e) => {
    if (wrapperRef.value && !wrapperRef.value.contains(e.target)) {
        results.value = [];
    }
};
onMounted(() => document.addEventListener("click", handleClickOutside));
onBeforeUnmount(() => document.removeEventListener("click", handleClickOutside));
</script>
