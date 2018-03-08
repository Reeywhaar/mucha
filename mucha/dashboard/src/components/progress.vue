<template>
	<div class="progress">
		<div class="progress__complete" :style="style"></div>
	</div>
</template>

<style scoped>
.progress {
	height: 6px;
	position: relative;
	min-width: 60px;
	background-color: hsl(0, 0%, 95%);
	box-shadow: inset 0px 0px 1px rgba(0, 0, 0, 0.2),
		inset 0px 0px 1px rgba(0, 0, 0, 0.2);
	border-radius: 3px;
	overflow: hidden;
}

.progress__complete {
	height: 100%;
	transition: width 0.2s;
	mix-blend-mode: multiply;
}
</style>

<script>
export default {
	props: {
		complete: {
			type: Number,
			required: true,
		},
		hue: {
			type: Number,
			default: 200,
		},
	},
	computed: {
		style() {
			return {
				backgroundColor: `hsl(${this.hue}, 60%, 60%)`,
				width: `${this.complete}%`,
			};
		},
	},
};
</script>
