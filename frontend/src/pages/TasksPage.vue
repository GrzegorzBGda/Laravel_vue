<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <h1 class="page-title">Tasks</h1>
                <!-- Add new Task -->
                <div class="task-add">
                    <svg class="task-add-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z" />
                    </svg>
                    <input type="text" class="form-control form-control-lg" placeholder="Add a new task…"
                        aria-label="New task. Press Enter to save." autocomplete="off" enterkeyhint="done" />
                    <kbd class="task-add-hint" aria-hidden="true">Enter</kbd>
                </div>
                <!-- List of uncompleted tasks -->
                <Tasks :tasks="uncompletedtasks" />
                
                <!-- Show toggle button for completed tasks -->
                
                
                <!-- List of completed tasks -->
                <Tasks :tasks="completedtasks" />
            </div>
        </div>
    </main>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue';
import { allTasks } from '@/http/task-api';
import Tasks from '@/components/tasks/Tasks.vue';

const tasks = ref([]);

onMounted(async () => {
    const { data } = await allTasks();
    tasks.value = data.data;
});


const uncompletedtasks = computed(() => tasks.value.filter(task => !task.is_completed));
const completedtasks = computed(() => tasks.value.filter(task => task.is_completed));
</script>