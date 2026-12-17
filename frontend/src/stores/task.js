import { defineStore } from "pinia"
import { ref, computed } from "vue"
import { allTasks, createTask, updateTask, completeTask, removeTask } from '@/http/task-api.js';

export const useTaskStore = defineStore("taskStore", () => {
    const tasks = ref([]);
    const sortBy = ref('time');
    const sortDir = ref('desc');
    const dueDate = ref(null);
    const loading = ref(false);

    // An older response must not overwrite a newer one when the sort changes quickly.
    let lastRequest = 0;

    const uncompletedTasks = computed(() => tasks.value.filter(task => !task.is_completed));
    const completedTasks = computed(() => tasks.value.filter(task => task.is_completed));

    const fetchAllTasks = async (sort = sortBy.value, dir = sortDir.value, due = dueDate.value) => {
        const request = ++lastRequest;
        sortBy.value = sort;
        sortDir.value = dir;
        dueDate.value = due ?? null;
        loading.value = true;

        try {
            const { data } = await allTasks(sort, dir, dueDate.value);

            if (request !== lastRequest) return;
            tasks.value = data.data;
        } finally {
            if (request === lastRequest) loading.value = false;
        }
    }

    const handleAddedTask = async (newTask) => {
        await createTask(newTask);
        await fetchAllTasks();
    };

    const handleUpdatedTask = async (task) => {
        await updateTask(task.id, {
            name: task.name,
            priority_id: task.priority_id ?? null,
            due_date: task.due_date ?? null,
        });

        await fetchAllTasks();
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
        loading,
        uncompletedTasks,
        completedTasks,
        fetchAllTasks,
        handleAddedTask,
        handleUpdatedTask,
        handleCompletedTask,
        handleRemovedTask
    };
})