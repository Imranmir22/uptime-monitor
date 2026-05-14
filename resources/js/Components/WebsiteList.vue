<template>
    <div class="website-list-wrapper">
        <div v-if="loading" class="loading-state" aria-live="polite">
            Loading websites...
        </div>

        <template v-else-if="websites.length > 0">
            <h2 class="list-heading">Monitored Websites</h2>
            <ul class="website-list">
                <li v-for="website in websites" :key="website.id" class="website-item">
                    <a
                        :href="website.url"
                        class="website-link"
                        @click.prevent="$emit('link-clicked', website.url)"
                    >
                        {{ website.url }}
                    </a>
                </li>
            </ul>
        </template>

        <p v-else-if="hasSelection" class="empty-state">
            No active websites found for this client.
        </p>
    </div>
</template>

<script setup>
defineProps({
    websites: {
        type: Array,
        default: () => [],
    },
    loading: {
        type: Boolean,
        default: false,
    },
    hasSelection: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['link-clicked']);
</script>

<style scoped>
.website-list-wrapper {
    margin-top: 1.5rem;
}

.list-heading {
    font-size: 1.05rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: #111827;
}

.website-list {
    list-style: disc;
    padding-left: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.website-item {
    line-height: 1.6;
}

.website-link {
    color: #2563eb;
    text-decoration: underline;
    font-size: 0.95rem;
    word-break: break-all;
}

.website-link:hover {
    color: #1d4ed8;
}

.loading-state,
.empty-state {
    color: #6b7280;
    font-size: 0.95rem;
    margin-top: 0.5rem;
}
</style>
