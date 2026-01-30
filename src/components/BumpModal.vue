<script setup>
import { ref } from 'vue';
import { ElDialog, ElInput, ElSelect, ElOption, ElInputNumber, ElRadioGroup, ElRadioButton, ElCheckbox, ElTabs, ElTabPane, ElButton, ElMessage } from 'element-plus';
import { Close, Plus } from '@element-plus/icons-vue';

defineProps({
  visible: {
    type: Boolean,
    default: false
  },
  editData: {
    type: Object,
    default: null
  }
});

const emit = defineEmits(['update:visible', 'save']);

const activeTab = ref('product');

// Form data
const bumpForm = ref({
  name: '',
  product: null,
  discountType: 'percentage',
  discountValue: 10,
  position: 'checkout_before_payment',
  displayCondition: 'all',
  selectedProducts: [],
  selectedCategories: [],
  minCartTotal: 50,
  excludeBumpProduct: true,
  title: 'Wait! Add this to your order',
  description: 'Get this exclusive offer only available at checkout!',
  buttonText: 'Yes, Add to Order!',
  template: 'classic'
});

const closeModal = () => {
  emit('update:visible', false);
};

const saveBump = () => {
  ElMessage.success('Bump saved successfully!');
  emit('save', bumpForm.value);
  emit('update:visible', false);
};
</script>

