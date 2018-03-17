<template>
	<div
		class="container"
		:class="{'container-locked': locked}"
		@dragover="onDragover"
		@drop="onDrop"
	>
		<div class="header">
			<h3 class="heading">Files</h3>
			<div class="breadcrumbs container__breadcrumbs">
				<ul class="breadcrumbs__list">
					<li class="breadcrumbs__list-item breadcrumbs__list-item__root">
						<span class="breadcrumbs__list-item-link" @click="dirChange('/')">★</span>
						<list class="breadcrumbs__directory-tree" :items="tree" @itemSelect="dirChange($event)"></list>
					</li><!--
					--><li class="breadcrumbs__list-item" v-for="chunk in breadcrumbs" :key="chunk.path">
						<span class="breadcrumbs__list-item-link" @click="dirChange(chunk.path)">
							{{chunk.name}}
						</span>
					</li>
				</ul>
			</div>
			<div class="folder-actions header__folder-actions">
				<span class="folder-actions__label">Folder</span>
				<button class="button header__action-button" @click="openCreateDirPopup">Create</button>
				<button class="button header__action-button" @click="fileSelect(dir)" v-if="dir !== '/'">Edit</button>
			</div>
			<div class="header__actions">
				<button class="button header__action-button" @click="selectUpload">Upload</button>
			</div>
		</div>
		<div class="filter">
			<input class="filter__input" v-model="filterText" placeholder="Filter">
		</div>
		<div class="pagination" v-if="pagination.length > 1">
			<ul class="pagination__list">
				<li
					class="pagination__list-item"
					:class="{'pagination__list-item-current': page === currentPage}"
					v-for="page in pagination"
					:key="page"
					@click="setPage(page)"
				>{{page}}</li>
			</ul>
		</div>
		<div class="files" v-if="filesPaginated.length > 0">
			<a
				v-for="file in filesPaginated"
				:key="file.url"
				class="file-link"
				:href="handleUrl(file)"
				@dragstart="onFileDragstart($event, file)"
				draggable="true"
				@dragover="onDirDragover($event, file)"
				@drop="onDirDrop($event, file)"
				@click.prevent="fileSelect(file)"
			>
				<file class="file" :file="file"></file>
			</a>
		</div>
		<div class="files-stub" v-if="filesPaginated.length === 0">
			<h1>Directory Empty</h1>
		</div>
		<div class="pagination" v-if="pagination.length > 1">
			<ul class="pagination__list">
				<li
					class="pagination__list-item"
					:class="{'pagination__list-item-current': page === currentPage}"
					v-for="page in pagination" @click="setPage(page)"
					:key="page"
				>{{page}}</li>
			</ul>
		</div>
		<popup ref="editorPopup">
			<editor ref="editor" @change="fileChange" @remove="fileRemove"></editor>
		</popup>
		<popup ref="createDirPopup">
			<div class="create-dir">
				<span class="create-dir__label" >{{dir}}<span v-if="this.dir !== '/'">/</span></span>
				<input class="create-dir__input" v-model="newDirectoryName" placeholder="directory name" @keydown.enter="createDirectory" autofocus/>
				<button class="button" @click="createDirectory" :disabled="!newDirectoryName">Create</button>
			</div>
		</popup>
	</div>
</template>

<style scoped>
.container {
	--spotColor: var(--secondary-color);
}

.container-locked {
	pointer-events: none;
	opacity: 0.4;
}

.folder-actions {
	font-size: 1rem;
	background-color: var(--spotColor);
	padding: 0.4em;
	border-radius: 0.2em;
	display: inline-flex;
	flex-direction: row;
	align-items: center;
}

.folder-actions__label {
	display: inline-block;
	margin-right: 0.4em;
}

.header {
	margin: 20px;
	display: flex;
	align-items: center;
}

.header__action-button {
	font-size: 0.8rem;
}

.header__actions {
	margin-left: 0.5em;
}

.heading {
	font-size: 1.7em;
	margin: 0;
}

.filter {
	padding: 20px;
}

.filter__input {
	width: 100%;
	font-size: 1.2em;
}

.files {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
	grid-row-gap: 20px;
	padding: 20px;
}

.files-stub {
	text-align: center;
}

.file-link {
	color: inherit;
	text-decoration: none;
}

.breadcrumbs {
	margin-left: 0.5em;
	flex: 1;
}

.breadcrumbs__list {
	padding: 0;
	list-style-image: none;
	list-style-position: inside;
	margin: 0;
	display: inline-block;
	padding: 4px;
	padding-right: 10px;
	background-color: var(--spotColor);
	border-radius: 4px;
	font-size: 0.8em;
}

.breadcrumbs__list-item {
	display: inline-block;
	position: relative;
	white-space: nowrap;
}

.breadcrumbs__list-item-link {
	margin-right: -0.2em;
	cursor: pointer;
}

.breadcrumbs__list-item-link:hover {
	color: var(--accent-color);
}

.breadcrumbs__list-item:not(:last-child):after {
	content: "/";
	color: initial;
}

