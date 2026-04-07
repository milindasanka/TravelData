<template>
    <span :class="['flt-status-badge', `flt-status-${status}`]">
        <i :class="iconClass"></i> {{ label }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: { type: String, default: 'draft' },
});

const statusMap = {
    draft: { label: 'Draft', icon: 'fas fa-pencil-alt', color: '#6b7280' },
    confirmed: { label: 'Confirmed', icon: 'fas fa-check-circle', color: '#3b82f6' },
    ticketed: { label: 'Ticketed', icon: 'fas fa-ticket-alt', color: '#10b981' },
    cancelled: { label: 'Cancelled', icon: 'fas fa-times-circle', color: '#ef4444' },
    issued: { label: 'Issued', icon: 'fas fa-check', color: '#10b981' },
    void: { label: 'Void', icon: 'fas fa-ban', color: '#f59e0b' },
    refunded: { label: 'Refunded', icon: 'fas fa-undo', color: '#8b5cf6' },
    exchanged: { label: 'Exchanged', icon: 'fas fa-exchange-alt', color: '#f97316' },
};

const info = computed(() => statusMap[props.status] || statusMap.draft);
const label = computed(() => info.value.label);
const iconClass = computed(() => info.value.icon);
</script>

<style scoped>
.flt-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

.flt-status-badge i {
    font-size: 0.7rem;
}

.flt-status-draft {
    background: #f3f4f6;
    color: #6b7280;
}

.flt-status-confirmed {
    background: #dbeafe;
    color: #1d4ed8;
}

.flt-status-ticketed {
    background: #d1fae5;
    color: #047857;
}

.flt-status-cancelled {
    background: #fee2e2;
    color: #b91c1c;
}

.flt-status-issued {
    background: #d1fae5;
    color: #047857;
}

.flt-status-void {
    background: #fef3c7;
    color: #92400e;
}

.flt-status-refunded {
    background: #ede9fe;
    color: #6d28d9;
}

.flt-status-exchanged {
    background: #ffedd5;
    color: #c2410c;
}
</style>
