<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <h1 class="page-title">Tasks</h1>
                
                <!-- Add new Task -->
                <NewTask @added="handleAddedTask" />
                
                <!-- List of uncompleted tasks -->
                <Tasks :tasks="uncompletedtasks" />

                <!-- Show toggle button for completed tasks -->
                <div class="task-completed-toggle text-center mt-3" v-show="showToggleCompletedBtn">
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                        @click="showCompletedTasks = !showCompletedTasks">
                        <span v-if="!showCompletedTasks">
                            Show completed tasks
                        </span>
                        <span v-else>
                            Hide completed tasks
                        </span>
                    </button>
                </div>

                <!-- List of completed tasks -->
                <Tasks :tasks="completedtasks" :show="completedTasksIsVisible && showCompletedTasks" />
            </div>
        </div>
    </main>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue';
import { allTasks, createTask } from '@/http/task-api';
import Tasks from '@/components/tasks/Tasks.vue';
import NewTask from '@/components/tasks/NewTask.vue';

const tasks = ref([]);

onMounted(async () => {
    const { data } = await allTasks();
    tasks.value = data.data;
});


const uncompletedtasks = computed(() => tasks.value.filter(task => !task.is_completed));
const completedtasks = computed(() => tasks.value.filter(task => task.is_completed));
const showToggleCompletedBtn = computed(
    () => uncompletedtasks.value.length > 0 && completedtasks.value.length > 0
);
const completedTasksIsVisible = computed(
    () => uncompletedtasks.value.length === 0 || completedtasks.value.length > 0
);
const showCompletedTasks = ref(false);

const handleAddedTask = async (newTask) => {
   const { data: createdTask } = await createTask(newTask);
   tasks.value.unshift(createdTask.data);
};
</script>