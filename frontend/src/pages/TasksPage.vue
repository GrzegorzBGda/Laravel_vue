<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <h1 class="page-title">Tasks</h1>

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
import { onMounted, ref, computed } from 'vue';
import { useTaskStore } from '@/stores/task.js';
import { storeToRefs } from 'pinia';
import Tasks from '@/components/tasks/Tasks.vue';
import NewTask from '@/components/tasks/NewTask.vue';
import TaskToggleButton from '@/components/tasks/TaskToggleButton.vue';

const store = useTaskStore();
const { fetchAllTasks } = store;
const { uncompletedTasks, completedTasks } = storeToRefs(store);

onMounted(async () => {
    await fetchAllTasks();
});

const showToggleCompletedBtn = computed(
    () => uncompletedTasks.value.length > 0 && completedTasks.value.length > 0
);
const completedTasksIsVisible = computed(
    () => uncompletedTasks.value.length === 0 || completedTasks.value.length > 0
);
const showCompletedTasks = ref(false);
</script>