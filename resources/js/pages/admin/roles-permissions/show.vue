<template>
    <v-container fluid>
        <v-card class="pa-4">
            <!-- HEADER -->
            <v-row align="center" justify="space-between">
                <v-col cols="12" md="6">
                    <div class="text-h4 font-weight-medium">{{ pageMeta.title }}</div>

                    <div class="text-body-2 text-medium-emphasis mt-1">
                        {{ pageMeta.subtitle }}
                    </div>
                </v-col>
            </v-row>

            <v-divider class="my-4" />

            <!-- FORM -->
            <RoleForm v-if="currentTab === 'roles'" mode="view" :initial-data="role" :permissions="permissions"
                :loading="loading" @cancel="goBack" />
            <PermissionForm v-else mode="view" :initial-data="permission" :loading="loading" @cancel="goBack" />
        </v-card>
    </v-container>
</template>

<script setup>
import { useSnackbarStore } from '@/stores/snackbar';
import { computed, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import PermissionForm from './components/PermissionForm.vue';
import RoleForm from './components/RoleForm.vue';

const snackbar = useSnackbarStore();

const route = useRoute();
const router = useRouter();

const loading = ref(false);
const currentTab = computed(() => (route.name === 'roles.show' ? 'roles' : 'permissions'));
const itemId = route.params.id;

const role = ref({});
const permission = ref({});

// List of permissions for role tab
const permissions = ref([]);

const pageMeta = computed(() => {
    if (currentTab.value === 'roles') {
        return {
            title: 'View Role',
            subtitle: 'View detailed information and assigned permissions of this role.',
        };
    } else { // Permissions
        return {
            title: 'View Permission',
            subtitle: 'View detailed information and roles assigned to this permission.',
        };
    }
});

const fetchRolePermission = async () => {
    try {
        let response;

        if (currentTab.value === 'roles') {
            response = await axios.get(`/api/admin/roles/${itemId}`)
            role.value = response.data.data;
        } else { // Permissions
            response = await axios.get(`/api/admin/permissions/${itemId}`)
            permission.value = response.data.data;
        }

    } catch (error) {
        console.error(`Failed to load ${currentTab.value}:`, error);

        const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
        snackbar.triggerSnackbar(errorMessage, 'error');

    } finally {
        loading.value = false
    }
};

// Fetch the list of Permissions
const fetchPermissions = async () => {
    loading.value = true;

    try {
        if (currentTab.value === 'roles') {
            const response = await axios.get('/api/admin/roles/permissions');
            permissions.value = response.data;
        }

    } catch (error) {
        console.error("Failed to load permissions:", error);

        const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
        snackbar.triggerSnackbar(errorMessage, 'error');

    } finally {
        loading.value = false;
    }
};

const goBack = () => {
    const tabQuery = currentTab.value === 'roles' ? 'roles' : 'permissions';
    router.push({ name: "roles-permissions.index", query: { tab: tabQuery } });
};

onMounted(() => {
    fetchRolePermission();
    fetchPermissions();
});
</script>

<style></style>
