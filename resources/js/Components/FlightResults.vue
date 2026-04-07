<template>
  <div class="bg-white rounded-xl shadow-md p-4 md:p-6 flex flex-col md:flex-row justify-between items-center gap-4">
    <div class="flex flex-col md:flex-row items-center gap-4 w-full">
      <!-- First Segment -->
      <div class="text-center md:text-left flex-1">
        <p class="text-sm font-medium text-gray-500">OD 172</p>
        <p class="text-2xl font-bold text-gray-900">06:55</p>
        <p class="text-sm text-pink-700 font-medium">SYD</p>
      </div>

      <!-- Flight Duration and Transit -->
      <div class="text-center flex-1">
        <p class="text-sm text-gray-500">6 H 30 Min</p>
        <div class="w-full h-px bg-gray-300 my-1"></div>
        <p class="text-sm text-gray-500">Transit</p>
      </div>

      <!-- Mid Stop -->
      <div class="text-center md:text-left flex-1">
        <p class="text-2xl font-bold text-gray-900">11:25</p>
        <p class="text-sm text-pink-700 font-medium">DPS</p>
      </div>

      <!-- Second Segment -->
      <div class="text-center md:text-left flex-1">
        <p class="text-sm font-medium text-gray-500">ID 7637</p>
        <p class="text-2xl font-bold text-gray-900">14:20</p>
        <p class="text-sm text-pink-700 font-medium">DPS</p>
      </div>

      <!-- Flight Duration and Transit -->
      <div class="text-center flex-1">
        <p class="text-sm text-gray-500">4 H 25 Min</p>
        <div class="w-full h-px bg-gray-300 my-1"></div>
        <p class="text-sm text-gray-500">Transit</p>
      </div>

      <!-- Arrival -->
      <div class="text-center md:text-left flex-1">
        <p class="text-2xl font-bold text-gray-900">17:45</p>
        <p class="text-sm text-pink-700 font-medium">DMK</p>
      </div>
    </div>

    <!-- Price and Buttons -->
    <div class="text-center md:text-right flex flex-col items-center md:items-end gap-2">
      <p class="text-gray-600 text-sm">Return</p>
      <p class="text-xl font-bold text-gray-800">LKR 78,590.00</p>
      <div class="flex gap-2">
        <button class="bg-pink-700 text-white px-4 py-2 rounded-md hover:bg-pink-800">Quote</button>
        <button class="border border-pink-700 text-pink-700 px-4 py-2 rounded-md hover:bg-pink-50">Select</button>
      </div>
    </div>

  </div>
</template>
s
