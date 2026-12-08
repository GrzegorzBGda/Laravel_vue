import { defineStore } from "pinia"
import { allTasks } from '@/http/task-api.js';

export const useTaskStore = defineStore("taskStore", {
    state: () => ({
        tasks: [],
    }),
    getters: {
        completedtasks: (state) => state.tasks.filter(task => task.is_completed),
        uncompletedtasks: (state) => state.tasks.filter(task => !task.is_completed)
    },
    actions: {
        async fetchAllTasks() {
                const { data } = await allTasks();
                this.tasks = data.data;
        }
    }
})