<template>
    <AuthenticatedLayout>
        <div class="flt-passenger-page">
            <div class="flt-breadcrumb">
                <a :href="route('flt.search')"><i class="material-icons">arrow_back</i> Back to Search</a>
            </div>
            <h1><i class="material-icons">person</i> Passenger Details</h1>
            <p class="flt-subtitle" v-if="offerData">{{ offerData.airline }} {{ offerData.flightNumber }} &middot; {{
                offerData.origin }} → {{ offerData.destination }}</p>

            <form @submit.prevent="submitPNR">
                <div v-for="(pax, idx) in passengers" :key="idx" class="flt-pax-card">
                    <h3>Passenger {{ idx + 1 }} — {{ pax.type }}</h3>
                    <div class="flt-pax-grid">
                        <div class="flt-field">
                            <label>Title</label>
                            <select v-model="pax.title" required>
                                <option value="MR">Mr</option>
                                <option value="MRS">Mrs</option>
                                <option value="MS">Ms</option>
                                <option value="MSTR">Master</option>
                                <option value="MISS">Miss</option>
                            </select>
                        </div>
                        <div class="flt-field">
                            <label>First Name</label>
                            <input v-model="pax.first_name" required placeholder="As in passport" />
                        </div>
                        <div class="flt-field">
                            <label>Last Name</label>
                            <input v-model="pax.last_name" required placeholder="As in passport" />
                        </div>
                        <div class="flt-field">
                            <label>Gender</label>
                            <select v-model="pax.gender" required>
                                <option value="M">Male</option>
                                <option value="F">Female</option>
                            </select>
                        </div>
                        <div class="flt-field">
                            <label>Date of Birth</label>
                            <input type="date" v-model="pax.date_of_birth" :max="today" required />
                        </div>
                        <div class="flt-field">
                            <label>Nationality</label>
                            <input v-model="pax.nationality" maxlength="2" placeholder="e.g. LK" />
                        </div>
                        <div class="flt-field">
                            <label>Passport Number</label>
                            <input v-model="pax.passport_number" placeholder="Passport number" />
                        </div>
                        <div class="flt-field">
                            <label>Passport Expiry</label>
                            <input type="date" v-model="pax.passport_expiry" :min="today" />
                        </div>
                        <div class="flt-field">
                            <label>Passport Country</label>
                            <input v-model="pax.passport_country" maxlength="2" placeholder="e.g. LK" />
                        </div>
                    </div>
                </div>

                <div class="flt-contact-card">
                    <h3><i class="material-icons">contact_phone</i> Contact Information</h3>
                    <div class="flt-pax-grid">
                        <div class="flt-field"><label>Email</label><input type="email" v-model="contactEmail"
                                required /></div>
                        <div class="flt-field"><label>Phone</label><input v-model="contactPhone" required
                                placeholder="+94..." /></div>
                    </div>
                </div>

                <div class="flt-actions">
                    <button type="submit" class="flt-submit-btn" :disabled="submitting">
                        <i class="material-icons">{{ submitting ? 'hourglass_empty' : 'confirmation_number' }}</i>
                        {{ submitting ? 'Creating PNR...' : 'Create Booking' }}
                    </button>
                </div>
                <div v-if="errorMsg" class="flt-error">{{ errorMsg }}</div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    searchId: { type: [String, Number], default: null },
    offerId: { type: [String, Number], default: null },
    offerData: { type: Object, default: null },
    countries: { type: Array, default: () => [] },
});

const page = usePage();
const today = new Date().toISOString().split('T')[0];
const submitting = ref(false);
const errorMsg = ref('');

// Build passenger forms based on search data (stored in session or query)
const passengers = ref([]);
const contactEmail = ref('');
const contactPhone = ref('');

onMounted(() => {
    // Default: 1 adult
    const adultsCount = page.props.searchParams?.adults || 1;
    const childrenCount = page.props.searchParams?.children || 0;
    const infantsCount = page.props.searchParams?.infants || 0;

    for (let i = 0; i < adultsCount; i++) passengers.value.push(makePax('ADT'));
    for (let i = 0; i < childrenCount; i++) passengers.value.push(makePax('CHD'));
    for (let i = 0; i < infantsCount; i++) passengers.value.push(makePax('INF'));
    if (passengers.value.length === 0) passengers.value.push(makePax('ADT'));
});

function makePax(type) {
    return { type, title: 'MR', first_name: '', last_name: '', gender: 'M', date_of_birth: '', nationality: '', passport_number: '', passport_expiry: '', passport_country: '', email: '', phone: '' };
}

function submitPNR() {
    submitting.value = true;
    errorMsg.value = '';
    router.post(route('flt.create.pnr'), {
        offer_id: props.offerId,
        passengers: passengers.value,
        email: contactEmail.value,
        phone: contactPhone.value,
    }, {
        onError: (errors) => {
            errorMsg.value = errors.pnr || Object.values(errors).flat().join(', ');
            submitting.value = false;
        },
        onFinish: () => { submitting.value = false; },
    });
}
</script>

<style scoped>
.flt-passenger-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

.flt-breadcrumb {
    margin-bottom: 16px;
}

.flt-breadcrumb a {
    color: #2563eb;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.85rem;
}

.flt-passenger-page h1 {
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 4px;
}

.flt-subtitle {
    color: #6b7280;
    margin-bottom: 24px;
}

.flt-pax-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    padding: 24px;
    margin-bottom: 16px;
}

.flt-pax-card h3 {
    margin: 0 0 16px;
    font-size: 1rem;
    color: #1e3a5f;
}

.flt-pax-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.flt-field label {
    display: block;
    font-size: 0.75rem;
    color: #6b7280;
    margin-bottom: 4px;
    font-weight: 600;
    text-transform: uppercase;
}

.flt-field input,
.flt-field select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.9rem;
}

.flt-contact-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    padding: 24px;
    margin-bottom: 16px;
}

.flt-contact-card h3 {
    margin: 0 0 16px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.flt-actions {
    text-align: right;
    margin-top: 16px;
}

.flt-submit-btn {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    border: none;
    padding: 14px 28px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.flt-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
}

.flt-submit-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.flt-error {
    color: #ef4444;
    margin-top: 12px;
}

@media (max-width: 768px) {
    .flt-pax-grid {
        grid-template-columns: 1fr;
    }
}
</style>
