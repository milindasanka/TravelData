<template>


    <div class="flex flex-col h-full">
        <!-- Body -->
        <div class="p-2 flex-1">

            <div class="flex flex-col items-center justify-center space-y-4 pb-4">

                <div class="w-full bg-white rounded-lg space-y-2 text-sm">
                    <div class="pb-3">
                        <label><span class="text-gray-600 font-medium">Type</span></label>
                        <Select v-model="form.markup_type" :options="airTypes" optionLabel="name" optionValue="id"
                            class="h-8 input w-full" />
                        <p v-if="errors.markup_type" class="text-red-600 text-xs mt-1">{{ errors.markup_type }}</p>
                    </div>

                    <div class="pb-3">
                        <label><span class="text-gray-600 font-medium">Value</span></label>
                        <TextInput v-model="form.markup_value" type="number" class="h-11 input w-full" />
                        <p v-if="errors.markup_value" class="text-red-600 text-xs mt-1">{{ errors.markup_value }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-end border-t p-2 gap-2 filter-footer">
            <OutlineButton @click="resetForm">
                Close <span class="material-icons">close</span>
            </OutlineButton>
            <PrimaryButton @click="saveAirline" type="submit">
                Update <span class="material-icons">check</span>
            </PrimaryButton>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, inject, watch } from 'vue'
import OutlineButton from '@/Components/OutlineButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import ToggleSwitch from 'primevue/toggleswitch'
import TextInput from '@/Components/TextInput.vue';
import DatePicker from 'primevue/datepicker';
import FileUpload from 'primevue/fileupload';
import Select from 'primevue/select';
import Image from 'primevue/image';


const dialogRef = inject('dialogRef')
const emit = defineEmits(['save', 'cancel'])
const fileUploadRef = ref(null);
const src = ref(null);

const form = ref({
    id: null,
    markup_value: '',
    markup_type: '',
})

const airTypes = [
    { id: 'commission', name: 'Commission' },
    { id: 'amount', name: 'Amount' }
];

onMounted(() => {
    if (dialogRef?.value?.data?.markup) {
        const markup = dialogRef.value.data.markup
        form.value = { ...markup }
    }
})

const saveAirline = () => {
    if (!validateForm()) return; // Stop if errors

    emit('save', { markup: form.value });
    dialogRef.value?.close();
}

const resetForm = () => {
    emit('cancel')
    dialogRef.value?.close()
}

const errors = ref({
    markup_type: '',
    markup_value: ''
});

const validateForm = () => {
    let valid = true;

    // Reset errors
    errors.value = { markup_type: '', markup_value: '' };

    // Type
    if (!form.value.markup_type) {
        errors.value.markup_type = 'Type is required.';
        valid = false;
    }

    // Value
    if (form.value.markup_value === null || form.value.markup_value === '' || isNaN(form.value.markup_value)) {
        errors.value.markup_value = 'Commission/Amount is required.';
        valid = false;
    } else if (form.value.markup_value < 0) {
        errors.value.markup_value = 'Value must be 0 or greater.';
        valid = false;
    }

    return valid;
}

watch(() => form.value.markup_type, val => {
    if (val) errors.value.markup_type = '';
});

watch(() => form.value.markup_value, val => {
    if (val !== '' && !isNaN(val) && val >= 0) errors.value.markup_value = '';
});

</script>
