<template>
    <v-container fluid>
        <v-card class="pa-4">
            <!-- HEADER -->
            <v-row align="center" justify="space-between">
                <v-col cols="12" md="6">
                    <div class="text-h4 font-weight-medium">Users</div>

                    <div class="text-body-2 text-medium-emphasis mt-1">
                        Control user access, update profiles, and manage system accounts.
                    </div>
                </v-col>

                <v-col cols="12" md="auto">
                    <v-btn v-if="auth.can('users.create')" color="primary" prepend-icon="bx-user-plus"
                        @click="createUser">
                        Add User
                    </v-btn>
                </v-col>
            </v-row>

            <!-- FILTERS -->
            <UserFilter v-model:search="search" v-model:role="role" v-model:status="status" :role-list="roleOptions" />

            <v-divider class="mb-4" />

            <!-- TABLE -->
            <UserTable :users="users" :loading="loading" @fetch-users="fetchUsers" @delete-user="handleDelete" />

            <!-- PAGINATION -->
            <div class="d-flex justify-end mt-4">
                <v-pagination v-model="page" :length="totalPages" :total-visible="7" />
            </div>
        </v-card>
    </v-container>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import { useSnackbarStore } from '@/stores/snackbar';
import debounce from "lodash/debounce";
import { computed, onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

import UserFilter from "./components/UserFilter.vue";
import UserTable from "./components/UserTable.vue";

const auth = useAuthStore();

const snackbar = useSnackbarStore();

/*
|--------------------------------------------------------------------------
| Router
|--------------------------------------------------------------------------
*/

const route = useRoute();
const router = useRouter();

/*
|--------------------------------------------------------------------------
| State
|--------------------------------------------------------------------------
*/

const search = ref(route.query.search || "");
const role = ref(route.query.role || null);
const status = ref(route.query.status || null);

const page = ref(parseInt(route.query.page) || 1);
const perPage = ref(parseInt(route.query.per_page) || 10);

const loading = ref(false);
const users = ref([]);
const roleOptions = ref([]);

const totalItems = ref(0);

/*
|--------------------------------------------------------------------------
| Computed
|--------------------------------------------------------------------------
*/

const totalPages = computed(() => {
    return Math.ceil(totalItems.value / perPage.value);
});

/*
|--------------------------------------------------------------------------
| Methods
|--------------------------------------------------------------------------
*/

const createUser = () => {
    router.push({
        name: "users.create",
    });
};

const syncToUrl = () => {
    router.replace({
        query: {
            page: page.value,
            per_page: perPage.value,
            search: search.value || undefined,
            role: role.value || undefined,
            status: status.value || undefined,
        },
    });
};

const fetchUsers = async () => {
    loading.value = true;
    try {
        syncToUrl();

        const response = await axios.get('/api/admin/users', {
            params: {
                search: search.value,
                role: role.value,
                status: status.value,
                page: page.value,
                per_page: perPage.value,
            },
        });

        users.value = response.data.data;
        totalItems.value = response.data.total;

    } catch (error) {
        console.error("Failed to load users:", error);

        const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
        snackbar.triggerSnackbar(errorMessage, 'error');

    } finally {
        loading.value = false;
    }
}

const debouncedGetUsers = debounce(() => {
    fetchUsers();
}, 500);


const fetchRoles = async () => {
    try {
        const response = await axios.get('/api/admin/users/roles')
        roleOptions.value = response.data;

    } catch (error) {
        console.error("Failed to load users:", error);

        const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
        snackbar.triggerSnackbar(errorMessage, 'error');

    } finally {
        loading.value = false
    }
};

const handleDelete = async (user) => {
    loading.value = true;

    try {
        await axios.delete(`/api/admin/users/${user.id}`)
        fetchUsers();

        snackbar.triggerSnackbar('User successfully deleted!', 'success');

    } catch (error) {
        console.error('An unexpected error occurred:', error);

        const errorMessage = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
        snackbar.triggerSnackbar(errorMessage, 'error');

    } finally {
        loading.value = false;
    }
}
/*
|--------------------------------------------------------------------------
| Watchers
|--------------------------------------------------------------------------
*/

watch([search, role, status], () => {
    page.value = 1;
    debouncedGetUsers();
});

watch(page, () => {
    fetchUsers();
    fetchRoles();
});

/*
|--------------------------------------------------------------------------
| Initial Load
|--------------------------------------------------------------------------
*/
onMounted(() => {
    fetchUsers();
    fetchRoles();
})
</script>
<style></style>
