<template>
	<div class="taxonomy-editor">
		<radio-select class="taxonomy-editor__select" v-model="mode" :options="['Categories', 'Tags']"></radio-select>
		<div class="taxonomy-type-editor" v-for="type in ['categories', 'tags']" v-if="type === mode.toLowerCase()" :key="type">
			<template v-for="item in $data[type]">
				<div
					class="taxonomy-type-editor__item taxonomy-type-editor__item-collapsed"
					v-if="!itemIsExpanded(item)"
					:key="item.name"
					@click="expandItem(item)"
				>{{item.name}}</div>
				<div class="taxonomy-type-editor__item" v-if="itemIsExpanded(item)" :key="item.name">
					<label class="taxonomy-type-editor__block">
						<span class="taxonomy-type-editor__label">Name:</span>
						<input class="taxonomy-type-editor__input" type="text" v-model="item.name" :disabled="type === 'categories' && item.name === 'Front Page'">
					</label>
					<label class="taxonomy-type-editor__block">
						<span class="taxonomy-type-editor__label">Title:</span>
						<input class="taxonomy-type-editor__input" type="text" v-model="item.title">
					</label>
					<label class="taxonomy-type-editor__block">
						<span class="taxonomy-type-editor__label taxonomy-type-editor__label-description">Description:</span>
						<rich-editor class="taxonomy-type-editor__input taxonomy-type-editor__rich-editor" v-model="item.description"></rich-editor>
					</label>
				</div>
			</template>
		</div>
		<div class="taxonomy-editor__actions">
			<button class="button" @click="save">Save</button>
		</div>
	</div>
</template>

<style scoped>
.taxonomy-editor {
	padding: 20px;
}

.taxonomy-editor__select {
	margin-bottom: 1em;
}

.taxonomy-editor__actions {
	margin-top: 1em;
}

.taxonomy-type-editor {
	display: flex;
	flex-direction: column;
}

.taxonomy-type-editor + .taxonomy-type-editor {
	margin-top: 2em;
}

.taxonomy-type-editor__item {
	padding: 10px;
	background-color: var(--secondary-color);
	box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
}

.taxonomy-type-editor__item-collapsed:hover {
	background-color: var(--accent-color-highlight);
	cursor: default;
	color: #fff;
}

.taxonomy-type-editor__item + .taxonomy-type-editor__item {
	margin-top: 0.5em;
}

.taxonomy-type-editor__block {
	display: flex;
}

.taxonomy-type-editor__block + .taxonomy-type-editor__block {
	margin-top: 0.5em;
}

.taxonomy-type-editor__label {
	flex-basis: 6.2em;
	flex-grow: 0;
	flex-shrink: 0;
}

.taxonomy-type-editor__label-description {
	margin-top: 2.75em;
}

.taxonomy-type-editor__input {
	flex: 1;
}

.taxonomy-type-editor__rich-editor {
	min-height: 8em;
}
</style>

<script>
import { clone, findWithProp } from "../tools.js";
import { notifySuccess, notifyError } from "../bus.js";
import RichEditorComponent from "./richEditor.vue";
import RadioSelectComponent from "./radioSelect.vue";
export default {
	components: {
		"rich-editor": RichEditorComponent,
		"radio-select": RadioSelectComponent,
	},
	data() {
		return {
			mode: "Categories",
			categories: clone(this.$store.state.categories),
			tags: clone(this.$store.state.tags),
			expandedItems: [],
		};
	},
	watch: {
		data(val) {
			console.log(val);
		},
	},
	methods: {
		expandItem(item) {
			if (this.expandedItems.indexOf(item) === -1)
				this.expandedItems.push(item);
		},
		itemIsExpanded(item) {
			if (this[this.mode.toLowerCase()].length <= 5) return true;
			return this.expandedItems.indexOf(item) > -1;
		},
		saveTags() {
			this.$store
				.dispatch("change tags", {
					tags: this.tags,
				})
				.then(tags => {
					notifySuccess({
						title: "Tags updated.",
					});
					this.tags = clone(tags);
				})
				.catch(notifyError);
		},
		saveCategories() {
			this.$store
				.dispatch("change categories", {
					categories: clone(this.categories),
				})
				.then(categories => {
					notifySuccess({
						title: "Categories updated.",
					});
					this.ategories = clone(categories);
				})
				.catch(notifyError);
		},
		save() {
			this[`save${this.mode}`]();
		},
	},
};
</script>
