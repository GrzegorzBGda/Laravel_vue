<template>
    <div class="task-add">
        <div class="task-add-field">
            <svg class="task-add-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                viewBox="0 0 16 16" aria-hidden="true">
                <path fill-rule="evenodd"
                    d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z" />
            </svg>
            <input type="text" class="form-control form-control-lg" placeholder="Add a new task…"
                aria-label="New task. Press Enter to save." autocomplete="off" enterkeyhint="done"
                @keydown.enter="addNewTask" />
            <div class="task-add-aside">
                <label class="task-due-picker" :class="{ 'has-date': newTask.due_date }"
                    :title="newTask.due_date ? `Due date: ${newTask.due_date}` : 'Due date'">
                    <input type="date" class="task-due-input" aria-label="Due date"
                        v-model="newTask.due_date" />
                    <svg class="task-due-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                        <path
                            d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                    </svg>
                </label>
                <div class="select-priority">
                    <SelectPriority v-model:selected="newTask.priority_id" icon-only />
                </div>
                <kbd class="task-add-hint" aria-hidden="true">Enter</kbd>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive } from 'vue';
import { useTaskStore } from '@/stores/task.js';
import SelectPriority from "./SelectPriority.vue";

const store = useTaskStore();
const { handleAddedTask } = store;

const newTask = reactive({
    name: '',
    is_completed: false,
    priority_id: null,
    due_date: '',
});

const addNewTask = async (event) => {
    if (event.target.value.trim()) {
        newTask.name = event.target.value;
        event.target.value = '';
        await handleAddedTask({ ...newTask, due_date: newTask.due_date || null });
        newTask.due_date = '';
    }
};

</script>

<style>
.relative {
    position: relative;
}
 
.select-priority {
    position: static;
}
</style>