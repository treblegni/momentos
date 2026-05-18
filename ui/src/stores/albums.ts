import { defineStore } from 'pinia'
import { ref } from 'vue'
import { api } from '@/api/client'
import type { Image } from './images'

export interface Album {
  id: number
  name: string
  description: string | null
  cover_image: Image | null
  images_count: number
  created_at: string
}

export const useAlbumsStore = defineStore('albums', () => {
  const albums = ref<Album[]>([])
  const loading = ref(false)

  async function fetchAlbums() {
    loading.value = true
    try {
      albums.value = await api.get<Album[]>('/api/albums')
    } finally {
      loading.value = false
    }
  }

  async function createAlbum(data: { name: string; description?: string }): Promise<Album> {
    const album = await api.post<Album>('/api/albums', data)
    albums.value.unshift(album)
    return album
  }

  async function updateAlbum(id: number, data: { name?: string; description?: string }): Promise<Album> {
    const updated = await api.patch<Album>(`/api/albums/${id}`, data)
    const idx = albums.value.findIndex((a) => a.id === id)
    if (idx !== -1) albums.value[idx] = updated
    return updated
  }

  async function deleteAlbum(id: number) {
    await api.delete(`/api/albums/${id}`)
    albums.value = albums.value.filter((a) => a.id !== id)
  }

  async function addImagesToAlbum(albumId: number, imageIds: number[]) {
    await api.post(`/api/albums/${albumId}/images`, { image_ids: imageIds })
  }

  async function removeImagesFromAlbum(albumId: number, imageIds: number[]) {
    await api.delete(`/api/albums/${albumId}/images`, { body: JSON.stringify({ image_ids: imageIds }) })
  }

  return { albums, loading, fetchAlbums, createAlbum, updateAlbum, deleteAlbum, addImagesToAlbum, removeImagesFromAlbum }
})
