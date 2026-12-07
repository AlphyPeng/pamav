<template>
    <div>
        <v-row class="my-2">
            <v-col cols="12" md="4">
                <v-text-field v-model="search" label="Search by Employee ID, Name, or Email" clearable
                    prepend-inner-icon="bx-search" />
            </v-col>

            <v-col cols="12" md="3">
                <v-autocomplete v-model="role" :items="roleList" item-title="name" item-value="name" label="Role"
                    clearable />
            </v-col>

            <v-col cols="12" md="3">
                <v-select v-model="status" label="Status" :items="statusOptions" clearable />
            </v-col>
        </v-row>
    </div>
</template>

<script setup>
const props = defineProps({
    roleList: {
        type: Array,
        default: () => [],
    }
})

const search = defineModel('search');
const role = defineModel('role');
const status = defineModel('status');

const statusOptions = [
    {
        title: "Active",
        value: "active"
    },
    {
        title: "Inactive",
        value: "inactive",
    }
];

</script>
<style></style>
