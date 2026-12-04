<template>
    <main class="page">
        <div class="container">
            <div class="page-inner">
                <h1 class="page-title">Tasks</h1>

                <!-- Add new Task -->
                <NewTask @added="handleAddedTask" />

                <!-- List of uncompleted tasks -->
                <Tasks :tasks="uncompletedtasks" 
                    @updated="handleUpdatedTask" 
                    @completed="handleCompletedTask"
                    @removed="handleRemovedTask" 
                />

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
                <Tasks 
                    :tasks="completedtasks" 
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
import { allTasks, createTask, updateTask, completeTask, removeTask } from '@/http/task-api';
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