<template>
    <section class="summary-group" :aria-labelledby="headingId">
        <h2 :id="headingId" class="summary-group-title">
            <span class="summary-status" :class="`is-${status}`" aria-hidden="true"></span>
            {{ title }}
            <span class="summary-count">{{ tasks.length }}</span>
        </h2>

        <div class="card task-list">
            <ul class="list-group list-group-flush">
                <Summary v-for="task in tasks" :key="task.id" :task="task" :completed="status === 'completed'" />
            </ul>
        </div>
    </section>
</template>

<script setup>
import { computed } from "vue";
import Summary from "./Summary.vue";

const props = defineProps({
    status: {
        type: String,
        required: true, // 'uncompleted' | 'completed'
    },
    tasks: {
        type: Array,
        default: () => [],
    },
});

const title = computed(() => (props.status === "completed" ? "Completed" : "To do"));
const headingId = computed(() => `summary-${props.status}`);
</script>

<style scoped>
.summary-group {
    margin-top: 1.5rem;
}

.summary-group-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0 0 0.5rem;
    color: var(--app-muted);
    font-size: 0.8125rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.summary-status {
    width: 0.5rem;
    height: 0.5rem;
    border-radius: 50%;
    background: #d97706;
}

.summary-status.is-completed {
    background: var(--app-accent);
}

.summary-count {
    padding: 0.05rem 0.5rem;
    color: var(--app-muted);
    font-size: 0.75rem;
    font-variant-numeric: tabular-nums;
    letter-spacing: 0;
    background: #eceef1;
    border-radius: 999px;
}
</style>
