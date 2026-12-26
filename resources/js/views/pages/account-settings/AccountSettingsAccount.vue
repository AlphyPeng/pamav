<template>
  <v-card title="Account Details">
    <v-form class="pa-4">
      <v-row>
        <v-col cols="12" class="d-flex">
          <!-- IMAGE PREVIEW -->
          <v-avatar rounded="lg" size="100" class="me-6 border-sm">
            <v-img v-if="avatarPreview" :src="avatarPreview" cover />
            <v-icon v-else icon="bx-user" size="80" class="text-disabled" />
          </v-avatar>

          <!-- UPLOAD PHOTO-->
          <div class="d-flex flex-column justify-center gap-2">
            <div class="d-flex flex-wrap gap-2">
              <v-btn color="primary" @click="refInputEl?.click()" prepend-icon="bx-upload">
                <v-icon icon="bx-cloud-upload" class="d-sm-none" />
                <span class="d-none d-sm-block">Upload new photo</span>
              </v-btn>

              <input ref="refInputEl" type="file" name="file" accept=".jpeg, .png, .jpg" hidden @input="changeAvatar" />

              <v-btn type="button" color="error" variant="tonal" @click="removeAvatar" :disabled="!avatarPreview">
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
          <v-text-field v-model="form.first_name" :error-messages="errors.first_name">
            <template #label>
              First Name <span class="text-error">*</span>
            </template>
          </v-text-field>
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field label="Middle Name" v-model="form.middle_name" :error-messages="errors.middle_name" />
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field v-model="form.last_name" :error-messages="errors.last_name">
            <template #label>
              Last Name <span class="text-error">*</span>
            </template>
          </v-text-field>
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field v-model="form.employee_id" :error-messages="errors.employee_id">
            <template #label>
              Employee ID <span class="text-error">*</span>
            </template>
          </v-text-field>
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field :type="isPasswordVisible ? 'text' : 'password'" v-model="form.password"
            :error-messages="errors.password" :append-inner-icon="isPasswordVisible ? 'bx-hide' : 'bx-show'"
            @click:append-inner="isPasswordVisible = !isPasswordVisible">
            <template #label>
              Password <span class="text-error">*</span>
            </template>
          </v-text-field>
        </v-col>
      </v-row>

      <v-divider class="mt-6 mb-3" />

      <v-row>
        <v-col cols="12" class="pb-0">
          <h6 class="text-h6 font-weight-medium">Contact Details</h6>
        </v-col>

        <v-col md="6" cols="12">
          <v-text-field v-model="form.email" :error-messages="errors.email">
            <template #label>
              Email Address <span class="text-error">*</span>
            </template>
          </v-text-field>
        </v-col>
        <v-col md="6" cols="12">
          <v-text-field v-model="form.contact_number" prefix="+63" maxlength="10"
            :error-messages="errors.contact_number">
            <template #label>
              Contact Number <span class="text-error">*</span>
            </template>
          </v-text-field>
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field label="Street / House No." v-model="form.street" />
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field label="Barangay" v-model="form.barangay" />
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field label="City / Municipality" v-model="form.city" />
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field label="Province" v-model="form.province" />
        </v-col>
        <v-col md="4" cols="12">
          <v-text-field label="ZIP Code" v-model="form.zip" />
        </v-col>
      </v-row>
    </v-form>
  </v-card>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import { useSnackbarStore } from '@/stores/snackbar';
import { ref } from 'vue';
import { useRouter } from "vue-router";

const router = useRouter();
const authStore = useAuthStore();

const loading = ref(false);

const snackbar = useSnackbarStore();

const user = authStore.user;
const errors = ref({});
const isPasswordVisible = ref(false);

const isCreateDialogOpen = ref(false);
const refInputEl = ref();
const avatarPreview = ref(null);
const avatarRemoved = ref(false);

const form = ref({
  avatar: null,
  first_name: user.first_name,
  middle_name: user.middle_name,
  last_name: user.last_name,
  employee_id: user.employee_id,
  password: '',
  role_id: user.role_id,
  email: user.email,
  contact_number: user.contact_number,
  street: user.street,
  barangay: user.barangay,
  city: user.city,
  province: user.province,
  zip: user.zip,
});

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

</script>
