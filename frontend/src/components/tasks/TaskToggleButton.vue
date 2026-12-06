<template>
    <div class="task-completed-toggle text-center mt-3" v-show="showToggleCompletedBtn">
        <button type="button" class="btn btn-sm btn-outline-secondary"
            @click="handleToggleCompletedTasks">
            <span v-if="!showCompletedTasks">
                Show completed tasks
            </span>
            <span v-else>
                Hide completed tasks
            </span>
        </button>
    </div>
</template>

<script setup>  
import { defineProps} from 'vue';
const props = defineProps({
    showToggleCompletedBtn: {
        type: Boolean,
        required: true
    },
    showCompletedTasks: {
        type: Boolean,
        required: true
    }
});

const emit = defineEmits(['showCompletedTasksClicked']);

const handleToggleCompletedTasks = event => {
    emit('showCompletedTasksClicked');
}
</script>