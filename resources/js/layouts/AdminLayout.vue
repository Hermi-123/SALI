<template>
  <div>
    <router-link to="/admin/dashboard" class="logo">SALI Admin</router-link>
    <button @click="logout" class="logout">Logout</button>
    <router-view />
  </div>
</template>

<script>
import { inject } from 'vue';

export default {
  name: 'AdminLayout',
  setup() {
    const logout = async () => {
      try {
        await fetch('/api/admin/logout', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Accept': 'application/json',
          },
          credentials: 'same-origin',
        });
      } catch (e) {
        // ignore
      }
      window.location.href = '/';
    };

    return { logout };
  },
};
</script>

<style scoped>
.logo {
  display: inline-block;
  font-weight: 700;
  color: #002E72;
  text-decoration: none;
  margin-right: 20px;
}
.logout {
  float: right;
  background: #002E72;
  color: #fff;
  border: none;
  padding: 6px 14px;
  cursor: pointer;
  border-radius: 4px;
}
</style>
