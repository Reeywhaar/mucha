const baseURL = location.origin;
const dashboardBaseURL = document
	.querySelector("meta[name=dashboard_base]")
	.getAttribute("content");
const dashboardStaticBaseURL = document
	.querySelector("meta[name=dashboard_static_base]")
	.getAttribute("content");
const uploadPath = document
	.querySelector("meta[name=upload_path]")
	.getAttribute("content");

export default class Config {
	static baseURL = (url = "") => {
		return baseURL + url;
	};
	static dashboardURL = (url = "") => {
		return dashboardBaseURL + url;
	};
	static dashboardStaticURL = (url = "") => {
		return dashboardStaticBaseURL + url;
	};
	static staticURL = (url = "") => {
		return "/static" + url;
	};
	static uploadPath = (url = "") => {
		return uploadPath;
	};
	static isImageMime(mime) {
		return ["image/jpeg", "image/gif", "image/png"].indexOf(mime) > -1;
	}
	static isTextMime(mime) {
		return mime.indexOf("text/") === 0;
	}
	static dragIdentifiers = {
		file: "x-mucha/file",
		keyvalue: "x-mucha/key-value",
		postPart: "x-mucha/post-part",
		postPartSlug: "x-mucha/post-part-slug",
		postPartIndex: "x-mucha/post-part-index",
	};
	static reservedApiKey = "mucha:apikey";
}
