<script setup>
import { ref } from 'vue';
import { ElTable, ElTableColumn, ElTag, ElSwitch, ElButton, ElEmpty, ElPopconfirm, ElMessage } from 'element-plus';
import { Edit, Delete } from '@element-plus/icons-vue';
import BumpModal from '../components/BumpModal.vue';

// Sample data - will be replaced with API data later
const bumps = ref([
  {
    id: 1,
    name: 'Summer Sale Bump',
    product: 'Wireless Earbuds',
    discount: '20%',
    position: 'Checkout',
    status: true,
    views: 1250,
    conversions: 89
  },
  {
    id: 2,
    name: 'Free Shipping Offer',
    product: 'Phone Case Bundle',
    discount: '$5.00',
    position: 'Cart',
    status: true,
    views: 890,
    conversions: 56
  },
  {
    id: 3,
    name: 'Extended Warranty',
    product: '2-Year Protection Plan',
    discount: '15%',
    position: 'Checkout',
    status: false,
    views: 450,
    conversions: 23
  }
]);

const selectedBumps = ref([]);
const showModal = ref(false);
const editingBump = ref(null);

const handleSelectionChange = (selection) => {
  selectedBumps.value = selection;
};

const handleStatusChange = (row) => {
  const statusText = row.status ? 'enabled' : 'disabled';
  ElMessage.success(`"${row.name}" has been ${statusText}`);
};

const handleEdit = (row) => {
  editingBump.value = row;
  showModal.value = true;
};

const handleDelete = (row) => {
  const index = bumps.value.findIndex(b => b.id === row.id);
  if (index > -1) {
    bumps.value.splice(index, 1);
    ElMessage.success(`"${row.name}" has been deleted`);
  }
};

const handleBulkDelete = () => {
  if (selectedBumps.value.length === 0) return;

  const ids = selectedBumps.value.map(b => b.id);
  bumps.value = bumps.value.filter(b => !ids.includes(b.id));
  ElMessage.success(`${ids.length} bump(s) deleted`);
  selectedBumps.value = [];
};

const getConversionRate = (views, conversions) => {
  if (views === 0) return '0%';
  return ((conversions / views) * 100).toFixed(1) + '%';
};

const openCreateModal = () => {
  editingBump.value = null;
  showModal.value = true;
};

const handleSave = (data) => {
  console.log('Saved bump data:', data);
  // TODO: Save to API
};
</script>

<template>
  <div class="tw-bg-white tw-rounded-lg tw-shadow tw-overflow-hidden">
    <!-- Bulk Actions Bar -->
    <div v-if="selectedBumps.length > 0" class="tw-px-4 tw-py-3 tw-bg-blue-50 tw-border-b tw-border-blue-100 tw-flex tw-items-center tw-justify-between">
      <span class="tw-text-sm tw-text-blue-700">
        {{ selectedBumps.length }} bump(s) selected
      </span>
      <ElPopconfirm
        title="Delete selected bumps?"
        confirm-button-text="Delete"
        cancel-button-text="Cancel"
        @confirm="handleBulkDelete"
      >
        <template #reference>
          <ElButton type="danger" size="small">
            <Delete class="tw-w-4 tw-h-4 tw-mr-1" />
            Delete Selected
          </ElButton>
        </template>
      </ElPopconfirm>
    </div>

    <!-- Table -->
    <ElTable
      :data="bumps"
      style="width: 100%"
      v-if="bumps.length > 0"
      @selection-change="handleSelectionChange"
      :header-cell-style="{ background: '#f9fafb', color: '#374151', fontWeight: '600' }"
      :row-class-name="({ row }) => row.status ? '' : 'inactive-row'"
    >
      <ElTableColumn type="selection" width="50" />

      <ElTableColumn prop="name" label="Bump Name" min-width="200">
        <template #default="{ row }">
          <div class="tw-py-1">
            <div class="tw-font-medium tw-text-gray-900">{{ row.name }}</div>
            <div class="tw-text-xs tw-text-gray-500 tw-mt-0.5">{{ row.product }}</div>
          </div>
        </template>
      </ElTableColumn>

      <ElTableColumn prop="discount" label="Discount" width="120" align="center">
        <template #default="{ row }">
          <ElTag type="success" effect="light" round>{{ row.discount }}</ElTag>
        </template>
      </ElTableColumn>

      <ElTableColumn prop="position" label="Position" width="120" align="center">
        <template #default="{ row }">
          <ElTag effect="plain" round>{{ row.position }}</ElTag>
        </template>
      </ElTableColumn>

      <ElTableColumn label="Performance" width="180" align="center">
        <template #default="{ row }">
          <div class="tw-flex tw-items-center tw-justify-center tw-gap-2">
            <div class="tw-text-center">
              <div class="tw-text-sm tw-font-medium tw-text-gray-900">{{ row.views.toLocaleString() }}</div>
              <div class="tw-text-xs tw-text-gray-500">views</div>
            </div>
            <div class="tw-text-gray-300">|</div>
            <div class="tw-text-center">
              <div class="tw-text-sm tw-font-medium tw-text-green-600">{{ getConversionRate(row.views, row.conversions) }}</div>
              <div class="tw-text-xs tw-text-gray-500">rate</div>
            </div>
          </div>
        </template>
      </ElTableColumn>

      <ElTableColumn prop="status" label="Status" width="100" align="center">
        <template #default="{ row }">
          <ElSwitch
            v-model="row.status"
            @change="handleStatusChange(row)"
            style="--el-switch-on-color: #10b981"
          />
        </template>
      </ElTableColumn>

      <ElTableColumn label="Actions" width="120" align="center">
        <template #default="{ row }">
          <div class="tw-flex tw-items-center tw-justify-center tw-gap-1">
            <ElButton
              type="primary"
              :icon="Edit"
              circle
              size="small"
              @click="handleEdit(row)"
            />
            <ElPopconfirm
              title="Are you sure to delete this bump?"
              confirm-button-text="Delete"
              cancel-button-text="Cancel"
              @confirm="handleDelete(row)"
            >
              <template #reference>
                <ElButton
                  type="danger"
                  :icon="Delete"
                  circle
                  size="small"
                />
              </template>
            </ElPopconfirm>
          </div>
        </template>
      </ElTableColumn>
    </ElTable>

    <!-- Empty State -->
    <div v-else class="tw-py-20 tw-text-center">
      <ElEmpty description="No order bumps yet">
        <template #image>
          <svg class="tw-w-24 tw-h-24 tw-mx-auto tw-text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
        </template>
        <ElButton type="primary" size="large" @click="openCreateModal">
          Create Your First Bump
        </ElButton>
      </ElEmpty>
    </div>
  </div>

  <!-- Bump Modal -->
  <BumpModal
    v-model:visible="showModal"
    :edit-data="editingBump"
    @save="handleSave"
  />
</template>

<style scoped>
:deep(.inactive-row) {
  opacity: 0.6;
}

:deep(.el-table__header th) {
  font-weight: 600 !important;
}
</style>
