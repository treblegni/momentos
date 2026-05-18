import { defineStore } from 'pinia'
import { ref } from 'vue'
import { api } from '@/api/client'

export interface Image {
  id: number
  original_filename: string
  storage_path: string
  thumbnail_path: string
  thumbnail_url: string
  url: string
  mime_type: string
  size_bytes: number
  width: number | null
  height: number | null
  description: string | null
  exif_data: Record<string, unknown> | null
  is_favorite: boolean
  created_at: string
}

export interface ImageFilters {
  search?: string
  album_id?: number
  favorite?: boolean
  page?: number
}

export interface PaginatedImages {
  data: Image[]
  meta: { current_page: number; last_page: number; total: number }
}

export const useImagesStore = defineStore('images', () => {
  const images = ref<Image[]>([])
  const currentPage = ref(1)
  const lastPage = ref(1)
  const total = ref(0)
  const loading = ref(false)

  async function fetchImages(filters: ImageFilters = {}) {
    loading.value = true
    try {
      const params = new URLSearchParams()
      if (filters.search) params.set('filter[search]', filters.search)
      if (filters.album_id) params.set('filter[album_id]', String(filters.album_id))
      if (filters.favorite) params.set('filter[is_favorite]', '1')
      if (filters.page) params.set('page', String(filters.page))

      const result = await api.get<PaginatedImages>(`/api/images?${params}`)
      images.value = result.data
      currentPage.value = result.meta.current_page
      lastPage.value = result.meta.last_page
      total.value = result.meta.total
    } finally {
      loading.value = false
    }
  }

  async function uploadImages(files: File[], onProgress?: (pct: number) => void): Promise<Image[]> {
    const uploaded: Image[] = []
    for (let i = 0; i < files.length; i++) {
      const form = new FormData()
      form.append('image', files[i])
      const image = await api.post<Image>('/api/images', form)
      uploaded.push(image)
      images.value.unshift(image)
      onProgress?.(Math.round(((i + 1) / files.length) * 100))
    }
    return uploaded
  }

  async function updateImage(id: number, data: { description?: string; is_favorite?: boolean }): Promise<Image> {
    const updated = await api.patch<Image>(`/api/images/${id}`, data)
    const idx = images.value.findIndex((img) => img.id === id)
    if (idx !== -1) images.value[idx] = updated
    return updated
  }

  async function deleteImage(id: number) {
    await api.delete(`/api/images/${id}`)
    images.value = images.value.filter((img) => img.id !== id)
  }

  return { images, currentPage, lastPage, total, loading, fetchImages, uploadImages, updateImage, deleteImage }
})
