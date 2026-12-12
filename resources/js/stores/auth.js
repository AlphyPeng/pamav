import axios from "@/plugins/axios";
import { defineStore } from "pinia";
import { computed, ref } from "vue";

export const useAuthStore = defineStore("auth", () => {
  const user = ref(null);
  const roles = ref([]);
  const permissions = ref([]);

  const fetchUser = async () => {
    try {
      const { data } = await axios.get("/api/profile");

      user.value = data.user;
      roles.value = Array.isArray(data.roles) ? data.roles : [];
      permissions.value = Array.isArray(data.permissions)
        ? data.permissions
        : [];
    } catch (e) {
      console.log(e);
      user.value = null;
      roles.value = [];
      permissions.value = [];
    }
  };

  const refresh = () => fetchUser();

  const can = (permission) => permissions.value.includes(permission);

  const isLoggedIn = computed(() => !!user.value);

  return {
    user,
    roles,
    permissions,
    fetchUser,
    refresh,
    can,
    isLoggedIn,
  };
});
