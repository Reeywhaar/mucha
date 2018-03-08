import Vue from "vue/dist/vue.min.js";
const bus = new (Vue.extend({}))();
export default bus;

export function notify(notification) {
	bus.$emit("notify", notification);
}

export function notifySuccess(notification) {
	if (typeof notification === "string") {
		notification = {
			title: "",
			text: notification,
		};
	}
	bus.$emit("notify", Object.assign({ type: "success" }, notification));
}

export function notifyError(error) {
	bus.$emit("notify", {
		type: "error",
		title: "Error!",
		text: error.message,
	});
	console.error(error);
}
