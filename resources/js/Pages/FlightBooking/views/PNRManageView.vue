<template>
    <AuthenticatedLayout>
        <div class="flt-manage-page">
            <h1><i class="material-icons">manage_search</i> PNR Management</h1>

            <div class="flt-search-pnr-card">
                <input v-model="pnrInput" placeholder="Enter PNR locator (e.g. ABC123)" class="flt-pnr-input" />
                <button class="flt-retrieve-btn" @click="retrieve" :disabled="loading">
                    <i class="material-icons">{{ loading ? 'hourglass_empty' : 'search' }}</i>
                    {{ loading ? 'Loading...' : 'Retrieve PNR' }}
                </button>
            </div>

            <div v-if="pnrData" class="flt-pnr-detail">
                <div class="flt-card">
                    <div class="flt-detail-row"><span>PNR</span><strong>{{ pnrData.pnr_locator }}</strong></div>
                    <div class="flt-detail-row"><span>Status</span>
                        <FlightStatusBadge :status="pnrData.status" />
                    </div>
                    <div class="flt-detail-row"><span>Price</span><strong>{{ pnrData.currency }} {{ pnrData.total_price
                            }}</strong></div>
                </div>
                <div class="flt-card" v-if="pnrData.passengers?.length">
                    <h3>Passengers</h3>
                    <div v-for="p in pnrData.passengers" :key="p.id" class="flt-pax-row">
                        {{ p.title }} {{ p.first_name }} {{ p.last_name }} ({{ p.type }})
                    </div>
                </div>
                <div class="flt-card" v-if="pnrData.segments?.length">
                    <h3>Segments</h3>
                    <div v-for="s in pnrData.segments" :key="s.id" class="flt-seg-row">
                        <strong>{{ s.airline_code }}{{ s.flight_number }}</strong>
                        {{ s.departure_airport }} → {{ s.arrival_airport }}
                        <span class="flt-seg-time">{{ s.departure_datetime }}</span>
                    </div>
                </div>
            </div>
            <div v-if="error" class="flt-error">{{ error }}</div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlightStatusBadge from '../components/FlightStatusBadge.vue';
import flightApi from '../api/flightApi.js';

const props = defineProps({ pnr: { type: Object, default: null } });
const pnrInput = ref('');
const pnrData = ref(props.pnr || null);
const loading = ref(false);
const error = ref('');

onMounted(() => { if (props.pnr) pnrInput.value = props.pnr.pnr_locator; });

async function retrieve() {
    if (!pnrInput.value) return;
    loading.value = true; error.value = '';
    try {
        const res = await flightApi.retrievePNR(pnrInput.value);
        if (res.success) pnrData.value = res.data;
        else error.value = res.message;
    } catch (e) { error.value = e.response?.data?.message || e.message; }
    finally { loading.value = false; }
}
</script>

<style scoped>
.flt-manage-page {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.flt-manage-page h1 {
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
}

.flt-search-pnr-card {
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
}

.flt-pnr-input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    font-size: 1rem;
    text-transform: uppercase;
}

.flt-retrieve-btn {
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 12px 20px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
}

.flt-retrieve-btn:disabled {
    opacity: 0.6;
}

.flt-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    padding: 20px;
    margin-bottom: 12px;
}

.flt-card h3 {
    margin: 0 0 12px;
    font-size: 0.95rem;
}

.flt-detail-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f3f4f6;
}

.flt-detail-row span {
    color: #6b7280;
}

.flt-pax-row,
.flt-seg-row {
    padding: 8px 0;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    gap: 12px;
    align-items: center;
}

.flt-seg-time {
    color: #6b7280;
    font-size: 0.85rem;
    margin-left: auto;
}

.flt-error {
    color: #ef4444;
    margin-top: 12px;
}
</style>
