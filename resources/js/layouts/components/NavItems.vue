<template>
  <!-- 👉 Dashboards -->
  <VerticalNavGroup :item="{
    title: 'Dashboards',
    badgeContent: '5',
    badgeClass: 'bg-error',
    icon: 'bx-home-smile',
  }">
    <VerticalNavLink :item="{
      title: 'Analytics',
      to: '/dashboard',
    }" />
  </VerticalNavGroup>

  <!-- Apps & Pages START -->
  <NavAdminGroup />

  <VerticalNavLink :item="{
    title: 'Account Settings',
    icon: 'bx-user',
    to: '/account-settings',
  }" />
  <VerticalNavLink v-if="auth.can('logs.view')" :item="{
    title: 'Log Viewer',
    icon: 'bx-terminal',
    to: { name: 'system.log-viewer' },
  }" />
  <!-- Apps & Pages END -->
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import VerticalNavGroup from '@layouts/components/VerticalNavGroup.vue';
import VerticalNavLink from '@layouts/components/VerticalNavLink.vue';
import NavAdminGroup from './NavAdminGroup.vue';

const auth = useAuthStore();
</script>
