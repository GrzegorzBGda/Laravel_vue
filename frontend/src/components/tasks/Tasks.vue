<template>
    <div class="card task-list" v-if="tasks.length && show">
        <ul class="list-group list-group-flush">
            <Task v-for="task in tasks" 
                :key="task.id" 
                :task="task" 
                @updated="handleUpdatedTask" 
                @completed="handleCompletedTask" 
                @removed="handleRemovedTask"
            />
        </ul>
    </div>
</template>

<script setup>
import { useTaskStore } from '@/stores/task';
import Task from './Task.vue';
import { defineProps } from 'vue';

const store = useTaskStore();
const { handleUpdatedTask, handleCompletedTask, handleRemovedTask } = store

defineProps({
    tasks: {
        type: Array
    },
    show: {
        type: Boolean,
        default: true
    }
});
</script>