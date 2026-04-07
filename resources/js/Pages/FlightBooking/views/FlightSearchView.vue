<template>
    <AuthenticatedLayout>
        <div class="flt-search-page">
            <!-- Header -->
            <div class="flt-hero">
                <div class="flt-hero-content">
                    <h1><i class="material-icons">flight</i> Flight Search</h1>
                    <p>Find the best fares across thousands of routes</p>
                </div>
            </div>

            <!-- Search Form -->
            <div class="flt-search-card">
                <form @submit.prevent="submitSearch">
                    <!-- Trip Type -->
                    <div class="flt-trip-tabs">
                        <button
                            type="button"
                            v-for="t in tripTypes"
                            :key="t.value"
                            :class="[
                                'flt-tab',
                                { active: form.trip_type === t.value },
                            ]"
                            @click="form.trip_type = t.value"
                        >
                            <i class="material-icons">{{ t.icon }}</i>
                            {{ t.label }}
                        </button>
                    </div>

                    <!-- Route Fields -->
                    <div class="flt-form-grid">
                        <div class="flt-field">
                            <label>From</label>
                            <AirportAutocomplete
                                v-model="form.origin"
                                :airports="airports"
                                placeholder="Origin airport"
                            />
                        </div>
                        <button
                            type="button"
                            class="flt-swap-btn"
                            @click="swapAirports"
                        >
                            <i class="material-icons">swap_horiz</i>
                        </button>
                        <div class="flt-field">
                            <label>To</label>
                            <AirportAutocomplete
                                v-model="form.destination"
                                :airports="airports"
                                placeholder="Destination"
                            />
                        </div>
                        <div class="flt-field">
                            <label>Departure</label>
                            <input
                                type="date"
                                v-model="form.departure_date"
                                :min="today"
                                required
                            />
                        </div>
                        <div
                            class="flt-field"
                            v-if="form.trip_type === 'round_trip'"
                        >
                            <label>Return</label>
                            <input
                                type="date"
                                v-model="form.return_date"
                                :min="form.departure_date"
                            />
                        </div>
                    </div>

                    <!-- Passengers & Cabin -->
                    <div class="flt-pax-row">
                        <div class="flt-field-sm">
                            <label>Adults</label>
                            <select v-model.number="form.adults">
                                <option v-for="n in 9" :key="n" :value="n">
                                    {{ n }}
                                </option>
                            </select>
                        </div>
                        <div class="flt-field-sm">
                            <label>Children</label>
                            <select v-model.number="form.children">
                                <option
                                    v-for="n in 9"
                                    :key="n - 1"
                                    :value="n - 1"
                                >
                                    {{ n - 1 }}
                                </option>
                            </select>
                        </div>
                        <div class="flt-field-sm">
                            <label>Infants</label>
                            <select v-model.number="form.infants">
                                <option
                                    v-for="n in 5"
                                    :key="n - 1"
                                    :value="n - 1"
                                >
                                    {{ n - 1 }}
                                </option>
                            </select>
                        </div>
                        <div class="flt-field-sm">
                            <label>Cabin</label>
                            <select v-model="form.cabin_class">
                                <option
                                    v-for="c in cabins"
                                    :key="c.value"
                                    :value="c.value"
                                >
                                    {{ c.label }}
                                </option>
                            </select>
                        </div>
                        <button
                            type="submit"
                            class="flt-search-btn"
                            :disabled="searching"
                        >
                            <i class="material-icons">{{
                                searching ? "hourglass_empty" : "search"
                            }}</i>
                            {{ searching ? "Searching..." : "Search Flights" }}
                        </button>
                    </div>

                    <div v-if="$page.props.errors?.search" class="flt-error">
                        {{ $page.props.errors.search }}
                    </div>
                </form>
            </div>

            <!-- Results -->
            <div v-if="searchResults" class="flt-results">
                <h2>{{ resultCount }} Flights Found</h2>
                <p class="flt-results-meta" v-if="searchParams">
                    {{ searchParams.origin }} →
                    {{ searchParams.destination }} &middot;
                    {{ searchParams.departure_date }}
                </p>

                <div class="flt-results-list" v-if="parsedOffers.length">
                    <div
                        v-for="(offer, idx) in parsedOffers"
                        :key="idx"
                        class="flt-result-card"
                    >
                        <div class="flt-rc-airline">
                            <strong>{{ offer.airline }}</strong>
                            <span class="flt-rc-flight">{{
                                offer.flightNumber
                            }}</span>
                        </div>
                        <div class="flt-rc-route">
                            <div class="flt-rc-city">
                                <span class="flt-rc-time">{{
                                    offer.departureTime
                                }}</span>
                                <span class="flt-rc-code">{{
                                    offer.origin
                                }}</span>
                            </div>
                            <div class="flt-rc-arrow">
                                <span>{{ offer.duration }}</span>
                                <div class="flt-rc-line"></div>
                                <span>{{
                                    offer.stops > 0
                                        ? offer.stops + " stop(s)"
                                        : "Direct"
                                }}</span>
                            </div>
                            <div class="flt-rc-city">
                                <span class="flt-rc-time">{{
                                    offer.arrivalTime
                                }}</span>
                                <span class="flt-rc-code">{{
                                    offer.destination
                                }}</span>
                            </div>
                        </div>
                        <div class="flt-rc-price">
                            <span class="flt-rc-amount"
                                >{{ offer.currency }}
                                {{ offer.totalPrice }}</span
                            >
                            <small>per person</small>
                            <button
                                class="flt-select-btn"
                                @click="selectOffer(offer, idx)"
                            >
                                Select
                            </button>
                        </div>
                    </div>
                </div>
                <div v-else class="flt-no-results">
                    <i class="material-icons">flight_land</i>
                    <p>No flights found. Try different dates or airports.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import { useForm, router } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import AirportAutocomplete from "../components/AirportAutocomplete.vue";

