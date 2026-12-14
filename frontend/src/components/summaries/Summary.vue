<template>
    <li class="list-group-item summary-item">
        <span class="summary-name" :class="{ 'is-done': completed }">{{ task.name }}</span>
        <span class="summary-date">{{ task.created_at }}</span>
    </li>
</template>

<script setup>
defineProps({
    task: Object,
    completed: Boolean,
});
</script>

<style scoped>
.summary-item {
    display: flex;
    align-items: baseline;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: var(--app-text);
    border-color: var(--app-border);
    transition: background-color 0.15s ease;
}

.summary-item:hover {
    background-color: #fafafa;
}

.summary-name {
    flex: 1 1 auto;
    min-width: 0;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.summary-name.is-done {
    color: var(--app-muted);
    text-decoration: line-through;
}

.summary-date {
    flex: none;
    color: var(--app-muted);
    font-size: 0.8125rem;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
</style>
