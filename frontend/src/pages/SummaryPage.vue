<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <header class="summary-header">
                    <h1 class="page-title">Summary</h1>
                    <p class="summary-subtitle">{{ subtitle }}</p>
                </header>

                <FilterTasks class="summary-filter" />

                <!-- Loading -->
                <div v-if="loading && !hasLoaded" class="summary-state" role="status" aria-live="polite">
                    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                    Loading summary…
                </div>

                <!-- Error -->
                <div v-else-if="error" class="summary-state summary-state-error" role="alert">
                    <p class="summary-state-title">Couldn't load the summary</p>
                    <p class="summary-state-text">Check your connection and try again.</p>
                    <button type="button" class="btn btn-outline-secondary btn-sm" @click="load">Try again</button>
                </div>

                <template v-else>
                    <div :class="{ 'is-refreshing': loading }" :aria-busy="loading ? 'true' : 'false'">
                        <!-- Empty -->
                        <div v-if="totalCount === 0" class="summary-state">
                            <p class="summary-state-title">{{ emptyTitle }}</p>
                            <p v-if="!dueDate" class="summary-state-text">Add a task to get started.</p>
                            <button v-if="dueDate" type="button" class="btn btn-outline-secondary btn-sm"
                                @click="clearDueFilter">
                                Show all tasks
                            </button>
                            <router-link :to="{ name: 'tasks' }" class="btn btn-primary btn-sm">Go to tasks</router-link>
                        </div>

                        <template v-else>
                            <Summaries v-if="uncompletedTasks.length" status="uncompleted" :tasks="uncompletedTasks" />
                            <Summaries v-if="completedTasks.length" status="completed" :tasks="completedTasks" />
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </main>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { storeToRefs } from "pinia";
import { useSummaryStore } from "@/stores/summary";
import Summaries from "@/components/summaries/Summaries.vue";
import FilterTasks from "@/components/tasks/FilterTasks.vue";

const filters = {
    today: { subtitle: "Due today", empty: "Nothing due today." },
    next3d: { subtitle: "Due in the next 3 days", empty: "Nothing due in the next 3 days." },
    nextweek: { subtitle: "Due next week", empty: "Nothing due next week." },
    overdue: { subtitle: "Overdue tasks", empty: "No overdue tasks. Nice work!" },
};

const route = useRoute();
const router = useRouter();
const store = useSummaryStore();
const { loading, error, uncompletedTasks, completedTasks, totalCount } = storeToRefs(store);

// The selected filter lives in the URL (?due_date=...), the same param as the task list.
const dueDate = computed(() => {
    const value = route.query.due_date;
    return typeof value === "string" && Object.hasOwn(filters, value) ? value : null;
});

const subtitle = computed(() => (dueDate.value ? filters[dueDate.value].subtitle : "All tasks"));
const emptyTitle = computed(() => (dueDate.value ? filters[dueDate.value].empty : "No tasks yet"));

const hasLoaded = ref(false);

const load = async (due = dueDate.value) => {
    await store.fetchTaskSummary(due);
    hasLoaded.value = true;
};

const clearDueFilter = () => {
    const query = { ...route.query };
    delete query.due_date;
    router.replace({ query });
};

watch(dueDate, load, { immediate: true });
</script>

<style scoped>
.summary-header {
    margin-bottom: 0.75rem;
}

.summary-header .page-title {
    margin: 0;
}

.summary-subtitle {
    margin: 0.2rem 0 0;
    color: var(--app-muted);
    font-size: 0.9375rem;
}

.summary-filter {
    margin-bottom: 1.25rem;
}

/* States */

.summary-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 2.5rem 1rem;
    color: var(--app-muted);
    text-align: center;
    background: var(--app-surface);
    border: 1px dashed var(--app-border-strong);
    border-radius: var(--app-radius);
}

.summary-state:has(.spinner-border) {
    flex-direction: row;
    justify-content: center;
    gap: 0.625rem;
    border-style: solid;
    border-color: var(--app-border);
}

.summary-state-error {
    background: var(--app-danger-soft);
    border-color: #fecaca;
}

.summary-state-title {
    margin: 0;
    color: var(--app-text);
    font-size: 1rem;
    font-weight: 600;
}

.summary-state-text {
    margin: 0 0 0.5rem;
    font-size: 0.9rem;
}

.is-refreshing {
    opacity: 0.55;
    transition: opacity 0.15s ease;
}
</style>
