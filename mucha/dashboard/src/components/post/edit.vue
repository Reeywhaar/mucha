<template>
	<div class="post-editor" ref="root" @drop="onDrop" @dragover="onDragover">
		<div class="post-editor__top">
			<input class="block-input post-editor__title" type="text" v-model="post.title" placeholder="Title" title="Title">
			<input class="block-input post-editor__slug"  type="text" v-model="slug"  placeholder="Slug" title="Slug">
			<vue-select
				class="post-editor__categories"
				v-model="post.categories"
				:options="categories"
				:multiple="true"
				:taggable="true"
				tag-placeholder="Add Category"
				placeholder="Add Category"
				@tag="addCategory"
				:show-pointer="false"
				:close-on-select="false"
				:hide-selected="true"
			></vue-select>
			<vue-select
				class="post-editor__tags"
				v-model="post.tags"
				:options="tags"
				:multiple="true"
				:taggable="true"
				tag-placeholder="Add Tag"
				placeholder="Add Tag"
				@tag="addTag"
				:show-pointer="false"
				:close-on-select="false"
				:hide-selected="true"
			></vue-select>
		</div>
		<transition-group name="fade" class="post-parts post-editor__post-parts" tag="div">
			<div
				class="post-part post-editor__post-part"
				v-for="(part, partIndex) in post.body"
				:key="partIndex"
				@dragover="onPartDragover"
				@drop="onPartDrop($event, part)"
			>
				<div class="post-part__header">
					<h3 class="post-part__header-heading" @dragstart="onPartDragstart($event, part)" draggable="true">{{layoutType(part.type)}}</h3>
				</div>
				<part class="post-part__content" :data="part"></part>
				<custom-set class="post-part__meta" :set="part.custom" :for="part.type"></custom-set>
				<div class="post-part__actions">
					<div class="post-part__up     post-part__action" @click="moveUp(partIndex)" v-if="partIndex !== 0">⬆︎</div>
					<div class="post-part__up     post-part__action post-part__action-disabled" v-else>⬆︎</div>
					<div class="post-part__remove post-part__action" @click="removePart(partIndex)">✖</div>
					<div class="post-part__down   post-part__action" @click="moveDown(partIndex)" v-if="partIndex < post.body.length - 1">⬇︎</div>
					<div class="post-part__down   post-part__action post-part__action-disabled" v-else>⬇︎</div>
				</div>
			</div>
		</transition-group>
		<div class="add-part-block post-editor__add-part-block">
			<button class="button post__add-part-button" v-for="partType in partTypes" @click="addPart(partType)" :key="partType">{{layoutType(partType)}}</button>
		</div>
		<div class="meta post-editor__meta">
			<h3 class="heading">Meta</h3>
			<custom-set :set="post.meta"></custom-set>
		</div>
		<div class="script post-editor__script">
			<h3 class="heading">Script</h3>
			<code-editor :text="post.script" @change="scriptChange"></code-editor>
		</div>
		<div class="status post-editor__status">
			<radio-select v-model="post.status" :options="['draft', 'published']" label="Status"></radio-select>
			<date-input class="status__published" v-model="post.published_at"></date-input>
		</div>
		<div class="footer post-editor__footer">
			<button class="button" @click="preview" :disabled="!isValid">Preview</button>
			<button class="button" @click="save" :disabled="!isValid">Save</button>
			<a class="post-editor__link" v-if="post.link && initialStatus === 'published'" :href="post.link">Show Post</a>
			<div class="post-editor__footer-spacer"></div>
			<button class="button" @click="exportPost" title="Export post to file">Export</button>
			<hold-button class="button button-remove post-editor__remove-post-button" v-if="post.id" @confirm="remove" :wait="1">Remove</hold-button>
		</div>
	</div>
</template>

<style scoped>
.block-input {
	width: 100%;
	display: block;
	margin: 0;
}

.heading {
	margin: 0;
	margin-top: 1em;
}

.status {
	margin-top: 20px;
	display: flex;
	align-items: center;
}

.status__published {
	margin-left: 1em;
}

/* post-part */

.post-parts {
	box-shadow: 0px 0px 3px rgba(0, 0, 0, 0.2);
	border-radius: 0.2em;
	background-color: var(--secondary-color);
}

.post-part {
	display: grid;
	grid-template-columns: auto 300px 1em;
	grid-template-rows: 1.4em auto;
	grid-template-areas:
		"header  meta   actions"
		"content meta   actions";
	grid-column-gap: 10px;
	padding: 0.5em;
}

.post-part + .post-part {
	border-top: 1px dashed rgba(0, 0, 0, 0.1);
}

.post-part__header {
	grid-area: header;
}

.post-part__header-heading {
	margin: 0;
	cursor: move;
	display: inline;
}

.post-part__content {
	grid-area: content;
}

.post-part__meta {
	grid-area: meta;
	justify-self: stretch;
	padding: 0.2em;
	box-shadow: 0px 0px 0.1em rgba(0, 0, 0, 0.2);
}

