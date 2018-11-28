<template>
	<div class="notifications">
		<div
			class="notification"
			:class="{
				'notification__error': notification.type === 'error',
				'notification__success': notification.type === 'success',
			}"
			v-for="notification in notifications"
			:key="notification.text"
		>
			<h3 class="title" v-if="notification.title">{{notification.title}}</h3>
			<div class="text" v-if="notification.text" >{{notification.text}}</div>
			<progress-bar class="progress" :complete="notification.progress" v-if="'progress' in notification && notification.progress !== null"></progress-bar>
		</div>
	</div>
</template>

<style scoped>
.notifications {
	display: flex;
	flex-direction: column;
	align-items: flex-end;
	position: fixed;
	bottom: 0;
	right: 0;
	margin: 5px;
	z-index: 9999;
}

.notification {
	min-width: 200px;
	max-width: 300px;
	background-color: hsla(0, 0%, 20%, 0.6);
	color: white;
	box-sizing: border-box;
	box-shadow: 0 0 7px rgba(0, 0, 0, 0.6);
	padding: 5px;
}

.notification__success {
	background-color: hsla(100, 90%, 30%, 0.6);
}

.notification__error {
	background-color: hsla(10, 90%, 40%, 0.8);
}

.notification + .notification {
	margin-top: 5px;
}

.title {
	margin: 0;
	white-space: pre-line;
}

.text {
	white-space: pre-line;
}

.title + .text {
	display: inline-block;
	margin-top: 0.4em;
	font-size: 0.9em;
}

.progress {
	display: block;
	width: 100%;
	margin-top: 5px;
}
</style>

<script>
import { findFirst } from "../tools.js";
import ProgressBarComponent from "./progress.vue";

const defaultNotification = {
	id: null,
	time: 3000,
	type: "info",
	text: "",
	title: "",
	counter: 0,
	// progress: 0, //indicates notification task progress
};

export default {
	components: {
		"progress-bar": ProgressBarComponent,
	},
	data() {
		return {
			notifications: [],
		};
	},
	methods: {
		add(notification) {
			if (typeof notification !== "object") {
				notification = {
					text: notification,
				};
			}

			if (notification.remove) {
				const stored = findFirst(
					x => x.id === notification.id,
					this.notifications
				);
				if (stored) {
					const index = this.notifications.indexOf(stored);
					if (index === -1) return;
					this.notifications.splice(index, 1);
				}
				return;
			}

			let isStored = false;
			if (notification.id !== null) {
				const stored = findFirst(
					x => x.id === notification.id,
					this.notifications
				);
				if (stored) {
					notification = Object.assign(stored, notification);
					isStored = true;
				}
			}

			if (!isStored) {
				notification = Object.assign({}, defaultNotification, notification);
			}

			if (notification.title) {
				notification.title = notification.title.trim();
			}
			if (notification.text) {
				notification.text = notification.text.trim();
			}

			if (this.notifications.indexOf(notification) === -1) {
				this.notifications.push(notification);
			}

			notification.counter = notification.counter + 1;

			setTimeout(() => {
				notification.counter -= 1;

				const index = this.notifications.indexOf(notification);
				if (index === -1) return;
				if (this.notifications[index].counter <= 0) {
					this.notifications.splice(index, 1);
				}
			}, notification.time);
		},
	},
};
</script>
