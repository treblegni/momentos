import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/login', name: 'login', component: () => import('@/views/LoginView.vue'), meta: { public: true } },
    { path: '/', redirect: '/gallery' },
    { path: '/gallery', name: 'gallery', component: () => import('@/views/GalleryView.vue') },
    { path: '/albums', name: 'albums', component: () => import('@/views/AlbumListView.vue') },
    { path: '/albums/:id', name: 'album', component: () => import('@/views/AlbumDetailView.vue') },
    { path: '/images/:id', name: 'image', component: () => import('@/views/ImageDetailView.vue') },
    { path: '/search', name: 'search', component: () => import('@/views/SearchView.vue') },
    { path: '/share/:token', name: 'share', component: () => import('@/views/ShareView.vue'), meta: { public: true } },
  ],
})

router.beforeEach(async (to) => {
  if (to.meta.public) return true
  const auth = useAuthStore()
  if (!auth.checked) await auth.fetchUser()
  if (!auth.user) return { name: 'login' }
})

export default router
