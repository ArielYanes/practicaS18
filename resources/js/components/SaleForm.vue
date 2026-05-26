<template>
  <div class="glass-panel" style="animation-delay: 0.1s">
    <div class="panel-header">
      <h2>Registrar Venta</h2>
    </div>

    <form @submit.prevent="submitSale" class="sale-form">
      <div class="form-group">
        <label for="product">Seleccionar Producto</label>
        <div class="select-wrapper">
          <select id="product" v-model="form.product_id" required :disabled="isSubmitting">
            <option value="" disabled>Elige un producto...</option>
            <option v-for="product in availableProducts" :key="product.id" :value="product.id">
              {{ product.name }} (${{ product.price }})
            </option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="quantity">Cantidad</label>
        <div class="input-wrapper">
          <input 
            type="number" 
            id="quantity" 
            v-model.number="form.quantity" 
            min="1" 
            :max="maxQuantity"
            required 
            :disabled="isSubmitting || !form.product_id"
          />
        </div>
        <small v-if="selectedProduct" class="stock-hint">
          Stock disponible: {{ maxQuantity }}
        </small>
      </div>

      <div class="summary" v-if="selectedProduct && form.quantity > 0">
        <div class="summary-row">
          <span>Total a Pagar:</span>
          <span class="total">${{ calculateTotal() }}</span>
        </div>
      </div>

      <button type="submit" class="submit-btn" :disabled="isSubmitting || !form.product_id || form.quantity < 1 || form.quantity > maxQuantity">
        <span v-if="isSubmitting">Procesando...</span>
        <span v-else>Confirmar Venta</span>
      </button>

      <!-- Mensajes de Feedback -->
      <transition name="fade">
        <div v-if="message" class="feedback-msg" :class="messageType">
          {{ message }}
        </div>
      </transition>
    </form>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  products: {
    type: Array,
    required: true
  }
});

const emit = defineEmits(['sale-registered']);

const form = ref({
  product_id: '',
  quantity: 1
});

const isSubmitting = ref(false);
const message = ref('');
const messageType = ref('');

// Filtrar productos que tienen stock > 0
const availableProducts = computed(() => {
  return props.products.filter(p => p.stock > 0);
});

const selectedProduct = computed(() => {
  if (!form.value.product_id) return null;
  return props.products.find(p => p.id === form.value.product_id);
});

const maxQuantity = computed(() => {
  return selectedProduct.value ? selectedProduct.value.stock : 0;
});

const calculateTotal = () => {
  if (!selectedProduct.value) return 0;
  return (selectedProduct.value.price * form.value.quantity).toFixed(2);
};

const showMessage = (msg, type) => {
  message.value = msg;
  messageType.value = type;
  setTimeout(() => {
    message.value = '';
  }, 4000);
};

const submitSale = async () => {
  isSubmitting.value = true;
  message.value = '';

  try {
    const response = await fetch('/api/sales', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(form.value)
    });

    const data = await response.json();

    if (response.ok) {
      showMessage(data.message || 'Venta registrada con éxito.', 'success');
      form.value.product_id = '';
      form.value.quantity = 1;
      emit('sale-registered');
    } else {
      showMessage(data.message || 'Error al registrar la venta.', 'error');
    }
  } catch (error) {
    showMessage('Error de conexión con el servidor.', 'error');
  } finally {
    isSubmitting.value = false;
  }
};
</script>

<style scoped>
.panel-header {
  margin-bottom: 1.5rem;
  border-bottom: 1px solid var(--border-color);
  padding-bottom: 1rem;
}

h2 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 600;
}

.sale-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

label {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--text-secondary);
}

select, input {
  width: 100%;
  background: rgba(15, 23, 42, 0.5);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: white;
  padding: 0.75rem 1rem;
  border-radius: 8px;
  font-family: inherit;
  font-size: 1rem;
  transition: all 0.2s;
  box-sizing: border-box;
}

select:focus, input:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
}

select:disabled, input:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.stock-hint {
  font-size: 0.75rem;
  color: #818cf8;
  text-align: right;
}

.summary {
  background: rgba(0, 0, 0, 0.2);
  padding: 1rem;
  border-radius: 8px;
  border-left: 3px solid var(--primary-color);
}

.summary-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: 500;
}

.total {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--primary-color);
}

.submit-btn {
  background: var(--primary-color);
  color: white;
  border: none;
  padding: 0.875rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  margin-top: 0.5rem;
}

.submit-btn:hover:not(:disabled) {
  background: var(--primary-hover);
  transform: translateY(-1px);
}

.submit-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.feedback-msg {
  padding: 0.75rem;
  border-radius: 8px;
  font-size: 0.875rem;
  text-align: center;
  font-weight: 500;
}

.feedback-msg.success {
  background: rgba(16, 185, 129, 0.1);
  color: var(--success-color);
  border: 1px solid rgba(16, 185, 129, 0.2);
}

.feedback-msg.error {
  background: rgba(239, 68, 68, 0.1);
  color: var(--error-color);
  border: 1px solid rgba(239, 68, 68, 0.2);
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
