<template>
    <v-form @submit.prevent="openCreateDialog">
        <v-row>
            <v-col cols="12" class="d-flex">
                <!-- IMAGE PREVIEW -->
                <v-avatar rounded="lg" size="100" class="me-6 border-sm">
                    <v-img v-if="avatarPreview" :src="avatarPreview" cover />
                    <v-icon v-else icon="bx-user" size="80" class="text-disabled" />
                </v-avatar>

                <!-- UPLOAD PHOTO-->
                <div v-if="mode !== 'view'" class="d-flex flex-column justify-center gap-2">
                    <div class="d-flex flex-wrap gap-2">
                        <v-btn color="primary" @click="refInputEl?.click()" prepend-icon="bx-upload">
                            <v-icon icon="bx-cloud-upload" class="d-sm-none" />
                            <span class="d-none d-sm-block">Upload new photo</span>
                        </v-btn>

                        <input ref="refInputEl" type="file" name="file" accept=".jpeg, .png, .jpg" hidden
                            @input="changeAvatar" />

                        <v-btn type="button" color="error" variant="tonal" @click="removeAvatar"
                            :disabled="!avatarPreview">
                            <span class="d-none d-sm-block">Remove Photo</span>
                        </v-btn>
                    </div>
                    <p class="text-body-1 mb-0">
                        Allowed JPG, JPEG or PNG. Max size of 2 MB
                    </p>
                    <span v-if="errors.avatar" class="text-error text-sm">
                        {{ errors.avatar[0] }}
                    </span>
                </div>
            </v-col>
        </v-row>

        <v-divider class="mt-6 mb-3" />

        <v-row>
            <v-col cols="12" class="pb-0">
                <h6 class="text-h6 font-weight-medium">Personal Information</h6>
            </v-col>

            <v-col md="4" cols="12">
                <v-text-field v-model="form.first_name" :error-messages="errors.first_name" :readonly="mode === 'view'">
                    <template #label>
                        First Name <span v-if="mode !== 'view'" class="text-error">*</span>
                    </template>
                </v-text-field>
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field label="Middle Name" v-model="form.middle_name" :error-messages="errors.middle_name"
                    :readonly="mode === 'view'" />
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field v-model="form.last_name" :error-messages="errors.last_name" :readonly="mode === 'view'">
                    <template #label>
                        Last Name <span v-if="mode !== 'view'" class="text-error">*</span>
                    </template>
                </v-text-field>
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field v-model="form.employee_id" :error-messages="errors.employee_id"
                    :readonly="mode === 'view'">
                    <template #label>
                        Employee ID <span v-if="mode !== 'view'" class="text-error">*</span>
                    </template>
                </v-text-field>
            </v-col>
            <v-col v-if="mode !== 'view'" md="4" cols="12">
                <v-text-field :type="isPasswordVisible ? 'text' : 'password'" v-model="form.password"
                    :error-messages="errors.password" :append-inner-icon="isPasswordVisible ? 'bx-hide' : 'bx-show'"
                    @click:append-inner="isPasswordVisible = !isPasswordVisible" :readonly="mode === 'view'">
                    <template #label>
                        Password <span v-if="mode !== 'view'" class="text-error">*</span>
                    </template>
                </v-text-field>
            </v-col>
            <v-col md="4" cols="12">
                <v-autocomplete v-model="form.role_id" :items="props.roles" item-title="name" item-value="id"
                    :error-messages="errors.role_id" :readonly="mode === 'view'">
                    <template #label>
                        Role <span v-if="mode !== 'view'" class="text-error">*</span>
                    </template>
                </v-autocomplete>
            </v-col>
        </v-row>

        <v-divider class="mt-6 mb-3" />

        <v-row>
            <v-col cols="12" class="pb-0">
                <h6 class="text-h6 font-weight-medium">Contact Details</h6>
            </v-col>

            <v-col md="6" cols="12">
                <v-text-field v-model="form.email" :error-messages="errors.email" :readonly="mode === 'view'">
                    <template #label>
                        Email Address <span v-if="mode !== 'view'" class="text-error">*</span>
                    </template>
                </v-text-field>
            </v-col>
            <v-col md="6" cols="12">
                <v-text-field v-model="form.contact_number" prefix="+63" maxlength="10"
                    :error-messages="errors.contact_number" :readonly="mode === 'view'">
                    <template #label>
                        Contact Number <span v-if="mode !== 'view'" class="text-error">*</span>
                    </template>
                </v-text-field>
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field label="Street / House No." v-model="form.street" :readonly="mode === 'view'" />
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field label="Barangay" v-model="form.barangay" :readonly="mode === 'view'" />
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field label="City / Municipality" v-model="form.city" :readonly="mode === 'view'" />
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field label="Province" v-model="form.province" :readonly="mode === 'view'" />
            </v-col>
            <v-col md="4" cols="12">
                <v-text-field label="ZIP Code" v-model="form.zip" :readonly="mode === 'view'" />
            </v-col>
        </v-row>

        <div class="d-flex justify-end ga-3 mt-4">
            <v-btn variant="tonal" color="grey" @click="$emit('cancel')" :loading="loading" :disabled="loading">
                {{ mode === 'view' ? 'Back' : 'Cancel' }}
            </v-btn>

            <v-btn v-if="mode !== 'view'" type="submit" color="primary" prepend-icon="bx bx-check" :loading="loading"
                :disabled="loading">
                {{ mode === 'edit' ? 'Update User' : 'Create User' }}
            </v-btn>
        </div>
    </v-form>

    <ConfirmDialog v-model="isCreateDialogOpen" :title="mode === 'edit' ? 'Update User' : 'Create User'" :message="mode === 'edit'
        ? 'Are you sure you want to update changes?'
        : 'Are you sure you want to create this user?'" confirm-text="Submit" color="primary" icon="bx-check"
        :loading="loading" @confirm="handleSubmit" />
