<template>
  <div class="glass-panel" style="animation-delay: 0.2s">
    <div class="panel-header">
      <h2>Inventario Actual</h2>
      <span class="badge">{{ products.length }} Productos</span>
    </div>

    <div v-if="products.length === 0" class="empty-state">
      <div class="spinner"></div>
      <p>Cargando productos...</p>
    </div>

    <div v-else class="product-grid">
      <div v-for="product in products" :key="product.id" class="product-card">
        <div class="product-info">
          <h3>{{ product.name }}</h3>
          <p class="price">${{ product.price }}</p>
        </div>
        <div class="product-stock" :class="{ 'low-stock': product.stock < 5, 'out-of-stock': product.stock === 0 }">
          <span class="stock-label">Stock</span>
          <span class="stock-value">{{ product.stock }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  products: {
    type: Array,
    required: true
  }
});
</script>

<style scoped>
.panel-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  border-bottom: 1px solid var(--border-color);
  padding-bottom: 1rem;
}

h2 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 600;
}

.badge {
  background: rgba(99, 102, 241, 0.2);
  color: #818cf8;
  padding: 0.25rem 0.75rem;
  border-radius: 999px;
  font-size: 0.875rem;
  font-weight: 500;
}

.empty-state {
  text-align: center;
  padding: 3rem 0;
  color: var(--text-secondary);
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  border-top-color: var(--primary-color);
  animation: spin 1s ease-in-out infinite;
  margin: 0 auto 1rem;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 1rem;
}

.product-card {
  background: rgba(15, 23, 42, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 1rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  transition: all 0.2s ease;
}

.product-card:hover {
  background: rgba(15, 23, 42, 0.6);
  border-color: rgba(255, 255, 255, 0.1);
  transform: translateY(-2px);
}

.product-info h3 {
  margin: 0 0 0.25rem 0;
  font-size: 1rem;
  font-weight: 500;
}

.price {
  margin: 0;
  color: var(--text-secondary);
  font-size: 0.9rem;
}

.product-stock {
  display: flex;
  flex-direction: column;
  align-items: center;
  background: rgba(16, 185, 129, 0.1);
  color: var(--success-color);
  padding: 0.5rem;
  border-radius: 8px;
  min-width: 50px;
}

.product-stock.low-stock {
  background: rgba(245, 158, 11, 0.1);
  color: #f59e0b;
}

.product-stock.out-of-stock {
  background: rgba(239, 68, 68, 0.1);
  color: var(--error-color);
}

.stock-label {
  font-size: 0.65rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  opacity: 0.8;
}

.stock-value {
  font-size: 1.25rem;
  font-weight: 600;
  line-height: 1.2;
}
</style>