.post-part__actions {
	grid-area: actions;
	justify-self: center;
	align-self: center;
	display: flex;
	flex-direction: column;
	justify-content: center;
	align-items: center;
}

.post-part__action {
	cursor: default;
	margin: 2px;
}

.post-part__action-disabled {
	opacity: 0.2;
	pointer-events: none;
}

.post-part__action:hover {
	color: hsl(200, 80%, 50%);
}

/* post-editor */

.post-editor {
	margin: 20px;
}

.post-editor__top {
	display: grid;
	grid-template-columns: 20em auto;
	grid-column-gap: 0.4em;
	grid-row-gap: 0.3em;
	grid-template-areas:
		"title title"
		"slug slug"
		"categories tags";
}

.post-editor__title {
	font-size: 200%;
	grid-area: title;
}

.post-editor__slug {
	grid-area: slug;
}

.post-editor__categories {
	grid-area: categories;
}

.post-editor__tags {
	grid-area: tags;
}

.post-editor__post-parts {
	margin-top: 1em;
}

.post-editor__post-parts:empty::before {
	display: block;
	padding: 0.9rem;
	padding-top: 1.4rem;
	content: "No Content";
	text-align: center;
	font-size: 3em;
	opacity: 0.7;
}

.post-editor__add-part-block {
	margin-top: 0.5em;
}

.post-editor__footer {
	margin-top: 20px;
}

.post-editor__link {
	margin-left: 1em;
}

.post-editor__footer {
	display: flex;
	align-items: baseline;
}

.post-editor__footer-spacer {
	flex: 1;
}

/* animations */

.fade-enter-active,
.fade-leave-active {
	transition: opacity 0.5s;
}
.fade-enter,
.fade-leave-to {
	opacity: 0;
}
.fade-enter-to {
	opacity: 1;
}
</style>

<script>
import PartComponent from "./part.vue";
import CustomSetComponent from "./customSet.vue";
import CodeEditorComponent from "../codeEditor.vue";
import RadioSelectComponent from "../radioSelect.vue";
import VueSelectComponent from "vue-multiselect";
import DateInputComponent from "../dateInput.vue";
import HoldButtonComponent from "../holdbutton.vue";
import { notifySuccess, notifyError, notify } from "../../bus.js";
import {
	toTitleCase,
	substrUntil,
	findWithProp,
	pipe,
	clone,
	sluggify,
	selectUnique,
	moveItemInArray,
	debounce,
	downloadFile,
	readFile,
} from "../../tools.js";
import { mapGetters } from "vuex";
import API from "../../api.js";

