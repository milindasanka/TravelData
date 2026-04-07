<template>
  <div
    class="airport-selector absolute w-full bg-white rounded-md shadow-lg border border-gray-100 py-4 px-3 max-h-[380px] overflow-y-auto z-[1000] mt-2">
    <!-- Search Input - Modern Design -->
    <!-- <div class="relative mb-3 rounded-md border border-main focus-within:border-main focus-within:ring-2 focus-within:ring-blue-100 transition-all duration-200">
      <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 flex items-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </div>
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Search country, city or airport"
        class="w-full pl-10 pr-4 rounded-lg border-0 focus:outline-none focus:ring-0 text-sm bg-transparent placeholder-gray-400"
        ref="searchInput"
      />
      <button
        v-if="searchQuery"
        @click="clearSearch"
        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
        aria-label="Clear search"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div> -->

    <!-- Airport List Grouped by Continent -->
    <div class="space-y-5">
      <div v-for="(airports, continent) in filteredData" :key="continent">
        <div class="flex items-center mb-3">
          <div class="w-1 h-4 bg-main rounded-full mr-3"></div>
          <h2 class="text-sm font-semibold text-gray-700 flex-grow">{{ continent }}</h2>
          <span class="text-xs font-medium text-main px-2 py-1 rounded-full">{{ airports.length }} airports</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
          <button v-for="airport in airports" :key="airport.id" type="button" @click="selectAirport(airport)"
            class="airport-card group text-center py-2 px-2 rounded-sm hover:bg-blue-50 transition-all duration-200 border border-gray-100 hover:border-blue-200 hover:shadow-sm"
            :class="{ 'bg-blue-50 border-blue-200': isSelected(airport) }">
            <div class="flex items-start">
              <div class="flex-grow min-w-0">
                <p class="text-xs text-gray-500 truncate">{{ airport.city }}</p>
              </div>
            </div>
          </button>
        </div>
      </div>

      <!-- No Results State -->
      <div v-if="Object.keys(filteredData).length === 0" class="text-center py-10">
        <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full bg-gray-100">
          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <h3 class="text-base font-medium text-gray-700 mb-1">No airports found</h3>
        <p class="text-sm text-gray-500 max-w-xs mx-auto">
          No airports match "<span class="font-medium text-gray-700">{{ searchQuery }}</span>"
        </p>
      </div>
    </div>

    <!-- Footer with quick tips -->
    <div v-if="Object.keys(filteredData).length > 0" class="mt-6 pt-4 border-t border-gray-100">
      <p class="text-xs text-gray-400 text-center">
        <span class="inline-flex items-center">
          <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          Click on any airport to select it
        </span>
      </p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AirportCountrySelector',
  props: {
    airports: {
      type: Object,
      required: true,
      default: () => ({})
    },
    selectedAirport: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      searchQuery: ''
    };
  },
  mounted() {
    // Auto-focus search input when component mounts
    this.$nextTick(() => {
      if (this.$refs.searchInput) {
        this.$refs.searchInput.focus();
      }
    });
  },
  computed: {
    filteredData() {
      if (!this.searchQuery) {
        return this.airports;
      }

      const query = this.searchQuery.toLowerCase();
      const filtered = {};

      Object.entries(this.airports).forEach(([continent, airportList]) => {
        const filteredAirports = airportList.filter(airport =>
          airport.city.toLowerCase().includes(query) ||
          airport.name.toLowerCase().includes(query) ||
          airport.iata_code.toLowerCase().includes(query) ||
          continent.toLowerCase().includes(query)
        );

        if (filteredAirports.length > 0) {
          filtered[continent] = filteredAirports;
        }
      });

      return filtered;
    }
  },
  methods: {
    selectAirport(airport) {
      this.$emit('airport-selected', airport);
    },
    clearSearch() {
      this.searchQuery = '';
      this.$refs.searchInput.focus();
    },
    isSelected(airport) {
      return this.selectedAirport && this.selectedAirport.id === airport.id;
    }
  }
};
</script>

<style scoped>
/* Custom scrollbar - Modern */
.airport-selector::-webkit-scrollbar {
  width: 8px;
}

.airport-selector::-webkit-scrollbar-track {
  background: #f8fafc;
  border-radius: 10px;
}

.airport-selector::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}

.airport-selector::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Smooth transitions */
.airport-card {
  transition: all 0.2s ease;
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .airport-selector {
    max-height: 70vh;
    margin-top: 0.5rem;
    border-radius: 0.75rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .airport-card {
    padding: 0.75rem;
  }
}

/* Prevent horizontal overflow */
.airport-selector * {
  overflow-x: hidden;
}

/* Animation for search focus */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-5px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.airport-selector>div {
  animation: fadeIn 0.2s ease-out;
}
</style>
