<template>
	<div class="file-editor" v-if="file">
		<a :href="file.url" @click="onSelect($event, file)">
			<icon class="file-editor__icon" :url="file.url" :type="file.type" size="300px"></icon>
		</a>
		<div class="file-editor__form">
			<div class="file-editor__form-inputs">
				<label class="file-editor__form-label">
					<span class="file-editor__form-label-span file-editor__form-input-name-label">
						Name:
					</span>
					<input ref="name" type="text" class="file-editor__form-input file-editor__form-input-name" :value="file.name" @keydown.enter="save" placeholder="name">
				</label>
				<label class="file-editor__form-label">
					<span class="file-editor__form-label-span file-editor__form-input-dir-label">
						Directory:
					</span>
					<select ref="dir" class="file-editor__form-input file-editor__form-input-dir">
						<option v-for="item in treeFiltered" :key="item" :selected="item === file.dir">{{item}}</option>
					</select>
				</label>
			</div>
			<div class="file-editor__actions">
				<button class="button file-editor__form-save" @click="save">Save</button>
				<hold-button class="button button-remove file-editor__form-remove" @confirm="remove">Remove</hold-button>
			</div>
		</div>
	</div>
</template>

<style scoped>
.file-editor {
	display: flex;
}

.file-editor__form {
	flex-basis: 300px;
	margin-left: 10px;
}

.file-editor__form-inputs {
	display: flex;
	flex-wrap: wrap;
	flex-direction: column;
}

.file-editor__form-input {
	width: 30em;
}

.file-editor__form-label + .file-editor__form-label {
	margin-top: 0.5em;
}

.file-editor__form-label-span {
	display: block;
}

.file-editor__actions {
	margin-top: 0.5em;
	display: flex;
	justify-content: space-between;
}

.file-editor__tree {
	position: absolute;
	width: 21em;
	max-height: 15em;
	overflow: scroll;
}

.file-editor__form-label:not(:hover) .file-editor__tree {
	display: none;
}
</style>

<script>
import IconComponent from "./icon.vue";
import { pipe, splitAtIndex } from "../../tools.js";
import ListComponent from "../list.vue";
import HoldButtonComponent from "../holdbutton.vue";
import api from "../../api.js";
export default {
	props: {
		file: Object,
		onSelect: {
			type: Function,
			default: () => {},
		},
	},
	components: {
		icon: IconComponent,
		list: ListComponent,
		"hold-button": HoldButtonComponent,
	},
	data() {
		return {
			tree: [],
		};
	},
	mounted() {
		api.getDirectoryTree("/").then(items => (this.tree = items));
	},
	computed: {
		treeFiltered() {
			if (this.file.type !== "dir") return this.tree;
			return this.tree.filter(
				x => !(x === this.file.url || x.indexOf(this.file.url + "/") === 0)
			);
		},
	},
	methods: {
		save() {
			const newUrl = [this.$refs.dir.value, this.$refs.name.value].join("/");
			if (this.file.url === newUrl) {
				return;
			}
			this.$emit("change", {
				old: this.file.url,
				new: newUrl,
			});
		},
		remove() {
			this.$emit("remove", this.file.url);
		},
	},
};
</script>