<template>
  <ElDialog
    :model-value="visible"
    @update:model-value="$emit('update:visible', $event)"
    title=""
    width="95%"
    style="max-width: 1400px;"
    top="2vh"
    :show-close="false"
    :close-on-click-modal="false"
    class="bump-modal"
    destroy-on-close
    append-to-body
  >
    <!-- Header -->
    <template #header>
      <div class="tw-flex tw-items-center tw-justify-between tw-w-full">
        <div class="tw-flex tw-items-center tw-gap-4">
          <div class="tw-w-12 tw-h-12 tw-bg-gradient-to-br tw-from-blue-500 tw-to-indigo-600 tw-rounded-xl tw-flex tw-items-center tw-justify-center tw-shadow-lg tw-shadow-blue-500/25">
            <Plus class="tw-w-6 tw-h-6 tw-text-white" />
          </div>
          <div>
            <h2 class="tw-text-xl tw-font-bold tw-text-gray-900 tw-m-0">Create Order Bump</h2>
            <p class="tw-text-sm tw-text-gray-500 tw-m-0 tw-mt-1">Configure your bump offer and design</p>
          </div>
        </div>
        <ElButton :icon="Close" circle size="large" @click="closeModal" class="tw-w-10 tw-h-10" />
      </div>
    </template>

    <!-- Body -->
    <div class="tw-flex tw-gap-8" style="height: calc(90vh - 200px); min-height: 550px;">
      <!-- Left Panel: Settings -->
      <div class="tw-w-[520px] tw-flex-shrink-0 tw-overflow-y-auto tw-pr-4">
        <ElTabs v-model="activeTab" class="bump-tabs">
          <!-- Product Tab -->
          <ElTabPane label="Product" name="product">
            <div class="tw-space-y-7 tw-pt-6 tw-pb-4">
              <!-- Bump Name -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Bump Name</label>
                <ElInput v-model="bumpForm.name" placeholder="e.g., Summer Sale Bump" size="large" />
                <p class="tw-text-xs tw-text-gray-400 tw-mt-2">Internal name for your reference only</p>
              </div>

              <!-- Select Product -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Bump Product</label>
                <ElSelect v-model="bumpForm.product" placeholder="Search for a product..." size="large" filterable clearable class="tw-w-full">
                  <ElOption label="Wireless Earbuds Pro" :value="1" />
                  <ElOption label="Phone Case Bundle" :value="2" />
                  <ElOption label="Screen Protector Pack" :value="3" />
                  <ElOption label="Charging Cable Set" :value="4" />
                  <ElOption label="Laptop Stand" :value="5" />
                </ElSelect>
                <p class="tw-text-xs tw-text-gray-400 tw-mt-2">The product to offer as bump</p>
              </div>

              <!-- Discount -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Discount</label>
                <div class="tw-flex tw-gap-4 tw-items-center">
                  <ElRadioGroup v-model="bumpForm.discountType" size="large">
                    <ElRadioButton label="percentage">%</ElRadioButton>
                    <ElRadioButton label="fixed">$</ElRadioButton>
                  </ElRadioGroup>
                  <ElInputNumber
                    v-model="bumpForm.discountValue"
                    :min="0"
                    :max="bumpForm.discountType === 'percentage' ? 100 : 9999"
                    size="large"
                    class="tw-w-44"
                    controls-position="right"
                  />
                  <span class="tw-text-sm tw-text-gray-500">{{ bumpForm.discountType === 'percentage' ? 'off regular price' : 'discount' }}</span>
                </div>
              </div>

              <!-- Position -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Display Position</label>
                <ElSelect v-model="bumpForm.position" size="large" class="tw-w-full">
                  <ElOption label="Before Payment Methods" value="checkout_before_payment" />
                  <ElOption label="After Payment Methods" value="checkout_after_payment" />
                  <ElOption label="Before Order Review" value="checkout_before_review" />
                  <ElOption label="After Order Review" value="checkout_after_review" />
                  <ElOption label="Cart Page - Before Totals" value="cart_before_totals" />
                  <ElOption label="Cart Page - After Totals" value="cart_after_totals" />
                </ElSelect>
              </div>
            </div>
          </ElTabPane>

          <!-- Conditions Tab -->
          <ElTabPane label="Conditions" name="conditions">
            <div class="tw-space-y-7 tw-pt-6 tw-pb-4">
              <!-- Display Condition -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Show bump when</label>
                <ElSelect v-model="bumpForm.displayCondition" size="large" class="tw-w-full">
                  <ElOption label="Always show (all orders)" value="all" />
                  <ElOption label="Specific products in cart" value="products" />
                  <ElOption label="Specific categories in cart" value="categories" />
                  <ElOption label="Cart total above amount" value="cart_total" />
                </ElSelect>
              </div>

              <!-- Specific Products -->
              <div v-if="bumpForm.displayCondition === 'products'">
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Select Products</label>
                <ElSelect v-model="bumpForm.selectedProducts" multiple placeholder="Search products..." size="large" filterable class="tw-w-full">
                  <ElOption label="iPhone 15 Pro" :value="101" />
                  <ElOption label="Samsung Galaxy S24" :value="102" />
                  <ElOption label="MacBook Pro" :value="103" />
                  <ElOption label="iPad Air" :value="104" />
                  <ElOption label="Apple Watch" :value="105" />
                </ElSelect>
                <p class="tw-text-xs tw-text-gray-400 tw-mt-2">Bump will show when any of these products are in cart</p>
              </div>

              <!-- Specific Categories -->
              <div v-if="bumpForm.displayCondition === 'categories'">
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Select Categories</label>
                <ElSelect v-model="bumpForm.selectedCategories" multiple placeholder="Search categories..." size="large" filterable class="tw-w-full">
                  <ElOption label="Electronics" :value="1" />
                  <ElOption label="Accessories" :value="2" />
                  <ElOption label="Phones" :value="3" />
                  <ElOption label="Laptops" :value="4" />
                  <ElOption label="Tablets" :value="5" />
                </ElSelect>
                <p class="tw-text-xs tw-text-gray-400 tw-mt-2">Bump will show when products from these categories are in cart</p>
              </div>

              <!-- Cart Total -->
              <div v-if="bumpForm.displayCondition === 'cart_total'">
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Minimum Cart Total</label>
                <ElInputNumber v-model="bumpForm.minCartTotal" :min="0" size="large" class="tw-w-full" :precision="2" :step="10">
                  <template #prefix>$</template>
                </ElInputNumber>
                <p class="tw-text-xs tw-text-gray-400 tw-mt-2">Bump will show when cart total is above this amount</p>
              </div>

              <!-- Divider -->
              <div class="tw-border-t tw-border-gray-200 tw-pt-6">
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-4">Additional Options</label>
                <ElCheckbox v-model="bumpForm.excludeBumpProduct" class="tw-w-full">
                  <span class="tw-text-gray-600">Don't show if bump product is already in cart</span>
                </ElCheckbox>
              </div>
            </div>
          </ElTabPane>

          <!-- Design Tab -->
          <ElTabPane label="Design" name="design">
            <div class="tw-space-y-7 tw-pt-6 tw-pb-4">
              <!-- Template Selection -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-4">Template Style</label>
                <div class="tw-grid tw-grid-cols-2 tw-gap-4">
                  <div
                    @click="bumpForm.template = 'classic'"
                    class="tw-border-2 tw-rounded-xl tw-p-4 tw-cursor-pointer tw-transition-all"
                    :class="bumpForm.template === 'classic' ? 'tw-border-blue-500 tw-bg-blue-50' : 'tw-border-gray-200 hover:tw-border-gray-300 hover:tw-bg-gray-50'"
                  >
                    <div class="tw-h-14 tw-bg-gradient-to-r tw-from-orange-400 tw-to-orange-500 tw-rounded-lg tw-mb-3"></div>
                    <p class="tw-text-sm tw-font-semibold tw-text-center tw-text-gray-700 tw-m-0">Classic</p>
                  </div>
                  <div
                    @click="bumpForm.template = 'minimal'"
                    class="tw-border-2 tw-rounded-xl tw-p-4 tw-cursor-pointer tw-transition-all"
                    :class="bumpForm.template === 'minimal' ? 'tw-border-blue-500 tw-bg-blue-50' : 'tw-border-gray-200 hover:tw-border-gray-300 hover:tw-bg-gray-50'"
                  >
                    <div class="tw-h-14 tw-bg-gray-100 tw-rounded-lg tw-mb-3 tw-border tw-border-gray-200"></div>
                    <p class="tw-text-sm tw-font-semibold tw-text-center tw-text-gray-700 tw-m-0">Minimal</p>
                  </div>
                  <div
                    @click="bumpForm.template = 'bold'"
                    class="tw-border-2 tw-rounded-xl tw-p-4 tw-cursor-pointer tw-transition-all"
                    :class="bumpForm.template === 'bold' ? 'tw-border-blue-500 tw-bg-blue-50' : 'tw-border-gray-200 hover:tw-border-gray-300 hover:tw-bg-gray-50'"
                  >
                    <div class="tw-h-14 tw-bg-gradient-to-r tw-from-red-500 tw-to-pink-500 tw-rounded-lg tw-mb-3"></div>
                    <p class="tw-text-sm tw-font-semibold tw-text-center tw-text-gray-700 tw-m-0">Bold</p>
                  </div>
                  <div
                    @click="bumpForm.template = 'elegant'"
                    class="tw-border-2 tw-rounded-xl tw-p-4 tw-cursor-pointer tw-transition-all"
                    :class="bumpForm.template === 'elegant' ? 'tw-border-blue-500 tw-bg-blue-50' : 'tw-border-gray-200 hover:tw-border-gray-300 hover:tw-bg-gray-50'"
                  >
                    <div class="tw-h-14 tw-bg-gradient-to-r tw-from-indigo-500 tw-to-purple-600 tw-rounded-lg tw-mb-3"></div>
                    <p class="tw-text-sm tw-font-semibold tw-text-center tw-text-gray-700 tw-m-0">Elegant</p>
                  </div>
                </div>
              </div>

              <!-- Title -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Bump Title</label>
                <ElInput v-model="bumpForm.title" placeholder="e.g., Wait! Add this to your order" size="large" />
              </div>

              <!-- Description -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Description</label>
                <ElInput v-model="bumpForm.description" type="textarea" :rows="3" placeholder="Describe your offer..." size="large" />
              </div>

              <!-- Button Text -->
              <div>
                <label class="tw-block tw-text-sm tw-font-semibold tw-text-gray-700 tw-mb-2">Button/Checkbox Text</label>
                <ElInput v-model="bumpForm.buttonText" placeholder="e.g., Yes, Add to Order!" size="large" />
              </div>
            </div>
          </ElTabPane>
        </ElTabs>
      </div>

      <!-- Right Panel: Live Preview -->
      <div class="tw-flex-1 tw-bg-gray-100 tw-rounded-2xl tw-p-8 tw-overflow-y-auto tw-min-w-[400px]">
        <div class="tw-text-center tw-mb-8">
          <span class="tw-inline-block tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase tw-tracking-widest tw-bg-white tw-px-4 tw-py-1.5 tw-rounded-full tw-border tw-border-gray-200 tw-shadow-sm">Live Preview</span>
        </div>

        <!-- Preview Container -->
        <div class="tw-max-w-lg tw-mx-auto">
          <!-- Classic Template -->
          <div v-if="bumpForm.template === 'classic'" class="tw-bg-white tw-border-2 tw-border-dashed tw-border-orange-400 tw-rounded-xl tw-overflow-hidden tw-shadow-md">
            <div class="tw-bg-gradient-to-r tw-from-orange-400 tw-to-orange-500 tw-px-5 tw-py-3">
              <p class="tw-text-white tw-font-semibold tw-text-base tw-flex tw-items-center tw-gap-2 tw-m-0">
                <svg class="tw-w-5 tw-h-5 tw-flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                {{ bumpForm.title || 'Wait! Add this to your order' }}
              </p>
            </div>
            <div class="tw-p-5">
              <div class="tw-flex tw-gap-5">
                <div class="tw-w-24 tw-h-24 tw-bg-gray-100 tw-rounded-xl tw-flex tw-items-center tw-justify-center tw-flex-shrink-0 tw-border tw-border-gray-200">
                  <svg class="tw-w-12 tw-h-12 tw-text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <div class="tw-flex-1 tw-min-w-0">
                  <h4 class="tw-font-bold tw-text-gray-900 tw-m-0 tw-text-lg">Wireless Earbuds Pro</h4>
                  <p class="tw-text-sm tw-text-gray-500 tw-mt-2 tw-mb-0 tw-leading-relaxed">{{ bumpForm.description || 'Get this exclusive offer!' }}</p>
                  <div class="tw-flex tw-items-center tw-gap-3 tw-mt-3 tw-flex-wrap">
                    <span class="tw-text-xl tw-font-bold tw-text-green-600">$29.99</span>
                    <span class="tw-text-base tw-text-gray-400 tw-line-through">$39.99</span>
                    <span class="tw-text-xs tw-bg-red-100 tw-text-red-600 tw-px-2.5 tw-py-1 tw-rounded-full tw-font-bold">SAVE {{ bumpForm.discountValue || 10 }}{{ bumpForm.discountType === 'percentage' ? '%' : '$' }}</span>
                  </div>
                </div>
              </div>
              <label class="tw-flex tw-items-center tw-gap-4 tw-mt-5 tw-p-4 tw-bg-orange-50 tw-rounded-xl tw-cursor-pointer tw-border-2 tw-border-orange-200 hover:tw-bg-orange-100 tw-transition-colors">
                <input type="checkbox" class="tw-w-6 tw-h-6 tw-rounded tw-border-orange-300 tw-text-orange-500 focus:tw-ring-orange-500" checked />
                <span class="tw-font-semibold tw-text-gray-800 tw-text-base">{{ bumpForm.buttonText || 'Yes, Add to Order!' }}</span>
              </label>
            </div>
          </div>

          <!-- Minimal Template -->
          <div v-if="bumpForm.template === 'minimal'" class="tw-bg-white tw-border tw-border-gray-200 tw-rounded-xl tw-p-6 tw-shadow-md">
            <div class="tw-flex tw-items-start tw-gap-5">
              <input type="checkbox" class="tw-w-6 tw-h-6 tw-mt-0.5 tw-rounded tw-border-gray-300 tw-text-blue-500 focus:tw-ring-blue-500" checked />
              <div class="tw-flex-1 tw-min-w-0">
                <div class="tw-flex tw-items-start tw-justify-between tw-gap-4">
                  <div class="tw-min-w-0">
                    <h4 class="tw-font-semibold tw-text-gray-900 tw-m-0 tw-text-base">{{ bumpForm.title || 'Add this to your order' }}</h4>
                    <p class="tw-text-sm tw-text-gray-500 tw-mt-1.5 tw-mb-0">Wireless Earbuds Pro</p>
                  </div>
                  <div class="tw-text-right tw-flex-shrink-0">
                    <span class="tw-font-bold tw-text-gray-900 tw-block tw-text-lg">$29.99</span>
                    <p class="tw-text-xs tw-text-green-600 tw-m-0 tw-mt-1 tw-font-medium">Save {{ bumpForm.discountValue || 10 }}{{ bumpForm.discountType === 'percentage' ? '%' : '$' }}</p>
                  </div>
                </div>
                <p class="tw-text-sm tw-text-gray-400 tw-mt-3 tw-mb-0 tw-leading-relaxed">{{ bumpForm.description || 'Limited time offer' }}</p>
              </div>
            </div>
          </div>

          <!-- Bold Template -->
          <div v-if="bumpForm.template === 'bold'" class="tw-bg-gradient-to-br tw-from-red-500 tw-to-pink-600 tw-rounded-2xl tw-p-6 tw-text-white tw-shadow-xl">
            <div class="tw-text-center tw-mb-5">
              <span class="tw-text-xs tw-uppercase tw-tracking-widest tw-opacity-80 tw-font-semibold">Special Offer</span>
              <h3 class="tw-text-2xl tw-font-bold tw-mt-2 tw-mb-0">{{ bumpForm.title || 'WAIT! One-Time Offer!' }}</h3>
            </div>
            <div class="tw-bg-white tw-rounded-xl tw-p-5 tw-flex tw-gap-5">
              <div class="tw-w-20 tw-h-20 tw-bg-gray-100 tw-rounded-xl tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                <svg class="tw-w-10 tw-h-10 tw-text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <div class="tw-flex-1 tw-min-w-0">
                <h4 class="tw-font-bold tw-text-gray-900 tw-m-0 tw-text-lg">Wireless Earbuds Pro</h4>
                <p class="tw-text-sm tw-text-gray-500 tw-mt-1.5 tw-mb-0">{{ bumpForm.description || 'Exclusive checkout deal' }}</p>
                <div class="tw-flex tw-items-center tw-gap-3 tw-mt-2">
                  <span class="tw-font-bold tw-text-red-500 tw-text-xl">$29.99</span>
                  <span class="tw-text-base tw-text-gray-400 tw-line-through">$39.99</span>
                </div>
              </div>
            </div>
            <button class="tw-w-full tw-bg-yellow-400 tw-text-gray-900 tw-font-bold tw-py-4 tw-rounded-xl tw-mt-5 hover:tw-bg-yellow-300 tw-transition-colors tw-text-lg tw-shadow-lg">
              {{ bumpForm.buttonText || 'YES! Add to My Order' }}
            </button>
          </div>

          <!-- Elegant Template -->
          <div v-if="bumpForm.template === 'elegant'" class="tw-bg-white tw-rounded-2xl tw-overflow-hidden tw-border tw-border-gray-200 tw-shadow-md">
            <div class="tw-bg-gradient-to-r tw-from-indigo-500 tw-to-purple-600 tw-px-6 tw-py-4">
              <p class="tw-text-white tw-text-center tw-font-semibold tw-m-0 tw-text-lg">{{ bumpForm.title || 'Exclusive Add-On' }}</p>
            </div>
            <div class="tw-p-6">
              <div class="tw-flex tw-items-center tw-gap-5">
                <div class="tw-w-20 tw-h-20 tw-bg-gradient-to-br tw-from-indigo-100 tw-to-purple-100 tw-rounded-full tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                  <svg class="tw-w-10 tw-h-10 tw-text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                  </svg>
                </div>
                <div class="tw-flex-1 tw-min-w-0">
                  <h4 class="tw-font-bold tw-text-gray-900 tw-m-0 tw-text-lg">Wireless Earbuds Pro</h4>
                  <p class="tw-text-sm tw-text-gray-500 tw-mt-1.5 tw-mb-0">{{ bumpForm.description || 'Premium quality sound' }}</p>
                </div>
              </div>
              <div class="tw-flex tw-items-center tw-justify-between tw-mt-6 tw-pt-5 tw-border-t tw-border-gray-100">
                <div>
                  <span class="tw-text-3xl tw-font-bold tw-text-indigo-600">$29.99</span>
                  <span class="tw-text-base tw-text-gray-400 tw-line-through tw-ml-2">$39.99</span>
                </div>
                <label class="tw-flex tw-items-center tw-gap-3 tw-cursor-pointer tw-select-none">
                  <span class="tw-text-sm tw-font-semibold tw-text-gray-700">{{ bumpForm.buttonText || 'Add to Order' }}</span>
                  <div class="tw-relative tw-inline-flex tw-items-center">
                    <input type="checkbox" class="tw-sr-only tw-peer" checked />
                    <div class="tw-w-12 tw-h-7 tw-bg-gray-200 tw-rounded-full tw-peer peer-checked:tw-bg-indigo-500 tw-transition-colors"></div>
                    <div class="tw-absolute tw-left-1 tw-top-1 tw-w-5 tw-h-5 tw-bg-white tw-rounded-full tw-transition-transform peer-checked:tw-translate-x-5 tw-shadow"></div>
                  </div>
                </label>
              </div>
            </div>
          </div>
        </div>

        <!-- Preview Info -->
        <div class="tw-mt-10 tw-text-center">
          <p class="tw-text-sm tw-text-gray-400 tw-m-0">This is how your bump will appear at checkout</p>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <template #footer>
      <div class="tw-flex tw-items-center tw-justify-between tw-w-full">
        <ElButton size="large" @click="closeModal" class="tw-px-6">Cancel</ElButton>
        <div class="tw-flex tw-gap-4">
          <ElButton size="large" class="tw-px-6">Save as Draft</ElButton>
          <ElButton type="primary" size="large" @click="saveBump" class="tw-px-6">
            <Plus class="tw-w-4 tw-h-4 tw-mr-2" />
            Create Bump
          </ElButton>
        </div>
      </div>
    </template>
  </ElDialog>
