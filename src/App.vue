<!-- src/App.vue -->
<script setup>
import Header from './components/Header/Header.vue';
</script>

<template>
  <div>
    <Header />
    <div class="tw-p-4">
      <router-view />
    </div>
  </div>
</template>

<style scoped>
/* Optional global styles */
</style>
