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

const authorName = computed(() => props.data?.author_name || 'Author Name');
const authorRole = computed(() => props.data?.author_role || 'Role / Title');
const photoUrl = computed(() => props.data?.photo_url || '');
const sectionTag = computed(() => getLocalized('section_tag', 'About'));
const sectionHeading = computed(() => getLocalized('section_heading', 'Author Bio'));
const story1 = computed(() => getLocalized('story_paragraph_1', ''));
const style = computed(() => props.data?.style || {});
const widthClass = computed(() => style.value.width || 'max-w-6xl');
const heightClass = computed(() => style.value.min_height === 'auto' ? '' : (style.value.min_height || ''));
const paddingClass = computed(() => style.value.padding_y || 'py-16');
const alignClass = computed(() => style.value.text_align || 'text-left');
const roundedClass = computed(() => style.value.rounded || 'rounded-3xl');
const cardClass = computed(() => style.value.card_style === 'flat' ? 'bg-transparent border-0 shadow-none' : 'bg-surface-container-lowest border border-surface-container-high/70 shadow-sm');
</script>

<template>
    <section :class="['px-6 mx-auto w-full transition-all duration-200', widthClass, heightClass, paddingClass]">
        <div :class="['p-8 sm:p-12 flex flex-col md:flex-row items-center gap-8 transition-all', alignClass, roundedClass, cardClass]">
            <div class="w-40 h-40 rounded-2xl overflow-hidden bg-surface-container flex-shrink-0 shadow-md">
                <img :src="photoUrl" :alt="authorName" class="w-full h-full object-cover" />
            </div>
            <div>
                <span v-if="sectionTag" class="text-xs uppercase tracking-wider font-bold text-primary bg-surface-container px-3 py-1 rounded-full border border-primary/20">
                    {{ sectionTag }}
                </span>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-on-surface mt-2">
                    {{ sectionHeading }}
                </h3>
                <p class="font-semibold text-primary text-sm mt-1">
                    {{ authorName }} • {{ authorRole }}
                </p>
                <p v-if="story1" class="text-on-surface-variant text-base mt-3 leading-relaxed">
                    {{ story1 }}
                </p>
            </div>
        </div>
    </section>
</template>