</template>

<script setup>
import ConfirmDialog from '@/components/common/dialogs/ConfirmDialog.vue';
import { ref } from 'vue';

const props = defineProps({
    initialData: {
        type: Object,
        default: () => ({})
    },
    mode: {
        type: String,
        default: 'create'
    },
    roles: {
        type: Array,
        default: () => [],
    },
    loading: {
        type: Boolean,
        default: false
    },
    errors: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['cancel', 'submit']);

const isCreateDialogOpen = ref(false);
const refInputEl = ref();
const avatarPreview = ref(null);
const avatarRemoved = ref(false);

const form = ref({
    avatar: null,
    first_name: '',
    middle_name: '',
    last_name: '',
    employee_id: '',
    password: '',
    role_id: '',
    email: '',
    contact_number: '',
    street: '',
    barangay: '',
    city: '',
    province: '',
    zip: '',
});

const isPasswordVisible = ref(false);

watch(() => props.initialData, (newVal) => {
    if (newVal) {
        form.value = {
            ...newVal,
            role_id: newVal.roles?.[0]?.id != null ? Number(newVal.roles[0].id) : null
        };

        // Remove +63 in contact
        if (form.value.contact_number) {
            let num = String(form.value.contact_number).trim().slice(3);

            form.value.contact_number = num;
        }

        // Display avatar 
        if (newVal.avatar) {
            avatarPreview.value = `/storage/${newVal.avatar}`;
        }
    }
}, { immediate: true, deep: true });

const changeAvatar = event => {
    const { files } = event.target
    if (files && files.length) {
        form.value.avatar = files[0];
        avatarRemoved.value = false;

        const fileReader = new FileReader();
        fileReader.readAsDataURL(files[0])
        fileReader.onload = () => {
            if (typeof fileReader.result === 'string') {
                avatarPreview.value = fileReader.result
            }
        }
    }
};

const removeAvatar = () => {
    avatarPreview.value = null
    avatarRemoved.value = true

    if (refInputEl.value) {
        refInputEl.value.value = ''
    }
};

const openCreateDialog = () => {
    isCreateDialogOpen.value = true;
};

const handleSubmit = async () => {
    const formData = new FormData();

    for (const key in form.value) {
        if (form.value[key] !== null && form.value[key] !== '') {
            formData.append(key, form.value[key]);

            if (avatarRemoved.value) {
                formData.append('remove_avatar', '1');
            }
        }
    }

    if (props.mode === 'edit') {
        formData.append('_method', 'PATCH');
    }

    emit('submit', formData);
    isCreateDialogOpen.value = false;
};

const resetForm = () => {
    Object.keys(form.value).forEach(key => {
        form.value[key] = '';
    });
    form.value.avatar = null;

    avatarPreview.value = null;
    avatarRemoved.value = false;

    if (refInputEl.value) {
        refInputEl.value.value = '';
    }
};

defineExpose({ resetForm });

</script>
<style></style>
