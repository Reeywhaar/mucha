<template>
	<div class="popup" v-if="opened" @click.self="close">
		<div class="popup__content" v-if="opened">
			<div class="popup__close-button" @click.self="close">✖</div>
			<div class="popup__slot">
				<slot></slot>
			</div>
		</div>
	</div>
</template>

<style scoped>
.popup {
	width: 100vw;
	height: 100vh;
	position: fixed;
	background: hsla(0, 0%, 30%, 0.6);
	display: flex;
	justify-content: center;
	align-items: center;
	top: 0;
	left: 0;
	z-index: 999;
}

.popup__content {
	position: relative;
	padding: 10px;
	background: white;
	box-shadow: 0px 5px 10px 10px rgba(0, 0, 0, 0.1),
		0px 0px 3px rgba(0, 0, 0, 0.5);
}

.popup__slot {
	padding: 2px;
	overflow: auto;
}

.popup__close-button {
	position: absolute;
	top: -0.25em;
	right: -0.3em;
	cursor: pointer;
	font-size: 2em;
	line-height: 0.7em;
	text-shadow: 0px 0px 1px hsla(0, 0%, 100%, 0.6);
}

.popup__close-button:hover {
	color: hsl(200, 50%, 50%);
}
</style>

<script>
export default {
	data() {
		return {
			opened: false,
		};
	},
	methods: {
		open() {
			this.opened = true;
		},
		close() {
			this.opened = false;
		},
	},
};
</script>
