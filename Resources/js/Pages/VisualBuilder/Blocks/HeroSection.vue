<script setup>
import { computed } from 'vue';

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

const getLocalized = (field, fallback = '') => {
    if (!props.data || !props.data[field]) return fallback;
    const val = props.data[field];
    if (typeof val === 'object') {
        return val[props.locale] || val['sr'] || val['en'] || fallback;
    }
    return val || fallback;
};

const badge = computed(() => getLocalized('badge_text', 'Novo • Celios CMS'));
const heading = computed(() => getLocalized('heading', 'Moderna i brza web iskustva'));
const highlight = computed(() => getLocalized('highlighted_text', ''));
const subtitle = computed(() => getLocalized('subtitle', ''));
const buttonText = computed(() => getLocalized('button_text', 'Započni Sada'));
const buttonUrl = computed(() => props.data?.button_url || '#');
const style = computed(() => props.data?.style || {});
const widthClass = computed(() => style.value.width || 'max-w-7xl');
const heightClass = computed(() => style.value.min_height === 'auto' ? '' : (style.value.min_height || ''));
const paddingClass = computed(() => style.value.padding_y || 'py-16 sm:py-24');
const alignClass = computed(() => style.value.text_align || 'text-center');
const roundedClass = computed(() => style.value.rounded || 'rounded-3xl');
const cardClass = computed(() => style.value.card_style === 'card' ? 'bg-surface-container-lowest border border-surface-container-high/70 shadow-sm' : '');
</script>

<template>
    <section :class="['relative px-6 mx-auto w-full overflow-hidden transition-all duration-200 flex flex-col justify-center', widthClass, heightClass, paddingClass, alignClass, roundedClass, cardClass]">
        <div v-if="badge" :class="['inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-surface-container-high/80 text-primary font-semibold text-xs uppercase tracking-wider mb-6 border border-primary/20 shadow-sm', alignClass === 'text-left' ? 'self-start' : (alignClass === 'text-right' ? 'self-end' : 'self-center mx-auto')]">
            <span class="material-symbols-outlined text-sm">sparkles</span>
            <span>{{ badge }}</span>
        </div>

        <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-on-surface max-w-4xl leading-tight sm:leading-none" :class="alignClass === 'text-center' ? 'mx-auto' : ''">
            {{ heading }}
            <span v-if="highlight" class="block mt-2 text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary underline decoration-primary/40 underline-offset-8">
                {{ highlight }}
            </span>
        </h1>

        <p v-if="subtitle" class="mt-6 text-lg sm:text-xl text-on-surface-variant max-w-2xl leading-relaxed" :class="alignClass === 'text-center' ? 'mx-auto' : ''">
            {{ subtitle }}
        </p>

        <div :class="['mt-10 flex flex-wrap gap-4', alignClass === 'text-left' ? 'justify-start' : (alignClass === 'text-right' ? 'justify-end' : 'justify-center')]">
            <a :href="buttonUrl" class="px-8 py-3.5 rounded-2xl bg-primary text-on-primary font-bold text-base shadow-md hover:bg-primary-dim transition inline-flex items-center gap-2">
                <span>{{ buttonText }}</span>
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </a>
        </div>
    </section>
</template>
