<template>
  <div class="admin-dashboard">
    <div class="page-header">
      <h1>Product Management</h1>
      <button @click="openModal()" class="btn btn-primary">Add Product</button>
    </div>

    <div class="filters">
      <input v-model="search" @input="onSearch" placeholder="Search products..." />
      <select v-model="activeFilter" @change="fetchProducts">
        <option value="">All status</option>
        <option value="1">Active</option>
        <option value="0">Inactive</option>
      </select>
    </div>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Featured</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="product in products" :key="product.id">
            <td>{{ product.name }}</td>
            <td>{{ product.category || '-' }}</td>
            <td>{{ formatPrice(product.price) }}</td>
            <td>{{ product.is_featured ? 'Yes' : 'No' }}</td>
            <td>{{ product.is_active ? 'Yes' : 'No' }}</td>
            <td class="actions">
              <button class="btn btn-sm btn-edit" @click="openModal(product)">Edit</button>
              <button class="btn btn-sm btn-delete" @click="remove(product)">Delete</button>
            </td>
          </tr>
          <tr v-if="!loading && products.length === 0">
            <td colspan="6" class="empty">No products found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="loading" class="loading">Loading...</div>

    <div v-if="error" class="error">{{ error }}</div>

    <div v-if="showModal" class="modal-backdrop" @click.self="closeModal">
      <div class="modal">
        <h3>{{ isEditing ? 'Edit Product' : 'Add Product' }}</h3>
        <form @submit.prevent="submit">
          <div class="form-row">
            <label>Name</label>
            <input v-model="form.name" required />
          </div>
          <div class="form-row">
            <label>Category</label>
            <input v-model="form.category" />
          </div>
          <div class="form-row">
            <label>Price</label>
            <input type="number" step="0.01" min="0" v-model="form.price" />
          </div>
          <div class="form-row">
            <label>Description</label>
            <textarea v-model="form.description" rows="4"></textarea>
          </div>
          <div class="form-row">
            <label>Image</label>
            <input ref="fileInput" type="file" accept="image/*" @change="onImageSelect" />
            <input v-model="form.image" placeholder="Or paste image URL" />
            <div v-if="preview" class="preview">
              <img :src="preview" alt="preview" />
            </div>
          </div>
          <div class="form-row form-check">
            <label>
              <input type="checkbox" v-model="form.is_featured" /> Featured
            </label>
            <label>
              <input type="checkbox" v-model="form.is_active" /> Active
            </label>
          </div>
          <div class="modal-actions">
            <button type="button" class="btn btn-ghost" @click="closeModal">Cancel</button>
            <button type="submit" class="btn btn-primary" :disabled="saving">
              {{ saving ? 'Saving...' : 'Save' }}
            </button>
          </div>
          <p v-if="formError" class="error">{{ formError }}</p>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AdminDashboard',
  data() {
    return {
      products: [],
      loading: false,
      saving: false,
      error: null,
      formError: null,
      search: '',
      activeFilter: '',
      showModal: false,
      isEditing: false,
      selectedFile: null,
      form: {
        name: '',
        description: '',
        image: '',
        category: '',
        price: null,
        is_featured: false,
        is_active: true,
      },
    };
  },
  computed: {
    preview() {
      if (!this.selectedFile) return this.form.image || null;
      return URL.createObjectURL(this.selectedFile);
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
        this.fetchProducts();
      }
    },
    async fetchProducts() {
      this.loading = true;
      this.error = null;
      try {
        const url = new URL('/api/admin/products', window.location.origin);
        if (this.search) url.searchParams.set('search', this.search);
        if (this.activeFilter !== '') url.searchParams.set('is_active', this.activeFilter);

        const res = await fetch(url.toString(), {
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin',
        });
        if (!res.ok) throw new Error('Failed to load products');
        const payload = await res.json();
        this.products = payload.data || [];
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    onSearch() {
      this.fetchProducts();
    },
    onImageSelect(event) {
      const file = event.target.files?.[0];
      this.selectedFile = file || null;
      if (!file) {
        this.form.image = '';
      }
    },
    openModal(product = null) {
      this.isEditing = !!product;
      this.selectedFile = null;
      if (product) {
        this.form = { ...product };
      } else {
        this.form = {
          name: '',
          description: '',
          image: '',
          category: '',
          price: null,
          is_featured: false,
          is_active: true,
        };
      }
      this.formError = null;
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
    },
    async submit() {
      this.saving = true;
      this.formError = null;
      try {
        const url = this.isEditing
          ? `/api/admin/products/${this.form.id}`
          : '/api/admin/products';
        const method = this.isEditing ? 'PUT' : 'POST';

        const formData = new FormData();
        formData.append('name', this.form.name);
        formData.append('description', this.form.description || '');
        formData.append('category', this.form.category || '');
        formData.append('price', this.form.price === null || this.form.price === '' ? '' : Number(this.form.price));
        formData.append('is_featured', this.form.is_featured ? '1' : '0');
        formData.append('is_active', this.form.is_active ? '1' : '0');
        if (this.form.image && !this.selectedFile) formData.append('image', this.form.image);
        if (this.selectedFile) formData.append('image_file', this.selectedFile);

        const res = await fetch(url, {
          method,
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
          },
          credentials: 'same-origin',
          body: formData,
        });

        if (!res.ok) {
          const err = await res.json().catch(() => ({}));
          throw new Error(err.message || 'Save failed');
        }

        this.selectedFile = null;
        this.closeModal();
        this.fetchProducts();
      } catch (e) {
        this.formError = e.message;
      } finally {
        this.saving = false;
      }
    },
    async remove(product) {
      if (!confirm(`Delete "${product.name}"?`)) return;
      const res = await fetch(`/api/admin/products/${product.id}`, {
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
      this.fetchProducts();
    },
    async logout() {
      try {
        await fetch('/api/admin/logout', {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
          },
          credentials: 'same-origin',
        });
      } catch (e) { /* ignore */ }
      window.location.href = '/';
    },
    formatPrice(value) {
      if (value === null || value === '' || isNaN(value)) return '-';
      return Number(value).toLocaleString('en-US', { style: 'currency', currency: 'USD' });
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
.btn-edit {
  background: #2563eb;
}
.btn-delete {
  background: #dc2626;
}
.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.35);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 40;
}
.modal {
  background: #fff;
  padding: 24px;
  border-radius: 8px;
  width: 100%;
  max-width: 560px;
}
.modal h3 {
  margin: 0 0 16px;
  color: #002E72;
}
.form-row {
  margin-bottom: 12px;
}
.form-row label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
  font-size: 13px;
  color: #374151;
}
.form-row input,
.form-row textarea,
.form-row select {
  width: 100%;
  padding: 8px 10px;
  border: 1px solid #d1d5db;
  border-radius: 4px;
}
.form-check {
  display: flex;
  align-items: center;
  gap: 16px;
}
.form-check label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-weight: normal;
}
.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 16px;
}
.loading,
.error {
  margin-top: 16px;
  color: #dc2626;
}
.preview img {
  margin-top: 8px;
  max-height: 120px;
  border: 1px solid #e5e7eb;
  border-radius: 4px;
}
</style>
