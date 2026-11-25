<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    locale: {
        type: String,
        default: 'sr',
    },
    isSelected: {
        type: Boolean,
        default: false,
    },
});

const openIndex = ref(0);

const getLocalized = (field, fallback = '') => {
    if (!props.data || !props.data[field]) return fallback;
    const val = props.data[field];
    if (typeof val === 'object') {
        return val[props.locale] || val['sr'] || val['en'] || fallback;
    }
    return val || fallback;
};

const sectionTag = computed(() => getLocalized('section_tag', 'FAQ'));
const heading = computed(() => getLocalized('heading', 'Često Postavljana Pitanja'));
const subtitle = computed(() => getLocalized('subtitle', ''));
const items = computed(() => props.data?.items || []);

const getItemLocalized = (item, field) => {
    if (!item || !item[field]) return '';
    const val = item[field];
    if (typeof val === 'object') {
        return val[props.locale] || val['sr'] || val['en'] || '';
    }
    return val || '';
};

const style = computed(() => props.data?.style || {});
const widthClass = computed(() => style.value.width || 'max-w-4xl');
const heightClass = computed(() => style.value.min_height === 'auto' ? '' : (style.value.min_height || ''));
const paddingClass = computed(() => style.value.padding_y || 'py-16');
const alignClass = computed(() => style.value.text_align || 'text-center');
const roundedClass = computed(() => style.value.rounded || 'rounded-2xl');
</script>

<template>
    <section :class="['px-6 mx-auto w-full transition-all duration-200', widthClass, heightClass, paddingClass]">
        <div :class="['mb-10', alignClass]">
            <span v-if="sectionTag" class="text-xs uppercase tracking-widest font-bold text-primary bg-surface-container px-3 py-1 rounded-full border border-primary/20">
                {{ sectionTag }}
            </span>
            <h2 v-if="heading" class="text-3xl sm:text-4xl font-extrabold text-on-surface mt-3">
                {{ heading }}
            </h2>
            <p v-if="subtitle" class="text-on-surface-variant mt-2 text-base">
                {{ subtitle }}
            </p>
        </div>

        <div class="space-y-4">
            <div
                v-for="(item, idx) in items"
                :key="idx"
                :class="['bg-surface-container-lowest border border-surface-container-high/70 shadow-sm overflow-hidden transition-all', roundedClass]"
            >
                <button
                    @click="openIndex = openIndex === idx ? null : idx"
                    type="button"
                    class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-semibold text-on-surface hover:text-primary transition"
                >
                    <span class="text-lg">{{ getItemLocalized(item, 'question') || 'Pitanje #' + (idx + 1) }}</span>
                    <span
                        class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center transition-transform"
                        :class="{ 'rotate-180 bg-primary/20 text-primary': openIndex === idx }"
                    >
                        <span class="material-symbols-outlined text-sm">expand_more</span>
                    </span>
                </button>
                <div v-show="openIndex === idx" class="px-6 pb-6 pt-1 text-on-surface-variant text-base leading-relaxed border-t border-surface-container">
                    {{ getItemLocalized(item, 'answer') || 'Unesite odgovor...' }}
                </div>
            </div>
        </div>
    </section>
</template>
