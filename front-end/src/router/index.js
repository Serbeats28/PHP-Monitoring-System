import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../views/LoginView.vue'
import MainLayout from '../layout/MainLayout.vue'
import HomeView from '../views/pages/HomeView.vue'
import UserTaskView from '../views/pages/UserTaskView.vue'
import MyTaskView from '../views/pages/MyTaskView.vue'
import UsersView from '../views/pages/UsersView.vue'

const routes = [
  {
    path: '/',
    name: 'login',
    component: LoginView
  },
  {
    path: '/',
    component: MainLayout,
    meta: { requiresAuth: true },
    children: [
      { path: '/home', name: 'home', component: HomeView },
      { path: '/mytask', name: 'mytask', component: MyTaskView },
      { path: '/usertasks', name: 'usertask', component: UserTaskView },
      { path: '/users', name: 'users', component: UsersView },
    ]
  }
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})


router.beforeEach((to, from, next) =>{
  const loggedIn = localStorage.getItem('isLoggedIn') == 'true'
  if (to.meta.requiresAuth && !loggedIn) next('/')
  else next()
})
export default router
