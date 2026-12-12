<template>
    <div>
        <v-data-table :headers="headers" :items="users" :loading="loading" hover hide-default-footer>
            <!-- PROFILE -->
            <template #item.avatar="{ item }">
                <v-avatar size="36" class="my-1">
                    <v-img v-if="item.avatar" :src="`/storage/${item.avatar}`" alt="User Avatar" cover />

                    <v-icon v-else icon="bx-user" color="grey-darken-1"></v-icon>
                </v-avatar>
            </template>

            <!-- ROLE -->
            <template #item.roles="{ item }">
                <div v-for="role in item.roles">
                    {{ role.name }}
                </div>
            </template>

            <!-- STATUS -->
            <template #item.status="{ item }">
                <v-chip :color="getStatusColor(item.status)" size="small" variant="tonal">
                    {{ formatStatus(item.status) }}
                </v-chip>
            </template>

            <!-- ACTIONS -->
            <template #item.actions="{ item }">
                <div class="d-flex justify-center ga-1">
                    <!-- VIEW -->
                    <v-tooltip v-if="auth.can('users.view')" text="View" location="top">
                        <template #activator="{ props }">
                            <v-btn v-bind="props" icon="bx-show" size="small" variant="text" color="info"
                                @click="viewUser(item)" :loading="loading" :disabled="loading" />
                        </template>
                    </v-tooltip>

                    <!-- EDIT -->
                    <v-tooltip v-if="auth.can('users.update')" text="Edit" location="top">
                        <template #activator="{ props }">
                            <v-btn v-bind="props" icon="bx-edit" size="small" variant="text" color="primary"
                                @click="editUser(item)" :loading="loading" :disabled="loading" />
                        </template>
                    </v-tooltip>

                    <!-- DELETE -->
                    <v-tooltip v-if="auth.can('users.view')" text="Delete" location="top">
                        <template #activator="{ props }">
                            <v-btn v-bind="props" icon="bx-trash" size="small" variant="text" color="error"
                                @click="openDeleteDialog(item)" :loading="loading" :disabled="loading" />
                        </template>
                    </v-tooltip>
                </div>
            </template>

            <!-- NO DATA -->
            <template #no-data>
                <div class="pa-4 text-center">
                    No users found.
                </div>
            </template>
        </v-data-table>

        <ConfirmDialog v-model="isDeleteDialogOpen" title="User Delete" confirm-text="Delete" color="error"
            icon="bx-trash" :loading="loading" @confirm="handleConfirmDelete">
            Are you sure you want to delete this user
            <b>{{ selectedUser?.employee_id }}</b>?
        </ConfirmDialog>
    </div>
</template>

<script setup>
import ConfirmDialog from '@/components/common/dialogs/ConfirmDialog.vue';
import { useAuthStore } from '@/stores/auth';
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const auth = useAuthStore();

const router = useRouter();

const props = defineProps({
    users: {
        type: Array,
        default: () => [],
    },

    loading: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['fetch-users', 'delete-user']);

const isDeleteDialogOpen = ref(false);
const selectedUser = ref(null);

const headers = [
    {
        title: "Profile",
        key: "avatar",
        width: 80,
        align: "center",
        sortable: false,
    },
    {
        title: "Employee Id",
        key: "employee_id",
        width: 120,
        align: "center",
        sortable: false,
    },
    {
        title: "First Name",
        key: "first_name",
        width: 150,
        align: "center",
        sortable: false,
    },
    {
        title: "Last Name",
        key: "last_name",
        width: 150,
        align: "center",
        sortable: false,
    },
    {
        title: "Email",
        key: "email",
        width: 250,
        align: "center",
        sortable: false,
    },
    {
        title: "Role",
        key: "roles",
        width: 160,
        align: "center",
        sortable: false,
    },
    {
        title: "Status",
        key: "status",
        width: 100,
        align: "center",
        sortable: false,
    },
    {
        title: "Actions",
        key: "actions",
        width: 150,
        align: "center",
        sortable: false,
    },
];

/*
|--------------------------------------------------------------------------
| Format Status
|--------------------------------------------------------------------------
*/

const formatStatus = (status) => {
    if (!status) {
        return "";
    }

    return status.charAt(0).toUpperCase() + status.slice(1);
};

/*
|--------------------------------------------------------------------------
| Status Color
|--------------------------------------------------------------------------
*/

const getStatusColor = (status) => {
    const colors = {
        active: "success",
        inactive: "warning",
        suspended: "error",
    };

    return colors[status] ?? "secondary";
};

/*
|--------------------------------------------------------------------------
| Actions
|--------------------------------------------------------------------------
*/

const viewUser = (user) => {
    router.push(`/admin/users/${user.id}`);
};

const editUser = (user) => {
    router.push(`/admin/users/${user.id}/edit`);
};

const openDeleteDialog = (user) => {
    selectedUser.value = user;
    isDeleteDialogOpen.value = true;
};

const handleConfirmDelete = () => {
    emit('delete-user', selectedUser.value);
    isDeleteDialogOpen.value = false;
};
</script>

<style></style>
