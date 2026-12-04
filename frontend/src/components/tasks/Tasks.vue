<template>
    <div class="card task-list" v-if="tasks.length && show">
        <ul class="list-group list-group-flush">
            <Task v-for="task in tasks" 
                :key="task.id" 
                :task="task" 
                @updated="$emit('updated', $event)" 
                @completed="$emit('completed', $event)" 
                @removed="$emit('removed', $event)"
            />
        </ul>
    </div>
</template>

<script setup>
import Task from './Task.vue';
import { defineProps } from 'vue';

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