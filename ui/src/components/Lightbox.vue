<template>
  <Teleport to="body">
    <div
      v-if="image"
      class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center"
      @click.self="$emit('close')"
    >
      <button class="absolute top-4 right-4 text-white/70 hover:text-white" @click="$emit('close')">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
      </button>
      <img :src="image.url" :alt="image.original_filename" class="max-w-full max-h-full object-contain" />
      <div class="absolute bottom-0 left-0 right-0 p-4 text-white text-sm text-center bg-gradient-to-t from-black/60">
        <RouterLink :to="`/images/${image.id}`" class="hover:underline" @click="$emit('close')">
          {{ image.original_filename }}
        </RouterLink>
      </div>
    </div>
  </Teleport>
</template>

<script setup lang="ts">
import type { Image } from '@/stores/images'
defineProps<{ image: Image | null }>()
defineEmits<{ close: [] }>()
</script>
