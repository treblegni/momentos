<template>
  <div class="group relative aspect-square bg-gray-100 rounded-lg overflow-hidden cursor-pointer" @click="$emit('preview', image)">
    <img :src="image.thumbnail_url" :alt="image.original_filename" class="w-full h-full object-cover transition-transform group-hover:scale-105" loading="lazy" />
    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors" />
    <button
      class="absolute top-2 right-2 p-1.5 rounded-full bg-white/80 hover:bg-white transition-colors"
      :class="image.is_favorite ? 'text-red-500' : 'text-gray-400'"
      @click.stop="$emit('toggleFavorite', image)"
    >
      <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-2.046C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.674a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" /></svg>
    </button>
    <RouterLink
      :to="`/images/${image.id}`"
      class="absolute bottom-0 left-0 right-0 p-2 text-xs text-white bg-gradient-to-t from-black/60 opacity-0 group-hover:opacity-100 transition-opacity truncate"
      @click.stop
    >{{ image.original_filename }}</RouterLink>
  </div>
</template>

<script setup lang="ts">
import type { Image } from '@/stores/images'
defineProps<{ image: Image }>()
defineEmits<{ preview: [image: Image]; toggleFavorite: [image: Image] }>()
</script>
