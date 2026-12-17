import api from './api';

const apiPath = import.meta.env.VITE_API_PATH
const resource = apiPath + '/summaries';

export const taskSummary = (dueDate = null) => api.get(resource, { params: dueDate ? { due_date: dueDate } : {} });