</template>

<style scoped>
:deep(.bump-modal) {
  --el-dialog-border-radius: 16px;
}

:deep(.bump-modal .el-dialog__header) {
  padding: 24px 28px;
  border-bottom: 1px solid #e5e7eb;
  margin: 0;
}

:deep(.bump-modal .el-dialog__body) {
  padding: 28px;
}

:deep(.bump-modal .el-dialog__footer) {
  padding: 20px 28px;
  border-top: 1px solid #e5e7eb;
}

:deep(.bump-tabs .el-tabs__header) {
  margin-bottom: 0;
}

:deep(.bump-tabs .el-tabs__nav-wrap::after) {
  height: 1px;
}

:deep(.bump-tabs .el-tabs__item) {
  font-weight: 500;
  font-size: 15px;
  padding: 0 24px;
  height: 48px;
}

:deep(.bump-tabs .el-tabs__item.is-active) {
  font-weight: 600;
}

:deep(.el-input__wrapper),
:deep(.el-select .el-input__wrapper),
:deep(.el-textarea__inner) {
  box-shadow: 0 0 0 1px #d1d5db inset;
  border-radius: 8px;
}

:deep(.el-input__wrapper:focus-within),
:deep(.el-select .el-input__wrapper:focus-within),
:deep(.el-textarea__inner:focus) {
  box-shadow: 0 0 0 2px #3b82f6 inset;
}

:deep(.el-input--large .el-input__wrapper) {
  padding: 8px 15px;
}

:deep(.el-select--large .el-input__wrapper) {
  padding: 8px 15px;
}
</style>
