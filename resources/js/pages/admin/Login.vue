<template>
  <div class="admin-login">
    <div class="login-box">
      <h1>Admin Login</h1>
      <form @submit.prevent="submit">
        <div class="form-row">
          <label>Email</label>
          <input v-model="form.email" type="email" required />
        </div>
        <div class="form-row">
          <label>Password</label>
          <input v-model="form.password" type="password" required />
        </div>
        <button type="submit" class="btn btn-primary" :disabled="loading">
          {{ loading ? 'Signing in...' : 'Login' }}
        </button>
        <p v-if="error" class="error">{{ error }}</p>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AdminLogin',
  data() {
    return {
      form: {
        email: 'admin@sali.local',
        password: 'password',
      },
      loading: false,
      error: null,
    };
  },
  methods: {
    async submit() {
      this.loading = true;
      this.error = null;
      try {
        const res = await fetch('/api/admin/login', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
          },
          credentials: 'same-origin',
          body: JSON.stringify({
            email: this.form.email,
            password: this.form.password,
          }),
        });

        if (!res.ok) {
          const err = await res.json().catch(() => ({}));
          throw new Error(err.message || 'Login failed');
        }

        window.location.href = '/admin/dashboard';
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.admin-login {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f3f4f6;
}
.login-box {
  background: #fff;
  padding: 32px;
  border-radius: 8px;
  width: 100%;
  max-width: 420px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}
.login-box h1 {
  margin: 0 0 20px;
  color: #002E72;
  font-size: 26px;
}
.form-row {
  margin-bottom: 14px;
}
.form-row label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
  font-size: 13px;
  color: #374151;
}
.form-row input {
  width: 100%;
  padding: 10px;
  border: 1px solid #d1d5db;
  border-radius: 4px;
}
.btn {
  width: 100%;
  padding: 10px;
  color: #fff;
  background: #002E72;
  border: none;
  border-radius: 4px;
  font-weight: 600;
  cursor: pointer;
}
.error {
  margin-top: 14px;
  color: #dc2626;
}
</style>