const props = defineProps({
    airports: { type: Array, default: () => [] },
    searchResults: { type: Object, default: null },
    searchId: { type: Number, default: null },
    searchParams: { type: Object, default: null },
});

const today = new Date().toISOString().split("T")[0];
const searching = ref(false);

const tripTypes = [
    { value: "one_way", label: "One Way", icon: "trending_flat" },
    { value: "round_trip", label: "Round Trip", icon: "sync_alt" },
    { value: "multi_city", label: "Multi City", icon: "alt_route" },
];

const cabins = [
    { value: "Y", label: "Economy" },
    { value: "W", label: "Prem. Economy" },
    { value: "C", label: "Business" },
    { value: "F", label: "First" },
];

const form = useForm({
    origin: props.searchParams?.origin || "",
    destination: props.searchParams?.destination || "",
    departure_date: props.searchParams?.departure_date || "",
    return_date: props.searchParams?.return_date || "",
    adults: props.searchParams?.adults || 1,
    children: props.searchParams?.children || 0,
    infants: props.searchParams?.infants || 0,
    cabin_class: props.searchParams?.cabin_class || "Y",
    trip_type: props.searchParams?.trip_type || "one_way",
});

function swapAirports() {
    [form.origin, form.destination] = [form.destination, form.origin];
}

function submitSearch() {
    searching.value = true;
    form.post(route("flt.search.submit"), {
        preserveScroll: true,
        onFinish: () => {
            searching.value = false;
        },
    });
}

const parsedOffers = computed(() => {
    if (!props.searchResults) return [];
    try {
        const body = props.searchResults;
        // The actual key is Fare_MasterPricerTravelBoardSearchReply
        const reply = body?.Fare_MasterPricerTravelBoardSearchReply || body;
        const recs = reply?.recommendation || [];
        const list = Array.isArray(recs) ? recs : [recs];
        return list
            .filter(Boolean)
            .map((rec) => parseRecommendation(rec, reply))
            .slice(0, 50);
    } catch {
        return [];
    }
});

const resultCount = computed(() => parsedOffers.value.length);

