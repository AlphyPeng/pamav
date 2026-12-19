<template>
    <VerticalNavGroup v-if="adminItems.length" :item="{
        title: 'Admin',
        icon: 'bx-cog',
    }">
        <VerticalNavLink v-for="item in adminItems" :key="item.title" :item="{ title: item.title, to: item.to }" />
    </VerticalNavGroup>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import VerticalNavGroup from '@layouts/components/VerticalNavGroup.vue';
import VerticalNavLink from '@layouts/components/VerticalNavLink.vue';
import { computed } from 'vue';

const auth = useAuthStore();

const adminItems = computed(() => [
    {
        title: 'Users',
        to: { name: 'users.index' },
        permission: 'users.view',
    },
    {
        title: 'Roles & Permissions',
        to: {
            name: 'roles-permissions.index',
            query: { tab: 'roles' }
        },
        permission: 'roles-permissions.view',
    }
].filter(item => auth.can(item.permission)))
</script>
