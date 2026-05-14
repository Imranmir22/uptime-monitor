<template>
    <dialog
        ref="dialogRef"
        class="confirm-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="dialog-title"
        @cancel.prevent="onCancel"
    >
        <div class="dialog-content">
            <p id="dialog-title" class="dialog-message">
                You are about to visit <strong>{{ url }}</strong>. Do you want to continue?
            </p>
            <div class="dialog-actions">
                <button class="btn btn-primary" @click="onConfirm">Continue</button>
                <button class="btn btn-secondary" @click="onCancel">Cancel</button>
            </div>
        </div>
    </dialog>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    url: {
        type: String,
        default: '',
    },
    visible: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['confirm', 'cancel']);

const dialogRef = ref(null);

watch(
    () => props.visible,
    (isVisible) => {
        if (!dialogRef.value) return;
        if (isVisible) {
            dialogRef.value.showModal();
        } else {
            dialogRef.value.close();
        }
    },
);

function onConfirm() {
    emit('confirm');
}

function onCancel() {
    emit('cancel');
}
</script>

<style scoped>
.confirm-dialog {
    border: none;
    border-radius: 8px;
    padding: 0;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.18);
    max-width: 480px;
    width: 100%;
}

.confirm-dialog::backdrop {
    background: rgba(0, 0, 0, 0.45);
}

.dialog-content {
    padding: 2rem;
}

.dialog-message {
    font-size: 1rem;
    margin-bottom: 1.5rem;
    line-height: 1.5;
    word-break: break-all;
}

.dialog-actions {
    display: flex;
    gap: 0.75rem;
    justify-content: flex-end;
}

.btn {
    padding: 0.5rem 1.25rem;
    border: none;
    border-radius: 4px;
    font-size: 0.95rem;
    cursor: pointer;
    font-weight: 500;
}

.btn-primary {
    background: #2563eb;
    color: #fff;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.btn-secondary {
    background: #e5e7eb;
    color: #374151;
}

.btn-secondary:hover {
    background: #d1d5db;
}
</style>
