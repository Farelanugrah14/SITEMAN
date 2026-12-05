<script setup lang="ts">
import { ref, type Component } from 'vue'
import TvDashboard from './TvDashboard.vue'
import TvDosenDashboard from './TvDosenDashboard.vue'
import TvPrestasiDashboard from './TvPrestasiDashboard.vue'
import TvTugasAkhirDashboard from './TvTugasAkhirDashboard.vue'
import TvRukamuDashboard from './TvRukamuDashboard.vue'

const screens: { component: Component; props?: Record<string, unknown> }[] = [
  { component: TvDashboard },
  { component: TvDosenDashboard },
  { component: TvPrestasiDashboard },
  { component: TvTugasAkhirDashboard, props: { slideLimit: 5 } },
  { component: TvRukamuDashboard },
]
const currentScreen = ref(0)
function showNextScreen() {
  currentScreen.value = (currentScreen.value + 1) % screens.length
}
</script>

<template>
  <component :is="screens[currentScreen].component" :key="currentScreen" v-bind="screens[currentScreen].props" @cycle-complete="showNextScreen" />
</template>
