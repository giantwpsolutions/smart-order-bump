<script setup>
import { ref, onMounted } from 'vue';
import TemplateCard from '../components/TemplateCard.vue';
import TemplateStyleEditor from '../components/TemplateStyleEditor.vue';
import message from '../utils/message';
import settingsService from '../services/settingsService';
import { templateList, previewComponents, getDefaultStyles } from '../config/templates';

const isPro = ref(false); // Will be fetched from API
const selectedTemplateId = ref('standard');

// Template styles keyed by template ID
const templateStyles = ref({});

// Currently editing template ID (null = editor closed)
const editingTemplateId = ref(null);

// Add runtime 'selected' state on top of shared config
const templates = ref(
  templateList.map(tpl => ({ ...tpl, selected: tpl.id === 'standard' }))
);

const applySelection = (id) => {
  templates.value.forEach(t => t.selected = t.id === id);
  selectedTemplateId.value = id;
};

const loadSettings = async () => {
  try {
    const res = await settingsService.get();
    if (res.success) {
      if (res.data.selectedTemplate) {
        applySelection(res.data.selectedTemplate);
      }
      if (res.data.templateStyles && typeof res.data.templateStyles === 'object') {
        templateStyles.value = res.data.templateStyles;
      }
    }
  } catch {
    // Use default
  }
};

const getStylesForTemplate = (templateId) => {
  const defaults = getDefaultStyles(templateId);
  const saved = templateStyles.value[templateId];
  return saved ? { ...defaults, ...saved } : { ...defaults };
};

const selectTemplate = async (template) => {
  applySelection(template.id);

  try {
    const res = await settingsService.update({ selectedTemplate: template.id });
    if (res.success) {
      message.success(`Template "${template.name}" selected!`);
    }
  } catch {
    message.error('Failed to save template selection');
  }
};

const previewTemplate = (template) => {
  message.info(`Previewing "${template.name}" template`);
};

const openStyleEditor = (template) => {
  editingTemplateId.value = editingTemplateId.value === template.id ? null : template.id;
};

const closeStyleEditor = () => {
  editingTemplateId.value = null;
};

let saveTimeout = null;
const updateTemplateStyles = (templateId, styles) => {
  templateStyles.value = { ...templateStyles.value, [templateId]: styles };

  // Debounced save to API
  clearTimeout(saveTimeout);
  saveTimeout = setTimeout(async () => {
    try {
      const res = await settingsService.update({ templateStyles: templateStyles.value });
      if (res.success) {
        message.success('Styles saved!');
      }
    } catch {
      message.error('Failed to save styles');
    }
  }, 500);
};

onMounted(() => {
  loadSettings();
});
</script>

<template>
  <div>
    <div class="tw-grid tw-grid-cols-2 lg:tw-grid-cols-3 xl:tw-grid-cols-4 tw-gap-5">
      <TemplateCard
        v-for="template in templates"
        :key="template.id"
        :template="template"
        :is-pro="isPro"
        @select="selectTemplate"
        @preview="previewTemplate"
        @customize="openStyleEditor"
      >
        <template #preview>
          <component :is="previewComponents[template.id]" :styles="getStylesForTemplate(template.id)" />
        </template>
      </TemplateCard>
    </div>

    <!-- Style Editor (shown below grid) -->
    <TemplateStyleEditor
      v-if="editingTemplateId"
      :styles="getStylesForTemplate(editingTemplateId)"
      :default-styles="getDefaultStyles(editingTemplateId)"
      :template-id="editingTemplateId"
      :template-name="templates.find(t => t.id === editingTemplateId)?.name || ''"
      @update="(s) => updateTemplateStyles(editingTemplateId, s)"
      @close="closeStyleEditor"
    />
  </div>
</template>
