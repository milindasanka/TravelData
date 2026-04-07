<template>
    <AuthenticatedLayout>
        <div class="flt-confirm-page">
            <div class="flt-success-banner">
                <i class="material-icons">check_circle</i>
                <div>
                    <h1>Booking Confirmed</h1>
                    <p v-if="pnr?.pnr_locator">PNR: <strong>{{ pnr.pnr_locator }}</strong></p>
                </div>
            </div>

            <div class="flt-confirm-grid" v-if="pnr">
                <!-- PNR Details -->
                <div class="flt-card">
                    <h3><i class="material-icons">confirmation_number</i> PNR Details</h3>
                    <div class="flt-detail-row"><span>PNR Locator</span><strong>{{ pnr.pnr_locator || 'Pending'
                            }}</strong></div>
                    <div class="flt-detail-row"><span>Status</span>
                        <FlightStatusBadge :status="pnr.status" />
                    </div>
                    <div class="flt-detail-row"><span>Total Price</span><strong>{{ pnr.currency }} {{ pnr.total_price
                            }}</strong></div>
                    <div class="flt-detail-row" v-if="pnr.ticket_time_limit"><span>Ticket Deadline</span><strong>{{
                            pnr.ticket_time_limit }}</strong></div>
                </div>

                <!-- Segments -->
                <div class="flt-card" v-if="pnr.segments?.length">
                    <h3><i class="material-icons">flight</i> Flight Segments</h3>
                    <div v-for="seg in pnr.segments" :key="seg.id" class="flt-seg-row">
                        <div class="flt-seg-airline"><strong>{{ seg.airline_code }}{{ seg.flight_number }}</strong>
                        </div>
                        <div class="flt-seg-route">{{ seg.departure_airport }} → {{ seg.arrival_airport }}</div>
                        <div class="flt-seg-time">{{ seg.departure_datetime }}</div>
                    </div>
                </div>

                <!-- Passengers -->
                <div class="flt-card" v-if="pnr.passengers?.length">
                    <h3><i class="material-icons">people</i> Passengers</h3>
                    <div v-for="pax in pnr.passengers" :key="pax.id" class="flt-pax-row">
                        <span class="flt-pax-type">{{ pax.type }}</span>
                        <span>{{ pax.title }} {{ pax.first_name }} {{ pax.last_name }}</span>
                        <span v-if="pax.passport_number" class="flt-pax-pp">PP: {{ pax.passport_number }}</span>
                    </div>
                </div>
            </div>

            <div class="flt-confirm-actions">
                <button class="flt-btn-outline" @click="goBack"><i class="material-icons">search</i> New Search</button>
                <button class="flt-btn-primary" @click="issueTickets" :disabled="issuingTicket"
                    v-if="pnr?.status === 'confirmed'">
                    <i class="material-icons">{{ issuingTicket ? 'hourglass_empty' : 'receipt_long' }}</i>
                    {{ issuingTicket ? 'Issuing...' : 'Issue Ticket' }}
                </button>
                <button class="flt-btn-danger" @click="cancelBooking" :disabled="cancelling"
                    v-if="pnr?.status !== 'cancelled'">
                    <i class="material-icons">cancel</i> {{ cancelling ? 'Cancelling...' : 'Cancel PNR' }}
                </button>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlightStatusBadge from '../components/FlightStatusBadge.vue';
import flightApi from '../api/flightApi.js';

const props = defineProps({ pnr: { type: Object, default: null } });
const issuingTicket = ref(false);
const cancelling = ref(false);

function goBack() { router.visit(route('flt.search')); }

async function issueTickets() {
    if (!confirm('Issue tickets for this PNR?')) return;
    issuingTicket.value = true;
    try {
        await flightApi.issueTicket(props.pnr.id);
        router.reload();
    } catch (e) {
        alert('Failed: ' + (e.response?.data?.message || e.message));
    } finally { issuingTicket.value = false; }
}

async function cancelBooking() {
    if (!confirm('Cancel this booking?')) return;
    cancelling.value = true;
    try {
        await flightApi.cancelPNR(props.pnr.id);
        router.reload();
    } catch (e) {
        alert('Failed: ' + (e.response?.data?.message || e.message));
    } finally { cancelling.value = false; }
}
</script>

<style scoped>
.flt-confirm-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

.flt-success-banner {
    display: flex;
    align-items: center;
    gap: 16px;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    border-radius: 14px;
    padding: 24px 30px;
    margin-bottom: 24px;
}

.flt-success-banner i {
    font-size: 2.5rem;
    color: #059669;
}

.flt-success-banner h1 {
    margin: 0;
    font-size: 1.4rem;
    color: #064e3b;
}

.flt-success-banner p {
    margin: 4px 0 0;
    color: #065f46;
}

.flt-confirm-grid {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.flt-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    padding: 24px;
}

.flt-card h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 16px;
    font-size: 1rem;
    color: #1e3a5f;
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

.flt-seg-row {
    display: flex;
    gap: 16px;
    padding: 10px 0;
    border-bottom: 1px solid #f3f4f6;
    align-items: center;
}

.flt-seg-airline {
    min-width: 80px;
}

.flt-seg-time {
    color: #6b7280;
    font-size: 0.85rem;
    margin-left: auto;
}

.flt-pax-row {
    display: flex;
    gap: 12px;
    padding: 8px 0;
    border-bottom: 1px solid #f3f4f6;
    align-items: center;
}

.flt-pax-type {
    background: #dbeafe;
    color: #1d4ed8;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.flt-pax-pp {
    color: #6b7280;
    font-size: 0.8rem;
    margin-left: auto;
}

.flt-confirm-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
    justify-content: flex-end;
}

.flt-btn-outline {
    background: transparent;
    border: 2px solid #2563eb;
    color: #2563eb;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.flt-btn-primary {
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.flt-btn-danger {
    background: #ef4444;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.flt-btn-primary:disabled,
.flt-btn-danger:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
