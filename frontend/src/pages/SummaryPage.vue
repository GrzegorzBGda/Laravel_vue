<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <header class="summary-header">
                    <div class="summary-heading">
                        <h1 class="page-title">Summary</h1>
                        <div class="period-filter">
                            <label class="period-label" for="summary-period">Period</label>
                            <select id="summary-period" class="form-select period-select" :value="period"
                                @change="setPeriod($event.target.value)">
                                <option v-for="item in periods" :key="item.value" :value="item.value">
                                    {{ item.label }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <p class="summary-subtitle">Tasks created {{ currentPeriod.phrase }}</p>
                </header>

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
    margin-bottom: 1.25rem;
}

.summary-heading {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem 1rem;
}

.summary-header .page-title {
    margin: 0;
}

.summary-subtitle {
    margin: 0.2rem 0 0;
    color: var(--app-muted);
    font-size: 0.9375rem;
}

/* Period filter */

.period-filter {
    display: flex;
    flex: none;
    align-items: center;
    gap: 0.5rem;
    margin-left: auto;
}

.period-label {
    margin: 0;
    color: var(--app-muted);
    font-size: 0.8125rem;
    font-weight: 600;
    white-space: nowrap;
}

.period-select {
    width: auto;
    min-width: 9.5rem;
    min-height: 2.25rem;
    padding-top: 0.25rem;
    padding-bottom: 0.25rem;
    color: var(--app-text);
    font-weight: 500;
    background-color: var(--app-surface);
    border-color: var(--app-border-strong);
    border-radius: var(--app-radius-sm);
}

.period-select:focus {
    border-color: var(--app-accent);
    box-shadow: 0 0 0 3px var(--app-accent-ring);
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
