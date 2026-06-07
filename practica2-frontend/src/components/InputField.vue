<template>
  <div style="display: flex; flex-direction: column; gap: 5px;">
    <label style="font-size: 0.9rem; font-weight: bold;">{{ label }}</label>
    <input 
      :type="type" 
      :value="modelValue" 
      @input="$emit('update:modelValue', $event.target.value)"
      :placeholder="placeholder"
      style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
      :style="error ? 'border-color: red;' : ''"
    />
    <span v-if="error" style="color: red; font-size: 0.8rem;">{{ error }}</span>
  </div>
</template>

<script setup>
defineProps({
  label: String,
  modelValue: [String, Number],
  error: String,
  type: { type: String, default: 'text' },
  placeholder: String
})
defineEmits(['update:modelValue'])
</script>