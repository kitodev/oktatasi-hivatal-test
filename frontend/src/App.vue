<script setup lang="ts">
import { RouterView } from 'vue-router'
</script>

<template>
  <v-app>
    <v-app-bar color="white" density="comfortable" elevation="0" class="topbar">
      <v-app-bar-title class="font-weight-bold pl-2">Felvételi Pontszámító</v-app-bar-title>
      <v-btn to="/" variant="tonal" color="primary" rounded="pill" prepend-icon="mdi-home-outline">
        Kalkulátor
      </v-btn>
      <v-btn to="/about" variant="tonal" color="indigo" rounded="pill" prepend-icon="mdi-information-outline">
        Infó
      </v-btn>
    </v-app-bar>

    <v-main>
      <v-container fluid class="py-6 py-md-8">
        <RouterView />
      </v-container>
    </v-main>
  </v-app>
</template>

<style scoped>
.topbar {
  border-bottom: 1px solid rgb(148 163 184 / 24%);
  box-shadow: 0 8px 22px rgb(15 23 42 / 6%);
}
</style>
