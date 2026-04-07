<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <!-- <input class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 flight-book-input" v-model="model"
        ref="input" /> -->
    <input v-model="model" ref="input"
        class="h-7 px-1 p-3 text-xs rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />

</template>
<style scoped></style>
