<template>
    <div>
        <!-- FILTER -->
        <v-row class="my-2">
            <v-col cols="12" md="4">
                <v-text-field v-model="search" label="Search Role Name" clearable prepend-inner-icon="bx-search"
                    @click:clear="clearSearch" />
            </v-col>
        </v-row>

        <!-- TABLE -->
        <v-data-table :headers="headers" :items="roles" :search="search" v-model:page="page" :items-per-page="10"
            :filter-keys="['name']" :loading="loading" hover hide-default-footer>
            <!-- CREATED AT -->
            <template #item.created_at="{ item }">
                {{ formatDate(item.created_at) }}
            </template>

            <!-- UPDATED AT -->
            <template #item.updated_at="{ item }">
                {{ formatDate(item.updated_at) }}
            </template>

            <!-- ACTIONS -->
            <template #item.actions="{ item }">
                <div class="d-flex justify-center ga-1">
                    <!-- VIEW -->
                    <v-tooltip v-if="auth.can('roles-permissions.view')" text="View" location="top">
                        <template #activator="{ props }">
                            <v-btn v-bind="props" icon="bx-show" size="small" variant="text" color="info"
                                @click="viewRole(item)" />
                        </template>
                    </v-tooltip>

                    <!-- EDIT -->
                    <v-tooltip v-if="auth.can('roles-permissions.update')" text="Edit" location="top">
                        <template #activator="{ props }">
                            <v-btn v-bind="props" icon="bx-edit" size="small" variant="text" color="primary"
                                @click="editRole(item)" />
                        </template>
                    </v-tooltip>

                    <!-- DELETE -->
                    <v-tooltip v-if="auth.can('roles-permissions.delete')" text="Delete" location="top">
                        <template #activator="{ props }">
                            <v-btn v-bind="props" icon="bx-trash" size="small" variant="text" color="error"
                                @click="openDeleteDialog(item)" />
                        </template>
                    </v-tooltip>
                </div>
            </template>

            <!-- NO DATA -->
            <template #no-data>
                <div class="pa-4 text-center">
                    No roles found.
                </div>
            </template>
        </v-data-table>

        <!-- PAGINATION -->
        <div class="d-flex justify-end mt-4">
            <v-pagination v-model="page" :length="totalPages" :total-visible="7" />
        </div>

        <ConfirmDialog v-model="isDeleteDialogOpen" title="Role Delete" confirm-text="Delete" color="error"
            icon="bx-trash" :loading="loading" @confirm="handleConfirmDelete">
            Are you sure you want to delete this role
            <b>{{ selectedRole?.name }}</b>?
        </ConfirmDialog>
    </div>
</template>

<script setup>
import ConfirmDialog from '@/components/common/dialogs/ConfirmDialog.vue';
import { useAuthStore } from '@/stores/auth';
import dayjs from 'dayjs';
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';

const auth = useAuthStore();

const router = useRouter();

const props = defineProps({
    roles: {
        type: Array,
        default: () => [],
    },

    loading: {
        type: Boolean,
        default: false,
    },
});

const search = ref('');
const page = ref(1);
const itemsPerPage = 10;

const isDeleteDialogOpen = ref(false);
const selectedRole = ref(null);

const emit = defineEmits('delete-role');

const headers = [
    {
        title: "Name",
        key: "name",
        width: 120,
        align: "center",
        sortable: false,
    },
    {
        title: "Date Created",
        key: "created_at",
        width: 250,
        align: "center",
        sortable: false,
    },
    {
        title: "Date Updated",
        key: "updated_at",
        width: 250,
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

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return dayjs(dateString).format('MMM DD, YYYY h:mm A')
};

// Pagination
const totalPages = computed(() => {
    const filtered = props.roles.filter(item =>
        item.name?.toLowerCase().includes(search.value.toLowerCase())
    );

    return Math.ceil(filtered.length / itemsPerPage);
});

watch(search, () => {
    page.value = 1;
});


// Clear Search Field
const clearSearch = () => {
    search.value = '';
    page.value = 1;
};

/*
|--------------------------------------------------------------------------
| Actions
|--------------------------------------------------------------------------
*/

const viewRole = (role) => {
    router.push({
        name: 'roles.show',
        params: {
            id: role.id
        },
    });
};

const editRole = (role) => {
    router.push({
        name: 'roles.edit',
        params: {
            id: role.id
        },
    });
};

// Delete Confirmation
const openDeleteDialog = (role) => {
    selectedRole.value = role;
    isDeleteDialogOpen.value = true;
};

const handleConfirmDelete = () => {
    emit('delete-role', selectedRole.value);
    isDeleteDialogOpen.value = false;
};


</script>
<style></style>
