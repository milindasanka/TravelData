<template>
    <div class="flt-airport-ac" ref="wrapperRef">
        <input type="text" v-model="query" @input="onInput" @focus="showDropdown = true" :placeholder="placeholder"
            class="flt-ac-input" autocomplete="off" />
        <ul v-if="showDropdown && filtered.length" class="flt-ac-list">
            <li v-for="ap in filtered" :key="ap.iata_code" @click="select(ap)" class="flt-ac-item">
                <strong>{{ ap.iata_code }}</strong> — {{ ap.name }}
            </li>
        </ul>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    airports: { type: Array, default: () => [] },
    placeholder: { type: String, default: 'Airport code' },
});
const emit = defineEmits(['update:modelValue']);

const query = ref(props.modelValue || '');
const showDropdown = ref(false);
const wrapperRef = ref(null);

watch(() => props.modelValue, v => { if (v !== query.value) query.value = v; });

const filtered = computed(() => {
    if (!query.value || query.value.length < 1) return [];
    const q = query.value.toLowerCase();
    return props.airports
        .filter(a => a.iata_code?.toLowerCase().includes(q) || a.name?.toLowerCase().includes(q))
        .slice(0, 15);
});

function onInput() {
    showDropdown.value = true;
    // Also emit the raw typed value so manual IATA entry works
    emit('update:modelValue', query.value?.toUpperCase());
}
function select(ap) {
    query.value = ap.iata_code;
    emit('update:modelValue', ap.iata_code);
    showDropdown.value = false;
}

function onClickOutside(e) {
    if (wrapperRef.value && !wrapperRef.value.contains(e.target)) showDropdown.value = false;
}
onMounted(() => document.addEventListener('click', onClickOutside));
onUnmounted(() => document.removeEventListener('click', onClickOutside));
</script>

<style scoped>
.flt-airport-ac {
    position: relative;
}

.flt-ac-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.9rem;
}

.flt-ac-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    max-height: 220px;
    overflow-y: auto;
    z-index: 100;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    list-style: none;
    padding: 4px;
    margin: 4px 0 0;
}

.flt-ac-item {
    padding: 8px 12px;
    cursor: pointer;
    font-size: 0.85rem;
    border-radius: 6px;
}

.flt-ac-item:hover {
    background: #eff6ff;
}

.flt-ac-item strong {
    color: #2563eb;
}
</style>