.breadcrumbs__directory-tree {
	font-size: 0.5em;
	position: absolute;
	top: 1.3em;
	left: -3px;
	z-index: 2;
	max-height: 20em;
	overflow: scroll;
	min-width: 300px;
	max-width: 600px;
	width: 50vw;
	font-size: 0.8em;
}

.breadcrumbs__list-item__root:not(:hover) .breadcrumbs__directory-tree {
	display: none;
}

.pagination {
	text-align: center;
	padding: 10px 20px;
}

.pagination__list {
	list-style-image: none;
	list-style-position: inside;
	margin: 0;
	padding: 0;
}

.pagination__list-item {
	display: inline-block;
	cursor: default;
}

.pagination__list-item-current {
	color: var(--accent-color);
}

.pagination__list-item:hover {
	color: var(--accent-color-highlight);
}

.pagination__list-item + .pagination__list-item {
	margin-left: 0.2em;
}

.create-dir {
	display: flex;
	align-items: baseline;
	padding: 20px;
}

.create-dir__label {
	/*font-size: .8em;*/
	opacity: 0.6;
}

.create-dir__input {
	margin-left: 0.2em;
	margin-right: 1em;
	font-size: 1em;
}

.container__breadcrumbs {
	font-size: 1.6em;
}
</style>

