<template>
    <div class="due-filter" role="group" aria-label="Filter by due date">
        <button v-for="item in filters" :key="item.value" type="button" class="due-chip"
            :class="{ 'is-active': item.value === selectedKey, 'is-danger': item.value === 'overdue' }"
            :aria-pressed="item.value === selectedKey" @click="filterTasks(item.value)">
            {{ item.label }}
        </button>
    </div>
</template>

<script setup>
import { computed } from "vue";
import { useRoute, useRouter } from "vue-router";

const filters = [
    { value: "inbox", label: "All" },
    { value: "today", label: "Today" },
    { value: "next3d", label: "Next 3 days" },
    { value: "nextweek", label: "Next week" },
    { value: "overdue", label: "Overdue" },
];

const route = useRoute();
const router = useRouter();

const selectedKey = computed(() => {
    const value = route.query.due_date;
    return filters.some(item => item.value === value) ? value : "inbox";
});

const filterTasks = (key) => {
    if (key === selectedKey.value) return;

    const query = { ...route.query };

    if (key === "inbox") {
        delete query.due_date;
    } else {
        query.due_date = key;
    }

    router.replace({ query });
};
</script>

<style scoped>
.due-filter {
    display: flex;
    gap: 0.375rem;
    padding: 0.25rem;
    overflow-x: auto;
    background-color: var(--app-hover);
    border: 1px solid var(--app-border);
    border-radius: var(--app-radius-sm);
    scrollbar-width: none;
}

.due-filter::-webkit-scrollbar {
    display: none;
}

.due-chip {
    flex: none;
    min-height: 2rem;
    padding: 0.25rem 0.75rem;
    color: var(--app-muted);
    font-size: 0.875rem;
    font-weight: 500;
    line-height: 1.2;
    white-space: nowrap;
    background-color: transparent;
    border: 1px solid transparent;
    border-radius: 6px;
    transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
}

.due-chip:hover {
    color: var(--app-text);
    background-color: rgba(255, 255, 255, 0.6);
}

.due-chip:focus-visible {
    box-shadow: 0 0 0 3px var(--app-accent-ring);
    outline: none;
}

.due-chip.is-active {
    color: var(--app-accent);
    font-weight: 600;
    background-color: var(--app-surface);
    border-color: var(--app-border);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}

.due-chip.is-danger.is-active {
    color: var(--app-danger);
}

@media (pointer: coarse) {
    .due-chip {
        min-height: 2.5rem;
    }
}
</style>
