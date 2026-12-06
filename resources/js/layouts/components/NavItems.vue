<script setup>
import VerticalNavSectionTitle from '@/@layouts/components/VerticalNavSectionTitle.vue';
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
    to: { name: 'roles-permissions.index', query: { tab: 'roles' } },
    permission: 'roles-permissions.view',
  },
].filter((item) => auth.can(item.permission)));
</script>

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
    <!-- <VerticalNavLink :item="{
      title: 'CRM',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/dashboards/crm',
      target: '_blank',
      badgeContent: 'Pro',
      badgeClass: 'bg-light-primary text-primary',
    }" />
    <VerticalNavLink :item="{
      title: 'ECommerce',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/dashboards/ecommerce',
      target: '_blank',
      badgeContent: 'Pro',
      badgeClass: 'bg-light-primary text-primary',
    }" />
    <VerticalNavLink :item="{
      title: 'Academy',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/dashboards/academy',
      target: '_blank',
      badgeContent: 'Pro',
      badgeClass: 'bg-light-primary text-primary',
    }" />
    <VerticalNavLink :item="{
      title: 'Logistics',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/dashboards/logistics',
      target: '_blank',
      badgeContent: 'Pro',
      badgeClass: 'bg-light-primary text-primary',
    }" /> -->
  </VerticalNavGroup>

  <!-- 👉 Front Pages -->
  <!-- <VerticalNavGroup :item="{
    title: 'Front Pages',
    icon: 'bx-file',
    badgeContent: 'Pro',
    badgeClass: 'bg-light-primary text-primary',
  }">
    <VerticalNavLink :item="{
      title: 'Landing',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/front-pages/landing-page',
      target: '_blank',
    }" />
    <VerticalNavLink :item="{
      title: 'Pricing',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/front-pages/pricing',
      target: '_blank',
    }" />
    <VerticalNavLink :item="{
      title: 'Payment',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/front-pages/payment',
      target: '_blank',
    }" />
    <VerticalNavLink :item="{
      title: 'Checkout',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/front-pages/checkout',
      target: '_blank',
    }" />
    <VerticalNavLink :item="{
      title: 'Help Center',
      href: 'https://demos.themeselection.com/sneat-vuetify-vuejs-laravel-admin-template/demo-1/front-pages/help-center',
      target: '_blank',
    }" />
  </VerticalNavGroup> -->

  <!-- 👉 Apps & Pages -->
  <!-- Admin START -->
  <template v-if="adminItems.length">
    <VerticalNavSectionTitle :item="{
      heading: 'Apps & Pages',
    }" />

    <VerticalNavGroup :item="{
      title: 'Admin',
      icon: 'bx-cog',
    }">
      <VerticalNavLink v-for="item in adminItems" :key="item.title" :item="{ title: item.title, to: item.to }" />
    </VerticalNavGroup>
  </template>
  <!-- Admin END -->

  <VerticalNavLink :item="{
    title: 'Account Settings',
    icon: 'bx-user',
    to: '/account-settings',
  }" />

  <!-- 👉 User Interface -->
  <VerticalNavSectionTitle :item="{
    heading: 'User Interface',
  }" />
  <VerticalNavLink :item="{
    title: 'Typography',
    icon: 'bx-text',
    to: '/typography',
  }" />
  <VerticalNavLink :item="{
    title: 'Icons',
    icon: 'bx-package',
    to: '/icons',
  }" />
  <VerticalNavLink :item="{
    title: 'Cards',
    icon: 'bx-credit-card',
    to: '/cards',
  }" />

  <!-- 👉 Forms & Tables -->
  <VerticalNavSectionTitle :item="{
    heading: 'Forms & Tables',
  }" />
  <VerticalNavLink :item="{
    title: 'Form Layouts',
    icon: 'bx-layout',
    to: '/form-layouts',
  }" />
  <VerticalNavLink :item="{
    title: 'Tables',
    icon: 'bx-table',
    to: '/tables',
  }" />
</template>
