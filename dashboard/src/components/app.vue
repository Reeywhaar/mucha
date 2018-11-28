<template>
	<div class="app" ref="root">
		<notification ref="notification"></notification>
		<heading></heading>
		<router-view class="app__content"></router-view>
		<div class="app__footer">
			<span>Mucha by <a href="https://vyrtsev.com">Misha Vyrtsev</a>. Based on <a href="https://laravel.com/">Laravel</a></span>
		</div>
	</div>
</template>

<style>
:root {
	--accent-hue: 195;
	--accent-color: hsl(var(--accent-hue), 60%, 60%);
	--accent-color-highlight: hsl(var(--accent-hue), 60%, 70%);

	--secondary-color: hsl(0, 0%, 98%);

	--border-color: rgba(0, 0, 0, 0.1);
	--border: 1px solid var(--border-color);

	--button-color: hsl(0, 0%, 95%);
	--button-color-hover: hsl(0, 0%, 80%);
	--button-color-active: hsl(var(--accent-hue), 60%, 60%);
	--button-shadow-width: 0.2em;
	--button-shadow-color: rgba(0, 0, 0, 0.2);
	--button-shadow: none;
	--button-border: 1px solid rgba(0, 0, 0, 0.05);
}

input[type="text"],
input[type="password"] {
	border: var(--border);
	padding: 3px 4px;
}

input[type="text"]:disabled {
	background: transparent;
}

textarea {
	border: var(--border);
}

.button {
	--padding: 0.6em;
	font-size: 0.9em;
	font-family: inherit;
	margin: 0;
	padding: var(--padding) calc(var(--padding) * 1.2) calc(var(--padding) * 0.8)
		calc(var(--padding) * 1.2);
	line-height: 0.9em;
	background-color: var(--button-color);
	border: var(--button-border);
	box-shadow: var(--button-shadow);
	border-radius: 2px;
	cursor: default;
}

.button-small {
	--padding: 0.2em;
	font-size: 0.8em;
}

.button:hover {
	background-color: var(--button-color-hover);
}

.button:active {
	background-color: var(--button-color-active);
}

.button:disabled {
	opacity: 0.7;
	background-color: var(--button-color);
	cursor: not-allowed;
}

.button + .button {
	margin-left: 0.5em;
}

.button-remove {
	--button-color: hsl(20, 80%, 50%);
	--button-color-hover: hsl(20, 80%, 40%);
	--button-color-active: hsl(20, 90%, 30%);
	color: white;
}

.multiselect__input {
	border: none !important;
}

.multiselect__option--highlight {
	background-color: var(--accent-color-highlight);
}

.multiselect__tags {
	border-radius: unset;
}

.multiselect__tag {
	background-color: var(--accent-color);
	padding: 6px 22px 2px 6px;
	align-items: center;
	margin-right: 5px;
	margin-bottom: 5px;
}

.multiselect__tag-icon {
	top: 1px;
}

.multiselect__tag-icon::after {
	color: white;
}

.multiselect__tag-icon:hover {
	background-color: var(--accent-color-highlight);
}
</style>

<style scoped>
.app {
	display: flex;
	flex-direction: column;
	min-height: 100vh;
}

.app__content {
	flex: 1;
}

.app__footer {
	padding: 20px;
}
</style>

<script>
import Header from "./header.vue";
import Config from "../config.js";

// need to be imported here to override its style
import "vue-multiselect";

import NotificationComponent from "./notification.vue";
import bus from "../bus.js";
import { sine } from "../tools.js";

export default {
	components: {
		heading: Header,
		notification: NotificationComponent,
	},
	provide: {
		$config: Config,
	},
	mounted() {
		bus.$on("notify", notification => {
			this.$refs.notification.add(notification);
		});

		//color timer
		{
			let initial = parseFloat(
				getComputedStyle(document.documentElement).getPropertyValue(
					"--accent-hue"
				)
			);
			const step = 15000;
			const delta = 15;
			let point = 0;
			const fn = time => {
				if (time - point > step) {
					point = time;
					const counter = point / step;
					const newval = initial + sine(delta * 4, delta, counter);
					document.documentElement.style.setProperty("--accent-hue", newval);
				}
				requestAnimationFrame(fn);
			};
			requestAnimationFrame(fn);
		}
	},
};
</script>
