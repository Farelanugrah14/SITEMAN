<script setup lang="ts">
import { computed, nextTick, ref } from 'vue'

const props = defineProps<{ source: string; title?: string; aspectRatio?: number }>()
const emit = defineEmits<{ cancel: []; crop: [imageData: string] }>()

const stage = ref<HTMLDivElement | null>(null)
const imageElement = ref<HTMLImageElement | null>(null)
const imageReady = ref(false)
const zoom = ref(1)
const stageWidth = ref(320)
const stageHeight = ref(320)
const sourceWidth = ref(0)
const sourceHeight = ref(0)
const offsetX = ref(0)
const offsetY = ref(0)
const cropAspectRatio = computed(() => props.aspectRatio && props.aspectRatio > 0 ? props.aspectRatio : 1)
const coverScale = computed(() => sourceWidth.value && sourceHeight.value ? Math.max(stageWidth.value / sourceWidth.value, stageHeight.value / sourceHeight.value) : 0)
const baseWidth = computed(() => sourceWidth.value * coverScale.value)
const baseHeight = computed(() => sourceHeight.value * coverScale.value)
const imageStyle = computed(() => {
  const width = baseWidth.value * zoom.value
  const height = baseHeight.value * zoom.value
  return {
    width: `${width}px`,
    height: `${height}px`,
    left: `${(stageWidth.value - width) / 2 + offsetX.value}px`,
    top: `${(stageHeight.value - height) / 2 + offsetY.value}px`,
  }
})
let drag: { x: number; y: number; offsetX: number; offsetY: number } | null = null

async function initializeImage(event: Event) {
  const image = event.target as HTMLImageElement
  await nextTick()
  stageWidth.value = stage.value?.clientWidth || 320
  stageHeight.value = stage.value?.clientHeight || stageWidth.value / cropAspectRatio.value
  imageElement.value = image
  sourceWidth.value = image.naturalWidth
  sourceHeight.value = image.naturalHeight
  zoom.value = 1
  offsetX.value = 0
  offsetY.value = 0
  imageReady.value = image.naturalWidth > 0 && image.naturalHeight > 0
}

function constrainOffset() {
  const maxX = Math.max(0, (baseWidth.value * zoom.value - stageWidth.value) / 2)
  const maxY = Math.max(0, (baseHeight.value * zoom.value - stageHeight.value) / 2)
  offsetX.value = Math.max(-maxX, Math.min(maxX, offsetX.value))
  offsetY.value = Math.max(-maxY, Math.min(maxY, offsetY.value))
}

function startDrag(event: PointerEvent) {
  if (!imageReady.value) return
  drag = { x: event.clientX, y: event.clientY, offsetX: offsetX.value, offsetY: offsetY.value }
  ;(event.currentTarget as HTMLDivElement).setPointerCapture(event.pointerId)
}

function moveImage(event: PointerEvent) {
  if (!drag) return
  offsetX.value = drag.offsetX + event.clientX - drag.x
  offsetY.value = drag.offsetY + event.clientY - drag.y
  constrainOffset()
}

function endDrag() { drag = null }

function updateZoom(event: Event) {
  zoom.value = Number((event.target as HTMLInputElement).value)
  constrainOffset()
}

function applyCrop() {
  const image = imageElement.value
  if (!image || !imageReady.value) return
  const displayWidth = baseWidth.value * zoom.value
  const displayHeight = baseHeight.value * zoom.value
  const displayScale = displayWidth / sourceWidth.value
  const imageLeft = (stageWidth.value - displayWidth) / 2 + offsetX.value
  const imageTop = (stageHeight.value - displayHeight) / 2 + offsetY.value
  const sourceCropWidth = stageWidth.value / displayScale
  const sourceCropHeight = stageHeight.value / displayScale
  const sourceX = Math.max(0, Math.min(sourceWidth.value - sourceCropWidth, -imageLeft / displayScale))
  const sourceY = Math.max(0, Math.min(sourceHeight.value - sourceCropHeight, -imageTop / displayScale))
  const canvas = document.createElement('canvas')
  canvas.width = 768
  canvas.height = Math.round(canvas.width / cropAspectRatio.value)
  const context = canvas.getContext('2d')
  if (!context) return
  context.fillStyle = '#fff'
  context.fillRect(0, 0, canvas.width, canvas.height)
  context.drawImage(image, sourceX, sourceY, sourceCropWidth, sourceCropHeight, 0, 0, canvas.width, canvas.height)
  emit('crop', canvas.toDataURL('image/jpeg', .9))
}
</script>

<template>
  <div class="photo-cropper-backdrop" @click.self="emit('cancel')">
    <section class="photo-cropper-modal" role="dialog" aria-modal="true" aria-labelledby="photo-cropper-title">
      <button class="dosen-modal-close" aria-label="Tutup crop foto" @click="emit('cancel')">×</button>
      <h2 id="photo-cropper-title">{{ title || 'Sesuaikan Foto' }}</h2>
      <p class="dosen-modal-subtitle">Geser foto untuk memilih bagian yang ingin ditampilkan.</p>
      <div ref="stage" class="photo-cropper-stage" :style="{ aspectRatio: String(cropAspectRatio), borderRadius: cropAspectRatio === 1 ? '50%' : '14px' }" @pointerdown="startDrag" @pointermove="moveImage" @pointerup="endDrag" @pointercancel="endDrag" @lostpointercapture="endDrag">
        <img :src="source" alt="Foto yang sedang disesuaikan" :style="imageStyle" draggable="false" @load="initializeImage">
        <span v-if="!imageReady" class="photo-cropper-loading">Memuat foto…</span>
      </div>
      <label class="photo-cropper-zoom">Zoom <span>{{ zoom.toFixed(1) }}×</span><input type="range" min="1" max="3" step="0.05" :value="zoom" :disabled="!imageReady" @input="updateZoom"></label>
      <div class="photo-cropper-actions"><button type="button" class="dosen-cancel" @click="emit('cancel')">Batal</button><button type="button" class="dosen-save" :disabled="!imageReady" @click="applyCrop">Pakai Foto</button></div>
    </section>
  </div>
</template>
