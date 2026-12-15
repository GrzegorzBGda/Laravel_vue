import { defineStore } from "pinia"
import { ref, computed } from "vue"
import { allTasks, createTask, updateTask, completeTask, removeTask } from '@/http/task-api.js';

export const useTaskStore = defineStore("taskStore", () => {
    const tasks = ref([]);

    const uncompletedTasks = computed(() => tasks.value.filter(task => !task.is_completed));
    const completedTasks = computed(() => tasks.value.filter(task => task.is_completed));

    const fetchAllTasks = async () => {
        const { data } = await allTasks();
        tasks.value = data.data;
    }

    const handleAddedTask = async (newTask) => {
        const { data: createdTask } = await createTask(newTask);
        tasks.value.unshift(createdTask.data);
    };

    const handleUpdatedTask = async (task) => {
        const { data: updatedTask } = await updateTask(task.id, {
            name: task.name,
            priority_id: task.priority_id ?? null,
        });

        const currentTask = tasks.value.find(item => item.id === task.id);
        currentTask.name = updatedTask.data.name;
        currentTask.priority = updatedTask.data.priority;
        currentTask.updated_at = updatedTask.data.updated_at;
    };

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

    return {
        tasks,
        uncompletedTasks,
        completedTasks,
        fetchAllTasks,
        handleAddedTask,
        handleUpdatedTask,
        handleCompletedTask,
        handleRemovedTask
    };
})