<template>
    <li class="list-group-item summary-item">
        <span v-if="task.priority" class="summary-priority" :class="priorityColor" :title="task.priority.description"
            :aria-label="task.priority.description">
            <IconFlag class="summary-flag" />
        </span>
        <span class="summary-name" :class="{ 'is-done': completed }">{{ task.name }}</span>
        <span v-if="dueDateLabel" class="summary-date" :class="{ 'is-overdue': isOverdue }">{{ dueDateLabel }}</span>
    </li>
</template>

<script setup>
import { computed } from "vue";
import IconFlag from "@/icons/IconFlag.vue";
import { usePriorityStore } from "@/stores/priority";

const props = defineProps({
    task: Object,
    completed: Boolean,
});

const priorityStore = usePriorityStore();

const priorityColor = computed(() =>
    props.task.priority ? priorityStore.colorFor(props.task.priority.name) : ""
);

function toDateInput(value) {
    return value ? value.slice(0, 10) : "";
}

const dueDateLabel = computed(() => {
    const value = toDateInput(props.task.due_date);
    if (!value) return "";

    const [year, month, day] = value.split("-").map(Number);
    return new Date(year, month - 1, day).toLocaleDateString("en-GB", { day: "2-digit", month: "short" });
});

const isOverdue = computed(() => {
    const value = toDateInput(props.task.due_date);
    if (!value || props.completed) return false;

    const today = new Date();
    const todayValue = [
        today.getFullYear(),
        String(today.getMonth() + 1).padStart(2, "0"),
        String(today.getDate()).padStart(2, "0"),
    ].join("-");
    return value < todayValue;
});
</script>

<style scoped>
.summary-item {
    display: flex;
    align-items: center;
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

.summary-priority {
    display: inline-flex;
    flex: none;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.8125rem;
    white-space: nowrap;
}

.summary-flag {
    flex: none;
}

.summary-date {
    flex: none;
    color: var(--app-muted);
    font-size: 0.8125rem;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.summary-date.is-overdue {
    color: var(--app-danger);
}
</style>
