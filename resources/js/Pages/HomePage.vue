<template>
    <div class="page-container">
        <header class="page-header">
            <h1 class="page-title">Uptime Monitor</h1>
            <p class="page-subtitle">Select a client to view their monitored websites.</p>
        </header>

        <main class="page-main">
            <ClientSelect
                v-model="selectedClientId"
                :clients="clients"
                @update:model-value="onClientChange"
            />

            <WebsiteList
                :websites="websites"
                :loading="loading"
                :has-selection="!!selectedClientId"
                @link-clicked="onLinkClicked"
            />
        </main>

        <ConfirmDialog
            :url="pendingUrl"
            :visible="showDialog"
            @confirm="onDialogConfirm"
            @cancel="onDialogCancel"
        />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import ClientSelect from '@/Components/ClientSelect.vue';
import WebsiteList from '@/Components/WebsiteList.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const props = defineProps({
    clients: {
        type: Array,
        required: true,
    },
});

const selectedClientId = ref('');
const websites = ref([]);
const loading = ref(false);
const pendingUrl = ref('');
const showDialog = ref(false);

async function onClientChange(clientId) {
    selectedClientId.value = clientId;
    websites.value = [];

    if (!clientId) return;

    loading.value = true;

    try {
        const response = await fetch(`/clients/${clientId}/websites`);

        if (!response.ok) {
            throw new Error(`HTTP error ${response.status}`);
        }

        websites.value = await response.json();
    } catch (error) {
        console.error('Failed to load websites:', error);
        websites.value = [];
    } finally {
        loading.value = false;
    }
}

function onLinkClicked(url) {
    pendingUrl.value = url;
    showDialog.value = true;
}

function onDialogConfirm() {
    window.open(pendingUrl.value, '_blank', 'noopener,noreferrer');
    showDialog.value = false;
    pendingUrl.value = '';
}

function onDialogCancel() {
    showDialog.value = false;
    pendingUrl.value = '';
}
</script>

<style scoped>
.page-container {
    max-width: 720px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem;
    font-family: system-ui, -apple-system, sans-serif;
}

.page-header {
    margin-bottom: 2rem;
}

.page-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.25rem;
}

.page-subtitle {
    color: #6b7280;
    font-size: 0.95rem;
}

.page-main {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 1.75rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
}
</style>
