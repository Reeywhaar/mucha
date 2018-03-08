<template>
	<button
		ref="root"
		@mousedown="onMouseDown"
		@mouseup="onLeave"
		@mouseleave="onLeave"
		:style="style"
	>
		<slot></slot>
	</button>
</template>

<script>
export default {
	props: {
		wait: Number,
		hue: {
			type: Number,
			default: 10,
		},
	},
	computed: {
		time() {
			if (!this.wait) return 500;
			return parseInt(this.wait, 10) * 1000;
		},
		style() {
			if (!this.progress) return;
			return {
				background: `linear-gradient(90deg, hsl(${
					this.hue
				}, 80%, 40%) 0%, hsl(${this.hue - 10}, 80%, 40%) ${
					this.progress
				}%, hsl(${this.hue}, 80%, 60%) ${this.progress}%, hsl(${
					this.hue
				}, 80%, 60%))`,
			};
		},
		dots() {
			return ".".repeat(Math.floor(this.progress / 25));
		},
	},
	data() {
		return {
			intervalId: null,
			progress: 0,
		};
	},
	methods: {
		onMouseDown(event) {
			this.intervalId = setInterval(async () => {
				this.progress += 1;
				if (this.progress >= 100) {
					setTimeout(() => {
						if (this.progress < 100) return;
						this.$emit("confirm");
						this.onLeave();
					}, 150);
				}
			}, this.time / 100);
		},
		onLeave() {
			clearInterval(this.intervalId);
			this.progress = 0;
		},
	},
};
</script>
