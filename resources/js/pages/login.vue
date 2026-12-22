<template>
  <v-overlay :model-value="loading" class="align-center justify-center">
    <v-progress-circular color="primary" indeterminate size="64"></v-progress-circular>
  </v-overlay>

  <div class="auth-wrapper d-flex align-center justify-center pa-4">
    <div class="position-relative my-sm-16">
      <!-- 👉 Auth Card -->
      <VCard class="auth-card" max-width="460" :class="$vuetify.display.smAndUp ? 'pa-6' : 'pa-0'">
        <VCardItem class="justify-center">
          <RouterLink to="/" class="app-logo">
            <!-- eslint-disable vue/no-v-html -->
            <div class="d-flex" v-html="logo" />
            <h1 class="app-logo-title">
              pamav
            </h1>
          </RouterLink>
        </VCardItem>

        <VCardText>
          <h4 class="text-h4 mb-1">
            Welcome to Pamav! 👋🏻
          </h4>
          <p class="mb-0">
            Please sign-in to your account and start the adventure
          </p>
        </VCardText>

        <VCardText>
          <VForm @submit.prevent="login">
            <VRow>
              <!-- Employee ID -->
              <VCol cols="12">
                <VTextField v-model="form.employeeId" :error-messages="errors.employee_id" autofocus label="Employee ID"
                  type="text" />
              </VCol>

              <!-- Password -->
              <VCol cols="12">
                <VTextField v-model="form.password" label="Password" placeholder="············"
                  :type="isPasswordVisible ? 'text' : 'password'" autocomplete="password"
                  :append-inner-icon="isPasswordVisible ? 'bx-hide' : 'bx-show'" :error-messages="errors.password"
                  @click:append-inner="isPasswordVisible = !isPasswordVisible" />

                <!-- remember me checkbox -->
                <div class="d-flex align-center justify-space-between flex-wrap my-6">
                  <VCheckbox v-model="form.remember" label="Remember me" />

                  <a class="text-primary" href="javascript:void(0)">
                    Forgot Password?
                  </a>
                </div>

                <!-- login button -->
                <VBtn block type="submit">
                  Login
                </VBtn>
              </VCol>

              <!-- create account -->
              <!-- <VCol cols="12" class="text-body-1 text-center">
                <span class="d-inline-block">
                  New on our platform?
                </span>
                <RouterLink class="text-primary ms-1 d-inline-block text-body-1" to="/register">
                  Create an account
                </RouterLink>
              </VCol> -->

              <VCol cols="12" class="d-flex align-center">
                <VDivider />
                <span class="mx-4 text-high-emphasis">or</span>
                <VDivider />
              </VCol>

              <!-- auth providers -->
              <VCol cols="12" class="text-center">
                <AuthProvider />
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </div>
  </div>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import { useSnackbarStore } from '@/stores/snackbar';
import AuthProvider from '@/views/pages/authentication/AuthProvider.vue';
import logo from '@images/logo.svg?raw';
import { ref } from 'vue';
import { useRoute, useRouter } from "vue-router";

const snackbar = useSnackbarStore();

const router = useRouter();
const route = useRoute();

const authStore = useAuthStore();

const loading = ref(false);

const form = ref({
  employeeId: '',
  password: ''
});

const errors = ref({});

const isPasswordVisible = ref(false)

onMounted(() => {
  const messages = {
    google_auth_failed: 'Google sign-in failed. Please try again.',
    unauthorized_google_account: 'This Google account is not linked to an active employee account.',
  }

  if (messages[route.query.error]) {
    snackbar.triggerSnackbar(messages[route.query.error], 'error')
  }
})

const login = async () => {
  loading.value = true;
  errors.value = {};

  try {
    await axios.get('/sanctum/csrf-cookie');

    await axios.post('/api/login', {
      employee_id: form.value.employeeId,
      password: form.value.password,
    });

    if (authStore && typeof authStore.fetchUser === 'function') {
      await authStore.fetchUser();
    }

    router.push("/dashboard");

  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {};
    } else {
      console.error("Login failed:", error);

      const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
      snackbar.triggerSnackbar(errorMessage, 'error');
    }

  } finally {
    loading.value = false;
  }
}
</script>

<style lang="scss">
@use "@core-scss/template/pages/page-auth";
</style>
