<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <header class="tasks-header">
                    <h1 class="page-title">Tasks</h1>
                    <div class="sort-control">
                        <label class="sort-label" for="task-sort">Sort by</label>
                        <div class="sort-group">
                            <select id="task-sort" class="form-select sort-select" :value="sortBy"
                                @change="setSort($event.target.value)">
                                <option v-for="item in sorts" :key="item.value" :value="item.value">
                                    {{ item.label }}
                                </option>
                            </select>
                            <button type="button" class="sort-dir" :title="`${directionLabel} – click to reverse`"
                                :aria-label="`Order: ${directionLabel}. Reverse order`" @click="toggleDirection">
                                <IconSort :direction="sortDir" />
                                <span class="sort-dir-text">{{ directionLabel }}</span>
                            </button>
                        </div>
                    </div>
                </header>

                <FilterTasks class="tasks-filter" />

                <!-- Add new Task -->
                <NewTask />

                <div class="tasks-results" :class="{ 'is-loading': loading }" :aria-busy="loading">
                    <!-- List of uncompleted tasks -->
                    <Tasks :tasks="uncompletedTasks" />

                    <p v-if="showEmptyState" class="tasks-empty">
                        {{ emptyMessage }}
                        <button v-if="dueDate" type="button" class="tasks-empty-reset" @click="clearDueFilter">
                            Show all tasks
                        </button>
                    </p>

                    <!-- Show toggle button for completed tasks -->
                    <TaskToggleButton :showToggleCompletedBtn="showToggleCompletedBtn"
                        :showCompletedTasks="showCompletedTasks"
                        @showCompletedTasksClicked="showCompletedTasks = !showCompletedTasks" />

                    <!-- List of completed tasks -->
                    <Tasks :tasks="completedTasks" :show="completedTasksIsVisible && showCompletedTasks" />
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useTaskStore } from '@/stores/task.js';
import { storeToRefs } from 'pinia';
import Tasks from '@/components/tasks/Tasks.vue';
import NewTask from '@/components/tasks/NewTask.vue';
import TaskToggleButton from '@/components/tasks/TaskToggleButton.vue';
import IconSort from '@/icons/IconSort.vue';
import FilterTasks from '@/components/tasks/FilterTasks.vue';

const sorts = [
    { value: 'time', label: 'Time' },
    { value: 'name', label: 'Name' },
    { value: 'priority', label: 'Priority' },
];
const defaultSort = 'time';
const defaultDirection = (sort) => (sort === 'time' ? 'desc' : 'asc');

const route = useRoute();
const router = useRouter();
const store = useTaskStore();
const { fetchAllTasks } = store;
const { tasks, loading, uncompletedTasks, completedTasks } = storeToRefs(store);

// Sort column and direction live in the URL (?sort=&dir=), so they survive
// a refresh and the back button.
const sortBy = computed(() => {
    const value = route.query.sort;
    return sorts.some(item => item.value === value) ? value : defaultSort;
});

const sortDir = computed(() => {
    const value = route.query.dir;
    return value === 'asc' || value === 'desc' ? value : defaultDirection(sortBy.value);
});

const dueFilters = {
    today: 'Nothing due today.',
    next3d: 'Nothing due in the next 3 days.',
    nextweek: 'Nothing due next week.',
    overdue: 'No overdue tasks. Nice work!',
};

const dueDate = computed(() => {
    const value = route.query.due_date;
    return typeof value === 'string' && Object.hasOwn(dueFilters, value) ? value : null;
});

const showEmptyState = computed(() => !loading.value && tasks.value.length === 0);
const emptyMessage = computed(() => (dueDate.value ? dueFilters[dueDate.value] : 'No tasks yet. Add your first one above.'));

const clearDueFilter = () => {
    const query = { ...route.query };
    delete query.due_date;
    router.replace({ query });
};

const directionLabel = computed(() => {
    if (sortBy.value === 'time') {
        return sortDir.value === 'desc' ? 'Newest first' : 'Oldest first';
    }
    if (sortBy.value === 'name') {
        return sortDir.value === 'asc' ? 'A to Z' : 'Z to A';
    }
    return sortDir.value === 'asc' ? 'High to low' : 'Low to high';
});

