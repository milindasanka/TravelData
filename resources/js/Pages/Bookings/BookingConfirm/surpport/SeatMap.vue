<template>
  <div class="seat-map">

    <!-- X-Axis (Seat Letters) -->
    <div class="seat-row header">
      <div class="axis-text"></div> <!-- empty top-left -->
      <div
        v-for="col in seatColumns"
        :key="col"
        class="axis-text"
      >
        {{ col }}
      </div>
    </div>

    <!-- Y-Axis (Row Numbers) + Seats -->
    <div v-for="row in seatRows" :key="row" class="seat-row">
      <!-- Row number -->
      <div class="axis-text">{{ row }}</div>

      <!-- Seats -->
      <div
        v-for="col in seatColumns"
        :key="row + col"
        class="seat"
        :class="{
          available: getSeat(row, col).status === 'available',
          unavailable: getSeat(row, col).status === 'unavailable',
          selected: getSeat(row, col).id === selectedSeat,
        }"
        @click="selectSeat(getSeat(row, col))"
      >
        {{ col }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";

const seatColumns = ["A", "C", "D", "E", "F", "G", "H", "K"];
const seatRows = Array.from({ length: 14 }, (_, i) => 20 + i); // 20 → 33

const seats = ref([]);

// Generate seats
seats.value = seatRows.flatMap(row =>
  seatColumns.map(col => ({
    id: `${row}${col}`,
    row,
    col,
    label: `${row}${col}`,
    status: Math.random() > 0.7 ? "unavailable" : "available", // demo only
    price: 19.3,
  }))
);

const selectedSeat = ref(null);

const getSeat = (row, col) => {
  return seats.value.find(s => s.row === row && s.col === col);
};


const emit = defineEmits(["seatSelected"]);

const selectSeat = (seat) => {
  if (seat.status !== "unavailable") {
    selectedSeat.value = seat.id;
    emit("seatSelected", seat); // send selected seat back to parent
  }
};
</script>

<style scoped>
.seat-map {
  display: flex;
  flex-direction: column;
  gap: 6px;
  padding: 10px;
}

.seat-row,
.seat-row.header {
  display: grid;
  /* grid-template-columns: 25px repeat(8, 25px); */
  grid-template-columns: 25px 25px 40px 25px 25px 25px 40px 25px 25px;
  gap: 6px;
  justify-content: center;
}

.seat-row.header,
.axis-text {
    font-size: small;
}

.seat {
  height: 25px;
  width: 25px;
  border: 1px solid #bbb;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  background: #f9f9f9;
  border-radius: 4px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.seat:hover {
  background: var(--border-color);
}

/* Axis labels (no box) */
.axis-text {
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  background: transparent;
  border: none;
  cursor: default;
}

/* Seat states */
.available { background: #fff; }
.unavailable { background: #ddd; color: #999; cursor: not-allowed; }
.selected { background: var(--main-color); color: #fff; font-weight: bold; }

</style>
