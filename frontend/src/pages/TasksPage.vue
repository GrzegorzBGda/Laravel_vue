<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <header class="tasks-header">
                    <h1 class="page-title">Tasks</h1>
                    <div class="sort-filter">
                        <label class="sort-label" for="task-sort">Sort by</label>
                        <select id="task-sort" class="form-select sort-select" :value="sortBy"
                            @change="setSort($event.target.value)">
                            <option v-for="item in sorts" :key="item.value" :value="item.value">
                                {{ item.label }}
                            </option>
                        </select>
                        <button type="button" class="sort-dir" :aria-label="directionLabel" :title="directionLabel"
                            @click="toggleDirection">
                            <IconSort :direction="sortDir" />
                        </button>
                    </div>
                </header>

                <!-- Add new Task -->
                <NewTask />

                <!-- List of uncompleted tasks -->
                <Tasks :tasks="uncompletedTasks" />

                <!-- Show toggle button for completed tasks -->
                <TaskToggleButton :showToggleCompletedBtn="showToggleCompletedBtn"
                    :showCompletedTasks="showCompletedTasks"
                    @showCompletedTasksClicked="showCompletedTasks = !showCompletedTasks" />

                <!-- List of completed tasks -->
                <Tasks :tasks="completedTasks" :show="completedTasksIsVisible && showCompletedTasks" />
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
const { uncompletedTasks, completedTasks } = storeToRefs(store);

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

watch([sortBy, sortDir], ([sort, dir]) => fetchAllTasks(sort, dir), { immediate: true });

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
    margin-bottom: 1rem;
}

.tasks-header .page-title {
    margin: 0;
}

.sort-filter {
    display: flex;
    flex: none;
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

.sort-select {
    width: auto;
    min-width: 8.5rem;
    min-height: 2.25rem;
    padding-top: 0.25rem;
    padding-bottom: 0.25rem;
    color: var(--app-text);
    font-weight: 500;
    background-color: var(--app-surface);
    border-color: var(--app-border-strong);
    border-radius: var(--app-radius-sm);
}

.sort-select:focus {
    border-color: var(--app-accent);
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.sort-dir {
    display: inline-flex;
    flex: none;
    align-items: center;
    justify-content: center;
    width: 2.25rem;
    height: 2.25rem;
    padding: 0;
    color: var(--app-text);
    background-color: var(--app-surface);
    border: 1px solid var(--app-border-strong);
    border-radius: var(--app-radius-sm);
}

.sort-dir:hover {
    background-color: var(--app-hover);
}

.sort-dir:focus-visible {
    border-color: var(--app-accent);
    box-shadow: 0 0 0 3px var(--app-accent-ring);
    outline: none;
}
</style>