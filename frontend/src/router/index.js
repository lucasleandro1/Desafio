import { createRouter, createWebHistory } from 'vue-router'

// Lazy load components for better performance
const Dashboard = () => import('../views/Dashboard.vue')
const DepartmentList = () => import('../views/departments/DepartmentList.vue')
const DepartmentCreate = () => import('../views/departments/DepartmentCreate.vue')
const DepartmentEdit = () => import('../views/departments/DepartmentEdit.vue')
const DepartmentShow = () => import('../views/departments/DepartmentShow.vue')
const ItemList = () => import('../views/items/ItemList.vue')
const ItemCreate = () => import('../views/items/ItemCreate.vue')
const ItemEdit = () => import('../views/items/ItemEdit.vue')
const ItemShow = () => import('../views/items/ItemShow.vue')
const Reports = () => import('../views/Reports.vue')
const NotFound = () => import('../views/NotFound.vue')

const routes = [
  {
    path: '/',
    name: 'Dashboard',
    component: Dashboard,
    meta: {
      title: 'Dashboard',
      description: 'Visão geral do sistema'
    }
  },
  {
    path: '/departments',
    name: 'DepartmentList',
    component: DepartmentList,
    meta: {
      title: 'Departamentos',
      description: 'Lista de departamentos'
    }
  },
  {
    path: '/departments/create',
    name: 'DepartmentCreate',
    component: DepartmentCreate,
    meta: {
      title: 'Criar Departamento',
      description: 'Criar novo departamento'
    }
  },
  {
    path: '/departments/:id/edit',
    name: 'DepartmentEdit',
    component: DepartmentEdit,
    props: true,
    meta: {
      title: 'Editar Departamento',
      description: 'Editar departamento existente'
    }
  },
  {
    path: '/departments/:id',
    name: 'DepartmentShow',
    component: DepartmentShow,
    props: true,
    meta: {
      title: 'Visualizar Departamento',
      description: 'Detalhes do departamento'
    }
  },
  {
    path: '/items',
    name: 'ItemList',
    component: ItemList,
    meta: {
      title: 'Itens',
      description: 'Lista de itens'
    }
  },
  {
    path: '/items/create',
    name: 'ItemCreate',
    component: ItemCreate,
    meta: {
      title: 'Criar Item',
      description: 'Criar novo item'
    }
  },
  {
    path: '/items/:id/edit',
    name: 'ItemEdit',
    component: ItemEdit,
    props: true,
    meta: {
      title: 'Editar Item',
      description: 'Editar item existente'
    }
  },
  {
    path: '/items/:id',
    name: 'ItemShow',
    component: ItemShow,
    props: true,
    meta: {
      title: 'Visualizar Item',
      description: 'Detalhes do item'
    }
  },
  {
    path: '/reports',
    name: 'Reports',
    component: Reports,
    meta: {
      title: 'Relatórios',
      description: 'Relatórios e estatísticas'
    }
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: NotFound,
    meta: {
      title: 'Página não encontrada',
      description: 'A página solicitada não foi encontrada'
    }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    } else {
      return { top: 0 }
    }
  }
})

// Global navigation guards
router.beforeEach((to, from, next) => {
  // Update document title
  const title = to.meta.title || 'Desafio System'
  document.title = `${title} - Desafio System`
  
  // Update meta description
  const metaDescription = document.querySelector('meta[name="description"]')
  if (metaDescription && to.meta.description) {
    metaDescription.setAttribute('content', to.meta.description)
  }
  
  next()
})

// Handle navigation errors
router.onError((error) => {
  console.error('Router error:', error)
})

export default router
