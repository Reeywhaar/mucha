<template>
	<div class="preset-editor" v-if="data">
		<template v-for="(item, index) in data">
			<div class="item-form preset-item-values" :key="item.refkey">
				<input class="item-form__input" v-model="item.key"   placeholder="key">
				<input class="item-form__input" v-model="item.value" placeholder="value">
			</div>
			<div class="item-actions preset-editor__part-actions" :key="item.key">
				<span class="item-actions__action" v-if="index > 0" @click="moveUp(index)">⬆︎</span>
				<span class="item-actions__action item-actions__action-disabled" v-else>⬆︎</span>
				<span class="item-actions__action" @click="remove(index)">✖︎</span>
				<span class="item-actions__action" v-if="index < data.length - 1" @click="moveDown(index)">⬇︎</span>
				<span class="item-actions__action item-actions__action-disabled" v-else>⬇︎</span>
			</div>
		</template>
		<div class="item-form new-item-form preset-editor__part-form">
			<input class="item-form__input new-item-form__input" v-model="newItem.key"   placeholder="key">
			<input class="item-form__input new-item-form__input" v-model="newItem.value" placeholder="value" @keydown.enter="add">
		</div>
		<div class="item-actions new-item-actions item-form__actions">
			<span class="item-actions__action new-item-actions__action" @click="add">+</span>
		</div>
		<div class="actions preset-editor__actions">
			<button class="button actions__save" @click="save">Save</button>
		</div>
	</div>
</template>

<style scoped>
.item-form__input {
	display: block;
	width: 100%;
}

.item-form__input + .item-form__input {
	margin-top: -1px;
}

.item-actions {
	display: flex;
	flex-direction: column;
	align-items: center;
	font-size: 80%;
}

.item-actions__action {
	cursor: default;
}

.item-actions__action-disabled {
	opacity: 0.2;
	color: initial;
	pointer-events: none;
}

.item-actions__action:not(.item-actions__action-disabled):hover {
	color: hsl(200, 50%, 50%);
}

.new-item-form__input {
	color: hsl(200, 50%, 50%);
}

.new-item-actions__action {
	font-weight: bold;
	font-size: 1.4em;
}

.preset-editor {
	min-width: 500px;
	max-width: 600px;
	display: grid;
	grid-template-columns: auto 1.2em;
	grid-gap: 4px 2px;
	align-items: center;
}

.preset-editor__actions {
	grid-column: 1 / span 1;
	margin-top: 0.5em;
}
</style>

<script>
import { clone } from "../../tools.js";

export default {
	props: ["type"],
	data() {
		return {
			data: null,
			newItem: {
				key: "",
				value: "",
			},
		};
	},
	watch: {
		type(val) {
			if (!val) {
				return;
			}
			this.data = clone(
				this.$store.state.preferences["field_presets"][val] || []
			).map(item => ({...item, refkey: item.key}));
			console.log(this.data)
		},
	},
	methods: {
		setType(type) {
			this.$set(this, "type", type);
		},
		remove(index) {
			this.data.splice(index, 1);
		},
		moveUp(index) {
			const part = this.data.splice(index, 1);
			this.data.splice(index - 1, 0, part[0]);
		},
		moveDown(index) {
			const part = this.data.splice(index, 1);
			this.data.splice(index + 1, 0, part[0]);
		},
		add() {
			if (!(this.newItem.key && this.newItem.value)) return;
			if (!!this.data.find(item => item.key === this.newItem.key)) return;
			this.data.push(clone(this.newItem));
			this.newItem.key = "";
			this.newItem.value = "";
		},
		save() {
			this.$store.dispatch("change preset", {
				type: this.type,
				preset: this.data.map(item => ({key: item.key, value: item.value})),
			});
			this.$emit("save");
		},
	},
};
</script>
