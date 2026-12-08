<template>
    <div class="task-add">
        <svg class="task-add-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            viewBox="0 0 16 16" aria-hidden="true">
            <path fill-rule="evenodd"
                d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z" />
        </svg>
        <input type="text" class="form-control form-control-lg" placeholder="Add a new task…"
            aria-label="New task. Press Enter to save." autocomplete="off" enterkeyhint="done"
            @keydown.enter="addNewTask" />
        <kbd class="task-add-hint" aria-hidden="true">Enter</kbd>
    </div>
</template>

<script setup>
import { reactive } from 'vue';
import { useTaskStore } from '@/stores/task.js';

const store = useTaskStore();
const { handleAddedTask } = store;

const newTask = reactive({
    name: '',
    is_completed: false,
});

const addNewTask = async (event) => {
    if (event.target.value.trim()) {
        newTask.name = event.target.value;
        event.target.value = '';
        await handleAddedTask(newTask);
    }
};

</script>