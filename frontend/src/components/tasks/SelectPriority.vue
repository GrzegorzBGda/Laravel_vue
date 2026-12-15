<template>
    <Dropdown>
        <template #trigger="{ toggleClass, toggle }">
            <DropdownTrigger
                tag="button"
                type="button"
                class="btn btn-sm btn-light"
                :class="toggleClass"
                :aria-label="selectedPriority?.description ?? 'Priority'"
                @click="toggle"
            >
                <span class="priority-current">
                    <IconFlag class="priority-flag" :class="selectedPriority?.color" />
                    <span class="priority-label">{{ selectedPriority?.description ?? 'Priority' }}</span>
                </span>
            </DropdownTrigger>
        </template>
        <template #menu="{ toggle }">
            <DropdownItem
                v-for="priority in listPriorities"
                :key="priority.name"
                :class="{ active: priority.id === selectedItem }"
                @click.prevent="toggle(), setPriority(priority.id)"
            >
                <IconFlag class="priority-flag" :class="priority.color" />
                {{ priority.description }}
            </DropdownItem>
        </template>
    </Dropdown>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { storeToRefs } from 'pinia';
import Dropdown from '../dropdown/Dropdown.vue';
import DropdownTrigger from '../dropdown/DropdownTrigger.vue';
import DropdownItem from '../dropdown/DropdownItem.vue';
import { usePriorityStore } from '@/stores/priority';
import IconFlag from '@/icons/IconFlag.vue';

const props = defineProps({
    selected: {
        type: [String, Number],
        default: null,
    },
});

const emit = defineEmits(['update:selected']);

const priorityStore = usePriorityStore();
const { listPriorities } = storeToRefs(priorityStore);

const selectedItem = ref(props.selected);

const selectedPriority = computed(() =>
    listPriorities.value.find((priority) => priority.id === selectedItem.value)
);

const setPriority = (id) => {
    selectedItem.value = id;
    emit('update:selected', id);
};

onMounted(() => {
    priorityStore.fetchAllPriorities();
});
</script>

<style scoped>
.priority-flag {
    flex: none;
    margin-right: 0.45rem;
}

.priority-current {
    display: inline-flex;
    align-items: center;
    min-width: 0;
}

.priority-label {
    overflow: hidden;
    text-overflow: ellipsis;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    max-width: 100%;
    white-space: nowrap;
}
</style>
