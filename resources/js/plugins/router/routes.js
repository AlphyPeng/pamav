export const routes = [
  { path: "/", redirect: "/dashboard" },
  {
    path: "/",
    component: () => import("@/layouts/default.vue"),
    children: [
      {
        path: "dashboard",
        component: () => import("@/pages/dashboard.vue"),
        meta: { requiresAuth: true },
      },
      {
        path: "admin",
        children: [
          // USERS
          {
            path: "users",
            name: "users.index",
            component: () => import("@/pages/admin/users/index.vue"),
            meta: { requiresAuth: true, permission: "users.view" },
          },
          {
            path: "users/create",
            name: "users.create",
            component: () => import("@/pages/admin/users/create.vue"),
            meta: { requiresAuth: true, permission: "users.create" },
          },
          {
            path: "users/:id",
            name: "users.view",
            component: () => import("@/pages/admin/users/show.vue"),
            meta: { requiresAuth: true, permission: "users.view" },
          },
          {
            path: "users/:id/edit",
            name: "users.edit",
            component: () => import("@/pages/admin/users/edit.vue"),
            meta: { requiresAuth: true, permission: "users.update" },
          },

          // ROLES & PERMISSIONS
          {
            path: "roles-permissions",
            name: "roles-permissions.index",
            component: () =>
              import("@/pages/admin/roles-permissions/index.vue"),
            meta: { requiresAuth: true, permission: "roles-permissions.view" },
          },

          // Roles
          {
            path: "roles-permissions/roles/create",
            name: "roles.create",
            component: () =>
              import("@/pages/admin/roles-permissions/create.vue"),
            meta: {
              requiresAuth: true,
              permission: "roles-permissions.create",
            },
          },
          {
            path: "roles-permissions/roles/:id",
            name: "roles.show",
            component: () => import("@/pages/admin/roles-permissions/show.vue"),
            meta: { requiresAuth: true, permission: "roles-permissions.view" },
          },
          {
            path: "roles-permissions/roles/:id/edit",
            name: "roles.edit",
            component: () => import("@/pages/admin/roles-permissions/edit.vue"),
            meta: {
              requiresAuth: true,
              permission: "roles-permissions.update",
            },
          },

          // Permissions
          {
            path: "roles-permissions/permissions/create",
            name: "permissions.create",
            component: () =>
              import("@/pages/admin/roles-permissions/create.vue"),
            meta: {
              requiresAuth: true,
              permission: "roles-permissions.create",
            },
          },
          {
            path: "roles-permissions/permissions/:id",
            name: "permissions.show",
            component: () => import("@/pages/admin/roles-permissions/show.vue"),
            meta: { requiresAuth: true, permission: "roles-permissions.view" },
          },
          {
            path: "roles-permissions/permissions/:id/edit",
            name: "permissions.edit",
            component: () => import("@/pages/admin/roles-permissions/edit.vue"),
            meta: {
              requiresAuth: true,
              permission: "roles-permissions.update",
            },
          },
        ],
      },
      {
        path: "account-settings",
        component: () => import("@/pages/account-settings.vue"),
        meta: { requiresAuth: true },
      },
      {
        path: "typography",
        component: () => import("@/pages/typography.vue"),
      },
      {
        path: "icons",
        component: () => import("@/pages/icons.vue"),
      },
      {
        path: "cards",
        component: () => import("@/pages/cards.vue"),
      },
      {
        path: "tables",
        component: () => import("@/pages/tables.vue"),
      },
      {
        path: "form-layouts",
        component: () => import("@/pages/form-layouts.vue"),
      },
    ],
  },
  {
    path: "/",
    component: () => import("@/layouts/blank.vue"),
    children: [
      {
        path: "login",
        name: "login",
        component: () => import("@/pages/login.vue"),
        meta: { guestOnly: true },
      },
      {
        path: "register",
        component: () => import("@/pages/register.vue"),
        meta: { guestOnly: true },
      },
      {
        path: "/:pathMatch(.*)*",
        component: () => import("@/pages/[...error].vue"),
      },
    ],
  },

  // View Log Viewer
  {
    path: "/system/log-viewer",
    name: "system.log-viewer",
    beforeEnter() {
      const backendUrl = import.meta.env.VITE_API_BASE_URL.replace(
        /\/api\/?$/,
        "",
      ).replace(/\/$/, "");

      window.open(`${backendUrl}/log-viewer`, "_blank", "noopener,noreferrer");

      return false;
    },
  },
];
