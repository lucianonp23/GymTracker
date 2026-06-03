import { createRouter, createWebHistory } from 'vue-router'

import Dashboard from './pages/Dashboard.vue'
import Library from './pages/Library.vue'
import Routines from './pages/Routines.vue'
import RoutineDetail from './pages/RoutineDetail.vue'
import Session from './pages/Session.vue'
import Progress from './pages/Progress.vue'
import Body from './pages/Body.vue'

const routes = [
  { path: '/', name: 'dashboard', component: Dashboard, meta: { title: 'Home' } },
  { path: '/library', name: 'library', component: Library, meta: { title: 'Exercises' } },
  { path: '/routines', name: 'routines', component: Routines, meta: { title: 'Routines' } },
  { path: '/routines/:id', name: 'routine-detail', component: RoutineDetail, meta: { title: 'Routine' } },
  { path: '/session/:id', name: 'session', component: Session, meta: { title: 'Workout' } },
  { path: '/progress', name: 'progress', component: Progress, meta: { title: 'Progress' } },
  { path: '/body', name: 'body', component: Body, meta: { title: 'Body' } },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 }),
})

export default router