<script>
import api from "../../apiWithNotifications.js";
import FileComponent from "./file.vue";
import PopupComponent from "../popup.vue";
import FileEditor from "./editor.vue";
import DropComponent from "../drop.vue";
import ProgressViewComponent from "./progressView.vue";
import ListComponent from "../list.vue";
import HoldButtonComponent from "../holdbutton.vue";
import {
	range,
	waitUntil,
	clone,
	findIndex,
	delay,
	findWithProp,
	promiseWhatever,
} from "../../tools.js";
import { notifySuccess, notifyError, notify } from "../../bus.js";
export default {
	props: ["directory", "onSelect"],
	inject: ["$config"],
	components: {
		list: ListComponent,
		file: FileComponent,
		popup: PopupComponent,
		editor: FileEditor,
		drop: DropComponent,
		"hold-button": HoldButtonComponent,
	},
	data() {
		return {
			dirFallback: localStorage.getItem("files_current_path") || "/",
			files: [],
			currentPage: 1,
			perPage: 24,
			filterText: "",
			currentFile: null,
			newDirectoryName: "",
			tree: [],
			locked: false,
		};
	},
	mounted() {
		this.loadFiles(this.dir);
	},
	computed: {
		dir() {
			return this.directory || this.dirFallback;
		},
		filesFiltered() {
			return this.files.filter(file => {
				return (
					file.name
						.toLocaleLowerCase()
						.indexOf(this.filterText.toLocaleLowerCase()) > -1
				);
			});
		},
		filesPaginated() {
			const start = (this.currentPage - 1) * this.perPage;
			return this.filesFiltered.slice(start, start + this.perPage);
		},
		pagination() {
			return range(1, Math.ceil(this.filesFiltered.length / this.perPage));
		},
		breadcrumbs() {
			const initial = [
				{
					name: "★",
					path: `/`,
				},
			];

			if (this.dir === "/") {
				return [];
			}

			let chunks = initial
				.concat(
					this.dir
						.split("/")
						.slice(1)
						.map(chunk => {
							return {
								name: chunk,
								path: chunk,
							};
						})
				)
				.reduce((carry, item, index) => {
					if (index === 0) {
						carry.push(item);
						return carry;
					}
					carry.push({
						name: item.name,
						path: carry[index - 1].path + (index > 1 ? "/" : "") + item.name,
					});
					return carry;
				}, []);

			chunks.splice(0, 1);

			return chunks;
		},
	},
	methods: {
		dirChange(dir) {
			if (this.directory) {
				this.$emit("directoryChange", dir);
				return;
			}
			this.currentPage = 1;
			this.dirFallback = dir;
		},
		rewindPages() {
			this.currentPage = 1;
		},
		handleUrl(file) {
			if (file.type === "dir")
				return this.$config.dashboardURL(
					`/files?dir=${encodeURIComponent(file.url)}`
				);
			return this.$config.staticURL(file.url);
		},
		lock(fn) {
			return new Promise((resolve, reject) => {
				const id = Symbol();
				this.locked = true;
				notify({
					id,
					text: "Loading...",
					time: 1000 * 1000,
					progress: 0,
				});
				fn()
					.then(data => {
						resolve(data);
						this.locked = false;
						notify({
							id,
							progress: 100,
						});
						setTimeout(x => {
							notify({
								id,
								remove: true,
							});
						}, 200);
					})
					.catch(e => {
						this.locked = false;
						notify({
							id,
							progress: 100,
						});
						setTimeout(x => {
							notify({
								id,
								remove: true,
							});
						}, 200);
						reject(e);
					});
			});
		},
		async loadFiles(dir = this.dir) {
			try {
				this.filterText = "";
				const [files, tree] = await this.lock(() =>
					Promise.all([api.getDirectory(dir), api.getDirectoryTree("/")])
				);
				this.$set(this, "files", files);
				this.$set(this, "tree", tree);
			} catch (e) {
				if (e.message.indexOf("Directory not found") !== 1) {
					this.dirChange("/");
					return;
				}
				console.error(e);
				return;
			}
		},
		async fileSelect(file) {
			if (file === this.dir) {
				const info = await api.getFile(this.dir);
				this.$refs.editorPopup.open();
				await waitUntil(() => this.$refs.editor);
				this.$refs.editor.file = info;
				this.$refs.editor.onSelect = e => {
					e.preventDefault();
					e.stopPropagation();
				};
				return;
			}

			if (file.type === "dir") {
				this.dirChange(file.url);
				return;
			}

			this.$refs.editorPopup.open();
			await waitUntil(() => this.$refs.editor);
			this.$refs.editor.file = file;
			if (this.onSelect) {
				this.$refs.editor.onSelect = this.onSelect;
			}
		},
		setPage(page) {
			this.currentPage = page;
		},
		async fileChange(data) {
			if (data.old === this.dir) {
				const response = await api.moveFile(data.old, data.new);
				await this.dirChange(response.url);
				this.$refs.editorPopup.close();
				return;
			}

			const response = await api.moveFile(data.old, data.new);
			await this.loadFiles();
			this.$refs.editorPopup.close();
		},
		async fileRemove(url) {
			if (url === this.dir) {
				const after = this.breadcrumbs[this.breadcrumbs.length - 2].path;
				await api.removeDirectory(this.dir);
				await this.dirChange(after);
				this.$refs.editorPopup.close();
				return;
			}

			await api.removeFile(url);
			const index = findIndex(file => {
				return file.url === url;
			}, this.files);
			if (index !== null) {
				this.files.splice(index, 1);
			}
			this.$refs.editorPopup.close();
		},
		selectUpload() {
			const input = document.createElement("input");
			input.type = "file";
			input.multiple = true;
			input.style.display = "none";
			document.body.appendChild(input);

			input.addEventListener("change", e => {
				this.uploadFile(Array.from(input.files));
			});

			input.click();
			document.body.removeChild(input);
		},
		async uploadFile(...files) {
			const data = await Promise.all(
				files.map(dropped => {
					return api.upload(dropped, this.dir).then(file => {
						this.files.unshift(clone(file));
						return file;
					});
				})
			);
			await this.loadFiles();
			return data;
		},
		openCreateDirPopup() {
			this.$refs.createDirPopup.open();
		},
		async createDirectory() {
			if (!this.newDirectoryName) return;
			const name =
				this.dir === "/"
					? `${this.dir}${this.newDirectoryName}`
					: `${this.dir}/${this.newDirectoryName}`;
			try {
				const data = await api.createDirectory(name);
				await this.loadFiles();
				this.rewindPages();
				this.$refs.createDirPopup.close();
			} catch (e) {
				console.error(e);
			}
		},

		onDragover(event) {
			if (event.dataTransfer.types.indexOf("Files") === -1) return;

			event.preventDefault();
			event.stopPropagation();
			event.dataTransfer.dropEffect = "copy";
		},
		onDrop(event) {
			if (event.dataTransfer.types.indexOf("Files") === -1) return;

			event.preventDefault();
			event.stopPropagation();
			this.uploadFile(...Array.from(event.dataTransfer.files));
		},
		onFileDragstart(event, file) {
			event.dataTransfer.setData(
				this.$config.dragIdentifiers.file,
				JSON.stringify(file)
			);
		},
		onDirDragover(event, file) {
			if (file.type !== "dir") return;
			if (
				event.dataTransfer.types.indexOf(this.$config.dragIdentifiers.file) ===
					-1 &&
				event.dataTransfer.types.indexOf("Files") === -1
			)
				return;

			event.preventDefault();
			event.stopPropagation();
			event.dataTransfer.dropEffect =
				event.dataTransfer.types.indexOf("Files") > -1 ? "copy" : "move";
		},
		async onDirDrop(event, file) {
			if (file.type !== "dir") return;
			if (
				event.dataTransfer.types.indexOf(this.$config.dragIdentifiers.file) !==
				-1
			) {
				const dropped = JSON.parse(
					event.dataTransfer.getData(this.$config.dragIdentifiers.file)
				);
				if (dropped.url !== file.url) {
					event.preventDefault();
					event.stopPropagation();
					await api.moveFile(dropped.url, file.url + "/" + dropped.name);
					await this.loadFiles(this.dir);
					return;
				}
			}
			if (event.dataTransfer.types.indexOf("Files") !== -1) {
				event.preventDefault();
				event.stopPropagation();
				await Promise.all(
					Array.from(event.dataTransfer.files).map(dropped => {
						return api.upload(dropped, file.url);
					})
				);
				return;
			}
		},
	},
	watch: {
		async dir(val) {
			if (val) {
				localStorage.setItem("files_current_path", val);
				this.loadFiles(val);
			}
		},
	},
};
</script>