function parseRecommendation(rec, reply) {
    const monDetail = rec?.recPriceInfo?.monetaryDetail;
    const monList = Array.isArray(monDetail)
        ? monDetail
        : [monDetail].filter(Boolean);
    const totalPrice = monList[0]?.amount || "0";
    const taxAmount = monList[1]?.amount || "0";
    const currency = "LKR";

    const segRefs = rec?.segmentFlightRef;
    const segRefList = Array.isArray(segRefs)
        ? segRefs
        : [segRefs].filter(Boolean);

    const flights = reply?.flightIndex || [];
    const flightList = Array.isArray(flights) ? flights : [flights];

    const allSegments = [];

    segRefList.forEach((segRef, sIdx) => {
        const refDetails = segRef?.referencingDetail;
        const refList = Array.isArray(refDetails)
            ? refDetails
            : [refDetails].filter(Boolean);
        const sRef = refList.find((r) => r?.refQualifier === "S");

        if (sRef) {
            const idx = parseInt(sRef.refNumber) - 1;
            const fi = flightList[sIdx] || flightList[0];
            const groups = fi?.groupOfFlights || [];
            const groupList = Array.isArray(groups) ? groups : [groups];
            const group = groupList[idx];

            if (group) {
                const fd = group?.flightDetails || [];
                const fdList = Array.isArray(fd) ? fd : [fd];

                fdList.forEach((f) => {
                    const rbd = extractRbd(rec, sIdx);
                    allSegments.push({
                        marketingCompany:
                            f?.flightInformation?.companyId?.marketingCarrier ||
                            "",
                        operatingCompany:
                            f?.flightInformation?.companyId?.operatingCarrier ||
                            f?.flightInformation?.companyId?.marketingCarrier ||
                            "",
                        flightNumber:
                            f?.flightInformation?.flightOrtrainNumber || "",
                        origin:
                            f?.flightInformation?.location?.[0]?.locationId ||
                            "",
                        destination:
                            f?.flightInformation?.location?.[1]?.locationId ||
                            f?.flightInformation?.location?.[0]?.locationId ||
                            "",
                        departureDate:
                            f?.flightInformation?.productDateTime
                                ?.dateOfDeparture || "",
                        departureTime:
                            f?.flightInformation?.productDateTime
                                ?.timeOfDeparture || "",
                        arrivalDate:
                            f?.flightInformation?.productDateTime
                                ?.dateOfArrival || "",
                        arrivalTime:
                            f?.flightInformation?.productDateTime
                                ?.timeOfArrival || "",
                        bookingClass: rbd,
                    });
                });
            }
        }
    });

    const first = allSegments[0] || {};
    const last = allSegments[allSegments.length - 1] || {};

    return {
        airline: first.marketingCompany,
        flightNumber: first.marketingCompany + first.flightNumber,
        origin: first.origin,
        destination: last.destination,
        departureTime: formatAmadeusDateTime(
            first.departureDate,
            first.departureTime
        ),
        arrivalTime: formatAmadeusDateTime(last.arrivalDate, last.arrivalTime),
        duration: "", // Optional: can be calculated or extracted
        stops: allSegments.length - 1,
        totalPrice,
        taxAmount,
        currency,
        segments: allSegments,
        raw: rec,
    };
}

function extractRbd(rec, sIdx) {
    try {
        // In Fare_MasterPricerTravelBoardSearchReply, rbd is located inside paxFareProduct
        const paxProducts = rec?.paxFareProduct || [];
        const paxList = Array.isArray(paxProducts)
            ? paxProducts
            : [paxProducts];

        if (paxList.length > 0) {
            const fareDetails = paxList[0]?.fareDetails || [];
            const fdList = Array.isArray(fareDetails)
                ? fareDetails
                : [fareDetails];

            const segmentFare = fdList[sIdx];
            if (segmentFare) {
                const groupOfFares = segmentFare?.groupOfFares || [];
                const gfList = Array.isArray(groupOfFares)
                    ? groupOfFares
                    : [groupOfFares];

                if (gfList.length > 0) {
                    const rbd =
                        gfList[0]?.productInformation?.cabinProduct?.rbd;
                    if (rbd) return rbd;
                }
            }
        }
        return "Y";
    } catch {
        return "Y";
    }
}

