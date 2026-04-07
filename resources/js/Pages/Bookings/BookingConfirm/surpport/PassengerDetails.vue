<template>
    <div v-if="selectedSeat" class="card-list">
        <div v-for="(item, index) in passengers" :key="index" class="passenger-card">
            <!-- Passenger number (small box) -->
            <div class="number-box">
                <!-- {{ index + 1 }} -->
                {{ selectedSeat?.label || "None" }}
            </div>

            <!-- Passenger details -->
            <div class="details">
                <div class="name">{{ item.name }}</div>
                <!-- <div class="seat">{{ item.seat }}</div> -->
                <div class="seat"> {{ selectedSeat?.label || "None" }}</div>
                <div class="price">£{{ item.price }}</div>
            </div>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    passenger: Object,
    selectedSeat: Object,
});

const emit = defineEmits(["confirm"]);

const confirmSelection = () => {
    emit("confirm", props.selectedSeat);
};
const passengers = [
    { name: props.passenger.name, seat: "30E", price: 19.3 },
    //   { name: "DOE/JOHN", seat: "31A", price: 22.5 },
    //   { name: "SMITH/JANE", seat: "32C", price: 18.0 },
];
</script>

<style scoped>
.card-list {
    /* display: grid; */
    gap: 12px;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
}

.passenger-card {
    display: flex;
    background: #be185d15;
    /* light grey background */
    border-radius: 6px;
    padding: 12px;
    align-items: center;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    margin-bottom: 8px;
    border-left: 5px solid var(--main-color);
    width: 20rem;
}

/* Passenger number box */
.number-box {
    border: 1px solid #999;
    border-radius: 4px;
    width: 28px;
    height: 28px;
    font-size: 11px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    background: #fff;
}

/* Passenger details stack */
.details {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.name {
    font-size: 13px;
    font-weight: bold;
    color: #444;
}

.seat {
    font-size: 13px;
    color: #666;
}

.price {
    font-size: 13px;
    font-weight: bold;
    color: #000;
}
</style>



<!-- <template>
  <div class="passenger-details">
    <h3>{{ passenger.name }}</h3>
    <p class="text-black">Seat: {{ selectedSeat?.label || "None" }}</p>
    <p class="text-black">Price: £{{ selectedSeat?.price || 0 }}</p>
    <hr />
    <p class="text-black">Total: £{{ selectedSeat?.price || 0 }}</p>
    <button @click="confirmSelection" :disabled="!selectedSeat">
      Confirm
    </button>
  </div>
</template>

<script setup>
const props = defineProps({
  passenger: Object,
  selectedSeat: Object,
});

const emit = defineEmits(["confirm"]);

const confirmSelection = () => {
  emit("confirm", props.selectedSeat);
};
</script> -->
