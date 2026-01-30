<script setup>
import Navigation from './Navigation.vue';
import { ElButton } from 'element-plus';
</script>

<template>
  <div class="tw-bg-white tw-shadow-sm tw-border-b tw-border-gray-200">
    <!-- Top Bar -->
    <div class="tw-px-6 tw-py-4 tw-flex tw-items-center tw-justify-between">
      <div class="tw-flex tw-items-center tw-gap-3">
        <div class="tw-w-10 tw-h-10 tw-bg-gradient-to-br tw-from-blue-500 tw-to-indigo-600 tw-rounded-lg tw-flex tw-items-center tw-justify-center">
          <svg class="tw-w-6 tw-h-6 tw-text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
        </div>
        <div>
          <h1 class="tw-text-xl tw-font-bold tw-text-gray-900">Smart Order Bump</h1>
          <p class="tw-text-xs tw-text-gray-500">Boost your revenue with smart upsells</p>
        </div>
      </div>
      <div class="tw-flex tw-items-center tw-gap-3">
        <ElButton type="primary" class="tw-flex tw-items-center tw-gap-1">
          <svg class="tw-w-4 tw-h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add New Bump
        </ElButton>
      </div>
    </div>
    <!-- Navigation -->
    <Navigation />
  </div>
</template>
