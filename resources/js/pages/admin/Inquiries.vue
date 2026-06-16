<template>
  <div class="admin-dashboard">
    <div class="page-header">
      <h1>Inquiries</h1>
      <div class="header-actions">
        <button @click="markAllRead" class="btn btn-primary" :disabled="!unreadCount">Mark all read</button>
      </div>
    </div>

    <div class="filters">
      <input v-model="search" @input="onSearch" placeholder="Search inquiries..." />
      <select v-model="readFilter" @change="fetchInquiries">
        <option value="">All</option>
        <option value="0">Unread</option>
        <option value="1">Read</option>
      </select>
    </div>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Message</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in inquiries" :key="item.id" :class="{ 'row-unread': !item.is_read }">
            <td>{{ formatDate(item.created_at) }}</td>
            <td>{{ item.name }}</td>
            <td>{{ item.email }}</td>
            <td>{{ item.phone || '-' }}</td>
            <td class="msg">{{ item.message }}</td>
            <td>{{ item.is_read ? 'Read' : 'Unread' }}</td>
            <td class="actions">
              <button class="btn btn-sm btn-ghost" @click="toggleStatus(item)" v-if="!item.is_read">Mark read</button>
              <button class="btn btn-sm btn-delete" @click="remove(item)">Delete</button>
            </td>
          </tr>
          <tr v-if="!loading && inquiries.length === 0">
            <td colspan="7" class="empty">No inquiries found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="loading" class="loading">Loading...</div>
    <div v-if="error" class="error">{{ error }}</div>
  </div>
</template>

<script>
export default {
  name: 'AdminInquiries',
  data() {
    return {
      inquiries: [],
      loading: false,
      error: null,
      search: '',
      readFilter: '',
    };
  },
  computed: {
    unreadCount() {
      return this.inquiries.filter((i) => !i.is_read).length;
    },
  },
  mounted() {
    this.ensureAuth();
  },
  methods: {
    async ensureAuth() {
      const res = await fetch('/api/admin/user', {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });
      if (!res.ok) {
        window.location.href = '/admin/login';
      } else {
        this.fetchInquiries();
      }
    },
    async fetchInquiries() {
      this.loading = true;
      this.error = null;
      try {
        const url = new URL('/api/admin/inquiries', window.location.origin);
        if (this.search) url.searchParams.set('search', this.search);
        if (this.readFilter !== '') url.searchParams.set('is_read', this.readFilter);

        const res = await fetch(url.toString(), {
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin',
        });
        if (!res.ok) throw new Error('Failed to load inquiries');
        const payload = await res.json();
        this.inquiries = payload.data || [];
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    onSearch() {
      this.fetchInquiries();
    },
    async toggleStatus(item) {
      await fetch(`/api/admin/inquiries/${item.id}`, {
        method: 'GET',
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });
      item.is_read = true;
    },
    async markAllRead() {
      const res = await fetch('/api/admin/inquiries/read-all', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        },
        credentials: 'same-origin',
      });
      if (res.ok) {
        this.inquiries = this.inquiries.map((i) => ({ ...i, is_read: true }));
      }
    },
    async remove(item) {
      if (!confirm(`Delete inquiry from "${item.name}"?`)) return;
      const res = await fetch(`/api/admin/inquiries/${item.id}`, {
        method: 'DELETE',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        },
        credentials: 'same-origin',
      });
      if (!res.ok) {
        alert('Delete failed');
        return;
      }
      this.fetchInquiries();
    },
    formatDate(value) {
      if (!value) return '-';
      return new Date(value).toLocaleString();
    },
  },
};
</script>

<style scoped>
.admin-dashboard {
  padding: 24px;
  max-width: 1280px;
  margin: 0 auto;
}
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}
.page-header h1 {
  font-size: 28px;
  color: #002E72;
  margin: 0;
}
.header-actions {
  display: flex;
  gap: 10px;
}
.filters {
  display: flex;
  gap: 12px;
  margin-bottom: 16px;
}
.filters input,
.filters select {
  padding: 8px 10px;
  border: 1px solid #d1d5db;
  border-radius: 4px;
  min-width: 220px;
}
.table-wrap {
  overflow-x: auto;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
}
.admin-table {
  width: 100%;
  border-collapse: collapse;
}
.admin-table th,
.admin-table td {
  padding: 12px 14px;
  text-align: left;
  border-bottom: 1px solid #e5e7eb;
}
.admin-table th {
  background: #f9fafb;
  font-weight: 600;
  color: #4b5563;
}
.row-unread {
  background: #fdfdca;
}
.msg {
  max-width: 320px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.actions {
  display: flex;
  gap: 8px;
}
.empty {
  text-align: center;
  color: #6b7280;
  padding: 24px;
}
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: none;
  cursor: pointer;
  color: #fff;
  background: #002E72;
  padding: 8px 12px;
  border-radius: 4px;
  font-weight: 600;
}
.btn-primary {
  background: #002E72;
}
.btn-ghost {
  background: #f3f4f6;
  color: #111827;
}
.btn-sm {
  padding: 6px 10px;
  font-size: 13px;
}
.btn-delete {
  background: #dc2626;
}
.loading,
.error {
  margin-top: 16px;
  color: #dc2626;
}
</style>
