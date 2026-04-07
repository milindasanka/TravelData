<template>


    <div class="flex flex-col h-full">
        <!-- Body -->
        <div class="p-2 flex-1">

            <div class="flex flex-col items-center justify-center space-y-4 pb-4">

                <!-- Payment Slip Image -->

                <!-- <Image class="border rounded w-full max-w-xs" alt="Payment Slip" preview /> -->
                <div class="w-full">
                    <div class="card flex flex-col items-center gap-6 p-3">

                        <FileUpload ref="fileUploadRef" mode="basic" @select="onFileSelect" customUpload auto
                            chooseLabel="Airline Logo" severity="primary" class="p-button-outlined" />

                        <img v-if="src" :src="src" alt="Image" class="shadow-md rounded-xl w-full sm:w-80" />
                        <p v-if="errors.logo" class="text-red-600 text-xs mt-1">{{ errors.logo }}</p>

                    </div>
                </div>

                <!-- Payment Details Card -->
                <div class="w-full bg-white rounded-lg space-y-2 text-sm">

                    <div class="pb-3">
                        <label><span class="text-gray-600 font-medium">Name</span></label>
                        <TextInput v-model="form.name" type="text" class="h-11 input w-full" />
                        <p v-if="errors.name" class="text-red-600 text-xs mt-1">{{ errors.name }}</p>
                    </div>

                    <div class="pb-3">
                        <label><span class="text-gray-600 font-medium">Code</span></label>
                        <TextInput v-model="form.code" type="text" class="h-11 input w-full" />
                        <p v-if="errors.code" class="text-red-600 text-xs mt-1">{{ errors.code }}</p>
                    </div>

                    <!-- <div class="pb-3">
                        <label><span class="text-gray-600 font-medium">Type</span></label>
                        <Select v-model="form.type" :options="airTypes" optionLabel="name" optionValue="id"
                            class="h-8 input w-full" />
                        <p v-if="errors.type" class="text-red-600 text-xs mt-1">{{ errors.type }}</p>
                    </div> -->

                    <div class="pb-3">
                        <label><span class="text-gray-600 font-medium">Commission</span></label>
                        <TextInput v-model="form.commission" type="number" class="h-11 input w-full" />
                        <p v-if="errors.commission" class="text-red-600 text-xs mt-1">{{ errors.commission }}</p>
                    </div>

                    <div class="flex items-center gap-2 pb-3">
                        <label><span class="text-gray-600 font-medium">Status:</span></label>
                        <ToggleSwitch v-model="formStatusBool" />
                        <p v-if="errors.status" class="text-red-600 text-xs mt-1">{{ errors.status }}</p>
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
                {{ editingAirline ? 'Update' : 'Add' }} <span class="material-icons">check</span>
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
    code: '',
    name: '',
    status: 'disable',
    commission: 0
})

const formStatusBool = computed({
    get: () => form.value.status === 'enable',
    set: val => form.value.status = val ? 'enable' : 'disable'
})

const airTypes = [
    { id: 'commission', name: 'Commission' },
    { id: 'amount', name: 'Amount' }
];

const editingAirline = ref(false)

onMounted(() => {
    if (dialogRef?.value?.data?.airline) {
        const air = dialogRef.value.data.airline
        form.value = { ...air }
        editingAirline.value = true
    }
})

function onFileSelect(event) {
    const file = event.files[0];
    const reader = new FileReader();
    form.value.logo = file;
    // slipFile.value = event.files[0];
    reader.onload = (e) => {
        src.value = e.target.result;
    };
    reader.readAsDataURL(file);
}

const saveAirline = () => {
    // if (!validateForm()) return; // Stop if errors

    emit('save', { airline: form.value, isEdit: editingAirline.value });
    dialogRef.value?.close();
}

const resetForm = () => {
    emit('cancel')
    dialogRef.value?.close()
}

const errors = ref({
    name: '',
    code: '',
    commission: '',
    status: '',
    logo: ''
});

const validateForm = () => {
    let valid = true;

    // Reset errors
    errors.value = { name: '', code: '', commission: '', status: '', logo: '' };

    // Name
    if (!form.value.name || form.value.name.trim() === '') {
        errors.value.name = 'Name is required.';
        valid = false;
    } else if (form.value.name.length > 255) {
        errors.value.name = 'Name must not exceed 255 characters.';
        valid = false;
    }

    // Code
    if (form.value.code && form.value.code.length > 10) {
        errors.value.code = 'Code must not exceed 10 characters.';
        valid = false;
    }

    // Value
    if (form.value.commission === null || form.value.commission === '' || isNaN(form.value.commission)) {
        errors.value.commission = 'Commission/Amount is required.';
        valid = false;
    } else if (form.value.commission < 0) {
        errors.value.commission = 'Value must be 0 or greater.';
        valid = false;
    }

    // Status
    if (!['enable', 'disable'].includes(form.value.status)) {
        errors.value.status = 'Status must be Enable or Disable.';
        valid = false;
    }

    // Logo (optional)
    if (form.value.logo && !(form.value.logo instanceof File)) {
        errors.value.logo = 'Invalid file selected.';
        valid = false;
    }

    return valid;
}

watch(() => form.value.name, val => {
    if (val && val.trim() !== '' && val.length <= 255) errors.value.name = '';
});

watch(() => form.value.code, val => {
    if (!val || val.length <= 10) errors.value.code = '';
});

watch(() => form.value.commission, val => {
    if (val !== '' && !isNaN(val) && val >= 0) errors.value.value = '';
});

watch(() => form.value.status, val => {
    if (['enable', 'disable'].includes(val)) errors.value.status = '';
});
</script>
