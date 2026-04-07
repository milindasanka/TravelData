<template>
    <div class="radio-wrapper">
        <input type="radio" :id="id" :value="value" :name="name" :checked="modelValue === value"
            @change="$emit('update:modelValue', value)" class="custom-radio" />
        <label :for="id" class="radio-label">{{ label }}</label>
    </div>
</template>

<script setup>
defineProps({
    id: String,
    value: String,
    modelValue: String,
    name: {
        type: String,
        default: 'radio-group',
    },
    label: String,
})

defineEmits(['update:modelValue'])
</script>

<style scoped>
.radio-wrapper {
    display: inline-flex;
    align-items: center;
    margin-right: 1.5rem;
}

.custom-radio {
    appearance: none;
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    border: 2px solid #be185d;
    border-radius: 50%;
    display: inline-block;
    position: relative;
    margin: 0;
    cursor: pointer;
    background-color: transparent;
    transition: border-color 0.3s ease;
    outline: none;
    box-shadow: none;
    color: transparent;
}

.custom-radio:checked::before {
     content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 9px;
    height: 9px;
    border-color: #be185d !important;
    background-color: #be185d;
    border-radius: 50%;
    transform: translate(-50%, -50%);
}

.custom-radio:focus {
    outline: none;
    box-shadow: none;
    border-color: #be185d !important;
}

.custom-radio:hover {
    border-color: #be185d !important;
}

.radio-label {
    font-size: 14px;
    font-weight: 600;
    margin-left: 0.5rem;
    margin-bottom: 0;
    cursor: pointer;
}
</style>
