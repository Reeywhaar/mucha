<template>
	<div class="radio-button">
		<div class="radio-button__item radio-button__label" v-if="label">{{label}}</div>
		<div
			class="radio-button__item radio-button__option"
			v-for="option in options"
			:key="option"
			@click="setValue(option)"
			:class="{'radio-button__option-current': isCurrent(option)}"
		>{{option}}</div>
	</div>
</template>

<style scoped>
.radio-button {
	display: inline-flex;
	box-shadow: var(--button-shadow);
	border: var(--button-border);
	padding: 1px;
	border-radius: 0.1em;
	font-size: 0.9em;
	-webkit-touch-callout: none;
	-webkit-user-select: none;
	-khtml-user-select: none;
	-moz-user-select: none;
	-ms-user-select: none;
	user-select: none;
}

.radio-button__item {
	--padding: 0.6em;
	padding: var(--padding) calc(var(--padding) * 1.2) calc(var(--padding) * 0.8)
		calc(var(--padding) * 1.2);
}

.radio-button__option:first-child {
	border-top-left-radius: 0.1em;
	border-bottom-left-radius: 0.1em;
}

.radio-button__option:last-child {
	border-top-right-radius: 0.1em;
	border-bottom-right-radius: 0.1em;
}

.radio-button__label {
	padding-left: 0.4em;
	padding-right: 0.4em;
	cursor: default;
}

.radio-button__option {
	background-color: var(--button-color);
	cursor: default;
}

.radio-button__option + .radio-button__option {
	border-left: 1px outset rgba(0, 0, 0, 0.2);
}

.radio-button__option-current {
	background-color: var(--accent-color);
	color: #fff;
}

.radio-button__option:not(.radio-button__option-current):hover {
	background-color: var(--accent-color-highlight);
	color: #fff;
}
</style>

<script>
export default {
	props: ["value", "options", "label"],
	methods: {
		setValue(value) {
			this.value = value;
			this.$emit("input", value);
		},
		isCurrent(option) {
			return option === this.value;
		},
	},
};
</script>
