import { createRouter, createWebHistory } from 'vue-router'
import routes from "./routes"

export default createRouter({
  routes,
  history: createWebHistory(import.meta.env.BASE_URL),
  linkActiveClass: 'active',
})