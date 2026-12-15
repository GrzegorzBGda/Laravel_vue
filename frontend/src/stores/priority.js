import { ref, computed } from "vue";
import { defineStore } from "pinia";
import { allPriorities } from "../http/priority-api";

export const usePriorityStore = defineStore("priorityStore", () => {
    const priorities = ref([]);

    const fetchAllPriorities = async () => {
        const { data } = await allPriorities();
        priorities.value = data.data;
    };

    const flagColors = {
        high: "text-danger",
        medium: "text-warning",
        low: "text-primary",
    };

    const colorFor = (name) => flagColors[name] ?? "text-secondary";

    const listPriorities = computed(() => {
        const noPriority = {
            id: null,
            name: "none",
            description: "No Priority",
            color: colorFor("none"),
        };

        return priorities.value
            .map((priority) => {
                priority["color"] = colorFor(priority.name);
                return priority;
            })
            .concat(noPriority);
    });

    return {
        listPriorities,
        fetchAllPriorities,
        colorFor,
    };
});