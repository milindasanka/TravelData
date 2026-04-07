<template>
  <button class="outline-btn" @click="$emit('click')">
    <slot />
  </button>
</template>

<script setup>
// No props needed for a basic button
</script>
