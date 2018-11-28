<template>
	<div class="set" :class="{'set-wide': isWide}" ref="el" @drop="onDrop" @dragover="onDragover">
		<div
			class="set-item set__item"
			v-for="(item, itemIndex) in set"
			:key="item.key"
		>
			<input
				class="set__key"
				type="text"
				v-model="item.key"
				placeholder="key"
				@dragstart="onDragstart($event, item)"
				draggable="true"
			>
			<input class="set__value" type="text" v-model="item.value" placeholder="value">
			<div   class="set__action set-action" @click="remove(itemIndex)">✖</div>
		</div>
		<div class="set-add set__item">
			<input class="set__key set__key-new"     type="text" v-model="key"   placeholder="key">
			<input class="set__value set__value-new" type="text" v-model="value" @keydown.enter="add(key, value)" placeholder="value">
			<div   class="set__action set-action" @click="add(key, value)">+</div>
		</div>
		<div class="presets button-group" v-if="showCog">
			<button
				v-for="preset in filteredPresets"
				:key="preset.key"
				class="button presets__preset button-group__button"
				@click="add(preset.key, preset.value)"
			>{{preset.key}}</button>
			<button class="button presets__preset button-group__button" @click="openEditor">✵</button>
		</div>
		<popup ref="presetEditorPopup">
			<preset-editor ref="presetEditor" @save="onPresetEditorSave"></preset-editor>
		</popup>
	</div>
</template>

<style scoped>
.button-group {
	display: flex;
	flex-wrap: wrap;
}

.button-group__button {
	--padding: 0.3em;
	font-size: 0.7em;
	margin: 0.1em 0.2em;
}

.set__item {
	display: flex;
	flex-direction: row;
	flex-wrap: wrap;
	align-items: center;
	position: relative;
}

.set__item + .set__item {
	margin-top: 0.1em;
}

.set__key {
	flex-basis: 100%;
}

.set__value {
	margin-top: -1px;
	flex: 1;
}

.set__key-new,
.set__value-new {
	color: var(--accent-color);
}

.set__action {
	margin-left: 0.2em;
}

.set-action {
	cursor: pointer;
}

.set-action:hover {
	color: hsl(200, 70%, 50%);
}

.set-wide .set__item {
	flex-wrap: initial;
}

.set-wide .set__key {
	flex-grow: 2;
	flex-basis: auto;
}

.set-wide .set__value {
	margin-top: initial;
	flex-grow: 6;
	flex-basis: auto;
	margin-left: -1px;
}

.presets {
	margin-top: 0.2em;
}
</style>

<script>
import PopupComponent from "../popup.vue";
import PresetEditorComponent from "./presetEditor.vue";
import { clone, findWithProp, waitUntil } from "../../tools.js";

export default {
	props: ["set", "for"],
	inject: ["$config"],
	components: {
		popup: PopupComponent,
		"preset-editor": PresetEditorComponent,
	},
	data() {
		return {
			key: "",
			value: "",
			isWide: false,
		};
	},
	mounted() {
		const width = 500;
		this.isWide = this.$refs.el.clientWidth >= width ? true : false;
		window.addEventListener("resize", () => {
			if (this.$refs.el && this.$refs.el.clientWidth) {
				this.isWide = this.$refs.el.clientWidth >= width ? true : false;
			}
		});
	},
	computed: {
		showCog() {
			return !!this.for;
		},
		presets() {
			if (!this.for) return null;
			try {
				return this.$store.state.preferences["field_presets"][this.for];
			} catch (e) {
				return [];
			}
		},
		filteredPresets() {
			if (!this.presets) return null;
			const keys = this.set.map(x => x.key);
			return this.presets.filter(x => {
				return keys.indexOf(x.key) === -1;
			});
		},
	},
	methods: {
		remove(index) {
			this.set.splice(index, 1);
		},
		add(key, value) {
			if (!key || !value) {
				return;
			}
			if (findWithProp(this.set, "key", key)) {
				return;
			}

			this.set.push({
				key: key,
				value: value,
			});

			if (key === this.key && value === this.value) {
				this.key = "";
				this.value = "";
			}
		},
		async openEditor() {
			this.$refs.presetEditorPopup.open();
			await waitUntil(() => this.$refs.presetEditor);
			this.$refs.presetEditor.setType(this.for);
		},

		onPresetEditorSave() {
			this.$refs.presetEditorPopup.close();
		},
		onDragstart(event, item) {
			event.dataTransfer.setData(
				this.$config.dragIdentifiers.keyvalue,
				JSON.stringify(item)
			);
			event.dataTransfer.setData("text/plain", JSON.stringify(item));
		},
		onDragover(e) {
			if (
				e.dataTransfer.types.indexOf(this.$config.dragIdentifiers.keyvalue) ===
				-1
			)
				return;

			const key = JSON.parse(
				e.dataTransfer.getData(this.$config.dragIdentifiers.keyvalue)
			).key;
			const keys = this.set.map(x => x.key);
			const keyExists = keys.indexOf(key) > -1;
			e.dataTransfer.dropEffect = keyExists ? "none" : "copy";
			e.preventDefault();
			e.stopPropagation();
		},
		onDrop(e) {
			if (
				e.dataTransfer.types.indexOf(this.$config.dragIdentifiers.keyvalue) ===
				-1
			)
				return;

			e.preventDefault();
			e.stopPropagation();
			const item = JSON.parse(
				e.dataTransfer.getData(this.$config.dragIdentifiers.keyvalue)
			);
			this.add(item.key, item.value);
		},
	},
};
</script>