const applySort = (sort, dir) => {
    const query = { ...route.query };

    if (sort === defaultSort) {
        delete query.sort;
    } else {
        query.sort = sort;
    }

    if (dir === defaultDirection(sort)) {
        delete query.dir;
    } else {
        query.dir = dir;
    }

    router.replace({ query });
};

const setSort = (value) => {
    if (value === sortBy.value) return;
    applySort(value, defaultDirection(value));
};

const toggleDirection = () => {
    applySort(sortBy.value, sortDir.value === 'asc' ? 'desc' : 'asc');
};

watch([sortBy, sortDir, dueDate], ([sort, dir, due]) => fetchAllTasks(sort, dir, due), { immediate: true });

const showToggleCompletedBtn = computed(
    () => uncompletedTasks.value.length > 0 && completedTasks.value.length > 0
);
const completedTasksIsVisible = computed(
    () => uncompletedTasks.value.length === 0 || completedTasks.value.length > 0
);
const showCompletedTasks = ref(false);
</script>

<style scoped>
.tasks-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem 1rem;
    margin-bottom: 0.75rem;
}

.tasks-header .page-title {
    margin: 0;
}

.sort-control {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-left: auto;
}

.sort-label {
    margin: 0;
    color: var(--app-muted);
    font-size: 0.8125rem;
    font-weight: 600;
    white-space: nowrap;
}

.sort-group {
    display: flex;
    background-color: var(--app-surface);
    border: 1px solid var(--app-border-strong);
    border-radius: var(--app-radius-sm);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.sort-group:focus-within {
    border-color: var(--app-accent);
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.sort-select {
    width: auto;
    min-height: 2.25rem;
    padding-top: 0.25rem;
    padding-bottom: 0.25rem;
    color: var(--app-text);
    font-size: 0.875rem;
    font-weight: 500;
    background-color: transparent;
    border: 0;
    border-radius: var(--app-radius-sm) 0 0 var(--app-radius-sm);
    cursor: pointer;
}

.sort-select:focus {
    box-shadow: none;
}

.sort-dir {
    display: inline-flex;
    flex: none;
    align-items: center;
    gap: 0.375rem;
    min-height: 2.25rem;
    padding: 0 0.75rem;
    color: var(--app-text);
    font-size: 0.875rem;
    font-weight: 500;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    border-left: 1px solid var(--app-border-strong);
    border-radius: 0 var(--app-radius-sm) var(--app-radius-sm) 0;
    transition: background-color 0.15s ease;
}

.sort-dir:hover {
    background-color: var(--app-hover);
}

.sort-dir:focus-visible {
    outline: none;
}

.sort-dir svg {
    color: var(--app-accent);
}

.tasks-filter {
    margin-bottom: 1rem;
}

.tasks-results {
    transition: opacity 0.15s ease;
}

.tasks-results.is-loading {
    opacity: 0.55;
    pointer-events: none;
}

.tasks-empty {
    margin: 0.75rem 0 0;
    padding: 2rem 1rem;
    color: var(--app-muted);
    text-align: center;
    background-color: var(--app-surface);
    border: 1px dashed var(--app-border-strong);
    border-radius: var(--app-radius);
}

.tasks-empty-reset {
    display: block;
    margin: 0.5rem auto 0;
    padding: 0;
    color: var(--app-accent);
    font-weight: 600;
    background: none;
    border: 0;
}

.tasks-empty-reset:hover {
    color: var(--app-accent-hover);
    text-decoration: underline;
}

.tasks-empty-reset:focus-visible {
    border-radius: 4px;
    box-shadow: 0 0 0 3px var(--app-accent-ring);
    outline: none;
}

@media (max-width: 575.98px) {
    .sort-label {
        display: none;
    }
}

@media (max-width: 380px) {
    .sort-dir-text {
        display: none;
    }
}
</style>