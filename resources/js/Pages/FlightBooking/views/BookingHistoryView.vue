<template>
    <AuthenticatedLayout>
        <div class="flt-history-page">
            <div class="flt-history-header">
                <h1><i class="material-icons">{{ mode === 'tickets' ? 'receipt_long' : 'history' }}</i>
                    {{ mode === 'tickets' ? 'Issued Tickets' : 'Booking History' }}
                </h1>
                <div class="flt-history-tabs">
                    <a :href="route('flt.bookings')" :class="{ active: mode !== 'tickets' }">Bookings</a>
                    <a :href="route('flt.tickets')" :class="{ active: mode === 'tickets' }">Tickets</a>
                </div>
            </div>

            <!-- Bookings Mode -->
            <template v-if="mode !== 'tickets' && bookings?.data?.length">
                <div v-for="b in bookings.data" :key="b.id" class="flt-booking-row">
                    <div class="flt-br-pnr"><strong>{{ b.pnr_locator || '—' }}</strong></div>
                    <div class="flt-br-route" v-if="b.segments?.length">{{ b.segments[0]?.departure_airport }} → {{
                        b.segments[b.segments.length - 1]?.arrival_airport }}</div>
                    <div class="flt-br-price">{{ b.currency }} {{ b.total_price }}</div>
                    <FlightStatusBadge :status="b.status" />
                    <div class="flt-br-date">{{ new Date(b.created_at).toLocaleDateString() }}</div>
                    <a :href="route('flt.booking.confirm', { pnr_id: b.id })" class="flt-br-link">View</a>
                </div>
            </template>

            <!-- Tickets Mode -->
            <template v-if="mode === 'tickets' && tickets?.data?.length">
                <div v-for="t in tickets.data" :key="t.id" class="flt-booking-row">
                    <div class="flt-br-pnr"><strong>{{ t.ticket_number || '—' }}</strong></div>
                    <div>{{ t.passenger?.first_name }} {{ t.passenger?.last_name }}</div>
                    <FlightStatusBadge :status="t.status" />
                    <div class="flt-br-date">{{ t.issued_at ? new Date(t.issued_at).toLocaleDateString() : '—' }}</div>
                </div>
            </template>

            <div v-if="isEmpty" class="flt-empty">
                <i class="material-icons">inbox</i>
                <p>No {{ mode === 'tickets' ? 'tickets' : 'bookings' }} found.</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlightStatusBadge from '../components/FlightStatusBadge.vue';

const props = defineProps({
    bookings: { type: Object, default: null },
    tickets: { type: Object, default: null },
    mode: { type: String, default: 'bookings' },
});

const isEmpty = computed(() => {
    if (props.mode === 'tickets') return !props.tickets?.data?.length;
    return !props.bookings?.data?.length;
});
</script>

<style scoped>
.flt-history-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
}

.flt-history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
}

.flt-history-header h1 {
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
}

.flt-history-tabs {
    display: flex;
    gap: 4px;
}

.flt-history-tabs a {
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    color: #6b7280;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.flt-history-tabs a.active {
    background: #2563eb;
    color: #fff;
}

.flt-booking-row {
    display: flex;
    align-items: center;
    gap: 16px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    padding: 16px 20px;
    margin-bottom: 10px;
    transition: all 0.2s;
}

.flt-booking-row:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.flt-br-pnr {
    min-width: 100px;
}

.flt-br-route {
    flex: 1;
    color: #374151;
}

.flt-br-price {
    font-weight: 700;
    color: #2563eb;
}

.flt-br-date {
    color: #9ca3af;
    font-size: 0.85rem;
}

.flt-br-link {
    color: #2563eb;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
}

.flt-empty {
    text-align: center;
    padding: 60px;
    color: #9ca3af;
}

.flt-empty i {
    font-size: 3rem;
}
</style>
