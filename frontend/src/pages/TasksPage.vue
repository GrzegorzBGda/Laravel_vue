<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <h1 class="page-title">Tasks</h1>

                <!-- Add new Task -->
                <NewTask @added="handleAddedTask" />

                <!-- List of uncompleted tasks -->
                <Tasks :tasks="uncompletedTasks" 
                    @updated="handleUpdatedTask" 
                    @completed="handleCompletedTask"
                    @removed="handleRemovedTask" 
                />

                <!-- Show toggle button for completed tasks -->
                <TaskToggleButton 
                    :showToggleCompletedBtn="showToggleCompletedBtn" 
                    :showCompletedTasks="showCompletedTasks"
                    @showCompletedTasksClicked="showCompletedTasks = !showCompletedTasks"
                />

                <!-- List of completed tasks -->
                <Tasks 
                    :tasks="completedTasks" 
                    :show="completedTasksIsVisible && showCompletedTasks"
                    @updated="handleUpdatedTask" 
                    @completed="handleCompletedTask" 
                    @removed="handleRemovedTask" 
                />
            </div>
        </div>
    </main>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue';
import { useTaskStore } from '@/stores/task.js';
import { storeToRefs } from 'pinia';
import { createTask, updateTask, completeTask, removeTask } from '@/http/task-api';
import Tasks from '@/components/tasks/Tasks.vue';
import NewTask from '@/components/tasks/NewTask.vue';
import TaskToggleButton from '@/components/tasks/TaskToggleButton.vue';

const store = useTaskStore();
const { fetchAllTasks } = store;
const { uncompletedTasks, completedTasks, tasks } = storeToRefs(store);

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

const handleAddedTask = async (newTask) => {
    const { data: createdTask } = await createTask(newTask);
    tasks.value.unshift(createdTask.data);
};

const handleUpdatedTask = async (task) => {
    const { data: updatedTask } = await updateTask(task.id, {
        name: task.name,
    });

    const currentTask = tasks.value.find(item => item.id === task.id);
    currentTask.name = updatedTask.data.name;
    currentTask.updated_at = updatedTask.data.updated_at;
}

const handleCompletedTask = async (task) => {
    const { data: updatedTask } = await completeTask(task.id, {
        is_completed: task.is_completed,
    });

    const currentTask = tasks.value.find(item => item.id === task.id);
    currentTask.is_completed = updatedTask.data.is_completed;
    currentTask.updated_at = updatedTask.data.updated_at;
}

const handleRemovedTask = async (task) => {
    await removeTask(task.id);
    const index = tasks.value.findIndex(item => item.id === task.id);
    tasks.value.splice(index, 1);
}
</script>