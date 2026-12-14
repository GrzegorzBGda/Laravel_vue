<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <header class="summary-header">
                    <h1 class="page-title">Summary</h1>
                    <p class="summary-subtitle">Tasks created {{ currentPeriod.phrase }}</p>
                </header>

                <!-- Period filter -->
                <div class="period-filter" role="group" aria-label="Time period">
                    <button v-for="item in periods" :key="item.value" type="button" class="period-btn"
                        :class="{ 'is-active': item.value === period }"
                        :aria-pressed="item.value === period ? 'true' : 'false'" @click="setPeriod(item.value)">
                        {{ item.label }}
                    </button>
                </div>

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
                            <p class="summary-state-title">No tasks {{ currentPeriod.phrase }}</p>
                            <p class="summary-state-text">Try a different period, or add a task to get started.</p>
                            <router-link :to="{ name: 'tasks' }" class="btn btn-primary btn-sm">Go to tasks</router-link>
                        </div>

                        <template v-else>
                            <!-- Stats -->
                            <div class="summary-stats">
                                <div class="stat-card">
                                    <span class="stat-value">{{ totalCount }}</span>
                                    <span class="stat-label">Total</span>
                                </div>
                                <div class="stat-card">
                                    <span class="stat-value">{{ uncompletedTasks.length }}</span>
                                    <span class="stat-label">To do</span>
                                </div>
                                <div class="stat-card">
                                    <span class="stat-value">{{ completedTasks.length }}</span>
                                    <span class="stat-label">Completed</span>
                                </div>
                            </div>

                            <div class="summary-progress">
                                <div class="progress-meta">
                                    <span>Progress</span>
                                    <span>{{ progress }}%</span>
                                </div>
                                <div class="progress-track" role="progressbar" aria-label="Completed tasks"
                                    aria-valuemin="0" aria-valuemax="100" :aria-valuenow="progress">
                                    <div class="progress-fill" :style="{ width: progress + '%' }"></div>
                                </div>
                            </div>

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

const periods = [
    { value: "today", label: "Today", phrase: "today" },
    { value: "yesterday", label: "Yesterday", phrase: "yesterday" },
    { value: "this-week", label: "This week", phrase: "this week" },
    { value: "last-week", label: "Last week", phrase: "last week" },
    { value: "this-month", label: "This month", phrase: "this month" },
    { value: "last-month", label: "Last month", phrase: "last month" },
];
const defaultPeriod = "this-week";

const route = useRoute();
const router = useRouter();
const store = useSummaryStore();
const { loading, error, uncompletedTasks, completedTasks, totalCount } = storeToRefs(store);

// The selected period lives in the URL (?period=...), so it survives a refresh
// and the back button.
const period = computed(() => {
    const value = route.query.period;
    return periods.some(item => item.value === value) ? value : defaultPeriod;
});
const currentPeriod = computed(() => periods.find(item => item.value === period.value));

const hasLoaded = ref(false);
const progress = computed(() =>
    totalCount.value ? Math.round((completedTasks.value.length / totalCount.value) * 100) : 0
);

const load = async () => {
    await store.fetchTaskSummary(period.value);
    hasLoaded.value = true;
};

const setPeriod = (value) => {
    if (value === period.value) return;
    router.replace({ query: { ...route.query, period: value } });
};

watch(period, load, { immediate: true });
</script>

<style scoped>
.summary-header {
    margin-bottom: 1rem;
}

.summary-header .page-title {
    margin-bottom: 0.15rem;
}

.summary-subtitle {
    margin: 0;
    color: var(--app-muted);
    font-size: 0.9375rem;
}

/* Period filter */

.period-filter {
    display: flex;
    gap: 0.375rem;
    margin: 0 -0.75rem 1.25rem;
    padding: 0.25rem 0.75rem;
    overflow-x: auto;
    scrollbar-width: none;
}

.period-filter::-webkit-scrollbar {
    display: none;
}

.period-btn {
    flex: none;
    min-height: 2.25rem;
    padding: 0.375rem 0.875rem;
    color: var(--app-muted);
    font-size: 0.875rem;
    font-weight: 500;
    white-space: nowrap;
    background: var(--app-surface);
    border: 1px solid var(--app-border);
    border-radius: 999px;
    transition:
        color 0.15s ease,
        background-color 0.15s ease,
        border-color 0.15s ease;
}

.period-btn:hover {
    color: var(--app-text);
    background: var(--app-hover);
    border-color: var(--app-border-strong);
}

.period-btn:focus-visible {
    outline: 0;
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.period-btn.is-active,
.period-btn.is-active:hover {
    color: #fff;
    background: var(--app-accent);
    border-color: var(--app-accent);
}

/* Stats */

.summary-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
}

.stat-card {
    display: flex;
    flex-direction: column;
    padding: 0.875rem 1rem;
    background: var(--app-surface);
    border: 1px solid var(--app-border);
    border-radius: var(--app-radius);
    box-shadow: var(--app-shadow);
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
}

.stat-label {
    color: var(--app-muted);
    font-size: 0.8125rem;
}

/* Progress */

.summary-progress {
    margin-top: 1rem;
}

.progress-meta {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.375rem;
    color: var(--app-muted);
    font-size: 0.8125rem;
    font-variant-numeric: tabular-nums;
}

.progress-track {
    height: 0.5rem;
    overflow: hidden;
    background: #e5e7eb;
    border-radius: 999px;
}

.progress-fill {
    height: 100%;
    background: var(--app-accent);
    border-radius: 999px;
    transition: width 0.3s ease;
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

@media (max-width: 575.98px) {
    .summary-stats {
        gap: 0.5rem;
    }

    .stat-card {
        padding: 0.75rem;
    }

    .stat-value {
        font-size: 1.25rem;
    }
}
</style>
