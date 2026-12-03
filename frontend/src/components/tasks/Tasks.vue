<template>
    <div class="card task-list" v-if="tasks.length">
        <ul class="list-group list-group-flush">
            <Task v-for="task in tasks" :key="task.id" :task="task" />
        </ul>
    </div>
</template>

<script setup>
import Task from './Task.vue';
import { defineProps } from 'vue';

defineProps({
    tasks: {
        type: Array
    }
});
</script>