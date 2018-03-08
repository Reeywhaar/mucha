<template>
	<img-part class="img-part" :data="data" v-if="data.type === 'img'"></img-part>
	<div class="text-part" v-else-if="data.type === 'text'">
		<rich-editor class="text-part__text" v-model="data.text"></rich-editor>
	</div>
	<div class="embed-part" v-else-if="data.type === 'embed'">
		<input class="embed-part__input" v-model="data.src" placeholder="Embed code or .mp4 url" title="Media source">
		<iframe
			class="embed-part__preview"
			height="315"
			v-if="data.src"
			:src="data.src"
			frameborder="0"
			allow="autoplay; encrypted-media"
		></iframe>
	</div>
	<div class="separator-part" v-else-if="data.type === 'separator'">
		<input class="separator-part__input" type="range" min="20" max="400" step="10" v-model="data.height" title="Separator height">
		<div class="separator-part__preview" :style="separatorStyle"></div>
	</div>
</template>

<style scoped>
.text-part__text {
	min-height: 12em;
}

.embed-part {
	display: flex;
	flex-direction: column;
}

.embed-part__input {
	width: 100%;
	font-size: 1em;
}

.embed-part__preview {
	display: block;
	margin-top: 0.5em;
}

.separator-part {
	display: flex;
	flex-direction: column;
}

.separator-part__input {
	width: 100%;
	margin: 0;
}

.separator-part__preview {
	background-color: hsl(0, 0%, 90%);
	box-shadow: inset 0px 0px 1px rgba(0, 0, 0, 0.2);
	margin-top: 10px;
}
</style>

<script>
import ImagePartComponent from "../postParts/image.vue";
import RichEditorComponent from "../richEditor.vue";

export default {
	components: {
		"img-part": ImagePartComponent,
		"rich-editor": RichEditorComponent,
	},
	props: ["data"],
	computed: {
		separatorStyle() {
			return {
				height: `${this.data.height}px`,
			};
		},
	},
};
</script>
