import { createRouter, createWebHistory} from 'vue-router';
import PetrolServiceDashboard from '../views/PetrolServiceDashboard.vue';

export enum RouteNames {
  PetrolServiceDashboard = 'PetrolServiceDashboard',
}

const routes = [
  {
    path: '/a',
    name: RouteNames.PetrolServiceDashboard,
    component: PetrolServiceDashboard,
  },
];

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
});

export default router;