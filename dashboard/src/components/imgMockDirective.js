import Config from "../config.js";

export default {
	bind(el, props) {
		el.addEventListener("error", () => {
			if ("value" in props) {
				el.src = props.value;
			} else {
				el.src = Config.dashboardStaticURL("/img/blank.png");
			}
		});
	},
};
