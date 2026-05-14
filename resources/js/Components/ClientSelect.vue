<template>
    <div class="client-select-wrapper">
        <label for="client-select" class="select-label">Select a client</label>
        <select
            id="client-select"
            class="client-select"
            :value="modelValue"
            @change="$emit('update:modelValue', $event.target.value)"
        >
            <option value="">-- Choose a client --</option>
            <option
                v-for="client in clients"
                :key="client.id"
                :value="client.id"
            >
                {{ client.email }}
            </option>
        </select>
    </div>
</template>

<script setup>
defineProps({
    clients: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: [String, Number],
        default: '',
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.client-select-wrapper {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.select-label {
    font-size: 0.9rem;
    font-weight: 600;
    color: #374151;
}

.client-select {
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 1rem;
    background: #fff;
    cursor: pointer;
    min-width: 280px;
}

.client-select:focus {
    outline: 2px solid #2563eb;
    outline-offset: 1px;
}
</style>
