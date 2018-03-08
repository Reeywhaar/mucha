"use strict";
import Parent from "./api.js";
import { notify } from "./bus.js";
import Date from "./date.js";

export default class API extends Parent {
	static upload(file, dir, onProgress = () => {}) {
		const id = Symbol();
		notify({
			id,
			title: "File upload",
			text: dir + "/" + file.name,
			progress: 0,
		});
		return super
			.upload(file, dir, data => {
				notify({
					id,
					title: "File upload",
					text: data.id,
					progress: data.progress,
				});
				onProgress(data);
			})
			.then(file => {
				notify({
					id,
					type: "success",
					title: "File upload succeeded",
					progress: 100,
				});
				return file;
			})
			.catch(e => {
				notify({
					id,
					type: "error",
					title: "File upload failed",
					progress: null,
				});
				throw e;
			});
	}

	static removePost(postId) {
		const id = Symbol();
		notify({
			id,
			title: `Post removal in progress`,
			text: postId,
		});
		return super
			.removePost(id)
			.then(data => {
				notify({
					id,
					title: `Post removed`,
					type: "success",
				});
				return data;
			})
			.catch(e => {
				notify({
					id,
					title: `Post remove failed`,
					text: `
						${postId}
						------
						${e.message}
					`,
					type: "error",
				});
				throw e;
			});
	}

	static createDirectory(url) {
		const id = Symbol();
		notify({
			id,
			title: `Directory creation in progress`,
			text: url,
		});
		return super
			.createDirectory(url)
			.then(data => {
				notify({
					id,
					title: `Directory created`,
					type: "success",
				});
				return data;
			})
			.catch(e => {
				notify({
					id,
					title: `Directory creation failed`,
					text: `
						${url}
						------
						${e.message}
					`,
					type: "error",
				});
				throw e;
			});
	}

	static removeDirectory(url) {
		const id = Symbol();
		notify({
			id,
			title: `Directory removal in progress`,
			text: url,
		});
		return super
			.removeDirectory(url)
			.then(data => {
				notify({
					id,
					title: `Directory removed`,
					type: "success",
				});
				return data;
			})
			.catch(e => {
				notify({
					id,
					title: `Directory removal failed`,
					text: `
						${url}
						------
						${e.message}
					`,
					type: "error",
				});
				throw e;
			});
	}

	static moveFile(from, to) {
		const id = Symbol();
		notify({
			id,
			title: `Rename in progress`,
			text: `
				Fr: ${from}
				To: ${to}
			`,
		});
		return super
			.moveFile(from, to)
			.then(data => {
				notify({
					id,
					title: `Rename Succeeded`,
					type: "success",
				});
				return data;
			})
			.catch(e => {
				notify({
					id,
					title: `Rename Failed:`,
					text: `
						Fr: ${from}
						To: ${to}
						------
						${e.message}
					`,
					type: "error",
				});
				throw e;
			});
	}

	static removeFile(url) {
		const id = Symbol();
		notify({
			id,
			title: `File removal in progress`,
			text: url,
		});
		return super
			.removeFile(url)
			.then(data => {
				notify({
					id,
					title: `File removed`,
					type: "success",
				});
				return data;
			})
			.catch(e => {
				notify({
					id,
					title: `File remove failed`,
					text: `
						${url}
						------
						${e.message}
					`,
					type: "error",
				});
				throw e;
			});
	}

	static createPostFromFile(file) {
		const id = Symbol();
		notify({
			id,
			title: `Post creation in progress`,
			text: file.name,
		});
		return super
			.createPostFromFile(file)
			.then(data => {
				notify({
					id,
					title: `Post created`,
					type: "success",
				});
				return data;
			})
			.catch(e => {
				notify({
					id,
					title: `Post creation failed`,
					text: `
						${file.name}
						------
						${e.message}
					`,
					type: "error",
				});
				throw e;
			});
	}
}
