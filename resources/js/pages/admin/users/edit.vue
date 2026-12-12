<template>
    <v-container fluid>
        <v-card class="pa-4">
            <!-- HEADER -->
            <v-row align="center" justify="space-between">
                <v-col cols="12" md="6">
                    <div class="text-h4 font-weight-medium">Edit User</div>

                    <div class="text-body-2 text-medium-emphasis mt-1">
                        Update the user account details and profile information below.
                    </div>
                </v-col>
            </v-row>

            <v-divider class="my-4" />

            <UserForm mode="edit" :roles="roles" :loading="loading" :initial-data="user" @submit="handleUpdate"
                :errors="errors" @cancel="goBack" />
        </v-card>
    </v-container>
</template>

<script setup>
import { useSnackbarStore } from '@/stores/snackbar';
import { useRoute, useRouter } from "vue-router";
import UserForm from "./components/UserForm.vue";

const snackbar = useSnackbarStore();

const route = useRoute();
const router = useRouter();
const userId = route.params.id;

const user = ref({});
const loading = ref(false);
const errors = ref({});
const roles = ref([]);

const goBack = () => {
    router.push({ name: "users.index" });
};

const fetchUser = async () => {
    try {
        const response = await axios.get(`/api/admin/users/${userId}`)
        user.value = response.data.data;

    } catch (error) {
        console.error("Failed to load users:", error);

        const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
        snackbar.triggerSnackbar(errorMessage, 'error');

    } finally {
        loading.value = false
    }
};

const fetchRoles = async () => {
    try {
        const response = await axios.get('/api/admin/users/roles')
        roles.value = response.data;

    } catch (error) {
        console.error("Failed to load users:", error);

        const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
        snackbar.triggerSnackbar(errorMessage, 'error');

    } finally {
        loading.value = false
    }
};

onMounted(() => {
    fetchUser();
    fetchRoles();
});

const handleUpdate = async (formData) => {
    loading.value = true;
    errors.value = {};

    try {
        const response = await axios.post(`/api/admin/users/${userId}`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        snackbar.triggerSnackbar(response.data.message, 'success');
        fetchUser();
        fetchRoles();

    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};
        } else {
            console.error('An unexpected error occurred:', error);

            const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
            snackbar.triggerSnackbar(errorMessage, 'error');
        }

    } finally {
        loading.value = false
    }
}
</script>
<style></style>