export default {
	props: ["id"],
	inject: ["$config"],
	components: {
		part: PartComponent,
		"vue-select": VueSelectComponent,
		"custom-set": CustomSetComponent,
		"code-editor": CodeEditorComponent,
		"radio-select": RadioSelectComponent,
		"date-input": DateInputComponent,
		"hold-button": HoldButtonComponent,
	},
	data() {
		if (!this.id) {
			if (this.$route.query.post) {
				return {
					initialStatus: "draft",
					post: JSON.parse(this.$route.query.post),
				};
			}
			return {
				initialStatus: "draft",
				post: API.createDummyPost(["img"]),
			};
		}

		const post = clone(findWithProp(this.$store.state.posts, "id", this.id));
		if (!post) throw new Error("id not exists");

		return {
			initialStatus: post.status,
			post,
		};
	},
	mounted() {
		document.addEventListener("keydown", this.onKeydown);
	},
	destroyed() {
		document.removeEventListener("keydown", this.onKeydown);
	},
	computed: {
		slug: {
			get() {
				return this.post.slug;
			},
			set(value) {
				this.post.slug = sluggify(value);
			},
		},
		tags() {
			return pipe(
				this.$store.getters.tags.concat(this.post.tags),
				selectUnique
			);
		},
		categories() {
			return pipe(
				this.$store.getters.categories.concat(this.post.categories),
				selectUnique
			);
		},
		partTypes() {
			return Object.keys(API.postParts);
		},
		isValid() {
			return (
				this.post.title &&
				this.post.slug &&
				this.post.body.length > 0 &&
				this.post.categories.length > 0
			);
		},
	},
	methods: {
		layoutType(type) {
			return API.postParts[type].name;
		},
		addCategory(category) {
			category = toTitleCase(category);
			if (this.post.categories.indexOf(category) === -1) {
				this.post.categories.push(category);
			}
		},
		addTag(tag) {
			tag = toTitleCase(tag);
			if (this.post.tags.indexOf(tag) === -1) {
				this.post.tags.push(tag);
			}
		},
		addPart(type) {
			const dummy = API.postParts[type].dummy();
			this.post.body.push(dummy);
		},
		removePart(index) {
			this.post.body.splice(index, 1);
		},
		moveUp(index) {
			const part = this.post.body.splice(index, 1);
			this.post.body.splice(index - 1, 0, part[0]);
		},
		moveDown(index) {
			const part = this.post.body.splice(index, 1);
			this.post.body.splice(index + 1, 0, part[0]);
		},
		scriptChange(data) {
			this.post.script = data;
		},
		preview() {
			API.previewPost(this.post);
		},
		save() {
			const saveId = Symbol();
			notify({
				id: saveId,
				title: "Saving Post",
			});
			this.$store
				.dispatch("save post", {
					post: clone(this.post),
				})
				.then(post => {
					notify({
						id: saveId,
						title: "Post saved!",
						type: "success",
					});
					if (post.id !== this.post.id) {
						this.post = clone(post);
						this.initialStatus = this.post.status;
						this.$router.replace(`/posts/edit/${post.id}`);
						return;
					}
					this.initialStatus = post.status;
					this.post = clone(post);
				})
				.catch(notifyError);
		},
		remove() {
			this.$store
				.dispatch("remove post", {
					id: this.post.id,
				})
				.then(() => {
					notifySuccess({ title: "Post removed!" });
					this.$router.replace(`/posts`);
				})
				.catch(notifyError);
		},
		updateURL: debounce(function(val) {
			history.replaceState(
				history.state,
				document.title,
				location.pathname + `?post=${encodeURIComponent(JSON.stringify(val))}`
			);
		}, 1000),
		exportPost() {
			const post = JSON.stringify(this.post, "", "\t");
			const blob = new Blob([post], {
				type: "application/json",
			});
			downloadFile(blob, `${this.post.title || "johndoe"}.mucha-post.json`);
		},
		isValidDrop(event) {
			if (event.dataTransfer.types.indexOf("Files") === -1) return false;

			for (let item of event.dataTransfer.items) {
				const mime = item.type;
				if (mime === "application/json") return true;
				if (this.$config.isImageMime(mime) || this.$config.isTextMime(mime)) {
					return true;
				}
			}
			return false;
		},

		onKeydown(e) {
			if (e.key === "s" && e.metaKey === true) {
				e.preventDefault();
				this.save();
			}
		},
		onDragover(e) {
			if (!this.isValidDrop(e)) return;

			e.preventDefault();
			e.stopPropagation();
			e.dataTransfer.dropEffect = "copy";
		},
		async onDrop(e) {
			if (!this.isValidDrop(e)) return;

			e.preventDefault();
			e.stopPropagation();

			if (
				e.dataTransfer.files.length === 1 &&
				e.dataTransfer.files[0].type === "application/json" &&
				/mucha-post\.json$/i.test(e.dataTransfer.files[0].name)
			) {
				const text = await readFile(e.dataTransfer.files[0]);
				const post = JSON.parse(text);
				this.$set(this, "post", post);
				return;
			}
			const parts = Array.from(e.dataTransfer.files)
				.filter(
					file =>
						this.$config.isImageMime(file.type) ||
						this.$config.isTextMime(file.type)
				)
				.map(file => {
					return API.createPartFromFile(file);
				});
			Promise.all(parts)
				.then(parts => {
					parts.forEach(part => {
						this.post.body.push(part);
					});
				})
				.catch(e => {
					console.error(e);
				});
		},
		onPartDragstart(event, part) {
			event.dataTransfer.setData(
				this.$config.dragIdentifiers.postPartIndex,
				this.post.body.indexOf(part)
			);
			event.dataTransfer.setData(
				this.$config.dragIdentifiers.postPart,
				JSON.stringify(part)
			);
			event.dataTransfer.setData("text/plain", JSON.stringify(part));
			event.dataTransfer.setData(
				this.$config.dragIdentifiers.postSlug,
				this.post.slug
			);
		},
		onPartDragover(event) {
			if (
				event.dataTransfer.types.indexOf(
					this.$config.dragIdentifiers.postPart
				) === -1
			)
				return;

			event.preventDefault();
			event.stopPropagation();
			event.dataTransfer.dropEffect = "link";
		},
		onPartDrop(event, part) {
			if (
				event.dataTransfer.types.indexOf(
					this.$config.dragIdentifiers.postPart
				) === -1
			)
				return;

			event.preventDefault();
			event.stopPropagation();
			const slug = event.dataTransfer.getData(
				this.$config.dragIdentifiers.postSlug
			);
			const index = parseInt(
				event.dataTransfer.getData(this.$config.dragIdentifiers.postPartIndex),
				10
			);
			const targetIndex = this.post.body.indexOf(part);
			if (index === targetIndex && this.post.slug === slug) return;
			const el = event.currentTarget;
			const heightRatio = (() => {
				const { y, height } = el.getBoundingClientRect();
				return (event.clientY - y) / height;
			})();
			const dropIndex = targetIndex + Math.round(Math.pow(heightRatio, 2));
			if (this.post.slug === slug) {
				moveItemInArray(this.post.body, index, dropIndex);
			} else {
				this.post.body.splice(
					dropIndex,
					0,
					JSON.parse(
						event.dataTransfer.getData(this.$config.dragIdentifiers.postPart)
					)
				);
			}
		},
	},
	watch: {
		post: {
			handler(val) {
				if (this.id) return;
				this.updateURL(val);
			},
			deep: true,
		},
	},
};
</script>