function formatAmadeusDateTime(dateStr, timeStr) {
    if (!dateStr || !timeStr) return "";
    const d = dateStr.substring(0, 2);
    const m = dateStr.substring(2, 4);
    const y = "20" + dateStr.substring(4, 6);
    const hh = timeStr.substring(0, 2);
    const mm = timeStr.substring(2, 4);
    return `${y}-${m}-${d} ${hh}:${mm}`;
}

function selectOffer(offer, idx) {
    router.visit(route("flt.passengers"), {
        data: { search_id: props.searchId, offer_data: JSON.stringify(offer) },
    });
}
</script>

<style scoped>
.flt-search-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 20px;
}

.flt-hero {
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
    border-radius: 16px;
    padding: 40px 30px;
    margin-bottom: 24px;
    color: #fff;
}

.flt-hero h1 {
    font-size: 1.8rem;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 6px;
}

.flt-hero p {
    opacity: 0.85;
    margin: 0;
}

.flt-search-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    padding: 24px;
    margin-bottom: 30px;
}

.flt-trip-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
}

.flt-tab {
    border: none;
    background: #f3f4f6;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.flt-tab.active {
    background: #2563eb;
    color: #fff;
}

.flt-form-grid {
    display: flex;
    gap: 12px;
    align-items: end;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.flt-field {
    flex: 1;
    min-width: 160px;
}

.flt-field label {
    display: block;
    font-size: 0.75rem;
    color: #6b7280;
    margin-bottom: 4px;
    font-weight: 600;
    text-transform: uppercase;
}

.flt-field input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.9rem;
}

.flt-swap-btn {
    background: #f3f4f6;
    border: none;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.flt-swap-btn:hover {
    background: #e5e7eb;
    transform: rotate(180deg);
}

.flt-pax-row {
    display: flex;
    gap: 12px;
    align-items: end;
    flex-wrap: wrap;
}

.flt-field-sm {
    min-width: 100px;
}

.flt-field-sm label {
    display: block;
    font-size: 0.75rem;
    color: #6b7280;
    margin-bottom: 4px;
    font-weight: 600;
}

.flt-field-sm select {
    width: 100%;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
}

.flt-search-btn {
    margin-left: auto;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    border: none;
    padding: 12px 24px;
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s;
}

.flt-search-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
}

.flt-search-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.flt-error {
    color: #ef4444;
    margin-top: 12px;
    font-size: 0.85rem;
}

.flt-results h2 {
    font-size: 1.3rem;
    margin: 0 0 4px;
}

.flt-results-meta {
    color: #6b7280;
    font-size: 0.85rem;
    margin-bottom: 16px;
}

.flt-results-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.flt-result-card {
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    padding: 20px;
    transition: all 0.2s;
}

.flt-result-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    transform: translateY(-1px);
}

.flt-rc-airline {
    flex: 0 0 120px;
}

.flt-rc-airline strong {
    display: block;
    font-size: 1rem;
}

.flt-rc-flight {
    font-size: 0.8rem;
    color: #6b7280;
}

.flt-rc-route {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 16px;
    justify-content: center;
}

.flt-rc-city {
    text-align: center;
}

.flt-rc-time {
    display: block;
    font-size: 1.1rem;
    font-weight: 700;
}

.flt-rc-code {
    font-size: 0.8rem;
    color: #6b7280;
}

.flt-rc-arrow {
    flex: 1;
    text-align: center;
    font-size: 0.7rem;
    color: #9ca3af;
}

.flt-rc-line {
    height: 2px;
    background: #d1d5db;
    margin: 4px 0;
    position: relative;
}

.flt-rc-price {
    flex: 0 0 140px;
    text-align: right;
}

.flt-rc-amount {
    display: block;
    font-size: 1.2rem;
    font-weight: 700;
    color: #2563eb;
}

.flt-rc-price small {
    color: #9ca3af;
    display: block;
    margin-bottom: 6px;
}

.flt-select-btn {
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.8rem;
    transition: all 0.2s;
}

.flt-select-btn:hover {
    background: #1d4ed8;
}

.flt-no-results {
    text-align: center;
    padding: 60px;
    color: #9ca3af;
}

.flt-no-results i {
    font-size: 3rem;
}
</style>
