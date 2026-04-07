<template>
  <!-- root receives all passed attributes (class, data-bs-*, etc.) -->
  <div ref="root" v-bind="$attrs">
    <slot />
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { Popover } from 'bootstrap'

// Accept props if you prefer passing options via props instead of data attributes
const props = defineProps({
  title: String,
  content: [String, Function],
  trigger: String,
  placement: String,
  html: Boolean,
  container: String,
})

const root = ref(null)
let instance = null

onMounted(() => {
  if (!root.value) return

  // Build options only if any prop is provided; otherwise allow Bootstrap to read data-bs-* attributes
  const options = {}
  if (props.title !== undefined) options.title = props.title
  if (props.content !== undefined) options.content = props.content
  if (props.trigger !== undefined) options.trigger = props.trigger
  if (props.placement !== undefined) options.placement = props.placement
  if (props.html !== undefined) options.html = props.html
  if (props.container !== undefined) options.container = props.container

  // If no option keys were added, pass undefined so bootstrap reads data-bs-* attributes.
  const opts = Object.keys(options).length ? options : undefined
  instance = new Popover(root.value, opts)
})

onBeforeUnmount(() => {
  if (instance) {
    instance.dispose()
    instance = null
  }
})
</script>
